/**
 * Cherry Sports — Çevrimdışı Three.js r128 3D Sahneleri
 *
 * A. Hero 3D Parlak Kiraz Amblemi (#cherry-hero-3d-canvas)
 * B. İnteraktif 2D -> 3D Cherry Sports 3 Katlı Kampüs Haritası (#cherry-map-3d-canvas)
 *    - Sol: Açık Alan (Futbol, Tenis, Voleybol, Açık Yüzme Havuzu, 250 Araç & EV Otopark)
 *    - Sağ: Genişletilmiş 3 Katlı Cam & Kiraz Ana Bina (Üstü açık, çatı engeli yok)
 *      * 1. Kat: Kapalı Spor Arenası (2× Basketbol, Kapalı Futbol, Voleybol, Tenis, Kapalı Yüzme Havuzu)
 *      * 2. Kat: Stüdyolar & Tesis (Kiraz Reformer, Zen Yoga & HIIT, Soyunma Odası & Duş)
 *      * 3. Kat: Fitness & Sosyal Kulüp (Fitness & Gym, Masa Tenisi, Cherry Kafe, Yönetim / İdari)
 *    - Gündüz / Gece Modu + Canlı Rezervasyon Yan Çekmecesi + 3D -> 2D Etiketler
 *
 * @package CherrySports
 */
(function () {
	'use strict';

	let THREE = window.THREE;
	const reducedMq = window.matchMedia('(prefers-reduced-motion: reduce)');

	function isMotionDisabled() {
		return (
			reducedMq.matches ||
			document.documentElement.classList.contains('a11y-no-motion') ||
			document.body.classList.contains('cherry-no-anim')
		);
	}

	function createRenderer(width, height) {
		const renderer = new THREE.WebGLRenderer({
			antialias: true,
			alpha: true,
			powerPreference: 'high-performance',
		});
		renderer.setClearColor(0x000000, 0);
		renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
		renderer.setSize(width, height, false);
		renderer.outputEncoding = THREE.sRGBEncoding;
		return renderer;
	}

	function observeMotionChange(callback) {
		const observer = new MutationObserver(callback);
		observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
		observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });
		if (reducedMq.addEventListener) {
			reducedMq.addEventListener('change', callback);
		}
	}

	/* ========================================================================
	   A. HERO 3D PARLAK KİRAZ AMBLEMİ
	   ======================================================================== */
	function initHeroCherry() {
		const container = document.getElementById('cherry-hero-3d-canvas');
		if (!container) {
			return;
		}

		let renderer;
		try {
			renderer = createRenderer(container.clientWidth || 480, container.clientHeight || 400);
		} catch (e) {
			return;
		}

		const fallback = container.querySelector('.hero-3d-fallback');
		if (fallback) {
			fallback.classList.add('is-webgl-hidden');
		}

		const canvas = renderer.domElement;
		canvas.className = 'three-canvas';
		canvas.setAttribute('role', 'img');
		canvas.setAttribute('aria-label', 'Etkileşimli 3D Cherry Sports kiraz amblemi');
		container.prepend(canvas);

		const scene = new THREE.Scene();
		const camera = new THREE.PerspectiveCamera(
			38,
			(container.clientWidth || 480) / (container.clientHeight || 400),
			0.1,
			100
		);
		camera.position.set(0, 0.2, 6.2);

		scene.add(new THREE.AmbientLight(0xfff5f7, 0.75));
		scene.add(new THREE.HemisphereLight(0xfff5f7, 0xffb7c5, 0.55));

		const keyLight = new THREE.DirectionalLight(0xffffff, 1.2);
		keyLight.position.set(-3.2, 4.8, 5.2);
		scene.add(keyLight);

		const rimLight = new THREE.PointLight(0xe8dcc4, 1.5, 18);
		rimLight.position.set(4.2, 2.4, -2.5);
		scene.add(rimLight);

		const blushLight = new THREE.PointLight(0xffb7c5, 0.9, 14);
		blushLight.position.set(0, -3.5, 3.2);
		scene.add(blushLight);

		const cherryGroup = new THREE.Group();
		scene.add(cherryGroup);

		const cherryMat = new THREE.MeshPhysicalMaterial({
			color: 0xea3323,
			emissive: 0x420505,
			emissiveIntensity: 0.24,
			roughness: 0.12,
			metalness: 0.06,
			clearcoat: 1.0,
			clearcoatRoughness: 0.07,
			reflectivity: 1.0,
		});

		const sphereGeo = new THREE.SphereGeometry(0.92, 48, 48);

		const cherryLeft = new THREE.Mesh(sphereGeo, cherryMat);
		cherryLeft.position.set(-0.84, -0.58, 0.16);
		cherryLeft.scale.set(1.02, 0.95, 0.98);
		cherryGroup.add(cherryLeft);

		const cherryRight = new THREE.Mesh(sphereGeo, cherryMat);
		cherryRight.position.set(0.76, -0.82, -0.18);
		cherryRight.scale.set(0.96, 0.91, 0.94);
		cherryGroup.add(cherryRight);

		const glossMat = new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.52 });
		const glossGeo = new THREE.SphereGeometry(0.16, 18, 18);
		const glossLeft = new THREE.Mesh(glossGeo, glossMat);
		glossLeft.position.set(-1.26, -0.18, 0.86);
		glossLeft.scale.set(1.4, 0.72, 0.45);
		glossLeft.rotation.z = 0.58;
		cherryGroup.add(glossLeft);

		const glossRight = new THREE.Mesh(glossGeo, glossMat);
		glossRight.position.set(0.42, -0.45, 0.54);
		glossRight.scale.set(1.2, 0.65, 0.4);
		glossRight.rotation.z = 0.55;
		cherryGroup.add(glossRight);

		const stemMat = new THREE.MeshStandardMaterial({ color: 0x5c242e, roughness: 0.42, metalness: 0.08 });
		const curveLeft = new THREE.CatmullRomCurve3([
			new THREE.Vector3(-0.82, 0.25, 0.14),
			new THREE.Vector3(-0.68, 0.92, 0.1),
			new THREE.Vector3(-0.28, 1.38, 0.04),
			new THREE.Vector3(0.08, 1.62, 0.0),
		]);
		const curveRight = new THREE.CatmullRomCurve3([
			new THREE.Vector3(0.74, -0.02, -0.16),
			new THREE.Vector3(0.72, 0.68, -0.12),
			new THREE.Vector3(0.46, 1.24, -0.05),
			new THREE.Vector3(0.08, 1.62, 0.0),
		]);

		cherryGroup.add(new THREE.Mesh(new THREE.TubeGeometry(curveLeft, 28, 0.052, 12, false), stemMat));
		cherryGroup.add(new THREE.Mesh(new THREE.TubeGeometry(curveRight, 28, 0.05, 12, false), stemMat));

		const knot = new THREE.Mesh(new THREE.SphereGeometry(0.085, 16, 16), stemMat);
		knot.position.set(0.08, 1.62, 0);
		cherryGroup.add(knot);

		const leafShape = new THREE.Shape();
		leafShape.moveTo(0, 0);
		leafShape.bezierCurveTo(0.28, 0.48, 0.92, 0.56, 1.32, 0.18);
		leafShape.bezierCurveTo(0.95, -0.22, 0.34, -0.24, 0, 0);

		const leafGeo = new THREE.ExtrudeGeometry(leafShape, {
			depth: 0.04,
			bevelEnabled: true,
			bevelSegments: 4,
			steps: 1,
			bevelSize: 0.025,
			bevelThickness: 0.025,
		});
		const leafMat = new THREE.MeshPhysicalMaterial({
			color: 0x74c69d,
			emissive: 0xe8dcc4,
			emissiveIntensity: 0.16,
			roughness: 0.32,
			metalness: 0.05,
			clearcoat: 0.45,
		});
		const leaf = new THREE.Mesh(leafGeo, leafMat);
		leaf.position.set(0.06, 1.56, -0.02);
		leaf.rotation.set(0.22, -0.18, 0.16);
		cherryGroup.add(leaf);

		const orbitGroup = new THREE.Group();
		scene.add(orbitGroup);

		const particleGeos = [new THREE.OctahedronGeometry(0.075, 0), new THREE.SphereGeometry(0.055, 12, 12)];
		const particleMats = [
			new THREE.MeshStandardMaterial({ color: 0xffb7c5, roughness: 0.25, transparent: true, opacity: 0.78 }),
			new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.3, transparent: true, opacity: 0.82 }),
			new THREE.MeshStandardMaterial({ color: 0xea3323, roughness: 0.2, transparent: true, opacity: 0.52 }),
		];

		const particles = [];
		for (let i = 0; i < 22; i++) {
			const mesh = new THREE.Mesh(particleGeos[i % particleGeos.length], particleMats[i % particleMats.length]);
			const angle = (i / 22) * Math.PI * 2;
			const radius = 1.9 + (i % 4) * 0.28;
			const yOff = ((i % 5) - 2) * 0.42;
			mesh.position.set(Math.cos(angle) * radius, yOff, Math.sin(angle) * radius * 0.7);
			orbitGroup.add(mesh);
			particles.push({ mesh: mesh, angle: angle, radius: radius, yBase: yOff, speed: 0.35 + (i % 3) * 0.12 });
		}

		let targetRotX = 0;
		let targetRotY = 0;
		let spinExtra = 0;
		let spinVel = 0;
		let bounceScale = 1;
		let bounceVel = 0;
		let rafId = null;

		container.addEventListener('pointermove', function (e) {
			if (isMotionDisabled()) {
				return;
			}
			const rect = container.getBoundingClientRect();
			const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
			const ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
			targetRotY = nx * 0.55;
			targetRotX = ny * 0.32;
		});

		container.addEventListener('pointerleave', function () {
			targetRotX = 0;
			targetRotY = 0;
		});

		container.addEventListener('click', function () {
			if (isMotionDisabled()) {
				return;
			}
			spinVel = 0.28;
			bounceVel = 0.055;
		});

		function resize() {
			const w = container.clientWidth;
			const h = container.clientHeight;
			if (w < 10 || h < 10) {
				return;
			}
			camera.aspect = w / h;
			camera.updateProjectionMatrix();
			renderer.setSize(w, h, false);
			renderer.render(scene, camera);
		}

		if (window.ResizeObserver) {
			new ResizeObserver(resize).observe(container);
		} else {
			window.addEventListener('resize', resize);
		}
		window.addEventListener('load', resize);
		window.requestAnimationFrame(resize);

		const clock = new THREE.Clock();

		function renderFrame() {
			const elapsed = clock.getElapsedTime();
			const springForce = (1 - bounceScale) * 0.16;
			bounceVel = (bounceVel + springForce) * 0.8;
			bounceScale += bounceVel;

			spinExtra += spinVel;
			spinVel *= 0.93;
			if (Math.abs(spinVel) < 0.0005) {
				spinVel = 0;
			}

			cherryGroup.position.y = Math.sin(elapsed * 1.65) * 0.11;
			cherryGroup.rotation.y += (targetRotY + Math.sin(elapsed * 0.7) * 0.24 + spinExtra - cherryGroup.rotation.y) * 0.09;
			cherryGroup.rotation.x += (targetRotX + Math.cos(elapsed * 0.9) * 0.06 - cherryGroup.rotation.x) * 0.09;
			cherryGroup.scale.setScalar(bounceScale);

			for (let i = 0; i < particles.length; i++) {
				const p = particles[i];
				const a = p.angle + elapsed * p.speed;
				p.mesh.position.x = Math.cos(a) * p.radius;
				p.mesh.position.z = Math.sin(a) * p.radius * 0.72;
				p.mesh.position.y = p.yBase + Math.sin(elapsed * 1.4 + i) * 0.14;
				p.mesh.rotation.y += 0.015;
				p.mesh.rotation.x += 0.01;
			}

			renderer.render(scene, camera);
			rafId = window.requestAnimationFrame(renderFrame);
		}

		function syncLoop() {
			if (isMotionDisabled()) {
				if (rafId) {
					window.cancelAnimationFrame(rafId);
					rafId = null;
				}
				cherryGroup.position.y = 0;
				cherryGroup.rotation.set(0.06, -0.22, 0);
				cherryGroup.scale.setScalar(1);
				renderer.render(scene, camera);
			} else if (!rafId) {
				clock.start();
				rafId = window.requestAnimationFrame(renderFrame);
			}
		}

		observeMotionChange(syncLoop);
		syncLoop();
	}

	/* ========================================================================
	   B. PROSEDÜREL SAHA VE ZEMİN DOKULARI (CanvasTexture)
	   ======================================================================== */
	function makeCanvasTexture(w, h, drawFn) {
		const c = document.createElement('canvas');
		c.width = w;
		c.height = h;
		const ctx = c.getContext('2d');
		drawFn(ctx, w, h);
		const tex = new THREE.CanvasTexture(c);
		tex.anisotropy = 4;
		tex.encoding = THREE.sRGBEncoding;
		return tex;
	}

	function createFootballTexture() {
		return makeCanvasTexture(512, 340, function (ctx, w, h) {
			const stripes = 10;
			const sw = w / stripes;
			for (let i = 0; i < stripes; i++) {
				ctx.fillStyle = i % 2 === 0 ? '#2E9E68' : '#35AE74';
				ctx.fillRect(i * sw, 0, sw + 1, h);
			}
			ctx.strokeStyle = 'rgba(255,255,255,0.95)';
			ctx.lineWidth = 5;
			const pad = 18;
			ctx.strokeRect(pad, pad, w - pad * 2, h - pad * 2);
			ctx.beginPath();
			ctx.moveTo(w / 2, pad);
			ctx.lineTo(w / 2, h - pad);
			ctx.stroke();
			ctx.beginPath();
			ctx.arc(w / 2, h / 2, 46, 0, Math.PI * 2);
			ctx.stroke();
			ctx.fillStyle = '#FFFFFF';
			ctx.beginPath();
			ctx.arc(w / 2, h / 2, 5, 0, Math.PI * 2);
			ctx.fill();
			ctx.strokeRect(pad, h * 0.22, 74, h * 0.56);
			ctx.strokeRect(w - pad - 74, h * 0.22, 74, h * 0.56);
			ctx.strokeRect(pad, h * 0.36, 28, h * 0.28);
			ctx.strokeRect(w - pad - 28, h * 0.36, 28, h * 0.28);
		});
	}

	function createBasketballTexture() {
		return makeCanvasTexture(512, 360, function (ctx, w, h) {
			// Sıcak ahşap parke şeritleri
			const rows = 14;
			const rh = h / rows;
			for (let i = 0; i < rows; i++) {
				ctx.fillStyle = i % 2 === 0 ? '#D8A46F' : '#CFA068';
				ctx.fillRect(0, i * rh, w, rh + 1);
			}
			const pad = 20;
			// Boyalı alanlar (Kiraz kırmızısı vurgu)
			ctx.fillStyle = 'rgba(234, 51, 35, 0.78)';
			ctx.fillRect(pad, h * 0.34, 92, h * 0.32);
			ctx.fillRect(w - pad - 92, h * 0.34, 92, h * 0.32);

			// Orta daire dolgu
			ctx.fillStyle = 'rgba(234, 51, 35, 0.28)';
			ctx.beginPath();
			ctx.arc(w / 2, h / 2, 42, 0, Math.PI * 2);
			ctx.fill();

			ctx.strokeStyle = '#FFFFFF';
			ctx.lineWidth = 4.5;
			ctx.strokeRect(pad, pad, w - pad * 2, h - pad * 2);
			ctx.beginPath();
			ctx.moveTo(w / 2, pad);
			ctx.lineTo(w / 2, h - pad);
			ctx.stroke();
			ctx.beginPath();
			ctx.arc(w / 2, h / 2, 42, 0, Math.PI * 2);
			ctx.stroke();

			// Boyalı alan çizgileri + serbest atış daireleri
			ctx.strokeRect(pad, h * 0.34, 92, h * 0.32);
			ctx.strokeRect(w - pad - 92, h * 0.34, 92, h * 0.32);
			ctx.beginPath();
			ctx.arc(pad + 92, h / 2, h * 0.16, -Math.PI / 2, Math.PI / 2);
			ctx.stroke();
			ctx.beginPath();
			ctx.arc(w - pad - 92, h / 2, h * 0.16, Math.PI / 2, (Math.PI * 3) / 2);
			ctx.stroke();

			// 3 sayı yayları
			ctx.beginPath();
			ctx.arc(pad + 26, h / 2, h * 0.38, -1.22, 1.22);
			ctx.stroke();
			ctx.beginPath();
			ctx.arc(w - pad - 26, h / 2, h * 0.38, Math.PI - 1.22, Math.PI + 1.22);
			ctx.stroke();
		});
	}

	function createTennisTexture(landscape) {
		return makeCanvasTexture(landscape ? 512 : 256, landscape ? 360 : 360, function (ctx, w, h) {
			ctx.fillStyle = '#D96B78';
			ctx.fillRect(0, 0, w, h);
			const mx = landscape ? 34 : 18;
			const my = landscape ? 28 : 22;
			ctx.fillStyle = '#3388A8';
			ctx.fillRect(mx, my, w - mx * 2, h - my * 2);
			ctx.strokeStyle = '#FFFFFF';
			ctx.lineWidth = 4;
			ctx.strokeRect(mx, my, w - mx * 2, h - my * 2);

			if (landscape) {
				ctx.strokeRect(mx, my + 28, w - mx * 2, h - (my + 28) * 2);
				ctx.beginPath();
				ctx.moveTo(w / 2, my);
				ctx.lineTo(w / 2, h - my);
				ctx.moveTo(w * 0.28, my + 28);
				ctx.lineTo(w * 0.28, h - my - 28);
				ctx.moveTo(w * 0.72, my + 28);
				ctx.lineTo(w * 0.72, h - my - 28);
				ctx.moveTo(w * 0.28, h / 2);
				ctx.lineTo(w * 0.72, h / 2);
				ctx.stroke();
			} else {
				ctx.strokeRect(mx + 20, my, w - (mx + 20) * 2, h - my * 2);
				ctx.beginPath();
				ctx.moveTo(mx, h / 2);
				ctx.lineTo(w - mx, h / 2);
				ctx.moveTo(mx + 20, h * 0.28);
				ctx.lineTo(w - mx - 20, h * 0.28);
				ctx.moveTo(mx + 20, h * 0.72);
				ctx.lineTo(w - mx - 20, h * 0.72);
				ctx.moveTo(w / 2, h * 0.28);
				ctx.lineTo(w / 2, h * 0.72);
				ctx.stroke();
			}
		});
	}

	function createVolleyballTexture(indoor) {
		return makeCanvasTexture(indoor ? 512 : 256, 340, function (ctx, w, h) {
			ctx.fillStyle = indoor ? '#E8DCC4' : '#E8DCC4';
			ctx.fillRect(0, 0, w, h);
			const pad = indoor ? 36 : 24;
			ctx.fillStyle = indoor ? '#F29F67' : '#F2E7D3';
			ctx.fillRect(pad, pad, w - pad * 2, h - pad * 2);
			ctx.strokeStyle = indoor ? '#FFFFFF' : '#EA3323';
			ctx.lineWidth = 5;
			ctx.strokeRect(pad, pad, w - pad * 2, h - pad * 2);
			ctx.strokeStyle = '#FFFFFF';
			ctx.lineWidth = 4;
			ctx.beginPath();
			if (indoor) {
				ctx.moveTo(w / 2, pad);
				ctx.lineTo(w / 2, h - pad);
				ctx.moveTo(w * 0.34, pad);
				ctx.lineTo(w * 0.34, h - pad);
				ctx.moveTo(w * 0.66, pad);
				ctx.lineTo(w * 0.66, h - pad);
			} else {
				ctx.moveTo(pad, h / 2);
				ctx.lineTo(w - pad, h / 2);
				ctx.moveTo(pad, h * 0.34);
				ctx.lineTo(w - pad, h * 0.34);
				ctx.moveTo(pad, h * 0.66);
				ctx.lineTo(w - pad, h * 0.66);
			}
			ctx.stroke();
		});
	}

	function createParkingTexture() {
		return makeCanvasTexture(640, 260, function (ctx, w, h) {
			ctx.fillStyle = '#3B2830';
			ctx.fillRect(0, 0, w, h);
			ctx.strokeStyle = 'rgba(232, 220, 196, 0.88)';
			ctx.lineWidth = 4;
			ctx.strokeRect(10, 10, w - 20, h - 20);
			const slots = 12;
			const sw = (w - 40) / slots;
			for (let i = 0; i <= slots; i++) {
				const x = 20 + i * sw;
				ctx.beginPath();
				ctx.moveTo(x, 12);
				ctx.lineTo(x, 86);
				ctx.moveTo(x, h - 12);
				ctx.lineTo(x, h - 86);
				ctx.stroke();
			}
			ctx.fillStyle = 'rgba(56, 209, 134, 0.28)';
			ctx.fillRect(22, 14, sw * 3 - 4, 70);
			ctx.setLineDash([18, 14]);
			ctx.strokeStyle = 'rgba(255, 183, 197, 0.8)';
			ctx.beginPath();
			ctx.moveTo(24, h / 2);
			ctx.lineTo(w - 24, h / 2);
			ctx.stroke();
		});
	}

	/* ========================================================================
	   C. İNTERAKTİF 2D -> 3D 3 KATLI KAMPÜS HARİTASI
	   ======================================================================== */
	function initFacilityMap() {
		const container = document.getElementById('cherry-map-3d-canvas');
		const section = document.getElementById('cherry-map-3d-section');
		if (!container || !section) {
			return;
		}

		let renderer;
		try {
			renderer = createRenderer(container.clientWidth || 1080, container.clientHeight || 620);
		} catch (e) {
			return;
		}

		const fallback = container.querySelector('.map-3d-fallback');
		if (fallback) {
			fallback.classList.add('is-webgl-hidden');
		}

		const canvas = renderer.domElement;
		canvas.className = 'three-canvas three-canvas--map';
		canvas.setAttribute('role', 'img');
		canvas.setAttribute('aria-label', 'İnteraktif 2D-3D Cherry Sports 3 katlı kampüs haritası');
		container.prepend(canvas);

		let config = { defaultHallId: 0, urls: {}, halls: {}, trainers: {} };
		try {
			config = Object.assign(config, JSON.parse(container.getAttribute('data-map-config') || '{}'));
		} catch (e) {
			// Yedek yapılandırma.
		}

		const halls = config.halls || {};
		const trainers = config.trainers || {};
		const urls = config.urls || {};
		const defaultHallId = Number(config.defaultHallId) || 0;
		const fallbackTrainer = Object.values(trainers)[0] || {
			id: 0,
			name: 'Selin Kaya',
			spec: 'Pilates & Reformer',
			exp: 9,
			url: urls.antrenorler || '/antrenorler/',
		};

		function getTrainer(slug) {
			return trainers[slug] || fallbackTrainer;
		}

		function getHallId(key) {
			return (halls[key] && halls[key].id) || defaultHallId;
		}

		const viewsMeta = {
			overview: { theta: 0, phi: 0.1, radius: 56, target: [0, 0, 0] },
			outdoor: { theta: -0.56, phi: 0.88, radius: 31, target: [-11.5, 0.6, 0.2] },
			floor1: { theta: 0.52, phi: 0.82, radius: 33, target: [9.0, 0.8, 0] },
			floor2: { theta: 0.56, phi: 0.86, radius: 33, target: [9.0, 4.0, 0] },
			floor3: { theta: 0.52, phi: 0.88, radius: 34, target: [9.0, 7.2, 0] },
		};

		const zonesData = {
			/* --- AÇIK ALAN --- */
			futbol: {
				label: 'Açık Futbol Sahası',
				group: 'outdoor',
				category: 'Açık Alan Kampüsü',
				title: 'Açık Futbol Sahası (FIFA Hibrit Çim)',
				price: '2.400 ₺ / Saat',
				capacity: '10 - 14 Oyuncu (Halı Saha)',
				trainer: getTrainer('mert-yilmaz'),
				targetId: getHallId('hiit'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(-14.2, 1.0, -7.2),
				cam: { theta: -0.45, phi: 0.88, radius: 18, target: [-13.0, 0.4, -7.2] },
				inspectCam: { theta: -0.68, phi: 1.04, radius: 12.2, target: [-14.2, 0.5, -7.2] },
			},
			tenis: {
				label: 'Açık Tenis Kortu',
				group: 'outdoor',
				category: 'Açık Alan Kampüsü',
				title: 'Açık Tenis Kortu (Grand Slam Akrilik)',
				price: '1.150 ₺ / Saat',
				capacity: '2 - 4 Oyuncu (Tekler / Çiftler)',
				trainer: getTrainer('selin-kaya'),
				targetId: getHallId('reformer'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(-6.8, 1.0, -8.4),
				cam: { theta: -0.35, phi: 0.9, radius: 14.5, target: [-5.8, 0.4, -8.4] },
				inspectCam: { theta: -0.55, phi: 1.05, radius: 9.6, target: [-6.8, 0.4, -8.4] },
			},
			voleybol: {
				label: 'Açık Voleybol Sahası',
				group: 'outdoor',
				category: 'Açık Alan Kampüsü',
				title: 'Açık Voleybol Sahası (Profesyonel Zemin)',
				price: '1.050 ₺ / Saat',
				capacity: '4 - 12 Oyuncu',
				trainer: getTrainer('burak-demir'),
				targetId: getHallId('hiit'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(-6.8, 1.0, -3.6),
				cam: { theta: -0.38, phi: 0.9, radius: 14.5, target: [-5.8, 0.4, -3.6] },
				inspectCam: { theta: -0.6, phi: 1.05, radius: 9.6, target: [-6.8, 0.4, -3.6] },
			},
			havuz: {
				label: 'Açık Yüzme Havuzu',
				group: 'outdoor',
				category: 'Açık Alan Kampüsü',
				title: 'Açık Yüzme Havuzu (25m Yarı Olimpik)',
				price: 'Üyelere Ücretsiz',
				capacity: '24 Yüzücü (4 Kulvar)',
				trainer: getTrainer('zeynep-arslan'),
				targetId: getHallId('yoga'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(-13.8, 0.9, 1.4),
				cam: { theta: -0.52, phi: 0.86, radius: 17.5, target: [-12.6, 0.3, 1.4] },
				inspectCam: { theta: -0.7, phi: 1.02, radius: 12.2, target: [-13.8, 0.3, 1.4] },
			},
			otopark: {
				label: 'Otopark (250 Araç & EV)',
				group: 'outdoor',
				category: 'Açık Alan Kampüsü',
				title: 'Otopark (250 Araç & Hızlı EV Şarj)',
				price: 'Üyelere Ücretsiz',
				capacity: '250 Araç + 12 EV İstasyonu',
				trainer: getTrainer('burak-demir'),
				targetId: getHallId('fitness'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(-11.8, 0.9, 8.8),
				cam: { theta: -0.25, phi: 0.88, radius: 20, target: [-10.6, 0.3, 8.8] },
				inspectCam: { theta: -0.55, phi: 1.02, radius: 14.5, target: [-11.8, 0.3, 8.8] },
			},

			/* --- 1. KAT: KAPALI SPOR ARENASI (6 SALON & HAVUZ) --- */
			kapali_basket1: {
				label: 'Kapalı Basketbol Sahası 1',
				group: 'floor1',
				category: '1. Kat Kapalı Spor Arenası',
				title: 'Kapalı Basketbol Sahası 1 (A Sahası)',
				price: '1.850 ₺ / Saat',
				capacity: '10 - 12 Oyuncu (FIBA Parke)',
				trainer: getTrainer('mert-yilmaz'),
				targetId: getHallId('hiit'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(3.8, 1.35, -8.0),
				cam: { theta: 0.42, phi: 0.88, radius: 16.5, target: [4.8, 0.8, -8.0] },
				inspectCam: { theta: 0.65, phi: 1.04, radius: 11.2, target: [3.8, 0.8, -8.0] },
			},
			kapali_basket2: {
				label: 'Kapalı Basketbol Sahası 2',
				group: 'floor1',
				category: '1. Kat Kapalı Spor Arenası',
				title: 'Kapalı Basketbol Sahası 2 (B Sahası)',
				price: '1.850 ₺ / Saat',
				capacity: '10 - 12 Oyuncu (FIBA Parke)',
				trainer: getTrainer('burak-demir'),
				targetId: getHallId('hiit'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(14.2, 1.35, -8.0),
				cam: { theta: 0.68, phi: 0.88, radius: 16.5, target: [15.0, 0.8, -8.0] },
				inspectCam: { theta: 0.86, phi: 1.04, radius: 11.2, target: [14.2, 0.8, -8.0] },
			},
			kapali_futbol: {
				label: 'Kapalı Futbol Sahası',
				group: 'floor1',
				category: '1. Kat Kapalı Spor Arenası',
				title: 'Kapalı Futbol Sahası (İklimlendirmeli)',
				price: '2.650 ₺ / Saat',
				capacity: '10 - 14 Oyuncu (5v5 / 7v7)',
				trainer: getTrainer('mert-yilmaz'),
				targetId: getHallId('hiit'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(3.8, 1.35, 0.0),
				cam: { theta: 0.44, phi: 0.88, radius: 16.5, target: [4.8, 0.8, 0.0] },
				inspectCam: { theta: 0.68, phi: 1.04, radius: 11.2, target: [3.8, 0.8, 0.0] },
			},
			kapali_voleybol: {
				label: 'Kapalı Voleybol Sahası',
				group: 'floor1',
				category: '1. Kat Kapalı Spor Arenası',
				title: 'Kapalı Voleybol Sahası (Tartan Parke)',
				price: '1.450 ₺ / Saat',
				capacity: '12 Oyuncu (Turnuva Ölçüsü)',
				trainer: getTrainer('selin-kaya'),
				targetId: getHallId('reformer'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(14.2, 1.35, 0.0),
				cam: { theta: 0.68, phi: 0.88, radius: 16.5, target: [15.0, 0.8, 0.0] },
				inspectCam: { theta: 0.86, phi: 1.04, radius: 11.2, target: [14.2, 0.8, 0.0] },
			},
			kapali_tenis: {
				label: 'Kapalı Tenis Kortu',
				group: 'floor1',
				category: '1. Kat Kapalı Spor Arenası',
				title: 'Kapalı Tenis Kortu (4 Mevsim Akrilik)',
				price: '1.350 ₺ / Saat',
				capacity: '2 - 4 Oyuncu (Tekler / Çiftler)',
				trainer: getTrainer('selin-kaya'),
				targetId: getHallId('reformer'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(3.8, 1.35, 8.0),
				cam: { theta: 0.36, phi: 0.88, radius: 16.5, target: [4.8, 0.8, 8.0] },
				inspectCam: { theta: 0.58, phi: 1.04, radius: 11.2, target: [3.8, 0.8, 8.0] },
			},
			kapali_havuz: {
				label: 'Kapalı Yüzme Havuzu',
				group: 'floor1',
				category: '1. Kat Kapalı Spor Arenası',
				title: 'Kapalı Yüzme Havuzu (Isıtmalı Olimpik)',
				price: 'Üyelere Ücretsiz / 950 ₺ Kulvar',
				capacity: '20 Yüzücü (4 Kulvar · 28°C)',
				trainer: getTrainer('zeynep-arslan'),
				targetId: getHallId('yoga'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(14.2, 1.35, 8.0),
				cam: { theta: 0.62, phi: 0.88, radius: 16.5, target: [15.0, 0.8, 8.0] },
				inspectCam: { theta: 0.82, phi: 1.04, radius: 11.2, target: [14.2, 0.8, 8.0] },
			},

			/* --- 2. KAT: STÜDYOLAR & TESİS OLANAKLARI --- */
			reformer: {
				label: '2. Kat Kiraz Reformer',
				group: 'floor2',
				category: '2. Kat Stüdyolar & Tesis',
				title: '2. Kat Kiraz Reformer Stüdyosu',
				price: (halls.reformer && halls.reformer.rate) || '1.500 ₺ / Saat',
				capacity: (halls.reformer && halls.reformer.capacity) || '10 Kişi (Allegro 2)',
				trainer: getTrainer('selin-kaya'),
				targetId: getHallId('reformer'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(3.8, 4.7, -5.8),
				cam: { theta: 0.45, phi: 0.9, radius: 18, target: [4.8, 4.0, -5.8] },
				inspectCam: { theta: 0.65, phi: 1.04, radius: 12, target: [3.8, 4.0, -5.8] },
			},
			yoga_hiit: {
				label: '2. Kat Zen Yoga & HIIT',
				group: 'floor2',
				category: '2. Kat Stüdyolar & Tesis',
				title: '2. Kat Zen Yoga & HIIT Arenası',
				price: (halls.yoga && halls.yoga.rate) || '1.200 ₺ / Saat',
				capacity: '20 - 25 Kişi',
				trainer: getTrainer('zeynep-arslan'),
				targetId: getHallId('yoga'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(14.2, 4.7, -5.8),
				cam: { theta: 0.7, phi: 0.9, radius: 18, target: [15.0, 4.0, -5.8] },
				inspectCam: { theta: 0.86, phi: 1.04, radius: 12, target: [14.2, 4.0, -5.8] },
			},
			soyunma: {
				label: '2. Kat Soyunma & Duş',
				group: 'floor2',
				category: '2. Kat Stüdyolar & Tesis',
				title: '2. Kat Soyunma Odası & Spa Duş',
				price: 'Üyelere Ücretsiz',
				capacity: '220 Akıllı Şifreli Dolap',
				trainer: getTrainer('selin-kaya'),
				targetId: getHallId('reformer'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(9.0, 4.6, 6.0),
				cam: { theta: 0.35, phi: 0.88, radius: 20, target: [9.8, 4.0, 6.0] },
				inspectCam: { theta: 0.55, phi: 1.02, radius: 14, target: [9.0, 4.0, 6.0] },
			},

			/* --- 3. KAT: FİTNESS & SOSYAL KULÜP --- */
			fitness: {
				label: '3. Kat Fitness & Gym',
				group: 'floor3',
				category: '3. Kat Fitness & Kulüp',
				title: '3. Kat Ana Fitness & Ağırlık Salonu',
				price: (halls.fitness && halls.fitness.rate) || '3.500 ₺ / Saat',
				capacity: (halls.fitness && halls.fitness.capacity) || '60 Kişi (650 m²)',
				trainer: getTrainer('burak-demir'),
				targetId: getHallId('fitness'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(3.8, 8.0, -5.8),
				cam: { theta: 0.48, phi: 0.92, radius: 18.5, target: [4.8, 7.2, -5.8] },
				inspectCam: { theta: 0.7, phi: 1.04, radius: 12.2, target: [3.8, 7.2, -5.8] },
			},
			masa_tenisi: {
				label: '3. Kat Masa Tenisi',
				group: 'floor3',
				category: '3. Kat Fitness & Kulüp',
				title: '3. Kat Masa Tenisi & Sosyal Alan',
				price: '650 ₺ / Saat',
				capacity: '8 - 16 Oyuncu (4 Masa)',
				trainer: getTrainer('mert-yilmaz'),
				targetId: getHallId('hiit'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(14.2, 8.0, -5.8),
				cam: { theta: 0.72, phi: 0.92, radius: 18.5, target: [15.0, 7.2, -5.8] },
				inspectCam: { theta: 0.88, phi: 1.04, radius: 12.2, target: [14.2, 7.2, -5.8] },
			},
			yonetim: {
				label: '3. Kat Yönetim / İdari',
				group: 'floor3',
				category: '3. Kat Fitness & Kulüp',
				title: '3. Kat Yönetim & Vücut Analiz Ofisi',
				price: 'Üyelere Ücretsiz',
				capacity: 'Birebir Danışmanlık',
				trainer: getTrainer('burak-demir'),
				targetId: getHallId('fitness'),
				bookingType: 'pt_bireysel',
				anchor: new THREE.Vector3(3.8, 7.9, 6.0),
				cam: { theta: 0.38, phi: 0.92, radius: 18, target: [4.8, 7.2, 6.0] },
				inspectCam: { theta: 0.62, phi: 1.04, radius: 12.2, target: [3.8, 7.2, 6.0] },
			},
			kafe: {
				label: '3. Kat Cherry Kafe',
				group: 'floor3',
				category: '3. Kat Fitness & Kulüp',
				title: '3. Kat Cherry Kafe & Protein Bar',
				price: 'Üyelere %15 - %25 İndirim',
				capacity: '48 Oturma Kapasitesi',
				trainer: getTrainer('zeynep-arslan'),
				targetId: getHallId('yoga'),
				bookingType: 'salon_kiralama',
				anchor: new THREE.Vector3(14.2, 7.9, 6.0),
				cam: { theta: 0.65, phi: 0.92, radius: 18, target: [15.0, 7.2, 6.0] },
				inspectCam: { theta: 0.85, phi: 1.04, radius: 12.2, target: [14.2, 7.2, 6.0] },
			},
		};

		const scene = new THREE.Scene();
		const camera = new THREE.PerspectiveCamera(
			36,
			(container.clientWidth || 1080) / (container.clientHeight || 620),
			0.1,
			200
		);

		// Işıklandırma (Gündüz / Gece Modu)
		const ambientLight = new THREE.AmbientLight(0xfff5f7, 0.86);
		scene.add(ambientLight);

		const hemiLight = new THREE.HemisphereLight(0xffffff, 0xffb7c5, 0.52);
		scene.add(hemiLight);

		const sunLight = new THREE.DirectionalLight(0xfffaf6, 0.95);
		sunLight.position.set(20, 34, 22);
		scene.add(sunLight);

		const rimLight = new THREE.DirectionalLight(0xe8dcc4, 0.38);
		rimLight.position.set(-22, 14, -18);
		scene.add(rimLight);

		// Gece modu dinamik ışıkları (tüm 3 kat + açık & kapalı havuz + stadyum)
		const nightTargets = [];
		function addNightPoint(color, x, y, z, dist, intensity) {
			const pt = new THREE.PointLight(color, 0, dist);
			pt.position.set(x, y, z);
			scene.add(pt);
			nightTargets.push({ light: pt, intensity: intensity });
		}
		addNightPoint(0xfff6e0, -14.2, 6.8, -7.2, 26, 2.2); // Açık Futbol projektörleri
		addNightPoint(0x52e5ff, -13.8, 3.2, 1.4, 20, 1.8);  // Açık Havuz
		addNightPoint(0x52e5ff, 14.2, 2.6, 8.0, 18, 1.7);   // 1. Kat Kapalı Havuz
		addNightPoint(0xffe6cc, 8.5, 2.8, -4.0, 24, 1.5);   // 1. Kat Kapalı Sahalar
		addNightPoint(0xffb7c5, 9.0, 5.8, 0, 24, 1.5);      // 2. Kat Stüdyolar
		addNightPoint(0xffe4b8, 9.0, 9.2, 0, 26, 1.7);      // 3. Kat Fitness & Kafe

		const world = new THREE.Group();
		scene.add(world);

		// Geniş Mimari Blueprint Grid Zemini
		const gridHelper = new THREE.GridHelper(70, 70, 0xea3323, 0x5c242e);
		gridHelper.material.transparent = true;
		gridHelper.material.opacity = 0.16;
		gridHelper.position.y = -0.14;
		world.add(gridHelper);

		// Genişletilmiş Kampüs Ana Platformu (41 x 27.6)
		const groundBase = new THREE.Mesh(
			new THREE.BoxGeometry(41.2, 0.24, 27.8),
			new THREE.MeshStandardMaterial({ color: 0x3f8f69, roughness: 0.88 })
		);
		groundBase.position.y = -0.12;
		world.add(groundBase);

		const campusGrid = new THREE.GridHelper(41, 41, 0xffffff, 0x2b0a10);
		campusGrid.scale.set(1, 1, 27.4 / 41);
		campusGrid.material.transparent = true;
		campusGrid.material.opacity = 0.11;
		campusGrid.position.y = 0.015;
		world.add(campusGrid);

		// Merkezi Krem Yürüyüş Yolu (Sol Açık Alan | Sağ 3 Katlı Ana Bina)
		const promenade = new THREE.Mesh(
			new THREE.BoxGeometry(1.8, 0.08, 27.0),
			new THREE.MeshStandardMaterial({ color: 0xfff5f7, roughness: 0.65 })
		);
		promenade.position.set(-2.8, 0.04, 0);
		world.add(promenade);

		const promenadeBorderMat = new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.7 });
		[-3.74, -1.86].forEach(function (px) {
			const curb = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.1, 27.0), promenadeBorderMat);
			curb.position.set(px, 0.05, 0);
			world.add(curb);
		});

		const zoneGroups = {};
		const interactiveMeshes = [];
		const glowBulbs = [];
		const waterMats = [];

		function registerZoneGroup(key, group, parent) {
			const mats = [];
			group.userData = { zoneKey: key, group: zonesData[key].group, materials: mats };
			group.traverse(function (child) {
				if (child.isMesh) {
					child.userData.zoneKey = key;
					child.userData.zoneLayer = zonesData[key].group;
					interactiveMeshes.push(child);
					if (child.material && child.material.emissive && !child.userData.skipHighlight) {
						mats.push(child.material);
					}
				}
			});
			(parent || world).add(group);
			zoneGroups[key] = group;
		}

		// Ortak yardımcı malzemeler
		const goalMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.35 });
		const netMat = new THREE.MeshStandardMaterial({ color: 0xfff5f7, transparent: true, opacity: 0.42, roughness: 0.8 });
		const poleMat = new THREE.MeshStandardMaterial({ color: 0x2b0a10, roughness: 0.45 });
		const fenceMat = new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.5, transparent: true, opacity: 0.58 });
		const footballTex = createFootballTexture();
		const basketballTex = createBasketballTexture();

		/* ================================================================
		   SOL TARAF — AÇIK ALAN
		   ================================================================ */

		// 1. Açık Futbol Sahası
		const futbolGrp = new THREE.Group();
		futbolGrp.position.set(-14.2, 0.05, -7.2);
		const pitchMesh = new THREE.Mesh(
			new THREE.BoxGeometry(9.4, 0.12, 6.2),
			new THREE.MeshStandardMaterial({ map: footballTex, emissive: 0x164a30, emissiveIntensity: 0.08, roughness: 0.72 })
		);
		pitchMesh.position.y = 0.06;
		futbolGrp.add(pitchMesh);
		[
			[0, 0.42, -3.12, 9.5, 0.68, 0.06],
			[0, 0.42, 3.12, 9.5, 0.68, 0.06],
			[-4.72, 0.42, 0, 0.06, 0.68, 6.3],
			[4.72, 0.42, 0, 0.06, 0.68, 6.3],
		].forEach(function (f) {
			const w = new THREE.Mesh(new THREE.BoxGeometry(f[3], f[4], f[5]), fenceMat);
			w.position.set(f[0], f[1], f[2]);
			futbolGrp.add(w);
		});
		[-4.4, 4.4].forEach(function (gx) {
			const cb = new THREE.Mesh(new THREE.BoxGeometry(0.1, 0.08, 1.6), goalMat);
			cb.position.set(gx, 0.72, 0);
			futbolGrp.add(cb);
			[-0.8, 0.8].forEach(function (gz) {
				const p = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.72, 0.08), goalMat);
				p.position.set(gx, 0.36, gz);
				futbolGrp.add(p);
			});
			const net = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.68, 1.56), netMat);
			net.position.set(gx + (gx < 0 ? -0.22 : 0.22), 0.36, 0);
			futbolGrp.add(net);
		});
		[
			[-4.8, -3.2],
			[4.8, -3.2],
			[-4.8, 3.2],
			[4.8, 3.2],
		].forEach(function (p) {
			const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.09, 3.3, 8), poleMat);
			pole.position.set(p[0], 1.65, p[1]);
			futbolGrp.add(pole);
			const head = new THREE.Mesh(
				new THREE.BoxGeometry(0.44, 0.16, 0.26),
				new THREE.MeshStandardMaterial({ color: 0xfff5f7, emissive: 0xffe4b8, emissiveIntensity: 0.3 })
			);
			head.position.set(p[0], 3.32, p[1]);
			head.userData.skipHighlight = true;
			futbolGrp.add(head);
			glowBulbs.push(head.material);
		});
		registerZoneGroup('futbol', futbolGrp);

		// 2. Açık Tenis Kortu
		const tenisGrp = new THREE.Group();
		tenisGrp.position.set(-6.8, 0.05, -8.4);
		const tMesh = new THREE.Mesh(
			new THREE.BoxGeometry(4.4, 0.12, 4.6),
			new THREE.MeshStandardMaterial({ map: createTennisTexture(false), emissive: 0x1e4c5c, emissiveIntensity: 0.08, roughness: 0.65 })
		);
		tMesh.position.y = 0.06;
		tenisGrp.add(tMesh);
		const tNet = new THREE.Mesh(new THREE.BoxGeometry(3.8, 0.34, 0.05), netMat);
		tNet.position.y = 0.28;
		tenisGrp.add(tNet);
		[-1.95, 1.95].forEach(function (nx) {
			const np = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.45, 8), poleMat);
			np.position.set(nx, 0.24, 0);
			tenisGrp.add(np);
		});
		registerZoneGroup('tenis', tenisGrp);

		// 3. Açık Voleybol Sahası
		const voleyGrp = new THREE.Group();
		voleyGrp.position.set(-6.8, 0.05, -3.6);
		const vMesh = new THREE.Mesh(
			new THREE.BoxGeometry(4.4, 0.12, 3.8),
			new THREE.MeshStandardMaterial({ map: createVolleyballTexture(false), emissive: 0x5c3a20, emissiveIntensity: 0.08, roughness: 0.78 })
		);
		vMesh.position.y = 0.06;
		voleyGrp.add(vMesh);
		const vNet = new THREE.Mesh(new THREE.BoxGeometry(3.7, 0.45, 0.05), netMat);
		vNet.position.y = 0.72;
		voleyGrp.add(vNet);
		[-1.9, 1.9].forEach(function (vx) {
			const vp = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 1.0, 8), poleMat);
			vp.position.set(vx, 0.5, 0);
			voleyGrp.add(vp);
		});
		registerZoneGroup('voleybol', voleyGrp);

		// 4. Açık Yüzme Havuzu
		const havuzGrp = new THREE.Group();
		havuzGrp.position.set(-13.8, 0.05, 1.4);
		const deck = new THREE.Mesh(
			new THREE.BoxGeometry(10.2, 0.16, 5.4),
			new THREE.MeshStandardMaterial({ color: 0xe8dcc4, emissive: 0x3b2c1a, emissiveIntensity: 0.06, roughness: 0.72 })
		);
		deck.position.y = 0.08;
		havuzGrp.add(deck);

		const outWaterMat = new THREE.MeshPhysicalMaterial({
			color: 0x38d8f0,
			emissive: 0x1098b8,
			emissiveIntensity: 0.35,
			roughness: 0.14,
			metalness: 0.06,
			clearcoat: 0.9,
			transparent: true,
			opacity: 0.9,
		});
		waterMats.push(outWaterMat);
		const outWater = new THREE.Mesh(new THREE.BoxGeometry(8.6, 0.12, 3.8), outWaterMat);
		outWater.position.y = 0.14;
		havuzGrp.add(outWater);

		const laneRopeMat = new THREE.MeshStandardMaterial({ color: 0xea3323, roughness: 0.4 });
		[-0.95, 0, 0.95].forEach(function (lz) {
			const r = new THREE.Mesh(new THREE.BoxGeometry(8.4, 0.04, 0.05), laneRopeMat);
			r.position.set(0, 0.21, lz);
			havuzGrp.add(r);
		});

		const loungerMat = new THREE.MeshStandardMaterial({ color: 0xffb7c5, roughness: 0.5 });
		for (let i = 0; i < 6; i++) {
			const ch = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.12, 0.78), loungerMat);
			ch.position.set(-3.75 + i * 1.5, 0.22, -2.28);
			havuzGrp.add(ch);
		}
		registerZoneGroup('havuz', havuzGrp);

		// 5. Otopark (250 Araç & EV)
		const parkGrp = new THREE.Group();
		parkGrp.position.set(-11.8, 0.05, 8.8);
		const parkLot = new THREE.Mesh(
			new THREE.BoxGeometry(14.2, 0.12, 5.2),
			new THREE.MeshStandardMaterial({ map: createParkingTexture(), emissive: 0x1a080e, emissiveIntensity: 0.1, roughness: 0.84 })
		);
		parkLot.position.y = 0.06;
		parkGrp.add(parkLot);

		const evMat = new THREE.MeshStandardMaterial({ color: 0x38d186, emissive: 0x188a52, emissiveIntensity: 0.45, roughness: 0.3 });
		for (let i = 0; i < 3; i++) {
			const ev = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.72, 0.2), evMat);
			ev.position.set(-6.0 + i * 1.12, 0.44, -2.35);
			parkGrp.add(ev);
		}

		const carColors = [0xea3323, 0xfff5f7, 0xffb7c5, 0xe8dcc4, 0x2b0a10];
		[
			[-4.8, -1.65],
			[-1.4, -1.65],
			[2.8, -1.65],
			[5.4, -1.65],
			[-3.2, 1.65],
			[1.2, 1.65],
			[4.6, 1.65],
		].forEach(function (pos, idx) {
			const car = new THREE.Mesh(
				new THREE.BoxGeometry(0.75, 0.36, 1.25),
				new THREE.MeshStandardMaterial({ color: carColors[idx % carColors.length], roughness: 0.35 })
			);
			car.position.set(pos[0], 0.29, pos[1]);
			parkGrp.add(car);
		});
		registerZoneGroup('otopark', parkGrp);

		// Peyzaj ağaçları & yol lambaları
		const trunkMat = new THREE.MeshStandardMaterial({ color: 0x5c242e, roughness: 0.85 });
		const sakuraMat = new THREE.MeshStandardMaterial({ color: 0xffb7c5, roughness: 0.55 });
		const greenMat = new THREE.MeshStandardMaterial({ color: 0x52b788, roughness: 0.65 });
		[
			[-19.6, -11.8, true],
			[-19.6, -5.2, false],
			[-19.6, 1.6, true],
			[-19.6, 8.2, false],
			[-19.6, 12.6, true],
			[-14.5, 12.6, false],
			[-9.2, 12.6, true],
			[-4.6, 12.6, false],
			[-4.6, -12.0, true],
			[19.9, -13.0, true],
			[19.9, 13.0, true],
		].forEach(function (t) {
			const tree = new THREE.Group();
			const trk = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.14, 0.95, 8), trunkMat);
			trk.position.y = 0.48;
			const crn = new THREE.Mesh(new THREE.SphereGeometry(0.62, 12, 12), t[2] ? sakuraMat : greenMat);
			crn.position.y = 1.18;
			tree.add(trk, crn);
			tree.position.set(t[0], 0.05, t[1]);
			world.add(tree);
		});

		[-10.5, -3.5, 3.5, 10.5].forEach(function (lz) {
			const lp = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.05, 1.45, 8), poleMat);
			lp.position.set(-3.82, 0.72, lz);
			world.add(lp);
			const bulb = new THREE.Mesh(
				new THREE.SphereGeometry(0.12, 10, 10),
				new THREE.MeshStandardMaterial({ color: 0xfff5f7, emissive: 0xffe4b8, emissiveIntensity: 0.3 })
			);
			bulb.position.set(-3.82, 1.5, lz);
			world.add(bulb);
			glowBulbs.push(bulb.material);
		});

		/* ================================================================
		   SAĞ TARAF — GENİŞLETİLMİŞ 3 KATLI ANA BİNA (20.8 × 25.2, merkez x=9.0)
		   ================================================================ */
		const buildingGroup = new THREE.Group();
		world.add(buildingGroup);

		// 1. Kat Ana Döşeme Plağı
		const bldgSlab1 = new THREE.Mesh(
			new THREE.BoxGeometry(20.8, 0.24, 25.2),
			new THREE.MeshStandardMaterial({ color: 0x2b0a10, roughness: 0.75 })
		);
		bldgSlab1.position.set(9.0, 0.12, 0);
		buildingGroup.add(bldgSlab1);

		// 3 Kat Boyunca Dikey Yapısal Kolonlar
		const colMat = new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.42 });
		const colCoords = [
			[-1.2, -12.4],
			[9.0, -12.4],
			[19.2, -12.4],
			[-1.2, -4.1],
			[19.2, -4.1],
			[-1.2, 4.1],
			[19.2, 4.1],
			[-1.2, 12.4],
			[9.0, 12.4],
			[19.2, 12.4],
		];

		// 1. Kat kolonları (her zaman görünür)
		colCoords.forEach(function (c) {
			const col1 = new THREE.Mesh(new THREE.BoxGeometry(0.34, 3.25, 0.34), colMat);
			col1.position.set(c[0], 1.82, c[1]);
			buildingGroup.add(col1);
		});

		/* -------------------- 1. KAT: KAPALI SPOR ARENASI (6 SALON & HAVUZ) -------------------- */
		const floor1Group = new THREE.Group();
		floor1Group.position.y = 0.24;
		buildingGroup.add(floor1Group);

		// 1. Kat Cam Cephe Perdesi (şeffaf kenarlar)
		const f1GlassMat = new THREE.MeshPhysicalMaterial({
			color: 0xffb7c5,
			roughness: 0.12,
			transparent: true,
			opacity: 0.14,
			depthWrite: false,
		});
		const f1Glass = new THREE.Mesh(new THREE.BoxGeometry(20.4, 2.9, 24.8), f1GlassMat);
		f1Glass.position.set(9.0, 1.48, 0);
		floor1Group.add(f1Glass);

		// 1. Kat Oda Ayırıcı Alçak Mimari Duvarlar (2×3 Izgara)
		const f1DivMat = new THREE.MeshStandardMaterial({ color: 0x5c242e, roughness: 0.55 });
		const f1DivV = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.78, 24.0), f1DivMat);
		f1DivV.position.set(9.0, 0.44, 0);
		const f1DivH1 = new THREE.Mesh(new THREE.BoxGeometry(19.8, 0.78, 0.2), f1DivMat);
		f1DivH1.position.set(9.0, 0.44, -4.0);
		const f1DivH2 = new THREE.Mesh(new THREE.BoxGeometry(19.8, 0.78, 0.2), f1DivMat);
		f1DivH2.position.set(9.0, 0.44, 4.0);
		floor1Group.add(f1DivV, f1DivH1, f1DivH2);

		// Basketbol Potası Oluşturucu
		const boardMat = new THREE.MeshPhysicalMaterial({ color: 0xffffff, roughness: 0.15, transparent: true, opacity: 0.85 });
		const rimOrangeMat = new THREE.MeshStandardMaterial({ color: 0xea3323, roughness: 0.3 });

		function buildBasketballCourt(cx, cz) {
			const grp = new THREE.Group();
			grp.position.set(cx, 0.04, cz);
			const court = new THREE.Mesh(
				new THREE.BoxGeometry(9.2, 0.12, 7.0),
				new THREE.MeshStandardMaterial({ map: basketballTex, emissive: 0x4a260a, emissiveIntensity: 0.08, roughness: 0.45 })
			);
			court.position.y = 0.06;
			grp.add(court);

			[-4.1, 4.1].forEach(function (hx) {
				const dir = hx < 0 ? 1 : -1;
				const stanchion = new THREE.Mesh(new THREE.BoxGeometry(0.12, 1.32, 0.12), poleMat);
				stanchion.position.set(hx, 0.68, 0);
				const arm = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.1, 0.1), poleMat);
				arm.position.set(hx + dir * 0.2, 1.24, 0);
				const board = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.62, 1.05), boardMat);
				board.position.set(hx + dir * 0.4, 1.28, 0);
				const rim = new THREE.Mesh(new THREE.TorusGeometry(0.22, 0.035, 8, 16), rimOrangeMat);
				rim.rotation.x = Math.PI / 2;
				rim.position.set(hx + dir * 0.64, 1.12, 0);
				grp.add(stanchion, arm, board, rim);
			});
			return grp;
		}

		// 1.1 Kapalı Basketbol Sahası 1 (Sol-Üst)
		registerZoneGroup('kapali_basket1', buildBasketballCourt(3.8, -8.0), floor1Group);

		// 1.2 Kapalı Basketbol Sahası 2 (Sağ-Üst)
		registerZoneGroup('kapali_basket2', buildBasketballCourt(14.2, -8.0), floor1Group);

		// 1.3 Kapalı Futbol Sahası (Sol-Orta)
		const inFutbolGrp = new THREE.Group();
		inFutbolGrp.position.set(3.8, 0.04, 0.0);
		const inPitch = new THREE.Mesh(
			new THREE.BoxGeometry(9.2, 0.12, 7.0),
			new THREE.MeshStandardMaterial({ map: footballTex, emissive: 0x164a30, emissiveIntensity: 0.09, roughness: 0.68 })
		);
		inPitch.position.y = 0.06;
		inFutbolGrp.add(inPitch);
		[-4.25, 4.25].forEach(function (gx) {
			const cb = new THREE.Mesh(new THREE.BoxGeometry(0.1, 0.08, 1.65), goalMat);
			cb.position.set(gx, 0.72, 0);
			inFutbolGrp.add(cb);
			[-0.82, 0.82].forEach(function (gz) {
				const p = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.72, 0.08), goalMat);
				p.position.set(gx, 0.36, gz);
				inFutbolGrp.add(p);
			});
			const net = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.68, 1.6), netMat);
			net.position.set(gx + (gx < 0 ? -0.2 : 0.2), 0.36, 0);
			inFutbolGrp.add(net);
		});
		registerZoneGroup('kapali_futbol', inFutbolGrp, floor1Group);

		// 1.4 Kapalı Voleybol Sahası (Sağ-Orta)
		const inVoleyGrp = new THREE.Group();
		inVoleyGrp.position.set(14.2, 0.04, 0.0);
		const inVMesh = new THREE.Mesh(
			new THREE.BoxGeometry(9.2, 0.12, 7.0),
			new THREE.MeshStandardMaterial({ map: createVolleyballTexture(true), emissive: 0x5c3416, emissiveIntensity: 0.08, roughness: 0.55 })
		);
		inVMesh.position.y = 0.06;
		inVoleyGrp.add(inVMesh);
		const inVNet = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.52, 5.6), netMat);
		inVNet.position.y = 0.78;
		inVoleyGrp.add(inVNet);
		[-2.85, 2.85].forEach(function (vz) {
			const vp = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 1.12, 8), poleMat);
			vp.position.set(0, 0.58, vz);
			inVoleyGrp.add(vp);
		});
		registerZoneGroup('kapali_voleybol', inVoleyGrp, floor1Group);

		// 1.5 Kapalı Tenis Kortu (Sol-Alt)
		const inTenisGrp = new THREE.Group();
		inTenisGrp.position.set(3.8, 0.04, 8.0);
		const inTMesh = new THREE.Mesh(
			new THREE.BoxGeometry(9.2, 0.12, 7.0),
			new THREE.MeshStandardMaterial({ map: createTennisTexture(true), emissive: 0x164458, emissiveIntensity: 0.09, roughness: 0.55 })
		);
		inTMesh.position.y = 0.06;
		inTenisGrp.add(inTMesh);
		const inTNet = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.4, 5.5), netMat);
		inTNet.position.y = 0.34;
		inTenisGrp.add(inTNet);
		[-2.8, 2.8].forEach(function (tz) {
			const tp = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.045, 0.54, 8), poleMat);
			tp.position.set(0, 0.29, tz);
			inTenisGrp.add(tp);
		});
		registerZoneGroup('kapali_tenis', inTenisGrp, floor1Group);

		// 1.6 Kapalı Yüzme Havuzu (Sağ-Alt)
		const inHavuzGrp = new THREE.Group();
		inHavuzGrp.position.set(14.2, 0.04, 8.0);
		const inDeck = new THREE.Mesh(
			new THREE.BoxGeometry(9.2, 0.18, 7.0),
			new THREE.MeshStandardMaterial({ color: 0xe8dcc4, emissive: 0x3b2c1a, emissiveIntensity: 0.07, roughness: 0.65 })
		);
		inDeck.position.y = 0.09;
		inHavuzGrp.add(inDeck);

		const inWaterMat = new THREE.MeshPhysicalMaterial({
			color: 0x2ed4ee,
			emissive: 0x0e94b4,
			emissiveIntensity: 0.4,
			roughness: 0.12,
			metalness: 0.06,
			clearcoat: 0.92,
			transparent: true,
			opacity: 0.92,
		});
		waterMats.push(inWaterMat);
		const inWater = new THREE.Mesh(new THREE.BoxGeometry(7.6, 0.12, 5.2), inWaterMat);
		inWater.position.y = 0.17;
		inHavuzGrp.add(inWater);

		// Kulvar ayırıcılar + atlama blokları
		[-1.3, 0, 1.3].forEach(function (lz) {
			const rope = new THREE.Mesh(new THREE.BoxGeometry(7.4, 0.04, 0.06), laneRopeMat);
			rope.position.set(0, 0.25, lz);
			inHavuzGrp.add(rope);
		});
		[-1.95, -0.65, 0.65, 1.95].forEach(function (bz) {
			const blk = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.26, 0.36), goalMat);
			blk.position.set(-4.02, 0.3, bz);
			inHavuzGrp.add(blk);
		});
		registerZoneGroup('kapali_havuz', inHavuzGrp, floor1Group);

		/* -------------------- 2. KAT: STÜDYOLAR & TESİS OLANAKLARI -------------------- */
		const floor2Group = new THREE.Group();
		floor2Group.position.y = 3.45;
		buildingGroup.add(floor2Group);

		const floor2Materials = [];
		function trackMat(list, mat) {
			mat.transparent = true;
			mat.userData = Object.assign({}, mat.userData, { baseOpacity: mat.opacity });
			list.push(mat);
			return mat;
		}

		// 2. Kat döşeme plağı & kolonları
		const slab2 = new THREE.Mesh(
			new THREE.BoxGeometry(20.8, 0.24, 25.2),
			trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0x2b0a10, roughness: 0.72, opacity: 0.97 }))
		);
		slab2.position.set(9.0, 0, 0);
		floor2Group.add(slab2);

		const col2Mat = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.42, opacity: 0.96 }));
		colCoords.forEach(function (c) {
			const col2 = new THREE.Mesh(new THREE.BoxGeometry(0.34, 3.2, 0.34), col2Mat);
			col2.position.set(c[0], 1.6, c[1]);
			floor2Group.add(col2);
		});

		const f2DivMat = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0x5c242e, roughness: 0.52, opacity: 0.94 }));
		const f2DivH = new THREE.Mesh(new THREE.BoxGeometry(19.8, 0.85, 0.2), f2DivMat);
		f2DivH.position.set(9.0, 0.56, 0.2);
		const f2DivV = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.85, 11.8), f2DivMat);
		f2DivV.position.set(9.0, 0.56, -6.0);
		floor2Group.add(f2DivH, f2DivV);

		// 2A. Kiraz Reformer Stüdyosu
		const f2Reformer = new THREE.Group();
		f2Reformer.position.set(3.8, 0.16, -5.8);
		f2Reformer.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(9.4, 0.14, 11.2),
				trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xffd6df, emissive: 0x4a101c, emissiveIntensity: 0.08, roughness: 0.5, opacity: 0.97 }))
			)
		);
		const refWood = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.5, opacity: 0.97 }));
		const refPad = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xea3323, roughness: 0.4, opacity: 0.97 }));
		for (let r = 0; r < 4; r++) {
			for (let c = 0; c < 2; c++) {
				const bx = -2.2 + c * 4.4;
				const bz = -3.75 + r * 2.5;
				const fr = new THREE.Mesh(new THREE.BoxGeometry(2.3, 0.3, 0.88), refWood);
				fr.position.set(bx, 0.22, bz);
				const pd = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.12, 0.74), refPad);
				pd.position.set(bx - 0.2, 0.42, bz);
				f2Reformer.add(fr, pd);
			}
		}
		registerZoneGroup('reformer', f2Reformer, floor2Group);

		// 2B. Zen Yoga & HIIT Salonu
		const f2YogaHiit = new THREE.Group();
		f2YogaHiit.position.set(14.2, 0.16, -5.8);
		f2YogaHiit.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(9.4, 0.14, 11.2),
				trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xe8dcc4, emissive: 0x3b2c1a, emissiveIntensity: 0.08, roughness: 0.55, opacity: 0.97 }))
			)
		);
		const f2HiitStrip = new THREE.Mesh(
			new THREE.BoxGeometry(3.2, 0.08, 9.8),
			trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xea3323, emissive: 0x420505, emissiveIntensity: 0.18, roughness: 0.5, opacity: 0.97 }))
		);
		f2HiitStrip.position.set(2.4, 0.12, 0);
		f2YogaHiit.add(f2HiitStrip);

		const f2MatPink = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xffb7c5, roughness: 0.6, opacity: 0.97 }));
		for (let m = 0; m < 5; m++) {
			const ym = new THREE.Mesh(new THREE.BoxGeometry(2.4, 0.06, 0.88), f2MatPink);
			ym.position.set(-2.1, 0.12, -3.8 + m * 1.9);
			f2YogaHiit.add(ym);
		}
		registerZoneGroup('yoga_hiit', f2YogaHiit, floor2Group);

		// 2C. Soyunma Odası & Duş
		const f2Soyunma = new THREE.Group();
		f2Soyunma.position.set(9.0, 0.16, 6.0);
		f2Soyunma.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(19.6, 0.14, 10.6),
				trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0xffeef2, emissive: 0x2b0a10, emissiveIntensity: 0.06, roughness: 0.5, opacity: 0.97 }))
			)
		);
		const f2LockerMat = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0x5c242e, roughness: 0.45, opacity: 0.97 }));
		[-6.6, -3.4, -0.2, 3.0].forEach(function (lx) {
			const bank = new THREE.Mesh(new THREE.BoxGeometry(0.85, 1.45, 7.6), f2LockerMat);
			bank.position.set(lx, 0.8, 0);
			f2Soyunma.add(bank);
		});
		const f2ShowerMat = trackMat(floor2Materials, new THREE.MeshStandardMaterial({ color: 0x8ad8ea, roughness: 0.25, opacity: 0.78 }));
		for (let s = 0; s < 4; s++) {
			const cab = new THREE.Mesh(new THREE.BoxGeometry(2.2, 1.5, 2.0), f2ShowerMat);
			cab.position.set(7.2, 0.82, -3.6 + s * 2.4);
			f2Soyunma.add(cab);
		}
		registerZoneGroup('soyunma', f2Soyunma, floor2Group);

		/* -------------------- 3. KAT: FİTNESS & SOSYAL KULÜP (ÇATI YOK — %100 AÇIK) -------------------- */
		const floor3Group = new THREE.Group();
		floor3Group.position.y = 6.7;
		buildingGroup.add(floor3Group);

		const floor3Materials = [];

		const slab3 = new THREE.Mesh(
			new THREE.BoxGeometry(20.8, 0.24, 25.2),
			trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0x2b0a10, roughness: 0.72, opacity: 0.97 }))
		);
		slab3.position.set(9.0, 0, 0);
		floor3Group.add(slab3);

		const col3Mat = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xe8dcc4, roughness: 0.42, opacity: 0.96 }));
		colCoords.forEach(function (c) {
			const col3 = new THREE.Mesh(new THREE.BoxGeometry(0.34, 3.0, 0.34), col3Mat);
			col3.position.set(c[0], 1.5, c[1]);
			floor3Group.add(col3);
		});

		// İnce açık kiraz kırmızısı dış çerçeve kirişleri (tavanı KAPATMAZ)
		const rimBeamMat = trackMat(
			floor3Materials,
			new THREE.MeshStandardMaterial({ color: 0xea3323, emissive: 0x3b0505, emissiveIntensity: 0.22, roughness: 0.35, opacity: 0.97 })
		);
		[
			[9.0, 2.95, -12.5, 20.9, 0.22, 0.24],
			[9.0, 2.95, 12.5, 20.9, 0.22, 0.24],
			[-1.34, 2.95, 0, 0.24, 0.22, 25.2],
			[19.34, 2.95, 0, 0.24, 0.22, 25.2],
		].forEach(function (b) {
			const beam = new THREE.Mesh(new THREE.BoxGeometry(b[3], b[4], b[5]), rimBeamMat);
			beam.position.set(b[0], b[1], b[2]);
			floor3Group.add(beam);
		});

		// 3. Kat iç oda ayırıcı alçak mimari duvarlar
		const f3DivMat = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0x5c242e, roughness: 0.5, opacity: 0.94 }));
		const f3DivH = new THREE.Mesh(new THREE.BoxGeometry(19.8, 0.85, 0.2), f3DivMat);
		f3DivH.position.set(9.0, 0.56, 0.2);
		const f3DivV = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.85, 24.0), f3DivMat);
		f3DivV.position.set(9.0, 0.56, 0);
		floor3Group.add(f3DivH, f3DivV);

		const equipDark = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0x2b0a10, roughness: 0.45, opacity: 0.97 }));
		const equipRed = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xea3323, roughness: 0.35, opacity: 0.97 }));

		// 3A. Fitness & Gym
		const f3Fitness = new THREE.Group();
		f3Fitness.position.set(3.8, 0.16, -5.8);
		f3Fitness.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(9.4, 0.14, 11.2),
				trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xdce7f0, emissive: 0x203242, emissiveIntensity: 0.08, roughness: 0.6, opacity: 0.97 }))
			)
		);
		for (let i = 0; i < 6; i++) {
			const tm = new THREE.Mesh(new THREE.BoxGeometry(1.0, 0.22, 1.9), equipDark);
			tm.position.set(-3.4 + i * 1.36, 0.18, -3.2);
			const cons = new THREE.Mesh(new THREE.BoxGeometry(0.88, 0.96, 0.22), equipRed);
			cons.position.set(-3.4 + i * 1.36, 0.62, -4.0);
			f3Fitness.add(tm, cons);
		}
		[-2.8, 0, 2.8].forEach(function (rx) {
			const bench = new THREE.Mesh(new THREE.BoxGeometry(0.74, 0.36, 1.75), equipRed);
			bench.position.set(rx, 0.26, 2.2);
			const rack = new THREE.Mesh(new THREE.BoxGeometry(1.6, 1.4, 0.16), equipDark);
			rack.position.set(rx, 0.78, 3.3);
			f3Fitness.add(bench, rack);
		});
		registerZoneGroup('fitness', f3Fitness, floor3Group);

		// 3B. Masa Tenisi
		const f3PingPong = new THREE.Group();
		f3PingPong.position.set(14.2, 0.16, -5.8);
		f3PingPong.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(9.4, 0.14, 11.2),
				trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xd4ece8, emissive: 0x16423d, emissiveIntensity: 0.08, roughness: 0.55, opacity: 0.97 }))
			)
		);
		const ppMat = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0x26759c, roughness: 0.35, opacity: 0.97 }));
		const ppNet = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.4, opacity: 0.96 }));
		[
			[-2.2, -2.5],
			[2.2, -2.5],
			[-2.2, 2.5],
			[2.2, 2.5],
		].forEach(function (pos) {
			const tbl = new THREE.Mesh(new THREE.BoxGeometry(3.1, 0.16, 1.75), ppMat);
			tbl.position.set(pos[0], 0.58, pos[1]);
			const nt = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.26, 1.8), ppNet);
			nt.position.set(pos[0], 0.74, pos[1]);
			f3PingPong.add(tbl, nt);
		});
		registerZoneGroup('masa_tenisi', f3PingPong, floor3Group);

		// 3C. Yönetim / İdari
		const f3Yonetim = new THREE.Group();
		f3Yonetim.position.set(3.8, 0.16, 6.0);
		f3Yonetim.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(9.4, 0.14, 10.6),
				trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xe8dcc4, emissive: 0x3b2c1a, emissiveIntensity: 0.07, roughness: 0.6, opacity: 0.97 }))
			)
		);
		const deskMat = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xfff5f7, roughness: 0.45, opacity: 0.97 }));
		const confTbl = new THREE.Mesh(new THREE.BoxGeometry(4.4, 0.62, 2.2), deskMat);
		confTbl.position.set(0, 0.38, -1.8);
		const desk2 = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.62, 1.4), deskMat);
		desk2.position.set(-2.0, 0.38, 2.6);
		const desk3 = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.62, 1.4), deskMat);
		desk3.position.set(2.2, 0.38, 2.6);
		f3Yonetim.add(confTbl, desk2, desk3);
		registerZoneGroup('yonetim', f3Yonetim, floor3Group);

		// 3D. Cherry Kafe
		const f3Kafe = new THREE.Group();
		f3Kafe.position.set(14.2, 0.16, 6.0);
		f3Kafe.add(
			new THREE.Mesh(
				new THREE.BoxGeometry(9.4, 0.14, 10.6),
				trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xffd6e0, emissive: 0x4d1020, emissiveIntensity: 0.1, roughness: 0.5, opacity: 0.97 }))
			)
		);
		const counter = new THREE.Mesh(new THREE.BoxGeometry(6.2, 1.0, 1.25), equipRed);
		counter.position.set(0.4, 0.56, -3.2);
		f3Kafe.add(counter);
		const cafeTblMat = trackMat(floor3Materials, new THREE.MeshStandardMaterial({ color: 0xfff5f7, roughness: 0.35, opacity: 0.97 }));
		[
			[-2.6, 0.4],
			[0, 0.4],
			[2.6, 0.4],
			[-2.6, 3.2],
			[0, 3.2],
			[2.6, 3.2],
		].forEach(function (pos) {
			const top = new THREE.Mesh(new THREE.CylinderGeometry(0.75, 0.75, 0.12, 18), cafeTblMat);
			top.position.set(pos[0], 0.62, pos[1]);
			const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.2, 0.58, 10), equipDark);
			leg.position.set(pos[0], 0.3, pos[1]);
			f3Kafe.add(top, leg);
		});
		registerZoneGroup('kafe', f3Kafe, floor3Group);

		/* -------------------- YÜZEN 3D -> 2D ETİKETLER -------------------- */
		const labelsLayer = container.querySelector('[data-map-labels]');
		const labelElements = {};

		if (labelsLayer) {
			Object.keys(zonesData).forEach(function (key) {
				const z = zonesData[key];
				const btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'map-float-label';
				btn.setAttribute('data-zone-key', key);
				btn.innerHTML = '<span class="map-float-label__dot" aria-hidden="true"></span><span>' + z.label + '</span>';
				btn.addEventListener('click', function (e) {
					e.stopPropagation();
					selectZone(key);
				});
				btn.addEventListener('pointerenter', function () {
					hoveredZone = key;
				});
				btn.addEventListener('pointerleave', function () {
					if (hoveredZone === key) {
						hoveredZone = null;
					}
				});
				labelsLayer.appendChild(btn);
				labelElements[key] = btn;
			});
		}

		/* -------------------- DURUM, 3 KAT GÖRÜNÜRLÜĞÜ & CANLI ÇEKMECE -------------------- */
		let activeView = 'overview';
		let activeZone = null;
		let hoveredZone = null;
		let isNight = false;
		let isInspecting = false;

		let theta = viewsMeta.overview.theta;
		let targetTheta = viewsMeta.overview.theta;
		let phi = viewsMeta.overview.phi;
		let targetPhi = viewsMeta.overview.phi;
		let radius = viewsMeta.overview.radius;
		let targetRadius = viewsMeta.overview.radius;
		const lookCurrent = new THREE.Vector3(0, 0, 0);
		const lookTarget = new THREE.Vector3(0, 0, 0);

		let floor2Lift = 0;
		let floor2TargetLift = 0;
		let floor3Lift = 0;
		let floor3TargetLift = 0;

		let isDragging = false;
		let dragMoved = 0;
		let lastX = 0;
		let lastY = 0;

		const raycaster = new THREE.Raycaster();
		const pointer = new THREE.Vector2();
		const projVec = new THREE.Vector3();

		const viewBtns = Array.from(section.querySelectorAll('[data-map-view]'));
		const lightingBtn = section.querySelector('[data-map-lighting]');
		const mapWrap = section.querySelector('[data-map-wrap]');

		const drawer = section.querySelector('[data-map-drawer]');
		const drawerClose = section.querySelector('[data-drawer-close]');
		const drawerCat = section.querySelector('[data-drawer-category]');
		const drawerTitle = section.querySelector('[data-drawer-title]');
		const drawerInspect = section.querySelector('[data-drawer-inspect]');
		const drawerInspectLabel = section.querySelector('[data-drawer-inspect-label]');
		const drawerPrice = section.querySelector('[data-drawer-price]');
		const drawerCap = section.querySelector('[data-drawer-capacity]');
		const drawerTrName = section.querySelector('[data-drawer-trainer-name]');
		const drawerTrSpec = section.querySelector('[data-drawer-trainer-spec]');
		const drawerTrUrl = section.querySelector('[data-drawer-trainer-url]');
		const drawerBookingType = section.querySelector('[data-drawer-booking-type]');
		const drawerTargetId = section.querySelector('[data-drawer-target-id]');
		const drawerTrainerId = section.querySelector('[data-drawer-trainer-id]');
		const drawerTimeInput = section.querySelector('[data-drawer-time-input]');
		const drawerNotesInput = section.querySelector('[data-drawer-notes-input]');
		const drawerSlotBtns = Array.from(section.querySelectorAll('[data-drawer-slot]'));
		const drawerQuickFields = section.querySelector('[data-drawer-quick-fields]');
		const drawerFeedback = drawer ? drawer.querySelector('[data-form-feedback]') : null;

		function setInspectMode(next) {
			isInspecting = Boolean(next);
			if (drawerInspect) {
				drawerInspect.classList.toggle('is-active', isInspecting);
				drawerInspect.setAttribute('aria-pressed', String(isInspecting));
			}
			if (drawerInspectLabel) {
				drawerInspectLabel.textContent = isInspecting ? '360° İnceleme Aktif (Durdur)' : '3D Modeli Ayrı İncele';
			}
		}

		function resetDrawerSlots() {
			drawerSlotBtns.forEach(function (btn) {
				btn.classList.remove('is-active');
				btn.setAttribute('aria-pressed', 'false');
			});
			if (drawerTimeInput) {
				drawerTimeInput.value = '';
			}
			if (drawerQuickFields) {
				drawerQuickFields.hidden = true;
			}
			if (drawerFeedback) {
				drawerFeedback.innerHTML = '';
			}
		}

		function setDrawerOpen(open) {
			if (!drawer) {
				return;
			}
			drawer.classList.toggle('is-open', open);
			drawer.setAttribute('aria-hidden', String(!open));
			if (!open) {
				setInspectMode(false);
				resetDrawerSlots();
			}
		}

		function populateDrawer(zone) {
			if (!drawer || !zone) {
				return;
			}
			if (drawerCat) {
				drawerCat.textContent = zone.category;
			}
			if (drawerTitle) {
				drawerTitle.textContent = zone.title;
			}
			if (drawerPrice) {
				drawerPrice.textContent = zone.price;
			}
			if (drawerCap) {
				drawerCap.textContent = zone.capacity;
			}
			const tr = zone.trainer || fallbackTrainer;
			if (drawerTrName) {
				drawerTrName.textContent = tr.name;
			}
			if (drawerTrSpec) {
				drawerTrSpec.textContent = tr.spec + (tr.exp ? ' (' + tr.exp + ' Yıl)' : '');
			}
			if (drawerTrUrl) {
				drawerTrUrl.href = tr.url || urls.antrenorler || '/antrenorler/';
			}
			if (drawerBookingType) {
				drawerBookingType.value = zone.bookingType || 'salon_kiralama';
			}
			if (drawerTargetId) {
				drawerTargetId.value = String(zone.targetId || defaultHallId);
			}
			if (drawerTrainerId) {
				drawerTrainerId.value = String(tr.id || 0);
			}
			if (drawerNotesInput) {
				drawerNotesInput.value = '3D Harita Seçimi: ' + zone.title;
			}
			resetDrawerSlots();
			setInspectMode(false);
			setDrawerOpen(true);
		}

		drawerSlotBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const val = btn.getAttribute('data-drawer-slot') || '';
				drawerSlotBtns.forEach(function (other) {
					const active = other === btn;
					other.classList.toggle('is-active', active);
					other.setAttribute('aria-pressed', String(active));
				});
				if (drawerTimeInput) {
					drawerTimeInput.value = val;
				}
				if (drawerQuickFields) {
					drawerQuickFields.hidden = false;
				}
				if (drawerFeedback) {
					drawerFeedback.innerHTML = '';
				}
			});
		});

		if (drawerClose) {
			drawerClose.addEventListener('click', function () {
				setDrawerOpen(false);
				activeZone = null;
				syncLabelVisibility();
			});
		}

		if (drawerInspect) {
			drawerInspect.addEventListener('click', function () {
				if (!activeZone || !zonesData[activeZone]) {
					return;
				}
				const z = zonesData[activeZone];
				if (isInspecting) {
					setInspectMode(false);
					targetTheta = z.cam.theta;
					targetPhi = z.cam.phi;
					targetRadius = z.cam.radius;
					lookTarget.set(z.cam.target[0], z.cam.target[1], z.cam.target[2]);
				} else {
					setInspectMode(true);
					const ic = z.inspectCam || z.cam;
					targetTheta = ic.theta;
					targetPhi = ic.phi;
					targetRadius = ic.radius;
					lookTarget.set(ic.target[0], ic.target[1], ic.target[2]);
				}
				if (isMotionDisabled()) {
					snapState();
				}
			});
		}

		function syncViewButtons() {
			viewBtns.forEach(function (btn) {
				const active = btn.getAttribute('data-map-view') === activeView;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-pressed', String(active));
			});
		}

		function syncFloorTargets(mode) {
			if (mode === 'floor1') {
				floor2TargetLift = 1;
				floor3TargetLift = 1;
			} else if (mode === 'floor2') {
				floor2TargetLift = 0;
				floor3TargetLift = 1;
			} else {
				floor2TargetLift = 0;
				floor3TargetLift = 0;
			}
		}

		function syncLabelVisibility() {
			Object.keys(labelElements).forEach(function (key) {
				const btn = labelElements[key];
				const grp = zonesData[key].group;
				let visible = false;

				if (activeView === 'overview') {
					visible = grp === 'outdoor' || grp === 'floor3';
				} else if (activeView === 'outdoor') {
					visible = grp === 'outdoor';
				} else if (activeView === 'floor1') {
					visible = grp === 'floor1';
				} else if (activeView === 'floor2') {
					visible = grp === 'floor2';
				} else if (activeView === 'floor3') {
					visible = grp === 'floor3';
				}

				btn.classList.toggle('is-hidden', !visible);
				btn.classList.toggle('is-selected', key === activeZone);
				btn.classList.toggle('is-hovered', key === hoveredZone);
			});
		}

		function setView(viewKey) {
			const meta = viewsMeta[viewKey] || viewsMeta.overview;
			activeView = viewKey;
			activeZone = null;
			setInspectMode(false);
			setDrawerOpen(false);
			targetTheta = meta.theta;
			targetPhi = meta.phi;
			targetRadius = meta.radius;
			lookTarget.set(meta.target[0], meta.target[1], meta.target[2]);
			syncFloorTargets(viewKey);

			syncViewButtons();
			syncLabelVisibility();

			if (isMotionDisabled()) {
				snapState();
			}
		}

		function selectZone(key) {
			const z = zonesData[key];
			if (!z) {
				return;
			}
			activeZone = key;
			activeView = z.group;
			targetTheta = z.cam.theta;
			targetPhi = z.cam.phi;
			targetRadius = z.cam.radius;
			lookTarget.set(z.cam.target[0], z.cam.target[1], z.cam.target[2]);
			syncFloorTargets(z.group);

			syncViewButtons();
			syncLabelVisibility();
			populateDrawer(z);

			if (isMotionDisabled()) {
				snapState();
			}
		}

		function toggleNightMode() {
			isNight = !isNight;
			if (mapWrap) {
				mapWrap.classList.toggle('is-night', isNight);
			}
			if (lightingBtn) {
				lightingBtn.classList.toggle('is-active', isNight);
				lightingBtn.setAttribute('aria-pressed', String(isNight));
			}

			ambientLight.intensity = isNight ? 0.28 : 0.86;
			ambientLight.color.setHex(isNight ? 0x6b3a50 : 0xfff5f7);
			hemiLight.intensity = isNight ? 0.22 : 0.52;
			sunLight.intensity = isNight ? 0.26 : 0.95;
			sunLight.color.setHex(isNight ? 0xaec8ff : 0xfffaf6);
			rimLight.intensity = isNight ? 0.16 : 0.38;

			nightTargets.forEach(function (nt) {
				nt.light.intensity = isNight ? nt.intensity : 0;
			});
			glowBulbs.forEach(function (mat) {
				mat.emissiveIntensity = isNight ? 1.85 : 0.3;
			});
			waterMats.forEach(function (wm) {
				wm.emissiveIntensity = isNight ? 0.98 : 0.38;
			});
			gridHelper.material.opacity = isNight ? 0.28 : 0.16;

			if (isMotionDisabled()) {
				renderer.render(scene, camera);
			}
		}

		viewBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setView(btn.getAttribute('data-map-view') || 'overview');
			});
		});

		if (lightingBtn) {
			lightingBtn.addEventListener('click', toggleNightMode);
		}

		function raycastZone(clientX, clientY) {
			const rect = canvas.getBoundingClientRect();
			pointer.x = ((clientX - rect.left) / rect.width) * 2 - 1;
			pointer.y = -((clientY - rect.top) / rect.height) * 2 + 1;
			raycaster.setFromCamera(pointer, camera);

			const topBuildingLayer =
				floor2TargetLift > 0.5 ? 'floor1' : floor3TargetLift > 0.5 ? 'floor2' : 'floor3';

			const candidates = interactiveMeshes.filter(function (m) {
				const layer = m.userData.zoneLayer;
				return layer === 'outdoor' || layer === topBuildingLayer;
			});

			const hits = raycaster.intersectObjects(candidates, false);
			return hits.length ? hits[0].object.userData.zoneKey : null;
		}

		canvas.addEventListener('pointerdown', function (e) {
			isDragging = true;
			dragMoved = 0;
			lastX = e.clientX;
			lastY = e.clientY;
			if (isInspecting) {
				setInspectMode(false);
			}
			canvas.setPointerCapture(e.pointerId);
		});

		canvas.addEventListener('pointermove', function (e) {
			if (isDragging) {
				const dx = e.clientX - lastX;
				const dy = e.clientY - lastY;
				dragMoved += Math.abs(dx) + Math.abs(dy);
				lastX = e.clientX;
				lastY = e.clientY;
				targetTheta -= dx * 0.0075;
				targetPhi = Math.max(0.08, Math.min(1.3, targetPhi - dy * 0.0065));
				if (isMotionDisabled()) {
					snapState();
				}
				return;
			}
			const hit = raycastZone(e.clientX, e.clientY);
			if (hit !== hoveredZone) {
				hoveredZone = hit;
				syncLabelVisibility();
			}
			canvas.style.cursor = hit ? 'pointer' : 'grab';
		});

		canvas.addEventListener('pointerup', function (e) {
			if (isDragging && dragMoved < 6) {
				const hit = raycastZone(e.clientX, e.clientY);
				if (hit) {
					selectZone(hit);
				}
			}
			isDragging = false;
		});

		canvas.addEventListener('pointercancel', function () {
			isDragging = false;
		});

		canvas.addEventListener('pointerleave', function () {
			hoveredZone = null;
			syncLabelVisibility();
			canvas.style.cursor = 'grab';
		});

		canvas.addEventListener(
			'wheel',
			function (e) {
				e.preventDefault();
				targetRadius = Math.max(8, Math.min(72, targetRadius + e.deltaY * 0.036));
				if (isMotionDisabled()) {
					snapState();
				}
			},
			{ passive: false }
		);

		function updateCamera() {
			const sinPhi = Math.sin(phi);
			camera.position.set(
				lookCurrent.x + radius * sinPhi * Math.sin(theta),
				lookCurrent.y + radius * Math.cos(phi),
				lookCurrent.z + radius * sinPhi * Math.cos(theta)
			);
			camera.lookAt(lookCurrent);
		}

		function applyFloorLayer(grp, mats, baseY, liftVal) {
			grp.position.y = baseY + liftVal * 7.5;
			const fade = Math.max(0.02, 1 - liftVal * 0.98);
			for (let i = 0; i < mats.length; i++) {
				mats[i].opacity = (mats[i].userData.baseOpacity || 0.97) * fade;
			}
			grp.visible = liftVal < 0.82;
		}

		function updateFloors() {
			applyFloorLayer(floor2Group, floor2Materials, 3.45, floor2Lift);
			applyFloorLayer(floor3Group, floor3Materials, 6.7, floor3Lift);
		}

		function updateZoneHighlights(factor) {
			Object.keys(zoneGroups).forEach(function (key) {
				const grp = zoneGroups[key];
				const isFocus = key === activeZone || key === hoveredZone;
				const mats = grp.userData.materials;
				for (let i = 0; i < mats.length; i++) {
					const targetEm = key === activeZone ? 0.42 : isFocus ? 0.28 : 0.08;
					mats[i].emissiveIntensity += (targetEm - mats[i].emissiveIntensity) * factor;
				}
			});
		}

		function projectLabels() {
			const w = canvas.clientWidth || container.clientWidth || 1080;
			const h = canvas.clientHeight || container.clientHeight || 620;
			Object.keys(labelElements).forEach(function (key) {
				const btn = labelElements[key];
				if (btn.classList.contains('is-hidden')) {
					return;
				}
				projVec.copy(zonesData[key].anchor).project(camera);
				if (projVec.z > 1) {
					btn.style.opacity = '0';
					btn.style.pointerEvents = 'none';
					return;
				}
				const x = (projVec.x * 0.5 + 0.5) * w;
				const y = (-projVec.y * 0.5 + 0.5) * h;
				btn.style.opacity = '1';
				btn.style.pointerEvents = 'auto';
				btn.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) translate(-50%,-50%)';
			});
		}

		function snapState() {
			theta = targetTheta;
			phi = targetPhi;
			radius = targetRadius;
			lookCurrent.copy(lookTarget);
			floor2Lift = floor2TargetLift;
			floor3Lift = floor3TargetLift;
			updateCamera();
			updateFloors();
			updateZoneHighlights(1);
			renderer.render(scene, camera);
			projectLabels();
		}

		function resize() {
			const w = canvas.clientWidth || container.clientWidth;
			const h = canvas.clientHeight || container.clientHeight;
			if (w < 10 || h < 10) {
				return;
			}
			camera.aspect = w / h;
			camera.updateProjectionMatrix();
			renderer.setSize(w, h, false);
			updateCamera();
			renderer.render(scene, camera);
			projectLabels();
		}

		if (window.ResizeObserver) {
			new ResizeObserver(resize).observe(container);
		} else {
			window.addEventListener('resize', resize);
		}
		window.addEventListener('load', resize);
		window.requestAnimationFrame(resize);

		let rafId = null;
		const clock = new THREE.Clock();

		function animate() {
			const t = clock.getElapsedTime();

			if (isInspecting && !isDragging) {
				targetTheta += 0.0085;
			}

			theta += (targetTheta - theta) * 0.085;
			phi += (targetPhi - phi) * 0.085;
			radius += (targetRadius - radius) * 0.085;
			lookCurrent.lerp(lookTarget, 0.085);
			floor2Lift += (floor2TargetLift - floor2Lift) * 0.16;
			floor3Lift += (floor3TargetLift - floor3Lift) * 0.16;

			const shimmer = 0.87 + Math.sin(t * 2.2) * 0.05;
			for (let i = 0; i < waterMats.length; i++) {
				waterMats[i].opacity = shimmer;
			}

			updateCamera();
			updateFloors();
			updateZoneHighlights(0.14);
			renderer.render(scene, camera);
			projectLabels();

			rafId = window.requestAnimationFrame(animate);
		}

		function syncLoop() {
			if (isMotionDisabled()) {
				if (rafId) {
					window.cancelAnimationFrame(rafId);
					rafId = null;
				}
				snapState();
			} else if (!rafId) {
				clock.start();
				rafId = window.requestAnimationFrame(animate);
			}
		}

		syncViewButtons();
		syncLabelVisibility();
		setDrawerOpen(false);
		observeMotionChange(syncLoop);
		syncLoop();
	}

	let booted = false;

	function boot3D() {
		if (booted) {
			return;
		}
		if (typeof window.THREE === 'undefined') {
			return;
		}
		THREE = window.THREE;
		booted = true;
		try {
			initHeroCherry();
		} catch (err) {
			console.error('Cherry Sports Hero 3D hatası:', err);
		}
		try {
			initFacilityMap();
		} catch (err) {
			console.error('Cherry Sports Map 3D hatası:', err);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot3D);
	} else {
		boot3D();
	}
	window.addEventListener('load', boot3D);
})();
