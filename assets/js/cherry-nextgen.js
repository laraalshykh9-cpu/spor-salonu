/**
 * Cherry Sports — 5 Yeni Nesil İnteraktif Özellik (100% Çevrimdışı)
 *
 * 1. İnteraktif Kas & Antrenman Rehberi (Ön / Arka Anatomik SVG)
 * 2. Türkçe Sesli Komut Asistanı (Web Speech Recognition tr-TR + Hızlı Komutlar)
 * 3. Kiraz Kafe Smoothie & Besin Oluşturucu (Animasyonlu SVG Bardak & Makrolar)
 * 4. Canlı HIIT & Tabata Zamanlayıcı (SVG İlerleme Halkası + Web Audio + Sesli İpuçları)
 * 5. Üye Oyunlaştırma: Kiraz Puan, Rozetler & 28 Günlük Aktivite Haritası (localStorage)
 *
 * @package CherrySports
 */
(function () {
	'use strict';

	const cfg = window.cherryNextGen || {};
	const urls = Object.assign(
		{
			home: '/',
			pt: '/pt-egitmenler/',
			antrenorler: '/antrenorler/',
			salonlar: '/salon-ve-kiralama/',
			uyelik: '/uyelik-planlari/',
			panel: '/uye-paneli/',
		},
		cfg.urls || {}
	);

	const reducedMq = window.matchMedia('(prefers-reduced-motion: reduce)');
	function isMotionDisabled() {
		return (
			reducedMq.matches ||
			document.documentElement.classList.contains('a11y-no-motion') ||
			document.body.classList.contains('cherry-no-anim')
		);
	}

	function playBeep(freq, dur, vol) {
		try {
			const AudioCtx = window.AudioContext || window.webkitAudioContext;
			if (!AudioCtx) {
				return;
			}
			const ctx = new AudioCtx();
			const osc = ctx.createOscillator();
			const gain = ctx.createGain();
			osc.type = 'sine';
			osc.frequency.setValueAtTime(freq || 660, ctx.currentTime);
			gain.gain.setValueAtTime(0.001, ctx.currentTime);
			gain.gain.exponentialRampToValueAtTime(vol || 0.1, ctx.currentTime + 0.015);
			gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + (dur || 0.14));
			osc.connect(gain);
			gain.connect(ctx.destination);
			osc.start();
			osc.stop(ctx.currentTime + (dur || 0.14) + 0.02);
		} catch (e) {
			// Ses oynatma engellendi.
		}
	}

	function speakTr(text) {
		if (!('speechSynthesis' in window) || !text) {
			return;
		}
		try {
			window.speechSynthesis.cancel();
			const u = new SpeechSynthesisUtterance(text);
			u.lang = 'tr-TR';
			u.rate = 1.04;
			window.speechSynthesis.speak(u);
		} catch (e) {
			// Ses sentezi desteklenmiyor.
		}
	}

	/* ========================================================================
	   1. İNTERAKTİF ANATOMİK KAS & ANTRENMAN REHBERİ
	   ======================================================================== */
	function initMuscleExplorer() {
		const root = document.querySelector('[data-muscle-explorer]');
		if (!root) {
			return;
		}

		const muscles = {
			gogus: {
				side: 'front',
				name: 'Göğüs (Pektoralis)',
				short: 'Göğüs',
				difficulty: 'Orta Seviye',
				location: '3. Kat Fitness & Gym',
				focus: 'Güç & Hipertrofi',
				trainer: 'Burak Demir — Fonksiyonel Antrenman & PT',
				desc: 'Üst vücut itiş gücü, göğüs kafesi hacmi ve omuz dengesi için temel kas grubu.',
				exercises: [
					['Incline Dumbbell Press', '4 × 10'],
					['Cable Crossover Fly', '3 × 14'],
					['Şınav & TRX Chest Press', '3 × 15'],
				],
			},
			omuz: {
				side: 'front',
				name: 'Omuzlar (Deltoid)',
				short: 'Omuzlar',
				difficulty: 'Orta Seviye',
				location: '3. Kat Fitness & Gym',
				focus: 'Stabilite & Form',
				trainer: 'Mert Yılmaz — Güç, Kondisyon & HIIT',
				desc: 'Üst gövde genişliği ve sağlıklı eklem mobilitesi için üç başlı omuz kasları.',
				exercises: [
					['Overhead Dumbbell Press', '4 × 10'],
					['Lateral Raise (Yan Açış)', '4 × 15'],
					['Face Pull (Kablo Çekiş)', '3 × 15'],
				],
			},
			biceps: {
				side: 'front',
				name: 'Biceps (Ön Kol)',
				short: 'Biceps',
				difficulty: 'Başlangıç',
				location: '3. Kat Fitness & Gym',
				focus: 'Kol Gücü',
				trainer: 'Burak Demir — Fonksiyonel Antrenman & PT',
				desc: 'Çekiş hareketlerinin temel destekçisi, kontrollü tempo ile hızlı gelişen kol kasları.',
				exercises: [
					['EZ-Bar Biceps Curl', '4 × 10'],
					['Incline Hammer Curl', '3 × 12'],
					['Concentration Curl', '3 × 12'],
				],
			},
			karin: {
				side: 'front',
				name: 'Karın (Core & Oblik)',
				short: 'Karın (Core)',
				difficulty: 'Tüm Seviyeler',
				location: '2. Kat Kiraz Reformer Stüdyosu',
				focus: 'Postür & Merkez Gücü',
				trainer: 'Selin Kaya — Pilates & Reformer Uzmanı',
				desc: 'Omurga koruyucusu merkez kaslar; Reformer ve fonksiyonel antrenmanla maksimum sıkılaşma.',
				exercises: [
					['Reformer Hundred & Teaser', '3 × 45 sn'],
					['Hanging Leg Raise', '4 × 12'],
					['Plank & Side Plank Rotasyon', '3 × 60 sn'],
				],
			},
			on_bacak: {
				side: 'front',
				name: 'Ön Bacak (Quadriceps)',
				short: 'Ön Bacak',
				difficulty: 'Orta / İleri',
				location: '3. Kat Fitness & Gym',
				focus: 'Alt Vücut Patlayıcılık',
				trainer: 'Mert Yılmaz — Güç, Kondisyon & HIIT',
				desc: 'Atletik güç, diz stabilitesi ve yüksek kalori yakımı için vücudun en büyük kas grubu.',
				exercises: [
					['Olimpik Back Squat', '4 × 8'],
					['Bulgarian Split Squat', '3 × 10'],
					['Leg Press & Sled Push', '4 × 12'],
				],
			},
			sirt: {
				side: 'back',
				name: 'Sırt & Kanat (Latissimus)',
				short: 'Sırt & Kanat',
				difficulty: 'Orta Seviye',
				location: '3. Kat Fitness & Gym',
				focus: 'Dik Duruş & Çekiş',
				trainer: 'Burak Demir — Fonksiyonel Antrenman & PT',
				desc: 'Masa başı duruş bozukluklarını düzeltir, omuz sağlığını ve çekiş kuvvetini zirveye taşır.',
				exercises: [
					['Lat Pulldown / Barfiks', '4 × 10'],
					['Seated Cable Row', '4 × 12'],
					['Single-Arm Dumbbell Row', '3 × 12'],
				],
			},
			triceps: {
				side: 'back',
				name: 'Triceps (Arka Kol)',
				short: 'Triceps',
				difficulty: 'Başlangıç',
				location: '3. Kat Fitness & Gym',
				focus: 'Sıkılaşma & İtiş',
				trainer: 'Burak Demir — Fonksiyonel Antrenman & PT',
				desc: 'Kol hacminin üçte ikisini oluşturan ve tüm itiş egzersizlerine güç veren arka kol kası.',
				exercises: [
					['Rope Triceps Pushdown', '4 × 12'],
					['Overhead Cable Extension', '3 × 12'],
					['Bench Dips', '3 × 15'],
				],
			},
			bel: {
				side: 'back',
				name: 'Bel & Alt Sırt (Erektör)',
				short: 'Bel',
				difficulty: 'Tüm Seviyeler',
				location: '2. Kat Zen Yoga & Reformer',
				focus: 'Omurga Sağlığı',
				trainer: 'Zeynep Arslan — Yoga & Mobilite Uzmanı',
				desc: 'Bel ağrılarını önleyen, esnekliği ve omurga dayanıklılığını destekleyen derin sırt kasları.',
				exercises: [
					['Reformer Swan Extension', '3 × 12'],
					['Bird-Dog Stabilizasyon', '3 × 14'],
					['Back Extension & Kedi-İnek', '3 × 12'],
				],
			},
			kalca: {
				side: 'back',
				name: 'Kalça (Glutes)',
				short: 'Kalça (Glutes)',
				difficulty: 'Orta Seviye',
				location: '2. Kat Kiraz Reformer & HIIT',
				focus: 'Güç & Şekillenme',
				trainer: 'Selin Kaya — Pilates & Reformer Uzmanı',
				desc: 'Koşu hızı, bel stabilitesi ve alt vücut estetiğinin motoru olan gluteal kas kompleksi.',
				exercises: [
					['Barbell Hip Thrust', '4 × 10'],
					['Reformer Footwork & Bridge', '3 × 15'],
					['Kettlebell Swing', '4 × 15'],
				],
			},
			arka_bacak: {
				side: 'back',
				name: 'Arka Bacak (Hamstring)',
				short: 'Arka Bacak',
				difficulty: 'Orta / İleri',
				location: '2. Kat HIIT & 3. Kat Fitness',
				focus: 'Esneklik & Sprint',
				trainer: 'Mert Yılmaz — Güç, Kondisyon & HIIT',
				desc: 'Diz sakatlıklarını önleyen, sprint performansını ve arka zincir gücünü artıran kaslar.',
				exercises: [
					['Romanian Deadlift (RDL)', '4 × 10'],
					['Lying Leg Curl', '3 × 12'],
					['Nordic Hamstring & Mobilite', '3 × 8'],
				],
			},
		};

		const sideBtns = Array.from(root.querySelectorAll('[data-body-side]'));
		const svgs = Array.from(root.querySelectorAll('[data-body-svg]'));
		const zones = Array.from(root.querySelectorAll('[data-muscle]'));
		const pillsWrap = root.querySelector('[data-muscle-pills]');

		const elTitle = root.querySelector('[data-m-title]');
		const elDesc = root.querySelector('[data-m-desc]');
		const elDiff = root.querySelector('[data-m-difficulty]');
		const elLoc = root.querySelector('[data-m-location]');
		const elFocus = root.querySelector('[data-m-focus]');
		const elTrainer = root.querySelector('[data-m-trainer]');
		const elExList = root.querySelector('[data-m-exercises]');
		const elCta = root.querySelector('[data-m-cta]');

		let activeSide = 'front';
		let activeMuscle = 'gogus';

		function renderPills() {
			if (!pillsWrap) {
				return;
			}
			pillsWrap.innerHTML = '';
			Object.keys(muscles).forEach(function (key) {
				if (muscles[key].side !== activeSide) {
					return;
				}
				const btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'filter-pill' + (key === activeMuscle ? ' is-active' : '');
				btn.textContent = muscles[key].short;
				btn.setAttribute('aria-pressed', String(key === activeMuscle));
				btn.addEventListener('click', function () {
					selectMuscle(key);
				});
				pillsWrap.appendChild(btn);
			});
		}

		function selectMuscle(key) {
			const data = muscles[key];
			if (!data) {
				return;
			}
			activeMuscle = key;
			if (data.side !== activeSide) {
				setSide(data.side, false);
			}

			zones.forEach(function (z) {
				z.classList.toggle('is-active', z.getAttribute('data-muscle') === key);
			});

			if (elTitle) elTitle.textContent = data.name;
			if (elDesc) elDesc.textContent = data.desc;
			if (elDiff) elDiff.textContent = data.difficulty;
			if (elLoc) elLoc.textContent = data.location;
			if (elFocus) elFocus.textContent = data.focus;
			if (elTrainer) elTrainer.textContent = data.trainer;
			if (elCta) elCta.href = (root.getAttribute('data-pt-url') || urls.pt) + '#pt-randevu';

			if (elExList) {
				elExList.innerHTML = '';
				data.exercises.forEach(function (pair) {
					const li = document.createElement('li');
					const strong = document.createElement('strong');
					strong.textContent = pair[0];
					const span = document.createElement('span');
					span.className = 'pill pill--soft';
					span.textContent = pair[1];
					li.appendChild(strong);
					li.appendChild(span);
					elExList.appendChild(li);
				});
			}

			renderPills();
		}

		function setSide(side, pickDefault) {
			activeSide = side;
			sideBtns.forEach(function (btn) {
				const active = btn.getAttribute('data-body-side') === side;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-pressed', String(active));
			});
			svgs.forEach(function (svg) {
				svg.hidden = svg.getAttribute('data-body-svg') !== side;
			});
			if (pickDefault) {
				selectMuscle(side === 'front' ? 'gogus' : 'sirt');
			} else {
				renderPills();
			}
		}

		sideBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setSide(btn.getAttribute('data-body-side') || 'front', true);
			});
		});

		zones.forEach(function (zone) {
			const key = zone.getAttribute('data-muscle');
			zone.addEventListener('click', function () {
				selectMuscle(key);
			});
			zone.addEventListener('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					selectMuscle(key);
				}
			});
		});

		selectMuscle('gogus');
	}

	/* ========================================================================
	   2. TÜRKÇE SESLİ KOMUT ASİSTANI (Web Speech Recognition tr-TR)
	   ======================================================================== */
	function initVoiceAssistant() {
		const openBtn = document.querySelector('[data-voice-open]');
		const palette = document.getElementById('cherry-voice-palette');
		if (!openBtn || !palette) {
			return;
		}

		const closeBtn = palette.querySelector('[data-voice-close]');
		const listenBtn = palette.querySelector('[data-voice-listen]');
		const btnLabel = palette.querySelector('[data-voice-btn-label]');
		const statusEl = palette.querySelector('[data-voice-status]');
		const chips = Array.from(palette.querySelectorAll('[data-voice-cmd]'));

		const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
		let recognition = null;
		let isOpen = false;
		let isListening = false;

		function setPaletteOpen(next) {
			isOpen = next;
			palette.hidden = !next;
			palette.classList.toggle('is-open', next);
			palette.setAttribute('aria-hidden', String(!next));
			openBtn.setAttribute('aria-expanded', String(next));
			if (!next && recognition && isListening) {
				try {
					recognition.stop();
				} catch (e) {
					// Yoksay.
				}
			}
			if (next && listenBtn) {
				listenBtn.focus();
			}
		}

		function setListeningState(active) {
			isListening = active;
			if (listenBtn) {
				listenBtn.classList.toggle('is-listening', active);
				listenBtn.setAttribute('aria-pressed', String(active));
			}
			if (btnLabel) {
				btnLabel.textContent = active ? 'Dinleniyor… (Durdur)' : 'Dinlemeyi Başlat';
			}
		}

		function scrollToOrGo(hashId, fallbackUrl) {
			const target = document.getElementById(hashId);
			if (target) {
				setPaletteOpen(false);
				target.scrollIntoView({ behavior: isMotionDisabled() ? 'auto' : 'smooth', block: 'start' });
				return;
			}
			window.location.href = (fallbackUrl || urls.home) + '#' + hashId;
		}

		function runCommand(rawText) {
			const text = String(rawText || '').toLocaleLowerCase('tr-TR').trim();
			if (!text) {
				return;
			}
			if (statusEl) {
				statusEl.textContent = 'Algılanan komut: “' + rawText + '”';
			}

			if (text.includes('harita') || text.includes('3d')) {
				scrollToOrGo('cherry-map-3d-section', urls.home);
			} else if (text.includes('kalori') || text.includes('vki')) {
				scrollToOrGo('kalori-vki-hesaplayici', urls.home);
			} else if (text.includes('gece') || text.includes('gündüz')) {
				const lightBtn = document.querySelector('[data-map-lighting]');
				if (lightBtn) {
					lightBtn.click();
					scrollToOrGo('cherry-map-3d-section', urls.home);
				} else {
					window.location.href = urls.home + '#cherry-map-3d-section';
				}
			} else if (text.includes('randevu') || text.includes('pt')) {
				window.location.href = urls.pt;
			} else if (text.includes('antrenör') || text.includes('eğitmen')) {
				window.location.href = urls.antrenorler;
			} else if (text.includes('salon') || text.includes('kirala')) {
				window.location.href = urls.salonlar;
			} else if (text.includes('üyelik') || text.includes('paket')) {
				window.location.href = urls.uyelik;
			} else if (text.includes('panel') || text.includes('kart')) {
				window.location.href = urls.panel;
			} else if (statusEl) {
				statusEl.textContent = '“' + rawText + '” anlaşılamadı. “3D Harita”, “Randevu Al” veya “Kalori” deneyin.';
			}
		}

		openBtn.addEventListener('click', function () {
			setPaletteOpen(!isOpen);
		});

		if (closeBtn) {
			closeBtn.addEventListener('click', function () {
				setPaletteOpen(false);
				openBtn.focus();
			});
		}

		document.addEventListener('keydown', function (e) {
			if (isOpen && e.key === 'Escape') {
				setPaletteOpen(false);
				openBtn.focus();
			}
		});

		chips.forEach(function (chip) {
			chip.addEventListener('click', function () {
				playBeep(740, 0.08, 0.06);
				runCommand(chip.getAttribute('data-voice-cmd') || chip.textContent);
			});
		});

		if (listenBtn) {
			listenBtn.addEventListener('click', function () {
				if (!SpeechRec) {
					if (statusEl) {
						statusEl.textContent = 'Tarayıcınız mikrofon tanımayı desteklemiyor; aşağıdaki hızlı komutları tıklayabilirsiniz.';
					}
					return;
				}
				if (isListening && recognition) {
					recognition.stop();
					return;
				}
				recognition = new SpeechRec();
				recognition.lang = 'tr-TR';
				recognition.interimResults = false;
				recognition.maxAlternatives = 1;

				recognition.onstart = function () {
					setListeningState(true);
					playBeep(620, 0.1, 0.07);
					if (statusEl) {
						statusEl.textContent = 'Sizi dinliyorum… Örn: “3D Harita” veya “Randevu Al”';
					}
				};
				recognition.onresult = function (event) {
					const transcript = event.results && event.results[0] && event.results[0][0] ? event.results[0][0].transcript : '';
					runCommand(transcript);
				};
				recognition.onerror = function () {
					setListeningState(false);
					if (statusEl) {
						statusEl.textContent = 'Mikrofon erişimi sağlanamadı. Hızlı komut butonlarını kullanabilirsiniz.';
					}
				};
				recognition.onend = function () {
					setListeningState(false);
				};
				recognition.start();
			});
		}
	}

	/* ========================================================================
	   3. KİRAZ KAFE — KENDİ SMOOTHIE'Nİ TASARLA
	   ======================================================================== */
	function initSmoothieBuilder() {
		const root = document.querySelector('[data-smoothie-builder]');
		if (!root) {
			return;
		}

		const bases = {
			kiraz: { name: 'Taze Kiraz Suyu', color: '#EA3323', kcal: 110, prot: 1, carb: 26, price: 85 },
			badem: { name: 'Badem Sütü', color: '#E8DCC4', kcal: 65, prot: 2, carb: 6, price: 80 },
			yaban: { name: 'Yaban Mersini & Yoğurt', color: '#FFB7C5', kcal: 135, prot: 7, carb: 20, price: 95 },
		};
		const proteins = {
			whey: { name: 'Vanilya Whey', color: '#F6EFE2', kcal: 120, prot: 25, carb: 3, price: 55 },
			vegan: { name: 'Vegan Bezelye', color: '#D7E8D0', kcal: 115, prot: 22, carb: 4, price: 60 },
			kolajen: { name: 'Kolajen Peptit', color: '#FFE4EA', kcal: 80, prot: 18, carb: 0, price: 65 },
		};
		const extras = {
			chia: { name: 'Chia Tohumu', color: '#5C242E', kcal: 60, prot: 3, carb: 5, price: 20 },
			yulaf: { name: 'Yulaf Ezmesi', color: '#E8DCC4', kcal: 95, prot: 4, carb: 16, price: 18 },
			fistik: { name: 'Fıstık Ezmesi', color: '#C68B59', kcal: 120, prot: 5, carb: 4, price: 28 },
			muz: { name: 'Taze Muz', color: '#FFE08A', kcal: 90, prot: 1, carb: 22, price: 22 },
			kakao: { name: 'Bitter Kakao', color: '#4A1D24', kcal: 45, prot: 2, carb: 6, price: 20 },
		};

		let selectedBase = 'kiraz';
		let selectedProt = 'whey';
		const selectedExtras = new Set(['chia', 'muz']);

		const baseBtns = Array.from(root.querySelectorAll('[data-sm-base]'));
		const protBtns = Array.from(root.querySelectorAll('[data-sm-protein]'));
		const extraBtns = Array.from(root.querySelectorAll('[data-sm-extra]'));
		const orderBtn = root.querySelector('[data-smoothie-order]');
		const feedback = root.querySelector('[data-smoothie-feedback]');

		const layerBase = root.querySelector('#sm-layer-base');
		const layerProt = root.querySelector('#sm-layer-protein');
		const layerExtra = root.querySelector('#sm-layer-extra');

		const elKcal = root.querySelector('[data-sm-kcal]');
		const elProt = root.querySelector('[data-sm-prot]');
		const elCarb = root.querySelector('[data-sm-carb]');
		const elPrice = root.querySelector('[data-sm-price]');

		function updateCup() {
			const b = bases[selectedBase];
			const p = proteins[selectedProt];
			let kcal = b.kcal + p.kcal;
			let prot = b.prot + p.prot;
			let carb = b.carb + p.carb;
			let price = b.price + p.price;
			let lastExtraColor = '#FFB7C5';

			selectedExtras.forEach(function (k) {
				const ex = extras[k];
				if (ex) {
					kcal += ex.kcal;
					prot += ex.prot;
					carb += ex.carb;
					price += ex.price;
					lastExtraColor = ex.color;
				}
			});

			const extraCount = selectedExtras.size;
			const extraH = extraCount === 0 ? 0 : Math.min(54, 16 + extraCount * 8);
			const protH = 44;
			const baseH = Math.max(92, 180 - protH - extraH);

			const baseY = 276 - baseH;
			const protY = baseY - protH;
			const extraY = protY - extraH;

			if (layerBase) {
				layerBase.setAttribute('fill', b.color);
				layerBase.setAttribute('y', String(baseY));
				layerBase.setAttribute('height', String(baseH + 4));
			}
			if (layerProt) {
				layerProt.setAttribute('fill', p.color);
				layerProt.setAttribute('y', String(protY));
				layerProt.setAttribute('height', String(protH + 2));
			}
			if (layerExtra) {
				layerExtra.setAttribute('fill', lastExtraColor);
				layerExtra.setAttribute('y', String(extraY));
				layerExtra.setAttribute('height', String(extraH + 2));
			}

			if (elKcal) elKcal.textContent = kcal + ' kcal';
			if (elProt) elProt.textContent = prot + ' g';
			if (elCarb) elCarb.textContent = carb + ' g';
			if (elPrice) elPrice.textContent = '₺' + price;
		}

		baseBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				selectedBase = btn.getAttribute('data-sm-base') || 'kiraz';
				baseBtns.forEach(function (b) {
					const a = b === btn;
					b.classList.toggle('is-active', a);
					b.setAttribute('aria-pressed', String(a));
				});
				updateCup();
			});
		});

		protBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				selectedProt = btn.getAttribute('data-sm-protein') || 'whey';
				protBtns.forEach(function (b) {
					const a = b === btn;
					b.classList.toggle('is-active', a);
					b.setAttribute('aria-pressed', String(a));
				});
				updateCup();
			});
		});

		extraBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const k = btn.getAttribute('data-sm-extra');
				if (selectedExtras.has(k)) {
					selectedExtras.delete(k);
				} else {
					selectedExtras.add(k);
				}
				const active = selectedExtras.has(k);
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-pressed', String(active));
				updateCup();
			});
		});

		if (orderBtn) {
			orderBtn.addEventListener('click', function () {
				const ajax = window.cherryAjax || {};
				const ajaxUrl = ajax.ajaxUrl || '';
				const nonce = ajax.nonce || '';

				if (!ajax.isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal("Kiraz Kafe'den sipariş verebilmek için giriş yapmalısınız.");
					}
					return;
				}

				if (!ajaxUrl) {
					return;
				}

				const origHtml = orderBtn.innerHTML;

				function renderOrderCard(data) {
					if (!feedback) {
						return;
					}
					feedback.innerHTML = '';
					const card = document.createElement('div');
					card.className = 'smoothie-receipt';
					card.setAttribute('role', 'status');

					const top = document.createElement('div');
					top.className = 'smoothie-receipt__top';
					const badge = document.createElement('strong');
					badge.className = 'smoothie-receipt__code';
					badge.textContent = data.order_code || 'KAFE-0000';
					const tag = document.createElement('span');
					tag.className = 'status-badge status-badge--ok';
					tag.textContent = 'Hazırlanıyor';
					top.appendChild(badge);
					top.appendChild(tag);

					const title = document.createElement('p');
					title.className = 'smoothie-receipt__title';
					title.textContent = (data.customer_name || 'Üye') + ' · ' + (data.ingredients || '');

					const meta = document.createElement('p');
					meta.className = 'smoothie-receipt__meta';
					meta.textContent =
						(data.calories || 0) +
						' kcal · ' +
						(data.protein || 0) +
						'g Protein · ' +
						(data.total_price_fmt || '') +
						' — 3. Kat Kiraz Kafe barında hazır olacak!';

					card.appendChild(top);
					card.appendChild(title);
					card.appendChild(meta);
					feedback.appendChild(card);
				}

				orderBtn.disabled = true;
				orderBtn.textContent = 'Sipariş İletiliyor…';

				const fd = new FormData();
				fd.append('action', 'cherry_order_smoothie');
				fd.append('nonce', nonce);
				fd.append('base', selectedBase);
				fd.append('protein', selectedProt);
				fd.append('extras', Array.from(selectedExtras).join(','));

				fetch(ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: fd,
				})
					.then(function (r) {
						return r.json();
					})
					.then(function (res) {
						if (res && res.data && res.data.code === 'auth_required') {
							if (typeof window.cherryShowAuthModal === 'function') {
								window.cherryShowAuthModal("Kiraz Kafe'den sipariş verebilmek için giriş yapmalısınız.");
							}
							return;
						}
						if (res && res.success && res.data) {
							renderOrderCard(res.data);
							playBeep(880, 0.14, 0.08);
							if (typeof window.triggerCherryBurst === 'function') {
								window.triggerCherryBurst();
							}
						} else if (feedback) {
							feedback.innerHTML = '';
							const alert = document.createElement('div');
							alert.className = 'alert alert--error';
							alert.setAttribute('role', 'alert');
							const body = document.createElement('div');
							body.className = 'alert__body';
							const msg = document.createElement('p');
							msg.textContent = (res && res.data && res.data.message) || 'Sipariş gönderilemedi. Lütfen tekrar deneyin.';
							body.appendChild(msg);
							alert.appendChild(body);
							feedback.appendChild(alert);
						}
					})
					.catch(function () {
						if (feedback) {
							feedback.innerHTML = '';
							const alert = document.createElement('div');
							alert.className = 'alert alert--error';
							alert.setAttribute('role', 'alert');
							const body = document.createElement('div');
							body.className = 'alert__body';
							const msg = document.createElement('p');
							msg.textContent = 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.';
							body.appendChild(msg);
							alert.appendChild(body);
							feedback.appendChild(alert);
						}
					})
					.finally(function () {
						orderBtn.disabled = false;
						orderBtn.innerHTML = origHtml;
					});
			});
		}

		updateCup();
	}

	/* ========================================================================
	   4. CANLI HIIT & TABATA ZAMANLAYICI (Üye Paneli)
	   ======================================================================== */
	function initHiitTimer() {
		const root = document.querySelector('[data-hiit-timer]');
		if (!root) {
			return;
		}

		const presetBtns = Array.from(root.querySelectorAll('[data-hiit-preset]'));
		const ring = root.querySelector('[data-hiit-progress]');
		const phaseEl = root.querySelector('[data-hiit-phase]');
		const timeEl = root.querySelector('[data-hiit-time]');
		const roundEl = root.querySelector('[data-hiit-round]');
		const voiceCheck = root.querySelector('[data-hiit-voice]');
		const toggleBtn = root.querySelector('[data-hiit-toggle]');
		const toggleLabel = root.querySelector('[data-hiit-toggle-label]');
		const resetBtn = root.querySelector('[data-hiit-reset]');

		const CIRCUMFERENCE = 2 * Math.PI * 86;
		if (ring) {
			ring.style.strokeDasharray = CIRCUMFERENCE.toFixed(2);
			ring.style.strokeDashoffset = '0';
		}

		let workSec = 20;
		let restSec = 10;
		let totalRounds = 8;
		let currentRound = 1;
		let isWork = true;
		let remaining = workSec;
		let running = false;
		let timerId = null;

		function cueVoice(msg) {
			if (voiceCheck && voiceCheck.checked) {
				speakTr(msg);
			}
		}

		function renderTimer() {
			const phaseDur = isWork ? workSec : restSec;
			const ratio = phaseDur > 0 ? remaining / phaseDur : 0;
			if (ring) {
				ring.style.strokeDashoffset = (CIRCUMFERENCE * (1 - ratio)).toFixed(2);
				ring.classList.toggle('is-rest', !isWork && running);
			}
			if (timeEl) {
				timeEl.textContent = String(remaining);
			}
			if (roundEl) {
				roundEl.textContent = 'Tur ' + currentRound + ' / ' + totalRounds;
			}
			if (phaseEl) {
				if (!running && currentRound === 1 && remaining === workSec && isWork) {
					phaseEl.textContent = 'HAZIR';
					phaseEl.className = 'hiit-phase';
				} else if (isWork) {
					phaseEl.textContent = 'ANTRENMAN!';
					phaseEl.className = 'hiit-phase is-work';
				} else {
					phaseEl.textContent = 'DİNLENME';
					phaseEl.className = 'hiit-phase is-rest';
				}
			}
			if (toggleLabel) {
				toggleLabel.textContent = running ? 'Duraklat' : 'Başlat';
			}
		}

		function stopInterval() {
			if (timerId) {
				window.clearInterval(timerId);
				timerId = null;
			}
			running = false;
			renderTimer();
		}

		function resetTimer() {
			stopInterval();
			currentRound = 1;
			isWork = true;
			remaining = workSec;
			renderTimer();
		}

		function completeSession() {
			stopInterval();
			if (phaseEl) {
				phaseEl.textContent = 'TAMAMLANDI!';
				phaseEl.className = 'hiit-phase is-work';
			}
			if (timeEl) {
				timeEl.textContent = '0';
			}
			playBeep(987, 0.25, 0.12);
			cueVoice('Tebrikler, antrenman tamamlandı!');
			if (typeof window.triggerCherryBurst === 'function') {
				window.triggerCherryBurst();
			}
			document.dispatchEvent(new CustomEvent('cherry:xp', { detail: { xp: 50, badge: 'hiit_ustasi' } }));
		}

		function tick() {
			remaining -= 1;
			if (remaining > 0 && remaining <= 3) {
				playBeep(520, 0.09, 0.08);
			}
			if (remaining <= 0) {
				if (isWork) {
					if (currentRound >= totalRounds) {
						completeSession();
						return;
					}
					isWork = false;
					remaining = restSec;
					playBeep(440, 0.16, 0.09);
					cueVoice('Dinlen!');
				} else {
					currentRound += 1;
					isWork = true;
					remaining = workSec;
					playBeep(880, 0.16, 0.1);
					cueVoice('Başla!');
				}
			}
			renderTimer();
		}

		presetBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				presetBtns.forEach(function (b) {
					const a = b === btn;
					b.classList.toggle('is-active', a);
					b.setAttribute('aria-pressed', String(a));
				});
				workSec = Number(btn.getAttribute('data-work')) || 20;
				restSec = Number(btn.getAttribute('data-rest')) || 10;
				totalRounds = Number(btn.getAttribute('data-rounds')) || 8;
				resetTimer();
			});
		});

		if (toggleBtn) {
			toggleBtn.addEventListener('click', function () {
				if (running) {
					stopInterval();
					return;
				}
				if (remaining <= 0) {
					currentRound = 1;
					isWork = true;
					remaining = workSec;
				}
				running = true;
				playBeep(880, 0.14, 0.09);
				cueVoice(isWork ? 'Başla!' : 'Dinlen!');
				renderTimer();
				timerId = window.setInterval(tick, 1000);
			});
		}

		if (resetBtn) {
			resetBtn.addEventListener('click', resetTimer);
		}

		renderTimer();
	}

	/* ========================================================================
	   5. KİRAZ PUAN, ROZETLER & 28 GÜNLÜK AKTİVİTE HARİTASI (Üye Paneli)
	   ======================================================================== */
	function initGamification() {
		const root = document.querySelector('[data-gamification]');
		if (!root) {
			return;
		}

		const uid = root.getAttribute('data-user-id') || String(cfg.userId || 0);
		const STORAGE_KEY = 'cherryGamify_u' + uid;
		const hasBooking = root.getAttribute('data-has-booking') === '1';
		const hasQr = root.getAttribute('data-has-qr') === '1';

		const xpEl = root.querySelector('[data-gm-xp]');
		const rankEl = root.querySelector('[data-gm-rank]');
		const nextEl = root.querySelector('[data-gm-next]');
		const streakEl = root.querySelector('[data-gm-streak]');
		const barEl = root.querySelector('[data-gm-bar]');
		const heatmapEl = root.querySelector('[data-gm-heatmap]');
		const logBtn = root.querySelector('[data-log-workout]');
		const badgeTiles = Array.from(root.querySelectorAll('[data-badge]'));

		function buildDefaultDays() {
			// Zengin ve gerçekçi 28 günlük başlangıç deseni
			const seed = [0, 1, 2, 0, 1, 3, 1, 0, 2, 1, 0, 1, 2, 2, 0, 1, 3, 2, 0, 1, 1, 2, 0, 1, 2, 3, 2, 1];
			return seed.slice();
		}

		function loadState() {
			try {
				const raw = localStorage.getItem(STORAGE_KEY);
				if (raw) {
					const parsed = JSON.parse(raw);
					if (parsed && Array.isArray(parsed.days) && parsed.days.length === 28) {
						return parsed;
					}
				}
			} catch (e) {
				// Varsayılan yüklenir.
			}
			return {
				xp: 320,
				streak: 5,
				days: buildDefaultDays(),
				badges: {
					ilk_randevu: hasBooking,
					hiit_ustasi: false,
					erken_kus: true,
					qr_uye: hasQr,
					seri_7: false,
				},
			};
		}

		function saveState(st) {
			try {
				localStorage.setItem(STORAGE_KEY, JSON.stringify(st));
			} catch (e) {
				// Yoksay.
			}
		}

		const state = loadState();
		if (hasBooking) state.badges.ilk_randevu = true;
		if (hasQr) state.badges.qr_uye = true;

		function render() {
			if (state.streak >= 7) {
				state.badges.seri_7 = true;
			}
			let rank = 'Kiraz Çiçeği';
			let nextGoal = 250;
			let floorXp = 0;
			if (state.xp >= 600) {
				rank = 'Kiraz Şampiyonu';
				nextGoal = 1000;
				floorXp = 600;
			} else if (state.xp >= 250) {
				rank = 'Kiraz Savaşçısı';
				nextGoal = 600;
				floorXp = 250;
			}

			const ratio = Math.min(1, Math.max(0.06, (state.xp - floorXp) / (nextGoal - floorXp)));
			if (xpEl) xpEl.textContent = state.xp + ' Kiraz Puan';
			if (rankEl) rankEl.textContent = rank;
			if (nextEl) nextEl.textContent = state.xp >= 1000 ? 'Maksimum Zirve!' : 'Sonraki seviye: ' + nextGoal + ' Puan';
			if (streakEl) streakEl.textContent = state.streak + ' Günlük Seri';
			if (barEl) barEl.style.transform = 'scaleX(' + ratio.toFixed(3) + ')';

			badgeTiles.forEach(function (tile) {
				const key = tile.getAttribute('data-badge');
				tile.classList.toggle('is-unlocked', Boolean(state.badges[key]));
			});

			if (heatmapEl) {
				heatmapEl.innerHTML = '';
				const now = new Date();
				for (let i = 0; i < 28; i++) {
					const d = new Date(now.getTime() - (27 - i) * 86400000);
					const dd = String(d.getDate()).padStart(2, '0');
					const mm = String(d.getMonth() + 1).padStart(2, '0');
					const lvl = Math.min(3, Math.max(0, Number(state.days[i]) || 0));
					const cell = document.createElement('span');
					cell.className = 'hm-cell hm-lvl-' + lvl + (i === 27 ? ' is-today' : '');
					cell.setAttribute('role', 'gridcell');
					cell.setAttribute('title', dd + '.' + mm + '.' + d.getFullYear() + ' — ' + (lvl === 0 ? 'Dinlenme günü' : lvl + ' antrenman'));
					cell.setAttribute('aria-label', cell.getAttribute('title'));
					heatmapEl.appendChild(cell);
				}
			}

			saveState(state);
		}

		if (logBtn) {
			logBtn.addEventListener('click', function () {
				state.xp += 25;
				state.streak += 1;
				state.days[27] = Math.min(3, (Number(state.days[27]) || 0) + 1);
				if (new Date().getHours() < 10) {
					state.badges.erken_kus = true;
				}
				render();
				playBeep(784, 0.14, 0.08);
				if (typeof window.triggerCherryBurst === 'function') {
					window.triggerCherryBurst();
				}
			});
		}

		document.addEventListener('cherry:xp', function (event) {
			const detail = (event && event.detail) || {};
			state.xp += Number(detail.xp) || 0;
			if (detail.badge) {
				state.badges[detail.badge] = true;
			}
			state.days[27] = Math.min(3, (Number(state.days[27]) || 0) + 1);
			render();
		});

		render();
	}

	function bootNextGen() {
		const feat = (cfg && cfg.features) || {};
		const modules = [];
		if (feat.muscleGuide !== false) {
			modules.push(initMuscleExplorer);
		}
		if (feat.voiceCmd !== false) {
			modules.push(initVoiceAssistant);
		}
		if (feat.smoothie !== false) {
			modules.push(initSmoothieBuilder);
		}
		modules.push(initHiitTimer, initGamification);

		modules.forEach(function (fn) {
			try {
				fn();
			} catch (err) {
				console.error('Cherry NextGen hatası:', err);
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', bootNextGen);
	} else {
		bootNextGen();
	}
})();
