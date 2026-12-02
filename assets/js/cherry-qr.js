/**
 * Cherry Sports — %100 Çevrimdışı Saf JavaScript QR Kod Üretici (ISO/IEC 18004, ECL-M)
 *
 * Harici API veya CDN bağımlılığı olmadan tarayıcıda gerçek taranabilir SVG QR üretir.
 * Versiyon 1–10 Byte Modu destekler (213 UTF-8 bayta kadar).
 *
 * @package CherrySports
 */
(function () {
	'use strict';

	// GF(256) log / exp tabloları (polinom 0x11d)
	const EXP = new Uint8Array(512);
	const LOG = new Uint8Array(256);
	(function initGalois() {
		let x = 1;
		for (let i = 0; i < 255; i++) {
			EXP[i] = x;
			LOG[x] = i;
			x <<= 1;
			if (x & 0x100) {
				x ^= 0x11d;
			}
		}
		for (let i = 255; i < 512; i++) {
			EXP[i] = EXP[i - 255];
		}
	})();

	function gfMul(a, b) {
		return a === 0 || b === 0 ? 0 : EXP[LOG[a] + LOG[b]];
	}

	function rsGenerator(degree) {
		let poly = [1];
		for (let i = 0; i < degree; i++) {
			const next = new Array(poly.length + 1).fill(0);
			const factor = EXP[i];
			for (let j = 0; j < poly.length; j++) {
				next[j] ^= poly[j];
				next[j + 1] ^= gfMul(poly[j], factor);
			}
			poly = next;
		}
		return poly;
	}

	function rsRemainder(data, ecLen) {
		const gen = rsGenerator(ecLen);
		const rem = new Uint8Array(ecLen);
		for (let i = 0; i < data.length; i++) {
			const factor = data[i] ^ rem[0];
			for (let j = 0; j < ecLen - 1; j++) {
				rem[j] = rem[j + 1];
			}
			rem[ecLen - 1] = 0;
			if (factor !== 0) {
				for (let j = 0; j < ecLen; j++) {
					rem[j] ^= gfMul(gen[j + 1], factor);
				}
			}
		}
		return rem;
	}

	// ECL-M blok parametreleri (Versiyon 1..10): [ecPerBlock, g1Blocks, g1Data, g2Blocks, g2Data, alignCoords]
	const VERSIONS = [
		null,
		[10, 1, 16, 0, 0, []],
		[16, 1, 28, 0, 0, [6, 18]],
		[26, 1, 44, 0, 0, [6, 22]],
		[18, 2, 32, 0, 0, [6, 26]],
		[24, 2, 43, 0, 0, [6, 30]],
		[16, 4, 27, 0, 0, [6, 34]],
		[18, 4, 31, 0, 0, [6, 22, 38]],
		[22, 2, 38, 2, 39, [6, 24, 42]],
		[22, 3, 36, 2, 37, [6, 26, 46]],
		[26, 4, 43, 1, 44, [6, 28, 50]],
	];

	function utf8Bytes(str) {
		if (window.TextEncoder) {
			return Array.from(new TextEncoder().encode(str));
		}
		const encoded = unescape(encodeURIComponent(str));
		const out = [];
		for (let i = 0; i < encoded.length; i++) {
			out.push(encoded.charCodeAt(i));
		}
		return out;
	}

	function pickVersion(byteLen) {
		for (let v = 1; v <= 10; v++) {
			const spec = VERSIONS[v];
			const capBytes = spec[1] * spec[2] + spec[3] * spec[4];
			const headerBits = 4 + (v < 10 ? 8 : 16);
			if (headerBits + byteLen * 8 <= capBytes * 8) {
				return v;
			}
		}
		return 10;
	}

	function buildCodewords(bytes, version) {
		const spec = VERSIONS[version];
		const ecPerBlock = spec[0];
		const totalData = spec[1] * spec[2] + spec[3] * spec[4];
		const bits = [];

		function pushBits(val, len) {
			for (let i = len - 1; i >= 0; i--) {
				bits.push((val >>> i) & 1);
			}
		}

		// Byte modu göstergesi (0100) + uzunluk
		pushBits(0x4, 4);
		pushBits(bytes.length, version < 10 ? 8 : 16);
		for (let i = 0; i < bytes.length; i++) {
			pushBits(bytes[i], 8);
		}

		const capBits = totalData * 8;
		const term = Math.min(4, capBits - bits.length);
		pushBits(0, term);
		while (bits.length % 8 !== 0) {
			bits.push(0);
		}

		const data = [];
		for (let i = 0; i < bits.length; i += 8) {
			let b = 0;
			for (let j = 0; j < 8; j++) {
				b = (b << 1) | bits[i + j];
			}
			data.push(b);
		}
		const pads = [0xec, 0x11];
		let padIdx = 0;
		while (data.length < totalData) {
			data.push(pads[padIdx % 2]);
			padIdx++;
		}

		const dataBlocks = [];
		const ecBlocks = [];
		let offset = 0;
		for (let b = 0; b < spec[1]; b++) {
			const slice = data.slice(offset, offset + spec[2]);
			offset += spec[2];
			dataBlocks.push(slice);
			ecBlocks.push(Array.from(rsRemainder(slice, ecPerBlock)));
		}
		for (let b = 0; b < spec[3]; b++) {
			const slice = data.slice(offset, offset + spec[4]);
			offset += spec[4];
			dataBlocks.push(slice);
			ecBlocks.push(Array.from(rsRemainder(slice, ecPerBlock)));
		}

		const result = [];
		const maxDataLen = Math.max(spec[2], spec[4]);
		for (let i = 0; i < maxDataLen; i++) {
			for (let b = 0; b < dataBlocks.length; b++) {
				if (i < dataBlocks[b].length) {
					result.push(dataBlocks[b][i]);
				}
			}
		}
		for (let i = 0; i < ecPerBlock; i++) {
			for (let b = 0; b < ecBlocks.length; b++) {
				result.push(ecBlocks[b][i]);
			}
		}
		return result;
	}

	function bchFormat(ecBits, mask) {
		const data = (ecBits << 3) | mask;
		let rem = data << 10;
		for (let i = 14; i >= 10; i--) {
			if ((rem >>> i) & 1) {
				rem ^= 0x537 << (i - 10);
			}
		}
		return ((data << 10) | rem) ^ 0x5412;
	}

	function bchVersion(version) {
		let rem = version << 12;
		for (let i = 17; i >= 12; i--) {
			if ((rem >>> i) & 1) {
				rem ^= 0x1f25 << (i - 12);
			}
		}
		return (version << 12) | rem;
	}

	function generateMatrix(text) {
		const bytes = utf8Bytes(text);
		const version = pickVersion(bytes.length);
		const size = version * 4 + 17;
		const modules = Array.from({ length: size }, function () {
			return new Uint8Array(size);
		});
		const isFunc = Array.from({ length: size }, function () {
			return new Uint8Array(size);
		});

		function setFn(r, c, dark) {
			if (r >= 0 && r < size && c >= 0 && c < size) {
				modules[r][c] = dark ? 1 : 0;
				isFunc[r][c] = 1;
			}
		}

		function drawFinder(top, left) {
			for (let r = -1; r <= 7; r++) {
				for (let c = -1; c <= 7; c++) {
					const nr = top + r;
					const nc = left + c;
					if (nr < 0 || nr >= size || nc < 0 || nc >= size) {
						continue;
					}
					const inOuter = r >= 0 && r <= 6 && c >= 0 && c <= 6;
					const dark =
						inOuter &&
						(r === 0 || r === 6 || c === 0 || c === 6 || (r >= 2 && r <= 4 && c >= 2 && c <= 4));
					setFn(nr, nc, dark);
				}
			}
		}

		drawFinder(0, 0);
		drawFinder(0, size - 7);
		drawFinder(size - 7, 0);

		// Zamanlama desenleri
		for (let i = 8; i < size - 8; i++) {
			setFn(6, i, i % 2 === 0);
			setFn(i, 6, i % 2 === 0);
		}

		// Hizalama desenleri
		const aligns = VERSIONS[version][5];
		for (let i = 0; i < aligns.length; i++) {
			for (let j = 0; j < aligns.length; j++) {
				const r = aligns[i];
				const c = aligns[j];
				if (isFunc[r][c]) {
					continue;
				}
				for (let dr = -2; dr <= 2; dr++) {
					for (let dc = -2; dc <= 2; dc++) {
						const dist = Math.max(Math.abs(dr), Math.abs(dc));
						setFn(r + dr, c + dc, dist !== 1);
					}
				}
			}
		}

		// Koyu modül & format alanı ayır
		setFn(size - 8, 8, true);
		for (let i = 0; i < 9; i++) {
			if (i !== 6) {
				setFn(8, i, false);
				setFn(i, 8, false);
			}
		}
		for (let i = 0; i < 8; i++) {
			setFn(8, size - 1 - i, false);
			setFn(size - 1 - i, 8, false);
		}

		// Versiyon 7+ bilgisi
		if (version >= 7) {
			const vBits = bchVersion(version);
			for (let i = 0; i < 18; i++) {
				const bit = Boolean((vBits >>> i) & 1);
				const r = Math.floor(i / 3);
				const c = size - 11 + (i % 3);
				setFn(r, c, bit);
				setFn(c, r, bit);
			}
		}

		// Veri bitlerini zikzak yerleştir
		const codewords = buildCodewords(bytes, version);
		const bitStream = [];
		for (let i = 0; i < codewords.length; i++) {
			for (let b = 7; b >= 0; b--) {
				bitStream.push((codewords[i] >>> b) & 1);
			}
		}

		let bitIdx = 0;
		let upward = true;
		for (let right = size - 1; right >= 1; right -= 2) {
			if (right === 6) {
				right = 5;
			}
			for (let step = 0; step < size; step++) {
				const r = upward ? size - 1 - step : step;
				for (let dx = 0; dx < 2; dx++) {
					const c = right - dx;
					if (!isFunc[r][c]) {
						modules[r][c] = bitIdx < bitStream.length ? bitStream[bitIdx++] : 0;
					}
				}
			}
			upward = !upward;
		}

		// Maske 0 ((r + c) % 2 === 0) uygula (dengeli ve yüksek okunabilirlik)
		const maskId = 0;
		for (let r = 0; r < size; r++) {
			for (let c = 0; c < size; c++) {
				if (!isFunc[r][c] && (r + c) % 2 === 0) {
					modules[r][c] ^= 1;
				}
			}
		}

		// ECL-M format göstergesi (00) + maskId — ISO/IEC 18004 MSB(14) -> LSB(0)
		const fmt = bchFormat(0x0, maskId);
		const bit = function (pos) {
			return Boolean((fmt >>> pos) & 1);
		};
		// Sol üst yatay: (8,0..5) = bit 14..9, (8,7) = bit 8, (8,8) = bit 7
		for (let i = 0; i <= 5; i++) {
			setFn(8, i, bit(14 - i));
		}
		setFn(8, 7, bit(8));
		setFn(8, 8, bit(7));
		// Sol üst dikey: (7,8) = bit 6, (5..0,8) = bit 5..0
		setFn(7, 8, bit(6));
		for (let i = 0; i <= 5; i++) {
			setFn(5 - i, 8, bit(5 - i));
		}
		// Sol alt dikey: (size-1..size-7, 8) = bit 14..8
		for (let i = 0; i < 7; i++) {
			setFn(size - 1 - i, 8, bit(14 - i));
		}
		// Sağ üst yatay: (8, size-8..size-1) = bit 7..0
		for (let i = 0; i < 8; i++) {
			setFn(8, size - 8 + i, bit(7 - i));
		}

		return modules;
	}

	function renderSvg(text, opts) {
		const options = Object.assign({ dark: '#2B0A10', light: '#FFFFFF', quiet: 2 }, opts || {});
		const matrix = generateMatrix(String(text || 'CHERRY-SPORTS'));
		const size = matrix.length;
		const total = size + options.quiet * 2;
		const paths = [];

		for (let r = 0; r < size; r++) {
			for (let c = 0; c < size; c++) {
				if (matrix[r][c]) {
					paths.push('M' + (c + options.quiet) + ',' + (r + options.quiet) + 'h1v1h-1z');
				}
			}
		}

		return (
			'<svg class="cherry-qr-svg" viewBox="0 0 ' +
			total +
			' ' +
			total +
			'" shape-rendering="crispEdges" role="img" aria-label="Dijital üyelik QR kodu" xmlns="http://www.w3.org/2000/svg">' +
			'<rect width="' +
			total +
			'" height="' +
			total +
			'" fill="' +
			options.light +
			'" rx="1"/>' +
			'<path d="' +
			paths.join('') +
			'" fill="' +
			options.dark +
			'"/>' +
			'</svg>'
		);
	}

	window.CherryQR = {
		renderSvg: renderSvg,
		generateMatrix: generateMatrix,
	};

	function mountQrCodes() {
		document.querySelectorAll('[data-qr-value]').forEach(function (el) {
			const val = el.getAttribute('data-qr-value');
			if (val) {
				el.innerHTML = renderSvg(val);
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mountQrCodes);
	} else {
		mountQrCodes();
	}
})();
