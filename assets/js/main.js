/**
 * Cherry Sports — İstemci Tarafı Etkileşimler
 *
 * - Duyarlı mobil çekmece menü (<= 1180px) + odak tuzağı + Escape
 * - Yapışkan header kaydırma durumu
 * - GPU Scroll Reveal (IntersectionObserver)
 * - WCAG 2.1 AA+ Erişilebilirlik Araç Çubuğu (localStorage kalıcı)
 * - Türkçe istemci tarafı form doğrulama & şifre görünürlüğü
 *
 * @package CherrySports
 */
(function () {
	'use strict';

	const cfg = window.cherrySports || {};
	const i18n = Object.assign(
		{
			required: 'Bu alan zorunludur.',
			email: 'Lütfen geçerli bir e-posta adresi girin.',
			tooShort: 'Bu alan en az %d karakter olmalıdır.',
			pattern: 'Lütfen geçerli bir değer girin.',
			checkbox: 'Devam etmek için bu kutuyu işaretlemelisiniz.',
			mismatch: 'Şifreler birbiriyle eşleşmiyor.',
			menuOpen: 'Menüyü aç',
			menuClose: 'Menüyü kapat',
			showPass: 'Şifreyi göster',
			hidePass: 'Şifreyi gizle',
			a11yOpen: 'Erişilebilirlik araçlarını aç',
			a11yClose: 'Erişilebilirlik araçlarını kapat',
			on: 'açıldı',
			off: 'kapatıldı',
			fontSize: 'Yazı boyutu',
			reset: 'Erişilebilirlik ayarları sıfırlandı.',
		},
		cfg.i18n || {}
	);

	const html = document.documentElement;
	const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
	const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

	function getFocusable(container) {
		return Array.from(container.querySelectorAll(FOCUSABLE)).filter(function (el) {
			return el.offsetParent !== null || getComputedStyle(el).position === 'fixed';
		});
	}

	function trapFocus(container, event) {
		if (event.key !== 'Tab') {
			return;
		}
		const items = getFocusable(container);
		if (!items.length) {
			return;
		}
		const first = items[0];
		const last = items[items.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	}

	/* ------------------------------------------------------------------------
	   1. Yapışkan Header Scroll Durumu & Üst İlerleme Çubuğu
	   ------------------------------------------------------------------------ */
	function initStickyHeader() {
		const header = document.getElementById('site-header');
		const progressBar = document.querySelector('[data-scroll-progress]');
		if (!header && !progressBar) {
			return;
		}
		let ticking = false;
		const update = function () {
			const scrollY = window.scrollY || window.pageYOffset || 0;
			if (header) {
				header.classList.toggle('is-scrolled', scrollY > 12);
			}
			if (progressBar) {
				const docH = document.documentElement.scrollHeight - window.innerHeight;
				const ratio = docH > 0 ? Math.min(1, Math.max(0, scrollY / docH)) : 0;
				progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
			}
			ticking = false;
		};
		update();
		window.addEventListener(
			'scroll',
			function () {
				if (!ticking) {
					ticking = true;
					window.requestAnimationFrame(update);
				}
			},
			{ passive: true }
		);
		window.addEventListener('resize', update, { passive: true });
	}

	/* ------------------------------------------------------------------------
	   2. Mobil Çekmece Menü (<= 1180px)
	   ------------------------------------------------------------------------ */
	function initMobileNav() {
		const toggle = document.querySelector('.nav-toggle');
		const nav = document.getElementById('primary-nav');
		const overlay = document.querySelector('[data-nav-overlay]');
		if (!toggle || !nav) {
			return;
		}

		const desktopMq = window.matchMedia('(min-width: 1181px)');
		let isOpen = false;

		function setOpen(next, restoreFocus) {
			if (isOpen === next) {
				return;
			}
			isOpen = next;
			toggle.setAttribute('aria-expanded', String(next));
			toggle.setAttribute('aria-label', next ? i18n.menuClose : i18n.menuOpen);
			nav.classList.toggle('is-open', next);
			if (overlay) {
				overlay.classList.toggle('is-open', next);
			}
			document.body.classList.toggle('nav-open', next);

			if (next) {
				const firstLink = nav.querySelector('a, button');
				if (firstLink) {
					firstLink.focus();
				}
			} else if (restoreFocus) {
				toggle.focus();
			}
		}

		toggle.addEventListener('click', function () {
			setOpen(!isOpen, false);
		});

		if (overlay) {
			overlay.addEventListener('click', function () {
				setOpen(false, true);
			});
		}

		nav.addEventListener('keydown', function (event) {
			if (!isOpen) {
				return;
			}
			if (event.key === 'Escape') {
				event.preventDefault();
				setOpen(false, true);
				return;
			}
			trapFocus(nav, event);
		});

		document.addEventListener('keydown', function (event) {
			if (isOpen && event.key === 'Escape') {
				setOpen(false, true);
			}
		});

		nav.addEventListener('click', function (event) {
			if (isOpen && event.target.closest('a')) {
				setOpen(false, false);
			}
		});

		const onResize = function (e) {
			if (e.matches && isOpen) {
				setOpen(false, false);
			}
		};
		if (desktopMq.addEventListener) {
			desktopMq.addEventListener('change', onResize);
		}
	}

	/* ------------------------------------------------------------------------
	   2B. Üst Navbar Kullanıcı Açılır Menüsü (Dropdown) & Hızlı Test Giriş Dolumu
	   ------------------------------------------------------------------------ */
	function initUserDropdown() {
		const wrap = document.querySelector('[data-user-menu]');
		if (!wrap) {
			return;
		}
		const toggle = wrap.querySelector('[data-user-menu-toggle]');
		const menu = wrap.querySelector('[data-user-dropdown]');
		if (!toggle || !menu) {
			return;
		}

		let isOpen = false;

		function setOpen(next, restoreFocus) {
			if (isOpen === next) {
				return;
			}
			isOpen = next;
			menu.hidden = !next;
			wrap.classList.toggle('is-open', next);
			toggle.setAttribute('aria-expanded', String(next));
			if (!next && restoreFocus) {
				toggle.focus();
			}
		}

		toggle.addEventListener('click', function (event) {
			event.stopPropagation();
			setOpen(!isOpen, false);
		});

		document.addEventListener('click', function (event) {
			if (isOpen && !wrap.contains(event.target)) {
				setOpen(false, false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (isOpen && event.key === 'Escape') {
				event.preventDefault();
				setOpen(false, true);
			}
		});

		menu.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				setOpen(false, false);
			}
		});
	}

	function initDemoLoginFill() {
		const btns = document.querySelectorAll('[data-fill-login]');
		if (!btns.length) {
			return;
		}
		const logInput = document.getElementById('cs-log');
		const pwdInput = document.getElementById('cs-pwd');
		if (!logInput || !pwdInput) {
			return;
		}

		btns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				logInput.value = btn.getAttribute('data-fill-login') || '';
				pwdInput.value = btn.getAttribute('data-fill-pass') || '';
				logInput.dispatchEvent(new Event('input', { bubbles: true }));
				pwdInput.dispatchEvent(new Event('input', { bubbles: true }));
				const submit = logInput.form ? logInput.form.querySelector('button[type="submit"]') : null;
				if (submit) {
					submit.focus();
				}
			});
		});
	}

	/* ------------------------------------------------------------------------
	   3. GPU Scroll Reveal (IntersectionObserver)
	   ------------------------------------------------------------------------ */
	function initScrollReveal() {
		const targets = document.querySelectorAll('.reveal');
		if (!targets.length) {
			return;
		}

		const noMotion = reducedMotionQuery.matches || html.classList.contains('a11y-no-motion');
		if (noMotion || !('IntersectionObserver' in window)) {
			targets.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		const observer = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px 40px 0px', threshold: 0.01 }
		);

		targets.forEach(function (el) {
			observer.observe(el);
		});
	}

	/* ------------------------------------------------------------------------
	   4. WCAG 2.1 AA+ Erişilebilirlik Araç Çubuğu
	   ------------------------------------------------------------------------ */
	function initAccessibilityToolbar() {
		const root = document.getElementById('cherry-a11y');
		if (!root) {
			return;
		}

		const STORAGE_KEY = 'cherrySportsA11y';
		const FONT_LEVELS = [100, 115, 130];

		const toggleBtn = root.querySelector('.a11y__toggle');
		const panel = document.getElementById('cherry-a11y-panel');
		const closeBtn = root.querySelector('[data-a11y-close]');
		const fontOut = root.querySelector('[data-a11y-font-output]');
		const decBtn = root.querySelector('[data-a11y-action="font-dec"]');
		const incBtn = root.querySelector('[data-a11y-action="font-inc"]');
		const resetBtn = root.querySelector('[data-a11y-action="reset"]');
		const live = root.querySelector('[data-a11y-live]');
		const optionBtns = Array.from(root.querySelectorAll('[data-a11y-toggle]'));
		const rateBtns = Array.from(root.querySelectorAll('[data-tts-rate]'));

		const defaultState = {
			font: 0,
			contrast: false,
			readable: false,
			links: false,
			motion: false,
			tts: false,
			ttsRate: 1,
		};

		function loadState() {
			try {
				const raw = localStorage.getItem(STORAGE_KEY);
				if (!raw) {
					return Object.assign({}, defaultState);
				}
				const parsed = JSON.parse(raw);
				const parsedRate = Number(parsed.ttsRate);
				return {
					font: Math.min(2, Math.max(0, Number(parsed.font) || 0)),
					contrast: Boolean(parsed.contrast),
					readable: Boolean(parsed.readable),
					links: Boolean(parsed.links),
					motion: Boolean(parsed.motion),
					tts: Boolean(parsed.tts),
					ttsRate: parsedRate === 0.8 || parsedRate === 1 || parsedRate === 1.25 ? parsedRate : 1,
				};
			} catch (e) {
				return Object.assign({}, defaultState);
			}
		}

		// Web Speech API (tr-TR) — Görme Engelli Sesli Okuma Motoru
		const synth = 'speechSynthesis' in window ? window.speechSynthesis : null;
		let spokenEl = null;
		let hoverTimer = null;
		let lastHoverEl = null;
		const TTS_SELECTOR = 'h1, h2, h3, h4, p, a, button, label, .trainer-card, .hall-card, .package-card, .plan-card, .amenity-card, .occ-card, .stat, .map-float-label';

		function pickTurkishVoice() {
			if (!synth || !synth.getVoices) {
				return null;
			}
			const voices = synth.getVoices();
			for (let i = 0; i < voices.length; i++) {
				if (voices[i].lang && voices[i].lang.toLowerCase().indexOf('tr') === 0) {
					return voices[i];
				}
			}
			return null;
		}

		function clearSpokenHighlight() {
			if (spokenEl) {
				spokenEl.classList.remove('cherry-tts-speaking');
				spokenEl = null;
			}
		}

		function stopSpeech() {
			if (hoverTimer) {
				window.clearTimeout(hoverTimer);
				hoverTimer = null;
			}
			if (synth) {
				try {
					synth.cancel();
				} catch (e) {
					// Ses sentezi iptali yoksayıldı.
				}
			}
			clearSpokenHighlight();
		}

		function extractSpeechText(el) {
			if (!el) {
				return '';
			}
			const aria = el.getAttribute('aria-label');
			if (aria && aria.trim()) {
				return aria.trim();
			}
			if (el.tagName === 'IMG' && el.alt) {
				return el.alt.trim();
			}
			const raw = (el.innerText || el.textContent || '').replace(/\s+/g, ' ').trim();
			if (raw) {
				return raw.length > 260 ? raw.slice(0, 260) : raw;
			}
			const img = el.querySelector && el.querySelector('img[alt]');
			return img && img.alt ? img.alt.trim() : '';
		}

		function speakText(text, rate, el) {
			if (!synth || !text) {
				return;
			}
			try {
				synth.cancel();
				clearSpokenHighlight();

				const utter = new SpeechSynthesisUtterance(text);
				utter.lang = 'tr-TR';
				utter.rate = rate || 1;
				const trVoice = pickTurkishVoice();
				if (trVoice) {
					utter.voice = trVoice;
				}
				if (el) {
					spokenEl = el;
					el.classList.add('cherry-tts-speaking');
				}
				utter.onend = clearSpokenHighlight;
				utter.onerror = clearSpokenHighlight;
				synth.speak(utter);
			} catch (e) {
				clearSpokenHighlight();
			}
		}

		function saveState(state) {
			try {
				localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
			} catch (e) {
				// Depolama devre dışı olabilir.
			}
		}

		function announce(message) {
			if (!live) {
				return;
			}
			live.textContent = '';
			window.requestAnimationFrame(function () {
				live.textContent = message;
			});
		}

		function applyState(state) {
			html.classList.toggle('a11y-font-115', state.font === 1);
			html.classList.toggle('a11y-font-130', state.font === 2);
			html.classList.toggle('a11y-contrast', state.contrast);
			html.classList.toggle('a11y-readable', state.readable);
			html.classList.toggle('a11y-links', state.links);
			html.classList.toggle('a11y-no-motion', state.motion);
			document.body.classList.toggle('cherry-no-anim', state.motion);

			if (state.motion) {
				document.querySelectorAll('.reveal').forEach(function (el) {
					el.classList.add('is-visible');
				});
			}

			if (fontOut) {
				fontOut.textContent = '%' + FONT_LEVELS[state.font];
			}
			if (decBtn) {
				decBtn.disabled = state.font <= 0;
			}
			if (incBtn) {
				incBtn.disabled = state.font >= FONT_LEVELS.length - 1;
			}

			optionBtns.forEach(function (btn) {
				const key = btn.getAttribute('data-a11y-toggle');
				btn.setAttribute('aria-pressed', String(Boolean(state[key])));
			});

			rateBtns.forEach(function (btn) {
				const active = Number(btn.getAttribute('data-tts-rate')) === state.ttsRate;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-pressed', String(active));
			});
		}

		let state = loadState();
		applyState(state);

		let isOpen = false;

		function setPanelOpen(next, restoreFocus) {
			if (isOpen === next) {
				return;
			}
			isOpen = next;
			root.classList.toggle('is-open', next);
			if (toggleBtn) {
				toggleBtn.setAttribute('aria-expanded', String(next));
				toggleBtn.setAttribute('aria-label', next ? i18n.a11yClose : i18n.a11yOpen);
			}
			if (next && closeBtn) {
				closeBtn.focus();
			} else if (!next && restoreFocus && toggleBtn) {
				toggleBtn.focus();
			}
		}

		if (toggleBtn) {
			toggleBtn.addEventListener('click', function () {
				setPanelOpen(!isOpen, false);
			});
		}

		if (closeBtn) {
			closeBtn.addEventListener('click', function () {
				setPanelOpen(false, true);
			});
		}

		if (decBtn) {
			decBtn.addEventListener('click', function () {
				if (state.font > 0) {
					state.font -= 1;
					applyState(state);
					saveState(state);
					announce(i18n.fontSize + ' %' + FONT_LEVELS[state.font]);
				}
			});
		}

		if (incBtn) {
			incBtn.addEventListener('click', function () {
				if (state.font < FONT_LEVELS.length - 1) {
					state.font += 1;
					applyState(state);
					saveState(state);
					announce(i18n.fontSize + ' %' + FONT_LEVELS[state.font]);
				}
			});
		}

		optionBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const key = btn.getAttribute('data-a11y-toggle');
				if (!key || !(key in state)) {
					return;
				}
				state[key] = !state[key];
				applyState(state);
				saveState(state);
				if (key === 'tts') {
					const ttsMsg = state.tts ? 'Sesli okuma modu açıldı' : 'Sesli okuma modu kapatıldı';
					announce(ttsMsg + '.');
					stopSpeech();
					speakText(ttsMsg, state.ttsRate, null);
				} else {
					const label = btn.getAttribute('data-label') || key;
					announce(label + ' ' + (state[key] ? i18n.on : i18n.off) + '.');
				}
			});
		});

		rateBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const nextRate = Number(btn.getAttribute('data-tts-rate')) || 1;
				state.ttsRate = nextRate;
				applyState(state);
				saveState(state);
				announce('Okuma hızı ' + nextRate + 'x olarak ayarlandı.');
				if (state.tts) {
					speakText('Okuma hızı ' + nextRate + ' kat olarak ayarlandı.', state.ttsRate, null);
				}
			});
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				stopSpeech();
				state = Object.assign({}, defaultState);
				applyState(state);
				saveState(state);
				announce(i18n.reset);
			});
		}

		// Hover (220ms debounce) & Klavye Odak Sesli Okuma
		document.addEventListener('mouseover', function (event) {
			if (!state.tts || !synth) {
				return;
			}
			const target = event.target && event.target.closest ? event.target.closest(TTS_SELECTOR) : null;
			if (!target || target === lastHoverEl) {
				return;
			}
			lastHoverEl = target;
			if (hoverTimer) {
				window.clearTimeout(hoverTimer);
			}
			hoverTimer = window.setTimeout(function () {
				if (!state.tts) {
					return;
				}
				const text = extractSpeechText(target);
				if (text) {
					speakText(text, state.ttsRate, target);
				}
			}, 220);
		});

		document.addEventListener('mouseout', function (event) {
			if (lastHoverEl && event.target && !lastHoverEl.contains(event.relatedTarget)) {
				lastHoverEl = null;
				if (hoverTimer) {
					window.clearTimeout(hoverTimer);
					hoverTimer = null;
				}
			}
		});

		document.addEventListener('focusin', function (event) {
			if (!state.tts || !synth) {
				return;
			}
			const target = event.target && event.target.closest ? event.target.closest(TTS_SELECTOR) : null;
			if (!target) {
				return;
			}
			const text = extractSpeechText(target);
			if (text) {
				speakText(text, state.ttsRate, target);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				if (state.tts || (synth && synth.speaking)) {
					stopSpeech();
				}
			}
		});

		if (panel) {
			panel.addEventListener('keydown', function (event) {
				if (!isOpen) {
					return;
				}
				if (event.key === 'Escape') {
					event.preventDefault();
					setPanelOpen(false, true);
					return;
				}
				trapFocus(panel, event);
			});
		}

		document.addEventListener('click', function (event) {
			if (isOpen && !root.contains(event.target)) {
				setPanelOpen(false, false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (isOpen && event.key === 'Escape') {
				setPanelOpen(false, true);
			}
		});
	}

	/* ------------------------------------------------------------------------
	   5. Şifre Göster / Gizle & Türkçe İstemci Tarafı Form Doğrulama
	   ------------------------------------------------------------------------ */
	function initForms() {
		document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const targetId = btn.getAttribute('aria-controls');
				const input = targetId ? document.getElementById(targetId) : null;
				if (!input) {
					return;
				}
				const show = input.type === 'password';
				input.type = show ? 'text' : 'password';
				btn.setAttribute('aria-pressed', String(show));
				btn.setAttribute('aria-label', show ? i18n.hidePass : i18n.showPass);
			});
		});

		document.querySelectorAll('form[data-cherry-form]').forEach(function (form) {
			const inputs = Array.from(form.querySelectorAll('input, select, textarea'));

			function validateControl(el) {
				el.setCustomValidity('');

				const matchId = el.getAttribute('data-match');
				if (matchId) {
					const ref = document.getElementById(matchId);
					if (ref && el.value && el.value !== ref.value) {
						el.setCustomValidity(i18n.mismatch);
						return;
					}
				}

				if (el.validity.valid) {
					return;
				}

				if (el.validity.valueMissing) {
					el.setCustomValidity(el.type === 'checkbox' ? i18n.checkbox : i18n.required);
				} else if (el.validity.typeMismatch && el.type === 'email') {
					el.setCustomValidity(i18n.email);
				} else if (el.validity.tooShort) {
					el.setCustomValidity(i18n.tooShort.replace('%d', String(el.minLength)));
				} else if (el.validity.patternMismatch) {
					el.setCustomValidity(el.getAttribute('data-pattern-message') || i18n.pattern);
				}
			}

			inputs.forEach(function (el) {
				el.addEventListener('invalid', function () {
					validateControl(el);
					el.setAttribute('aria-invalid', 'true');
				});

				el.addEventListener('input', function () {
					validateControl(el);
					if (el.validity.valid) {
						el.removeAttribute('aria-invalid');
					}
					if (el.id) {
						const dependent = form.querySelector('[data-match="' + el.id + '"]');
						if (dependent && dependent.value) {
							validateControl(dependent);
						}
					}
				});

				el.addEventListener('change', function () {
					validateControl(el);
					if (el.validity.valid) {
						el.removeAttribute('aria-invalid');
					}
				});
			});

			form.addEventListener('submit', function (event) {
				inputs.forEach(validateControl);
				if (!form.checkValidity()) {
					event.preventDefault();
					const firstInvalid = form.querySelector(':invalid');
					if (firstInvalid) {
						firstInvalid.setAttribute('aria-invalid', 'true');
						firstInvalid.focus();
						firstInvalid.reportValidity();
					}
				}
			});
		});
	}

	/* ------------------------------------------------------------------------
	   6. Canlı Üye Sayacı (Scroll Count-Up)
	   ------------------------------------------------------------------------ */
	function initLiveCounters() {
		const nodes = document.querySelectorAll('[data-count-to]');
		if (!nodes.length) {
			return;
		}

		const formatter = new Intl.NumberFormat('tr-TR');
		const noMotion = reducedMotionQuery.matches || html.classList.contains('a11y-no-motion');

		function animateNode(el) {
			const target = Number(el.getAttribute('data-count-to')) || 0;
			const suffix = el.getAttribute('data-count-suffix') || '';

			if (noMotion || target <= 0) {
				el.textContent = formatter.format(target) + suffix;
				return;
			}

			const duration = 900;
			const start = performance.now();

			function step(now) {
				const progress = Math.min(1, (now - start) / duration);
				const eased = 1 - Math.pow(1 - progress, 3);
				el.textContent = formatter.format(Math.round(target * eased)) + suffix;
				if (progress < 1) {
					window.requestAnimationFrame(step);
				}
			}

			window.requestAnimationFrame(step);
		}

		if (noMotion || !('IntersectionObserver' in window)) {
			nodes.forEach(animateNode);
			return;
		}

		const observer = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						animateNode(entry.target);
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.25 }
		);

		nodes.forEach(function (el) {
			observer.observe(el);
		});
	}

	/* ------------------------------------------------------------------------
	   7. Akıllı Program Danışmanı (3 Adımlı Sihirbaz)
	   ------------------------------------------------------------------------ */
	function initProgramAdvisor() {
		const root = document.querySelector('[data-program-advisor]');
		if (!root) {
			return;
		}

		let payload = { bookingBaseUrl: '/pt-egitmenler/', packages: {}, trainers: {} };
		try {
			payload = Object.assign(payload, JSON.parse(root.getAttribute('data-advisor-data') || '{}'));
		} catch (e) {
			// Yedek değerler kullanılır.
		}

		const panels = Array.from(root.querySelectorAll('[data-advisor-step]'));
		const indicators = Array.from(root.querySelectorAll('[data-advisor-indicator]'));
		const resultBox = root.querySelector('[data-advisor-result]');
		const state = { goal: '', level: '', days: '' };

		function showStep(stepNum) {
			if (resultBox) {
				resultBox.hidden = true;
			}
			panels.forEach(function (panel) {
				const num = Number(panel.getAttribute('data-advisor-step'));
				panel.hidden = num !== stepNum;
				panel.classList.toggle('is-active', num === stepNum);
			});
			indicators.forEach(function (ind) {
				const num = Number(ind.getAttribute('data-advisor-indicator'));
				ind.classList.toggle('is-active', num === stepNum);
				ind.classList.toggle('is-done', num < stepNum);
			});
		}

		function pickRecommendation() {
			const pkgs = payload.packages || {};
			const trs = payload.trainers || {};
			let pkgKey = 'kiraz-baslangic-8-seans';
			let trKey = 'burak-demir';
			let summary = '';

			if (state.goal === 'pilates') {
				trKey = 'selin-kaya';
				pkgKey = state.days === '4' || state.level === 'ileri' ? 'kiraz-pro-16-seans' : 'grup-reformer-12-seans';
				summary = 'Postür düzeltme, core gücü ve sıkılaşma hedefin için Reformer Pilates odaklı planımız ideal.';
			} else if (state.goal === 'mobilite') {
				trKey = 'zeynep-arslan';
				pkgKey = state.level === 'baslangic' ? 'kiraz-baslangic-8-seans' : 'grup-reformer-12-seans';
				summary = 'Esneklik, nefes kontrolü ve eklem mobilitesi için Yoga & Mobilite uzmanımızla dengeli bir akış öneriyoruz.';
			} else if (state.goal === 'yag-yakimi') {
				trKey = 'mert-yilmaz';
				pkgKey = state.days === '4' || state.level === 'ileri' ? 'kiraz-pro-16-seans' : 'grup-hiit-enerji-10-seans';
				summary = 'Yüksek kalori yakımı ve kondisyon artışı için HIIT & Fonksiyonel Arena programımızla hızlı sonuç alabilirsin.';
			} else {
				trKey = 'burak-demir';
				pkgKey = state.days === '4' || state.level === 'ileri' ? 'kiraz-pro-16-seans' : 'kiraz-baslangic-8-seans';
				summary = 'Ölçülebilir güç ve kas kazanımı için birebir kişisel antrenörlük (PT) paketi en verimli seçimdir.';
			}

			const pkg = pkgs[pkgKey] || Object.values(pkgs)[0] || { id: 0, title: 'Kiraz Başlangıç 8 Seans', price: '₺9.600', session: '₺1.200', days: 'Haftada 3 gün' };
			const tr = trs[trKey] || Object.values(trs)[0] || { id: 0, name: 'Burak Demir', spec: 'Fonksiyonel Antrenman', url: '/antrenorler/' };

			const scheduleMap = {
				'2': 'Haftada 2 gün · 50 dk',
				'3': 'Haftada 3 gün · 55 dk',
				'4': 'Haftada 4+ gün · 60 dk',
			};

			const elPkg = root.querySelector('[data-res-package]');
			const elSum = root.querySelector('[data-res-summary]');
			const elTr = root.querySelector('[data-res-trainer]');
			const elPrice = root.querySelector('[data-res-price]');
			const elSched = root.querySelector('[data-res-schedule]');
			const elBook = root.querySelector('[data-res-book-link]');
			const elTrLink = root.querySelector('[data-res-trainer-link]');

			if (elPkg) {
				elPkg.textContent = pkg.title;
			}
			if (elSum) {
				elSum.textContent = summary;
			}
			if (elTr) {
				elTr.textContent = tr.name + (tr.spec ? ' (' + tr.spec + ')' : '');
			}
			if (elPrice) {
				elPrice.textContent = pkg.price + (pkg.session ? ' (' + pkg.session + ' / seans)' : '');
			}
			if (elSched) {
				elSched.textContent = scheduleMap[state.days] || pkg.days || 'Esnek Program';
			}
			if (elBook) {
				const params = new URLSearchParams();
				if (pkg.id) {
					params.set('paket', String(pkg.id));
				}
				if (tr.id) {
					params.set('egitmen', String(tr.id));
				}
				elBook.href = payload.bookingBaseUrl + (params.toString() ? '?' + params.toString() : '') + '#pt-randevu';
			}
			if (elTrLink && tr.url) {
				elTrLink.href = tr.url;
			}

			panels.forEach(function (panel) {
				panel.hidden = true;
			});
			indicators.forEach(function (ind) {
				ind.classList.remove('is-active');
				ind.classList.add('is-done');
			});
			if (resultBox) {
				resultBox.hidden = false;
			}
		}

		root.addEventListener('click', function (event) {
			const choiceBtn = event.target.closest('[data-advisor-choice]');
			if (choiceBtn) {
				const field = choiceBtn.getAttribute('data-advisor-choice');
				const value = choiceBtn.getAttribute('data-value');
				state[field] = value;

				if (field === 'goal') {
					showStep(2);
				} else if (field === 'level') {
					showStep(3);
				} else if (field === 'days') {
					pickRecommendation();
				}
				return;
			}

			const backBtn = event.target.closest('[data-advisor-back]');
			if (backBtn) {
				showStep(Number(backBtn.getAttribute('data-advisor-back')) || 1);
				return;
			}

			if (event.target.closest('[data-advisor-restart]')) {
				state.goal = '';
				state.level = '';
				state.days = '';
				showStep(1);
			}
		});
	}

	/* ------------------------------------------------------------------------
	   8. PT Eğitmenler: Sekmeler, Paket ve Antrenör Seçimi
	   ------------------------------------------------------------------------ */
	function initPtPage() {
		const root = document.querySelector('[data-pt-page]');
		if (!root) {
			return;
		}

		const tabs = Array.from(root.querySelectorAll('[data-pt-tab]'));
		const panels = Array.from(root.querySelectorAll('[data-pt-panel]'));
		const pkgSelect = root.querySelector('[data-field-package]');
		const trSelect = root.querySelector('[data-field-trainer]');
		const typeInput = root.querySelector('[data-field-booking-type]');
		const sumPkg = root.querySelector('[data-summary-package]');
		const sumTr = root.querySelector('[data-summary-trainer]');
		const sumType = root.querySelector('[data-summary-type]');

		function syncSummary() {
			if (pkgSelect && sumPkg) {
				const opt = pkgSelect.options[pkgSelect.selectedIndex];
				sumPkg.textContent = opt ? opt.text.split('(')[0].trim() : 'Seçiniz';
				if (opt && typeInput) {
					const t = opt.getAttribute('data-pkg-type') || 'pt_bireysel';
					typeInput.value = t;
					if (sumType) {
						sumType.textContent = t === 'pt_grupsal' ? 'Grup PT' : 'Bireysel PT';
					}
				}
			}
			if (trSelect && sumTr) {
				const opt = trSelect.options[trSelect.selectedIndex];
				sumTr.textContent = opt ? opt.text.split('—')[0].trim() : 'Seçiniz';
			}
		}

		function activateTab(tabKey) {
			tabs.forEach(function (btn) {
				const active = btn.getAttribute('data-pt-tab') === tabKey;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-selected', String(active));
			});
			panels.forEach(function (panel) {
				panel.hidden = panel.getAttribute('data-pt-panel') !== tabKey;
			});
			if (typeInput) {
				typeInput.value = tabKey === 'grupsal' ? 'pt_grupsal' : 'pt_bireysel';
			}
			if (sumType) {
				sumType.textContent = tabKey === 'grupsal' ? 'Grup PT' : 'Bireysel PT';
			}
		}

		tabs.forEach(function (btn) {
			btn.addEventListener('click', function () {
				activateTab(btn.getAttribute('data-pt-tab'));
			});
		});

		root.querySelectorAll('[data-select-package]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const pkgId = btn.getAttribute('data-select-package');
				const pkgType = btn.getAttribute('data-package-type') || 'pt_bireysel';

				root.querySelectorAll('[data-package-card]').forEach(function (card) {
					card.classList.toggle('is-selected', card.getAttribute('data-package-card') === pkgId);
				});

				if (pkgSelect && pkgId) {
					pkgSelect.value = pkgId;
				}
				if (typeInput) {
					typeInput.value = pkgType;
				}
				syncSummary();

				const target = document.getElementById('pt-randevu');
				if (target) {
					target.scrollIntoView({ behavior: reducedMotionQuery.matches ? 'auto' : 'smooth', block: 'start' });
				}
			});
		});

		root.querySelectorAll('[data-select-trainer]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const trId = btn.getAttribute('data-select-trainer');
				root.querySelectorAll('[data-trainer-pick-card]').forEach(function (card) {
					card.classList.toggle('is-selected', card.getAttribute('data-trainer-pick-card') === trId);
				});
				root.querySelectorAll('[data-select-trainer]').forEach(function (other) {
					const active = other.getAttribute('data-select-trainer') === trId;
					other.setAttribute('aria-pressed', String(active));
					const span = other.querySelector('span');
					if (span) {
						span.textContent = active ? 'Seçili Antrenör' : 'Antrenörü Seç';
					}
				});

				if (trSelect && trId) {
					trSelect.value = trId;
				}
				syncSummary();

				const target = document.getElementById('pt-randevu');
				if (target) {
					target.scrollIntoView({ behavior: reducedMotionQuery.matches ? 'auto' : 'smooth', block: 'start' });
				}
			});
		});

		if (pkgSelect) {
			pkgSelect.addEventListener('change', syncSummary);
		}
		if (trSelect) {
			trSelect.addEventListener('change', syncSummary);
		}
		syncSummary();
	}

	/* ------------------------------------------------------------------------
	   9. Antrenörler Filtresi
	   ------------------------------------------------------------------------ */
	function initTrainerFilter() {
		const root = document.querySelector('[data-trainer-archive]');
		if (!root) {
			return;
		}
		const buttons = Array.from(root.querySelectorAll('[data-trainer-filter]'));
		const cards = Array.from(root.querySelectorAll('[data-trainer-item]'));

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const filter = btn.getAttribute('data-trainer-filter');
				buttons.forEach(function (b) {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});

				cards.forEach(function (card) {
					const tip = card.getAttribute('data-trainer-tip') || 'her_ikisi';
					const match = filter === 'tumu' || tip === 'her_ikisi' || tip === filter;
					card.hidden = !match;
				});
			});
		});
	}

	/* ------------------------------------------------------------------------
	   10. Tekil Antrenör İnteraktif Online Takvimi
	   ------------------------------------------------------------------------ */
	function initOnlineCalendar() {
		const root = document.querySelector('[data-online-calendar]');
		if (!root) {
			return;
		}

		const slots = Array.from(root.querySelectorAll('[data-cal-slot]'));
		const dateInput = root.querySelector('[data-cal-date-input]');
		const timeInput = root.querySelector('[data-cal-time-input]');
		const summaryText = root.querySelector('[data-cal-summary-text]');

		slots.forEach(function (btn) {
			btn.addEventListener('click', function () {
				slots.forEach(function (s) {
					const active = s === btn;
					s.classList.toggle('is-active', active);
					s.setAttribute('aria-pressed', String(active));
				});

				const day = btn.getAttribute('data-cal-day') || '';
				const date = btn.getAttribute('data-cal-date') || '';
				const display = btn.getAttribute('data-cal-display') || '';
				const time = btn.getAttribute('data-cal-time') || '';

				if (dateInput && date) {
					dateInput.value = date;
				}
				if (timeInput && time) {
					timeInput.value = time;
				}
				if (summaryText) {
					summaryText.textContent = day + ' (' + display + ') · ' + time;
				}
			});
		});
	}

	/* ------------------------------------------------------------------------
	   11. Saat Dilimi Seçiciler & Salon Kiralama Ücret Hesaplayıcı
	   ------------------------------------------------------------------------ */
	function initTimeSlotPickers() {
		document.querySelectorAll('[data-slot-group]').forEach(function (group) {
			const form = group.closest('form');
			const targetInput = form ? form.querySelector('[data-slot-target]') : null;
			const buttons = Array.from(group.querySelectorAll('[data-slot-value]'));

			buttons.forEach(function (btn) {
				btn.addEventListener('click', function () {
					buttons.forEach(function (b) {
						const active = b === btn;
						b.classList.toggle('is-active', active);
						b.setAttribute('aria-pressed', String(active));
					});
					if (targetInput) {
						targetInput.value = btn.getAttribute('data-slot-value') || '';
						targetInput.removeAttribute('aria-invalid');
					}
				});
			});
		});
	}

	function initHallBooking() {
		const root = document.querySelector('[data-hall-booking-root]');
		if (!root) {
			return;
		}

		const select = root.querySelector('[data-hall-select]');
		const duration = root.querySelector('[data-hall-duration]');
		const totalEl = root.querySelector('[data-fee-total]');
		const detailEl = root.querySelector('[data-fee-detail]');
		const fixedRate = Number(root.getAttribute('data-fixed-rate') || 0);
		const fmt = new Intl.NumberFormat('tr-TR');

		function updateFee() {
			let rate = fixedRate;
			if (select) {
				const opt = select.options[select.selectedIndex];
				rate = opt ? Number(opt.getAttribute('data-rate') || 0) : 0;
			}
			const hrs = duration ? Math.max(1, Number(duration.value) || 1) : 1;
			const total = rate * hrs;
			if (totalEl) {
				totalEl.textContent = '₺' + fmt.format(total);
			}
			if (detailEl) {
				detailEl.textContent = hrs + ' saat × ₺' + fmt.format(rate);
			}
		}

		if (select) {
			select.addEventListener('change', updateFee);
		}
		if (duration) {
			duration.addEventListener('change', updateFee);
		}

		root.querySelectorAll('[data-select-hall]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const hallId = btn.getAttribute('data-select-hall');
				if (select && hallId) {
					select.value = hallId;
					updateFee();
				}
				const formSec = document.getElementById('salon-kiralama-formu');
				if (formSec) {
					formSec.scrollIntoView({ behavior: reducedMotionQuery.matches ? 'auto' : 'smooth', block: 'start' });
				}
			});
		});

		updateFee();
	}

	/* ------------------------------------------------------------------------
	   12. AJAX Rezervasyon Formları (cherry_submit_booking)
	   ------------------------------------------------------------------------ */
	function renderFeedback(container, type, message, extraHtml) {
		if (!container) {
			return;
		}
		container.innerHTML = '';
		const box = document.createElement('div');
		box.className = 'alert alert--' + type;
		box.setAttribute('role', type === 'error' ? 'alert' : 'status');

		const body = document.createElement('div');
		body.className = 'alert__body';
		const p = document.createElement('p');
		p.textContent = message;
		body.appendChild(p);

		if (extraHtml) {
			body.appendChild(extraHtml);
		}
		box.appendChild(body);
		container.appendChild(box);
	}

	function initAuthModal() {
		const modal = document.getElementById('cherry-auth-required-modal');
		if (!modal) {
			window.cherryShowAuthModal = function () {
				const ajax = window.cherryAjax || {};
				window.location.href = ajax.loginUrl || '/giris-yap/';
			};
			return;
		}

		const msgEl = modal.querySelector('[data-auth-modal-msg]');
		const loginEl = modal.querySelector('[data-auth-modal-login]');
		const regEl = modal.querySelector('[data-auth-modal-register]');
		const closeEls = modal.querySelectorAll('[data-auth-modal-close]');
		let lastFocus = null;

		function closeAuthModal() {
			if (modal.hidden) {
				return;
			}
			modal.hidden = true;
			document.body.classList.remove('cherry-modal-open');
			if (lastFocus && typeof lastFocus.focus === 'function') {
				lastFocus.focus();
			}
		}

		window.cherryShowAuthModal = function (actionText) {
			const ajax = window.cherryAjax || {};
			lastFocus = document.activeElement;
			if (msgEl) {
				msgEl.textContent = actionText || 'Bu işlemi yapabilmek için giriş yapmalısınız.';
			}
			if (loginEl && ajax.loginUrl) {
				loginEl.href = ajax.loginUrl;
			}
			if (regEl && ajax.registerUrl) {
				regEl.href = ajax.registerUrl;
			}
			modal.hidden = false;
			document.body.classList.add('cherry-modal-open');
			if (loginEl) {
				window.setTimeout(function () {
					loginEl.focus();
				}, 40);
			}
		};

		closeEls.forEach(function (el) {
			el.addEventListener('click', closeAuthModal);
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !modal.hidden) {
				closeAuthModal();
			}
		});
	}

	function initAjaxBookingForms() {
		const ajax = window.cherryAjax || cfg;
		if (!ajax.ajaxUrl) {
			return;
		}

		document.querySelectorAll('form[data-booking-form]').forEach(function (form) {
			// Giriş yapmamış misafirleri doğrulama aşamasından önce yakala
			form.addEventListener(
				'submit',
				function (event) {
					if (!ajax.isLoggedIn) {
						event.preventDefault();
						event.stopImmediatePropagation();
						if (typeof window.cherryShowAuthModal === 'function') {
							window.cherryShowAuthModal('Randevu oluşturmak için giriş yapmalısınız.');
						}
					}
				},
				true
			);

			form.addEventListener('submit', function (event) {
				if (event.defaultPrevented) {
					return;
				}
				event.preventDefault();

				if (!ajax.isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal('Randevu oluşturmak için giriş yapmalısınız.');
					}
					return;
				}

				const feedback = form.querySelector('[data-form-feedback]');
				const submitBtn = form.querySelector('[data-submit-btn]');
				const origHtml = submitBtn ? submitBtn.innerHTML : '';

				if (submitBtn) {
					submitBtn.disabled = true;
					submitBtn.textContent = 'Gönderiliyor…';
				}

				const formData = new FormData(form);
				formData.append('action', 'cherry_submit_booking');
				formData.append('nonce', ajax.nonce || '');

				fetch(ajax.ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: formData,
				})
					.then(function (res) {
						return res.json();
					})
					.then(function (res) {
						if (res && res.success) {
							renderFeedback(feedback, 'success', res.data.message);
							if (typeof window.triggerCherryBurst === 'function') {
								window.triggerCherryBurst();
							}
							const notes = form.querySelector('textarea[name="notes"]');
							if (notes) {
								notes.value = '';
							}
						} else if (res && res.data && res.data.code === 'auth_required') {
							if (typeof window.cherryShowAuthModal === 'function') {
								window.cherryShowAuthModal('Randevu oluşturmak için giriş yapmalısınız.');
							}
						} else {
							const msg = (res && res.data && res.data.message) || 'Rezervasyon gönderilemedi. Lütfen tekrar deneyin.';
							renderFeedback(feedback, 'error', msg);
						}
					})
					.catch(function () {
						renderFeedback(feedback, 'error', 'Bağlantı hatası oluştu. Lütfen internet bağlantınızı kontrol edip tekrar deneyin.');
					})
					.finally(function () {
						if (submitBtn) {
							submitBtn.disabled = false;
							submitBtn.innerHTML = origHtml;
						}
					});
			});
		});
	}

	/* ------------------------------------------------------------------------
	   13. Üyelik Planları: Aylık / Yıllık Geçiş & AJAX Aktivasyon (Üye Girişi Zorunlu)
	   ------------------------------------------------------------------------ */
	function initMembershipPlans() {
		const root = document.querySelector('[data-membership-page]');
		if (!root) {
			return;
		}

		const ajax = window.cherryAjax || cfg;
		const isLoggedIn = Boolean(ajax.isLoggedIn) && root.getAttribute('data-logged-in') === '1';
		const toggleBtns = Array.from(root.querySelectorAll('[data-billing]'));
		const amounts = Array.from(root.querySelectorAll('[data-price-monthly]'));
		const subs = Array.from(root.querySelectorAll('[data-sub-monthly]'));
		const feedback = root.querySelector('[data-membership-feedback]');
		let billing = 'aylik';

		toggleBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				billing = btn.getAttribute('data-billing') || 'aylik';
				toggleBtns.forEach(function (b) {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});

				amounts.forEach(function (el) {
					el.textContent = billing === 'yillik' ? el.getAttribute('data-price-annual') : el.getAttribute('data-price-monthly');
				});
				subs.forEach(function (el) {
					el.textContent = billing === 'yillik' ? el.getAttribute('data-sub-annual') : el.getAttribute('data-sub-monthly');
				});
			});
		});

		root.querySelectorAll('[data-select-plan]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (!isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal('Üyelik planı seçmek için giriş yapmalısınız.');
					}
					return;
				}

				const planKey = btn.getAttribute('data-select-plan');
				const origHtml = btn.innerHTML;
				btn.disabled = true;
				btn.textContent = 'İşleniyor…';

				const fd = new FormData();
				fd.append('action', 'cherry_select_membership');
				fd.append('nonce', ajax.nonce || '');
				fd.append('plan_key', planKey || '');
				fd.append('billing_cycle', billing);

				fetch(ajax.ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: fd,
				})
					.then(function (res) {
						return res.json();
					})
					.then(function (res) {
						if (res && res.success) {
							renderFeedback(feedback, 'success', res.data.message);
							if (typeof window.triggerCherryBurst === 'function') {
								window.triggerCherryBurst();
							}
							if (feedback) {
								feedback.scrollIntoView({ behavior: reducedMotionQuery.matches ? 'auto' : 'smooth', block: 'center' });
							}
							if (res.data.redirect_url) {
								window.setTimeout(function () {
									window.location.href = res.data.redirect_url;
								}, 1100);
							}
							return;
						}

						if (res && res.data && (res.data.code === 'auth_required' || res.data.code === 'login_required')) {
							if (typeof window.cherryShowAuthModal === 'function') {
								window.cherryShowAuthModal('Üyelik planı seçmek için giriş yapmalısınız.');
							}
							return;
						}

						const msg = (res && res.data && res.data.message) || 'Plan seçimi tamamlanamadı. Lütfen tekrar deneyin.';
						renderFeedback(feedback, 'error', msg);
					})
					.catch(function () {
						renderFeedback(feedback, 'error', 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.');
					})
					.finally(function () {
						btn.disabled = false;
						btn.innerHTML = origHtml;
					});
			});
		});
	}

	/* ------------------------------------------------------------------------
	   14. Üye Paneli: Rezervasyon Filtresi, AJAX İptal Et & Kart Yazdırma
	   ------------------------------------------------------------------------ */
	function initMemberDashboard() {
		const root = document.querySelector('[data-member-dashboard]');
		if (!root) {
			return;
		}

		const ajax = window.cherryAjax || cfg;
		const filterBtns = Array.from(root.querySelectorAll('[data-booking-filter]'));
		const rows = Array.from(root.querySelectorAll('[data-booking-row]'));
		const feedback = root.querySelector('[data-dashboard-feedback]');
		const countEl = root.querySelector('[data-active-bookings-count]');
		const printBtn = root.querySelector('[data-print-card]');
		let activeFilter = 'tumu';

		function applyFilter() {
			rows.forEach(function (row) {
				const st = row.getAttribute('data-booking-status') || '';
				row.hidden = !(activeFilter === 'tumu' || st === activeFilter);
			});
		}

		function updateActiveCount() {
			if (!countEl) {
				return;
			}
			const total = rows.length;
			const active = rows.filter(function (r) {
				return r.getAttribute('data-booking-status') !== 'iptal';
			}).length;
			countEl.textContent = active + ' / ' + total;
		}

		filterBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				activeFilter = btn.getAttribute('data-booking-filter') || 'tumu';
				filterBtns.forEach(function (b) {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});
				applyFilter();
			});
		});

		root.addEventListener('click', function (event) {
			const cancelBtn = event.target.closest('[data-cancel-booking]');
			if (!cancelBtn) {
				return;
			}

			const bookingId = cancelBtn.getAttribute('data-cancel-booking');
			if (!bookingId || !window.confirm('Bu rezervasyonu iptal etmek istediğinize emin misiniz?')) {
				return;
			}

			const origText = cancelBtn.textContent;
			cancelBtn.disabled = true;
			cancelBtn.textContent = 'İptal ediliyor…';

			const fd = new FormData();
			fd.append('action', 'cherry_cancel_booking');
			fd.append('nonce', ajax.nonce || '');
			fd.append('booking_id', bookingId);

			fetch(ajax.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: fd,
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (res) {
					if (res && res.success) {
						const row = cancelBtn.closest('[data-booking-row]');
						if (row) {
							row.setAttribute('data-booking-status', 'iptal');
							const badge = row.querySelector('[data-booking-badge]');
							if (badge) {
								badge.textContent = res.data.status_label || 'İptal Edildi';
								badge.classList.remove('status-badge--ok');
								badge.classList.add('status-badge--cancel');
							}
							const recBtn = row.querySelector('[data-open-receipt]');
							if (recBtn) {
								recBtn.setAttribute('data-receipt-status', res.data.status_label || 'İptal Edildi');
								recBtn.setAttribute('data-receipt-status-key', 'iptal');
							}
						}
						cancelBtn.remove();
						updateActiveCount();
						applyFilter();
						renderFeedback(feedback, 'success', res.data.message);
					} else {
						const msg = (res && res.data && res.data.message) || 'Rezervasyon iptal edilemedi.';
						renderFeedback(feedback, 'error', msg);
						cancelBtn.disabled = false;
						cancelBtn.textContent = origText;
					}
				})
				.catch(function () {
					renderFeedback(feedback, 'error', 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.');
					cancelBtn.disabled = false;
					cancelBtn.textContent = origText;
				});
		});

		if (printBtn) {
			printBtn.addEventListener('click', function () {
				document.body.classList.remove('cherry-printing-receipt');
				window.print();
			});
		}
	}

	/* ------------------------------------------------------------------------
	   15. Akıllı 2 Saatlik Randevu Hatırlatıcısı & Tarayıcı Bildirimleri
	   ------------------------------------------------------------------------ */
	function initBookingReminders() {
		const bookings = Array.isArray(window.cherryUserBookings) ? window.cherryUserBookings : [];
		const permBtn = document.querySelector('[data-notif-permission]');
		const testBtn = document.querySelector('[data-notif-test]');
		const bellBtn = document.querySelector('[data-nav-bell]');
		const statusBadge = document.querySelector('[data-notif-status]');

		let toastStack = null;
		const activeToasts = {};

		function ensureToastStack() {
			if (toastStack) {
				return toastStack;
			}
			toastStack = document.createElement('div');
			toastStack.className = 'cherry-toast-stack';
			toastStack.setAttribute('aria-live', 'polite');
			document.body.appendChild(toastStack);
			return toastStack;
		}

		// Harici ses dosyası olmadan yumuşak Web Audio API hatırlatıcı melodisi
		function playReminderChime() {
			try {
				const AudioCtx = window.AudioContext || window.webkitAudioContext;
				if (!AudioCtx) {
					return;
				}
				const ctx = new AudioCtx();
				const now = ctx.currentTime;
				[587.33, 880].forEach(function (freq, idx) {
					const osc = ctx.createOscillator();
					const gain = ctx.createGain();
					osc.type = 'sine';
					osc.frequency.setValueAtTime(freq, now + idx * 0.14);
					gain.gain.setValueAtTime(0.001, now + idx * 0.14);
					gain.gain.exponentialRampToValueAtTime(0.11, now + idx * 0.14 + 0.03);
					gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.14 + 0.34);
					osc.connect(gain);
					gain.connect(ctx.destination);
					osc.start(now + idx * 0.14);
					osc.stop(now + idx * 0.14 + 0.36);
				});
			} catch (e) {
				// Tarayıcı otomatik ses politikası engellemiş olabilir.
			}
		}

		function formatCountdown(ms) {
			const totalSec = Math.max(0, Math.floor(ms / 1000));
			const hrs = Math.floor(totalSec / 3600);
			const mins = Math.floor((totalSec % 3600) / 60);
			const secs = totalSec % 60;
			const pad = function (n) {
				return String(n).padStart(2, '0');
			};
			return pad(hrs) + ':' + pad(mins) + ':' + pad(secs);
		}

		function sendNativeNotification(title, body) {
			if (!('Notification' in window) || Notification.permission !== 'granted') {
				return;
			}
			try {
				new Notification(title, { body: body, lang: 'tr-TR' });
			} catch (e) {
				// Bildirim gönderimi desteklenmiyor.
			}
		}

		function showReminderToast(key, title, metaText, targetMs, withAudio) {
			if (activeToasts[key]) {
				return;
			}
			const stack = ensureToastStack();
			const toast = document.createElement('div');
			toast.className = 'cherry-toast';
			toast.setAttribute('role', 'status');

			const head = document.createElement('div');
			head.className = 'cherry-toast__head';
			const tag = document.createElement('span');
			tag.className = 'cherry-toast__tag';
			tag.textContent = 'Randevunuza 2 saatten az kaldı!';
			const close = document.createElement('button');
			close.type = 'button';
			close.className = 'cherry-toast__close';
			close.setAttribute('aria-label', 'Hatırlatıcıyı kapat');
			close.textContent = '×';
			head.appendChild(tag);
			head.appendChild(close);

			const heading = document.createElement('strong');
			heading.className = 'cherry-toast__title';
			heading.textContent = title;

			const meta = document.createElement('span');
			meta.className = 'cherry-toast__meta';
			meta.textContent = metaText;

			const timerRow = document.createElement('div');
			timerRow.className = 'cherry-toast__timer';
			const timerVal = document.createElement('strong');
			timerVal.textContent = formatCountdown(targetMs - Date.now());
			const timerLbl = document.createElement('span');
			timerLbl.textContent = 'kaldı';
			timerRow.appendChild(timerVal);
			timerRow.appendChild(timerLbl);

			toast.appendChild(head);
			toast.appendChild(heading);
			toast.appendChild(meta);
			toast.appendChild(timerRow);
			stack.appendChild(toast);

			const intervalId = window.setInterval(function () {
				const rem = targetMs - Date.now();
				if (rem <= 0) {
					timerVal.textContent = '00:00:00';
					window.clearInterval(intervalId);
				} else {
					timerVal.textContent = formatCountdown(rem);
				}
			}, 1000);

			activeToasts[key] = { el: toast, intervalId: intervalId };

			close.addEventListener('click', function () {
				window.clearInterval(intervalId);
				toast.remove();
				delete activeToasts[key];
				try {
					sessionStorage.setItem('cherryRemDismiss_' + key, '1');
				} catch (e) {
					// Depolama kapalı olabilir.
				}
			});

			if (withAudio) {
				playReminderChime();
			}
		}

		function syncNotifStatus() {
			if (!statusBadge) {
				return;
			}
			if (!('Notification' in window)) {
				statusBadge.textContent = 'Desteklenmiyor';
			} else if (Notification.permission === 'granted') {
				statusBadge.textContent = 'İzin Verildi';
				statusBadge.classList.add('status-badge--ok');
			} else if (Notification.permission === 'denied') {
				statusBadge.textContent = 'Engellendi';
			} else {
				statusBadge.textContent = 'İzin Bekleniyor';
			}
		}

		function checkUpcomingBookings() {
			const now = Date.now();
			bookings.forEach(function (bk) {
				if (!bk.booking_date || !bk.booking_time) {
					return;
				}
				const dt = new Date(bk.booking_date + 'T' + bk.booking_time + ':00');
				const diffMs = dt.getTime() - now;
				const diffMin = diffMs / 60000;
				const key = 'bk_' + bk.id;

				if (diffMin > 0 && diffMin <= 120) {
					try {
						if (sessionStorage.getItem('cherryRemDismiss_' + key)) {
							return;
						}
					} catch (e) {
						// Yoksay.
					}
					const info = bk.booking_type + ' · ' + bk.booking_time;
					showReminderToast(key, bk.target_title, info, dt.getTime(), true);
					sendNativeNotification('Cherry Sports — Randevu Hatırlatıcısı', bk.target_title + ' randevunuza ' + Math.ceil(diffMin) + ' dakika kaldı (' + bk.booking_time + ').');
				}
			});
		}

		if (permBtn) {
			permBtn.addEventListener('click', function () {
				if (!('Notification' in window)) {
					syncNotifStatus();
					return;
				}
				Notification.requestPermission().then(function (perm) {
					syncNotifStatus();
					if (perm === 'granted') {
						sendNativeNotification('Cherry Sports Bildirimleri Aktif', 'Randevularınıza 2 saatten az kaldığında otomatik hatırlatma alacaksınız.');
					}
				});
			});
		}

		if (testBtn) {
			testBtn.addEventListener('click', function () {
				const testKey = 'test_' + Date.now();
				const fakeTarget = Date.now() + 105 * 60 * 1000; // 1 saat 45 dakika sonra
				showReminderToast(
					testKey,
					'Kiraz Reformer PT Seansı (Test)',
					'Bireysel PT · Bugün · 2 Saatlik Hatırlatıcı Önizleme',
					fakeTarget,
					true
				);
				if ('Notification' in window && Notification.permission === 'granted') {
					sendNativeNotification('Cherry Sports — Randevunuza 2 Saatten Az Kaldı!', 'Kiraz Reformer PT Seansı için geri sayım başladı (01:45:00).');
				} else if ('Notification' in window && Notification.permission === 'default') {
					Notification.requestPermission().then(function (perm) {
						syncNotifStatus();
						if (perm === 'granted') {
							sendNativeNotification('Cherry Sports — Randevunuza 2 Saatten Az Kaldı!', 'Kiraz Reformer PT Seansı için geri sayım başladı (01:45:00).');
						}
					});
				}
			});
		}

		if (bellBtn) {
			bellBtn.addEventListener('click', function () {
				const now = Date.now();
				let nextBk = null;
				let nextMs = Infinity;

				bookings.forEach(function (bk) {
					if (!bk.booking_date || !bk.booking_time) {
						return;
					}
					const ms = new Date(bk.booking_date + 'T' + bk.booking_time + ':00').getTime();
					if (ms > now && ms < nextMs) {
						nextMs = ms;
						nextBk = bk;
					}
				});

				if (nextBk) {
					showReminderToast(
						'nav_bell_' + nextBk.id + '_' + Date.now(),
						nextBk.target_title || 'Yaklaşan Randevu',
						(nextBk.booking_type || 'Randevu') + ' · ' + nextBk.booking_date + ' · ' + nextBk.booking_time,
						nextMs,
						true
					);
					return;
				}

				const targetUrl = bellBtn.getAttribute('data-bell-url');
				if (targetUrl) {
					window.location.href = targetUrl;
				}
			});
		}

		syncNotifStatus();
		if (bookings.length) {
			checkUpcomingBookings();
			window.setInterval(checkUpcomingBookings, 60000);
		}
	}

	/* ------------------------------------------------------------------------
	   16. Günlük Kalori, VKİ (BMI) & Su İhtiyacı Hesaplayıcı (Mifflin-St Jeor)
	   ------------------------------------------------------------------------ */
	function initFitnessCalculator() {
		const root = document.querySelector('[data-fitness-calc]');
		if (!root) {
			return;
		}

		const genderBtns = Array.from(root.querySelectorAll('[data-calc-gender]'));
		const ageIn = root.querySelector('#calc-age');
		const heightIn = root.querySelector('#calc-height');
		const weightIn = root.querySelector('#calc-weight');
		const activityIn = root.querySelector('#calc-activity');
		const goalIn = root.querySelector('#calc-goal');

		const bmiValEl = root.querySelector('[data-calc-bmi-val]');
		const bmiCatEl = root.querySelector('[data-calc-bmi-cat]');
		const bmiBarEl = root.querySelector('[data-calc-bmi-bar]');
		const calEl = root.querySelector('[data-calc-calories]');
		const waterEl = root.querySelector('[data-calc-water]');
		const recTextEl = root.querySelector('[data-calc-rec-text]');
		const ctaEl = root.querySelector('[data-calc-cta]');
		const ptBaseUrl = root.getAttribute('data-pt-url') || '/pt-egitmenler/';
		const fmt = new Intl.NumberFormat('tr-TR');

		let gender = 'kadin';

		function compute() {
			const age = Math.min(90, Math.max(14, Number(ageIn && ageIn.value) || 27));
			const cm = Math.min(230, Math.max(120, Number(heightIn && heightIn.value) || 168));
			const kg = Math.min(220, Math.max(35, Number(weightIn && weightIn.value) || 62));
			const act = Number(activityIn && activityIn.value) || 1.55;
			const goal = (goalIn && goalIn.value) || 'koru';

			const m = cm / 100;
			const bmi = kg / (m * m);

			// Mifflin-St Jeor BMR
			const bmr = 10 * kg + 6.25 * cm - 5 * age + (gender === 'erkek' ? 5 : -161);
			let calories = bmr * act;
			if (goal === 'kilo-ver') {
				calories = Math.max(1200, calories - 450);
			} else if (goal === 'kas-kazan') {
				calories = calories + 350;
			}
			calories = Math.round(calories / 10) * 10;

			// Günlük su ihtiyacı (Litre)
			const water = Math.max(1.5, kg * 0.033 + (act >= 1.55 ? 0.55 : 0.25));

			let bmiCat = 'Normal';
			let bmiClass = 'is-normal';
			if (bmi < 18.5) {
				bmiCat = 'Zayıf';
				bmiClass = 'is-low';
			} else if (bmi < 25) {
				bmiCat = 'Normal';
				bmiClass = 'is-normal';
			} else if (bmi < 30) {
				bmiCat = 'Fazla Kilolu';
				bmiClass = 'is-over';
			} else {
				bmiCat = 'Yüksek (Obez)';
				bmiClass = 'is-high';
			}

			const barRatio = Math.max(0.06, Math.min(1, (bmi - 14) / 24));

			if (bmiValEl) {
				bmiValEl.textContent = bmi.toFixed(1).replace('.', ',');
			}
			if (bmiCatEl) {
				bmiCatEl.textContent = bmiCat;
				bmiCatEl.className = 'pill ' + (bmiClass === 'is-normal' ? 'pill--cream' : bmiClass === 'is-low' ? 'pill--soft' : 'pill--cherry');
			}
			if (bmiBarEl) {
				bmiBarEl.style.transform = 'scaleX(' + barRatio.toFixed(3) + ')';
				bmiBarEl.setAttribute('data-bmi-level', bmiClass);
			}
			if (calEl) {
				calEl.textContent = fmt.format(calories) + ' kcal';
			}
			if (waterEl) {
				waterEl.textContent = water.toFixed(1).replace('.', ',') + ' Litre';
			}

			let rec = '';
			if (goal === 'kilo-ver' || bmi >= 26) {
				rec = 'Yağ yakımını hızlandırmak için haftada 3 gün Grup HIIT Enerji + Kiraz Başlangıç PT programı senin için en verimli seçenek.';
			} else if (goal === 'kas-kazan' || bmi < 18.5) {
				rec = 'Kas kütlesini ve gücü dengeli artırmak için Kiraz Pro 16 Seans Bireysel PT + Fonksiyonel Güç programını öneriyoruz.';
			} else {
				rec = 'Formunu korumak, postürünü güçlendirmek ve esnekliğini artırmak için Grup Reformer Pilates + Zen Yoga ideal.';
			}

			if (recTextEl) {
				recTextEl.textContent = rec;
			}
			if (ctaEl) {
				ctaEl.href = ptBaseUrl;
			}
		}

		genderBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				gender = btn.getAttribute('data-calc-gender') || 'kadin';
				genderBtns.forEach(function (b) {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});
				compute();
			});
		});

		[ageIn, heightIn, weightIn, activityIn, goalIn].forEach(function (el) {
			if (el) {
				el.addEventListener('input', compute);
				el.addEventListener('change', compute);
			}
		});

		compute();
	}

	/* ------------------------------------------------------------------------
	   17. Canlı Salon Yoğunluğu Göstergesi (Saat Bazlı + 30sn Canlı Güncelleme)
	   ------------------------------------------------------------------------ */
	function initLiveOccupancy() {
		const root = document.querySelector('[data-live-occupancy]');
		if (!root) {
			return;
		}

		const cards = Array.from(root.querySelectorAll('[data-occ-zone]'));
		const updatedEl = root.querySelector('[data-occ-updated]');

		function baseForHour(zone, hour) {
			const peak = hour >= 17 && hour <= 21;
			const mid = hour >= 11 && hour <= 16;
			const morning = hour >= 7 && hour <= 10;

			const table = {
				fitness: peak ? 79 : mid ? 54 : morning ? 44 : 22,
				havuz: peak ? 56 : mid ? 42 : morning ? 34 : 18,
				reformer: peak ? 82 : mid ? 60 : morning ? 52 : 20,
				kafe: peak ? 64 : mid ? 48 : morning ? 38 : 16,
			};
			return table[zone] || 40;
		}

		const occCfg = window.cherryOccupancy || {};
		const isManual = occCfg.mode === 'manual' && occCfg.zones && typeof occCfg.zones === 'object';

		const nowHour = new Date().getHours();
		const values = {};
		cards.forEach(function (card) {
			const zone = card.getAttribute('data-occ-zone');
			if (isManual && zone in occCfg.zones) {
				values[zone] = Math.max(0, Math.min(100, Number(occCfg.zones[zone]) || 0));
			} else {
				values[zone] = baseForHour(zone, nowHour);
			}
		});

		function renderAll() {
			cards.forEach(function (card) {
				const zone = card.getAttribute('data-occ-zone');
				const val = typeof values[zone] === 'number' ? values[zone] : 30;
				const pctEl = card.querySelector('[data-occ-pct]');
				const badgeEl = card.querySelector('[data-occ-status]');
				const barEl = card.querySelector('[data-occ-bar]');

				let status = 'Sakin';
				let cls = 'is-calm';
				if (val >= 75) {
					status = 'Yoğun';
					cls = 'is-busy';
				} else if (val >= 45) {
					status = 'Orta Yoğunluk';
					cls = 'is-mid';
				}

				card.classList.remove('is-calm', 'is-mid', 'is-busy');
				card.classList.add(cls);

				if (pctEl) {
					pctEl.textContent = '%' + val;
				}
				if (badgeEl) {
					badgeEl.textContent = status;
				}
				if (barEl) {
					barEl.style.transform = 'scaleX(' + (val / 100).toFixed(2) + ')';
				}
			});

			if (updatedEl) {
				if (isManual) {
					updatedEl.textContent = 'Canlı Tesis Verisi (Yönetici)';
				} else {
					const d = new Date();
					const hh = String(d.getHours()).padStart(2, '0');
					const mm = String(d.getMinutes()).padStart(2, '0');
					updatedEl.textContent = 'Son güncelleme: ' + hh + ':' + mm;
				}
			}
		}

		renderAll();

		if (!isManual) {
			window.setInterval(function () {
				cards.forEach(function (card) {
					const zone = card.getAttribute('data-occ-zone');
					const delta = Math.random() < 0.5 ? -1 : 1;
					values[zone] = Math.max(12, Math.min(94, (values[zone] || 40) + delta));
				});
				renderAll();
			}, 30000);
		}
	}

	/* ------------------------------------------------------------------------
	   17B. Üst Acil Duyuru Bandı (Kapatılabilir)
	   ------------------------------------------------------------------------ */
	function initAnnouncementBar() {
		const bar = document.querySelector('[data-cherry-announce]');
		if (!bar) {
			return;
		}

		const hash = bar.getAttribute('data-announce-hash') || 'default';
		const storageKey = 'cherryAnnounceClosed_' + hash;

		try {
			if (sessionStorage.getItem(storageKey) === '1') {
				bar.hidden = true;
				return;
			}
		} catch (e) {
			// Depolama kapalı olabilir.
		}

		const closeBtn = bar.querySelector('[data-announce-close]');
		if (closeBtn) {
			closeBtn.addEventListener('click', function () {
				bar.hidden = true;
				try {
					sessionStorage.setItem(storageKey, '1');
				} catch (e) {
					// Depolama kapalı olabilir.
				}
			});
		}
	}

	/* ------------------------------------------------------------------------
	   17C. Rakip & Takım Arkadaşı Bul (Filtre, Otomatik Bölme, AJAX Maç & Katılım)
	   ------------------------------------------------------------------------ */
	function initMatchmaking() {
		const root = document.querySelector('[data-matchmaking-root]');
		if (!root) {
			return;
		}

		const ajaxCfg = window.cherryAjax || {};
		const ajaxUrl = ajaxCfg.ajaxUrl || cfg.ajaxUrl || '';
		const ajaxNonce = ajaxCfg.nonce || cfg.nonce || '';
		const isLoggedIn = root.getAttribute('data-logged-in') === '1';
		const loginUrl = root.getAttribute('data-login-url') || '/giris-yap/';
		const registerUrl = root.getAttribute('data-register-url') || '/kayit-ol/';

		const grid = root.querySelector('[data-matches-grid]');
		const emptyBox = root.querySelector('[data-match-empty]');
		const globalFeedback = root.querySelector('[data-match-global-feedback]');
		const toggleBtn = root.querySelector('[data-match-toggle-form]');
		const formPanel = root.querySelector('[data-match-form-panel]');
		const closeBtns = Array.from(root.querySelectorAll('[data-match-close-form]'));
		const createForm = root.querySelector('[data-create-match-form]');
		const createFeedback = root.querySelector('[data-create-match-feedback]');
		const createSubmit = root.querySelector('[data-create-match-submit]');
		const splitPlayers = root.querySelector('[data-split-players]');
		const splitPrice = root.querySelector('[data-split-price]');
		const splitPreview = root.querySelector('[data-split-preview]');
		const sportBtns = Array.from(root.querySelectorAll('[data-match-sport-filter]'));
		const levelBtns = Array.from(root.querySelectorAll('[data-match-level-filter]'));
		const openCountEl = root.querySelector('[data-match-open-count]');
		const neededCountEl = root.querySelector('[data-match-needed-count]');

		const fmtTr = new Intl.NumberFormat('tr-TR', { maximumFractionDigits: 0 });
		let activeSport = 'tumu';
		let activeLevel = 'tumu';

		function showMatchFeedback(target, type, text) {
			if (!target) {
				return;
			}
			target.innerHTML = '';
			const box = document.createElement('div');
			box.className = 'alert alert--' + type;
			box.setAttribute('role', type === 'error' ? 'alert' : 'status');
			const body = document.createElement('div');
			body.className = 'alert__body';
			const p = document.createElement('p');
			p.textContent = text;
			body.appendChild(p);
			box.appendChild(body);
			target.appendChild(box);
		}

		function setFormPanelOpen(open) {
			if (!formPanel) {
				return;
			}
			formPanel.hidden = !open;
			if (toggleBtn) {
				toggleBtn.setAttribute('aria-expanded', String(open));
			}
			if (open) {
				formPanel.scrollIntoView({ behavior: reducedMotionQuery.matches ? 'auto' : 'smooth', block: 'nearest' });
			}
		}

		if (toggleBtn && formPanel) {
			toggleBtn.addEventListener('click', function () {
				if (!isLoggedIn || !ajaxCfg.isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal('Yeni maç ilanı oluşturabilmek için giriş yapmalısınız.');
					}
					return;
				}
				setFormPanelOpen(formPanel.hidden);
			});
		}

		closeBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setFormPanelOpen(false);
			});
		});

		function updateSplitPreview() {
			if (!splitPlayers || !splitPrice || !splitPreview) {
				return;
			}
			const players = Math.max(1, Number(splitPlayers.value) || 1);
			const total = Math.max(0, Number(splitPrice.value) || 0);
			const per = Math.round(total / players);
			splitPreview.textContent = 'Otomatik Kişi Başı Ücret: ' + fmtTr.format(per) + ' ₺';
		}

		if (splitPlayers && splitPrice) {
			splitPlayers.addEventListener('input', updateSplitPreview);
			splitPrice.addEventListener('input', updateSplitPreview);
			updateSplitPreview();
		}

		function applyMatchFilters() {
			if (!grid) {
				return;
			}
			const cards = Array.from(grid.querySelectorAll('[data-match-card]'));
			let visible = 0;
			cards.forEach(function (card) {
				const sp = card.getAttribute('data-match-sport') || '';
				const lv = card.getAttribute('data-match-level') || '';
				const okSport = activeSport === 'tumu' || sp === activeSport;
				const okLevel = activeLevel === 'tumu' || lv === activeLevel;
				const show = okSport && okLevel;
				card.hidden = !show;
				if (show) {
					visible++;
				}
			});
			if (emptyBox) {
				emptyBox.hidden = visible > 0;
			}
		}

		sportBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				activeSport = btn.getAttribute('data-match-sport-filter') || 'tumu';
				sportBtns.forEach(function (b) {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});
				applyMatchFilters();
			});
		});

		levelBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				activeLevel = btn.getAttribute('data-match-level-filter') || 'tumu';
				levelBtns.forEach(function (b) {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});
				applyMatchFilters();
			});
		});

		function refreshHeroCounters() {
			if (!grid) {
				return;
			}
			let openMatches = 0;
			let neededPlayers = 0;
			grid.querySelectorAll('[data-match-card]').forEach(function (card) {
				const countTxt = card.querySelector('[data-match-count-text]');
				if (!countTxt) {
					return;
				}
				const parts = (countTxt.textContent || '').match(/(\d+)\s*\/\s*(\d+)/);
				if (parts) {
					const cur = Number(parts[1]) || 0;
					const tot = Number(parts[2]) || 0;
					if (cur < tot) {
						openMatches++;
						neededPlayers += tot - cur;
					}
				}
			});
			if (openCountEl) {
				openCountEl.textContent = String(openMatches);
			}
			if (neededCountEl) {
				neededCountEl.textContent = String(neededPlayers);
			}
		}

		function buildMatchCard(m) {
			const article = document.createElement('article');
			article.className = 'match-card glass cherry-tilt-card reveal is-visible is-joined';
			article.setAttribute('data-match-card', String(m.id));
			article.setAttribute('data-match-sport', m.sport_type);
			article.setAttribute('data-match-level', m.skill_level);

			const pct = Math.min(100, Math.round((m.current_players / Math.max(1, m.total_players)) * 100));
			const left = Math.max(0, m.total_players - m.current_players);

			const top = document.createElement('div');
			top.className = 'match-card__top';
			const spPill = document.createElement('span');
			spPill.className = 'pill pill--cherry';
			spPill.textContent = m.sport_type;
			const cl = document.createElement('div');
			cl.className = 'cluster';
			const lvPill = document.createElement('span');
			lvPill.className = 'pill pill--cream';
			lvPill.textContent = m.skill_level;
			const stBadge = document.createElement('span');
			stBadge.className = 'status-badge status-badge--ok';
			stBadge.setAttribute('data-match-status-badge', '');
			stBadge.textContent = 'Açık';
			cl.appendChild(lvPill);
			cl.appendChild(stBadge);
			top.appendChild(spPill);
			top.appendChild(cl);

			const head = document.createElement('div');
			head.className = 'match-card__head';
			const title = document.createElement('h3');
			title.className = 'match-card__title';
			title.textContent = m.court_name;
			const meta = document.createElement('div');
			meta.className = 'match-card__meta';
			[m.match_date_tr, m.match_time, m.creator_name].forEach(function (txt) {
				const s = document.createElement('span');
				s.textContent = txt;
				meta.appendChild(s);
			});
			head.appendChild(title);
			head.appendChild(meta);

			const priceBox = document.createElement('div');
			priceBox.className = 'match-price-box';
			const priceMain = document.createElement('div');
			priceMain.className = 'match-price-box__main';
			const tag = document.createElement('span');
			tag.className = 'match-price-box__tag';
			tag.textContent = 'Otomatik Bölünmüş Ücret';
			const split = document.createElement('strong');
			split.className = 'match-price-box__split';
			split.textContent = 'Kişi Başı: ' + fmtTr.format(Math.round(m.per_player)) + ' ₺';
			priceMain.appendChild(tag);
			priceMain.appendChild(split);
			const tot = document.createElement('span');
			tot.className = 'match-price-box__total';
			tot.textContent = 'Toplam: ' + fmtTr.format(Math.round(m.total_price)) + ' ₺';
			priceBox.appendChild(priceMain);
			priceBox.appendChild(tot);

			const prog = document.createElement('div');
			prog.className = 'match-progress';
			const prow = document.createElement('div');
			prow.className = 'match-progress__row';
			const pcnt = document.createElement('strong');
			pcnt.setAttribute('data-match-count-text', '');
			pcnt.textContent = m.current_players + '/' + m.total_players + ' Oyuncu';
			const pleft = document.createElement('span');
			pleft.setAttribute('data-match-left-text', '');
			pleft.textContent = left > 0 ? left + ' kişi aranıyor' : 'Kadro tamamlandı';
			prow.appendChild(pcnt);
			prow.appendChild(pleft);
			const track = document.createElement('div');
			track.className = 'match-progress__track';
			track.setAttribute('aria-hidden', 'true');
			const fill = document.createElement('span');
			fill.className = 'match-progress__fill';
			fill.setAttribute('data-match-bar', '');
			fill.style.width = pct + '%';
			track.appendChild(fill);
			prog.appendChild(prow);
			prog.appendChild(track);

			article.appendChild(top);
			article.appendChild(head);
			article.appendChild(priceBox);
			article.appendChild(prog);

			if (m.notes) {
				const noteP = document.createElement('p');
				noteP.className = 'match-card__notes';
				noteP.textContent = m.notes;
				article.appendChild(noteP);
			}

			const playersWrap = document.createElement('div');
			playersWrap.className = 'match-players';
			const plLabel = document.createElement('span');
			plLabel.className = 'match-players__label';
			plLabel.textContent = 'Katılan Oyuncular';
			const plList = document.createElement('ul');
			plList.className = 'match-players__list';
			plList.setAttribute('role', 'list');
			plList.setAttribute('data-match-players', '');
			(m.players || []).forEach(function (name) {
				const li = document.createElement('li');
				li.className = 'match-player-chip';
				li.textContent = name;
				plList.appendChild(li);
			});
			playersWrap.appendChild(plLabel);
			playersWrap.appendChild(plList);
			article.appendChild(playersWrap);

			const foot = document.createElement('div');
			foot.className = 'match-card__foot';
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'btn btn--ghost btn--block';
			btn.setAttribute('data-toggle-match-join', String(m.id));
			btn.textContent = 'Maçtan Ayrıl';
			foot.appendChild(btn);
			article.appendChild(foot);

			return article;
		}

		function applyJoinResultToCard(card, btn, d) {
			const cur = Number(d.current_players) || 0;
			const tot = Math.max(1, Number(d.total_players) || 1);
			const pct = Math.min(100, Math.round((cur / tot) * 100));
			const left = Math.max(0, tot - cur);
			const isFull = d.status === 'dolu' || cur >= tot;

			const countEl = card.querySelector('[data-match-count-text]');
			const leftEl = card.querySelector('[data-match-left-text]');
			const barEl = card.querySelector('[data-match-bar]');
			const statusEl = card.querySelector('[data-match-status-badge]');
			const playersEl = card.querySelector('[data-match-players]');

			if (countEl) {
				countEl.textContent = cur + '/' + tot + ' Oyuncu';
			}
			if (leftEl) {
				leftEl.textContent = left > 0 ? left + ' kişi aranıyor' : 'Kadro tamamlandı';
			}
			if (barEl) {
				barEl.style.width = pct + '%';
			}
			if (statusEl) {
				statusEl.textContent = isFull ? 'Kadro Doldu' : 'Açık';
				statusEl.className = 'status-badge ' + (isFull ? 'status-badge--cancel' : 'status-badge--ok');
			}
			if (playersEl && Array.isArray(d.players)) {
				playersEl.innerHTML = '';
				d.players.forEach(function (name) {
					const li = document.createElement('li');
					li.className = 'match-player-chip';
					li.textContent = name;
					playersEl.appendChild(li);
				});
			}

			card.classList.toggle('is-full', isFull);
			card.classList.toggle('is-joined', Boolean(d.is_joined));

			if (btn) {
				if (d.is_joined) {
					btn.className = 'btn btn--ghost btn--block';
					btn.textContent = 'Maçtan Ayrıl';
					btn.disabled = false;
				} else if (isFull) {
					btn.className = 'btn btn--cream btn--block';
					btn.textContent = 'Kadro Doldu';
					btn.disabled = true;
				} else {
					btn.className = 'btn btn--primary cherry-magnetic btn--block';
					btn.textContent = 'Maça Katıl';
					btn.disabled = false;
				}
			}

			if (d.is_joined && typeof window.triggerCherryBurst === 'function') {
				window.triggerCherryBurst();
			}
			refreshHeroCounters();
		}

		// Yeni Maç İlanı Oluşturma (AJAX — Üye Girişi Zorunlu)
		if (createForm && ajaxUrl) {
			createForm.addEventListener('submit', function (event) {
				event.preventDefault();
				if (!isLoggedIn || !ajaxCfg.isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal('Yeni maç ilanı oluşturabilmek için giriş yapmalısınız.');
					}
					return;
				}
				if (createSubmit) {
					createSubmit.disabled = true;
				}
				const fd = new FormData(createForm);
				fd.append('action', 'cherry_create_match');
				fd.append('nonce', ajaxNonce);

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
								window.cherryShowAuthModal('Yeni maç ilanı oluşturabilmek için giriş yapmalısınız.');
							}
							return;
						}
						if (!res || !res.success || !res.data || !res.data.match) {
							const msg = (res && res.data && res.data.message) || 'Maç ilanı oluşturulamadı.';
							showMatchFeedback(createFeedback, 'error', msg);
							return;
						}
						if (grid) {
							const card = buildMatchCard(res.data.match);
							grid.insertBefore(card, grid.firstChild);
						}
						createForm.reset();
						updateSplitPreview();
						setFormPanelOpen(false);
						activeSport = 'tumu';
						activeLevel = 'tumu';
						sportBtns.forEach(function (b, idx) {
							b.classList.toggle('is-active', idx === 0);
							b.setAttribute('aria-pressed', String(idx === 0));
						});
						levelBtns.forEach(function (b, idx) {
							b.classList.toggle('is-active', idx === 0);
							b.setAttribute('aria-pressed', String(idx === 0));
						});
						applyMatchFilters();
						refreshHeroCounters();
						showMatchFeedback(globalFeedback, 'success', res.data.message || 'Maç ilanı yayınlandı!');
						if (typeof window.triggerCherryBurst === 'function') {
							window.triggerCherryBurst();
						}
					})
					.catch(function () {
						showMatchFeedback(createFeedback, 'error', 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.');
					})
					.finally(function () {
						if (createSubmit) {
							createSubmit.disabled = false;
						}
					});
			});
		}

		// Maça Katıl / Maçtan Ayrıl (Delegated AJAX — Üye Girişi Zorunlu)
		if (grid && ajaxUrl) {
			grid.addEventListener('click', function (event) {
				const btn = event.target.closest('[data-toggle-match-join]');
				if (!btn || btn.disabled) {
					return;
				}

				if (!isLoggedIn || !ajaxCfg.isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal('Maça katılmak için giriş yapmalısınız.');
					}
					return;
				}

				const matchId = btn.getAttribute('data-toggle-match-join');
				const card = btn.closest('[data-match-card]');
				if (!matchId || !card) {
					return;
				}

				btn.disabled = true;
				const fd = new FormData();
				fd.append('action', 'cherry_toggle_match_join');
				fd.append('nonce', ajaxNonce);
				fd.append('match_id', matchId);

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
								window.cherryShowAuthModal('Maça katılmak için giriş yapmalısınız.');
							}
							btn.disabled = false;
							return;
						}
						if (!res || !res.success || !res.data) {
							const msg = (res && res.data && res.data.message) || 'İşlem tamamlanamadı.';
							showMatchFeedback(globalFeedback, 'error', msg);
							btn.disabled = false;
							return;
						}
						applyJoinResultToCard(card, btn, res.data);
						showMatchFeedback(globalFeedback, 'success', res.data.message || 'Güncellendi.');
					})
					.catch(function () {
						showMatchFeedback(globalFeedback, 'error', 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.');
						btn.disabled = false;
					});
			});
		}
	}

	/* ------------------------------------------------------------------------
	   18. Sıkça Sorulan Sorular (Akordeon)
	   ------------------------------------------------------------------------ */
	function initFaqAccordion() {
		document.querySelectorAll('[data-faq-accordion]').forEach(function (list) {
			const items = Array.from(list.querySelectorAll('[data-faq-item]'));

			list.addEventListener('click', function (event) {
				const trigger = event.target.closest('[data-faq-trigger]');
				if (!trigger) {
					return;
				}
				const currentItem = trigger.closest('[data-faq-item]');
				const willOpen = trigger.getAttribute('aria-expanded') !== 'true';

				items.forEach(function (item) {
					const btn = item.querySelector('[data-faq-trigger]');
					const open = item === currentItem ? willOpen : false;
					item.classList.toggle('is-open', open);
					if (btn) {
						btn.setAttribute('aria-expanded', String(open));
					}
				});
			});
		});
	}

	/* ------------------------------------------------------------------------
	   19. Resmi Rezervasyon Makbuzu / PDF Modalı (Üye Paneli)
	   ------------------------------------------------------------------------ */
	function initReceiptModal() {
		const modal = document.querySelector('[data-receipt-modal]');
		if (!modal) {
			return;
		}

		const noEl = modal.querySelector('[data-rc-no]');
		const statusEl = modal.querySelector('[data-rc-status]');
		const memberEl = modal.querySelector('[data-rc-member]');
		const codeEl = modal.querySelector('[data-rc-member-code]');
		const emailEl = modal.querySelector('[data-rc-email]');
		const typeEl = modal.querySelector('[data-rc-type]');
		const targetEl = modal.querySelector('[data-rc-target]');
		const trainerEl = modal.querySelector('[data-rc-trainer]');
		const datetimeEl = modal.querySelector('[data-rc-datetime]');
		const priceEl = modal.querySelector('[data-rc-price]');
		const notesEl = modal.querySelector('[data-rc-notes]');
		const issuedEl = modal.querySelector('[data-rc-issued]');
		const qrMount = modal.querySelector('[data-receipt-qr-mount]');
		const printBtn = modal.querySelector('[data-print-receipt]');
		let lastTrigger = null;

		function closeModal() {
			modal.hidden = true;
			document.body.classList.remove('cherry-modal-open');
			document.body.classList.remove('cherry-printing-receipt');
			if (lastTrigger && typeof lastTrigger.focus === 'function') {
				lastTrigger.focus();
			}
		}

		function openFromButton(btn) {
			lastTrigger = btn;
			const no = btn.getAttribute('data-receipt-no') || 'CHR-REC-0000';
			const statusText = btn.getAttribute('data-receipt-status') || 'Onaylandı';
			const statusKey = btn.getAttribute('data-receipt-status-key') || 'onaylandi';
			const dateStr = btn.getAttribute('data-receipt-date') || '';
			const timeStr = btn.getAttribute('data-receipt-time') || '';
			const qrData = btn.getAttribute('data-receipt-qr') || ('CHERRY-SPORTS|RECEIPT:' + no);

			if (noEl) {
				noEl.textContent = '#' + no;
			}
			if (statusEl) {
				statusEl.textContent = statusText;
				statusEl.className = 'status-badge' + (statusKey === 'onaylandi' ? ' status-badge--ok' : statusKey === 'iptal' ? ' status-badge--cancel' : '');
			}
			if (memberEl) {
				memberEl.textContent = btn.getAttribute('data-receipt-member') || '—';
			}
			if (codeEl) {
				codeEl.textContent = btn.getAttribute('data-receipt-member-code') || '—';
			}
			if (emailEl) {
				emailEl.textContent = btn.getAttribute('data-receipt-email') || '—';
			}
			if (typeEl) {
				typeEl.textContent = btn.getAttribute('data-receipt-type') || '—';
			}
			if (targetEl) {
				targetEl.textContent = btn.getAttribute('data-receipt-target') || '—';
			}
			if (trainerEl) {
				trainerEl.textContent = btn.getAttribute('data-receipt-trainer') || 'Cherry Sports Ekibi';
			}
			if (datetimeEl) {
				datetimeEl.textContent = [dateStr, timeStr].filter(Boolean).join(' · ') || '—';
			}
			if (priceEl) {
				priceEl.textContent = btn.getAttribute('data-receipt-price') || '—';
			}
			if (notesEl) {
				notesEl.textContent = btn.getAttribute('data-receipt-notes') || '—';
			}
			if (issuedEl) {
				try {
					issuedEl.textContent = new Intl.DateTimeFormat('tr-TR', {
						day: '2-digit',
						month: '2-digit',
						year: 'numeric',
						hour: '2-digit',
						minute: '2-digit',
					}).format(new Date());
				} catch (e) {
					issuedEl.textContent = dateStr;
				}
			}

			if (qrMount) {
				qrMount.innerHTML = '';
				if (window.CherryQR && typeof window.CherryQR.renderSvg === 'function') {
					qrMount.innerHTML = window.CherryQR.renderSvg(qrData, {
						dark: '#2B0A10',
						light: '#FFFFFF',
					});
				} else {
					const fallback = document.createElement('span');
					fallback.textContent = no;
					qrMount.appendChild(fallback);
				}
			}

			modal.hidden = false;
			document.body.classList.add('cherry-modal-open');
			if (printBtn) {
				printBtn.focus();
			}
		}

		document.addEventListener('click', function (event) {
			const openBtn = event.target.closest('[data-open-receipt]');
			if (openBtn) {
				openFromButton(openBtn);
				return;
			}
			if (!modal.hidden && event.target.closest('[data-receipt-close]')) {
				closeModal();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !modal.hidden) {
				closeModal();
			}
		});

		if (printBtn) {
			printBtn.addEventListener('click', function () {
				document.body.classList.add('cherry-printing-receipt');
				const cleanup = function () {
					document.body.classList.remove('cherry-printing-receipt');
				};
				window.addEventListener('afterprint', cleanup, { once: true });
				window.print();
				window.setTimeout(cleanup, 1500);
			});
		}
	}

	/* ------------------------------------------------------------------------
	   20. Yıldızlı Değerlendirme & Üye Yorumları (Tekil Antrenör & Salon)
	   ------------------------------------------------------------------------ */
	function initReviews() {
		const sections = document.querySelectorAll('[data-reviews-section]');
		if (!sections.length) {
			return;
		}

		const ajax = window.cherryAjax || cfg;
		const labels = {
			1: '1 / 5 — Geliştirilmeli',
			2: '2 / 5 — İdare Eder',
			3: '3 / 5 — İyi',
			4: '4 / 5 — Çok İyi',
			5: '5 / 5 — Mükemmel',
		};

		sections.forEach(function (section) {
			const targetType = section.getAttribute('data-target-type') || '';
			const targetId = section.getAttribute('data-target-id') || '';
			const form = section.querySelector('[data-review-form]');
			const picker = section.querySelector('[data-star-picker]');
			const starBtns = picker ? Array.from(picker.querySelectorAll('[data-star-btn]')) : [];
			const ratingInput = section.querySelector('[data-star-value]');
			const starLabel = section.querySelector('[data-star-label]');
			const feedback = section.querySelector('[data-review-feedback]');
			const submitBtn = section.querySelector('[data-review-submit]');
			const list = section.querySelector('[data-reviews-list]');
			const avgScoreEl = section.querySelector('[data-reviews-avg-score]');
			const avgCountEl = section.querySelector('[data-reviews-avg-count]');

			function setStars(val) {
				const num = Math.max(1, Math.min(5, Number(val) || 5));
				if (ratingInput) {
					ratingInput.value = String(num);
				}
				starBtns.forEach(function (btn) {
					const s = Number(btn.getAttribute('data-star-btn')) || 0;
					btn.classList.toggle('is-active', s <= num);
					btn.setAttribute('aria-checked', String(s === num));
				});
				if (starLabel) {
					starLabel.textContent = labels[num] || (num + ' / 5');
				}
			}

			starBtns.forEach(function (btn) {
				btn.addEventListener('click', function () {
					setStars(btn.getAttribute('data-star-btn'));
				});
			});

			if (!form) {
				return;
			}

			form.addEventListener('submit', function (event) {
				event.preventDefault();

				if (!ajax.isLoggedIn) {
					if (typeof window.cherryShowAuthModal === 'function') {
						window.cherryShowAuthModal('Değerlendirme yazabilmek için giriş yapmalısınız.');
					}
					return;
				}

				const commentField = form.querySelector('textarea[name="comment"]');
				const commentText = commentField ? commentField.value.trim() : '';
				if (commentText.length < 5) {
					renderFeedback(feedback, 'error', 'Lütfen en az 5 karakterlik bir yorum yazın.');
					if (commentField) {
						commentField.focus();
					}
					return;
				}

				if (submitBtn) {
					submitBtn.disabled = true;
				}
				const fd = new FormData(form);
				fd.append('action', 'cherry_submit_review');
				fd.append('nonce', ajax.nonce || '');

				fetch(ajax.ajaxUrl, {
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
								window.cherryShowAuthModal('Değerlendirme yazabilmek için giriş yapmalısınız.');
							}
							return;
						}
						if (!res || !res.success || !res.data || !res.data.review) {
							const msg = (res && res.data && res.data.message) || 'Değerlendirme gönderilemedi.';
							renderFeedback(feedback, 'error', msg);
							return;
						}

						const rev = res.data.review;
						const sum = res.data.summary;

						if (list) {
							const emptyItem = list.querySelector('[data-reviews-empty]');
							if (emptyItem) {
								emptyItem.remove();
							}

							const li = document.createElement('li');
							li.className = 'review-feed-card';

							const top = document.createElement('div');
							top.className = 'review-feed-card__top';

							const author = document.createElement('div');
							author.className = 'review-feed-card__author';

							const avatar = document.createElement('span');
							avatar.className = 'review-avatar review-avatar--sm';
							avatar.setAttribute('aria-hidden', 'true');
							avatar.textContent = rev.initials || 'ÜY';

							const info = document.createElement('div');
							const nameStrong = document.createElement('strong');
							nameStrong.textContent = rev.author_name || 'Üye';
							const dateSpan = document.createElement('span');
							dateSpan.textContent = rev.date || '';
							info.appendChild(nameStrong);
							info.appendChild(dateSpan);

							author.appendChild(avatar);
							author.appendChild(info);

							const rVal = Math.max(1, Math.min(5, Number(rev.rating) || 5));
							const stars = document.createElement('span');
							stars.className = 'review-feed-stars';
							stars.setAttribute('aria-label', '5 üzerinden ' + rVal + ' yıldız');
							stars.textContent = '★'.repeat(rVal) + '☆'.repeat(5 - rVal);

							top.appendChild(author);
							top.appendChild(stars);

							const body = document.createElement('p');
							body.className = 'review-feed-card__body';
							body.textContent = rev.comment || '';

							li.appendChild(top);
							li.appendChild(body);
							list.insertBefore(li, list.firstChild);
						}

						if (sum) {
							if (avgScoreEl) {
								avgScoreEl.textContent = sum.formatted || '5.0';
							}
							if (avgCountEl) {
								avgCountEl.textContent = sum.count + ' Değerlendirme';
							}
							const pillKey = targetType + '-' + targetId;
							document.querySelectorAll('[data-rating-summary="' + pillKey + '"]').forEach(function (pill) {
								pill.textContent = '★ ' + sum.formatted + ' (' + sum.count + ')';
							});
						}

						if (commentField) {
							commentField.value = '';
						}
						setStars(5);
						renderFeedback(feedback, 'success', res.data.message || 'Değerlendirmeniz yayınlandı!');
						if (typeof window.triggerCherryBurst === 'function') {
							window.triggerCherryBurst();
						}
					})
					.catch(function () {
						renderFeedback(feedback, 'error', 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.');
					})
					.finally(function () {
						if (submitBtn) {
							submitBtn.disabled = false;
						}
					});
			});
		});
	}

	/* ------------------------------------------------------------------------
	   Başlat
	   ------------------------------------------------------------------------ */
	function safeInit(fn) {
		try {
			fn();
		} catch (err) {
			console.error('Cherry Sports modül hatası:', err);
		}
	}

	function boot() {
		[
			initStickyHeader,
			initMobileNav,
			initUserDropdown,
			initDemoLoginFill,
			initAuthModal,
			initScrollReveal,
			initAccessibilityToolbar,
			initForms,
			initLiveCounters,
			initProgramAdvisor,
			initPtPage,
			initTrainerFilter,
			initOnlineCalendar,
			initTimeSlotPickers,
			initHallBooking,
			initAjaxBookingForms,
			initMembershipPlans,
			initMemberDashboard,
			initReceiptModal,
			initBookingReminders,
			initFitnessCalculator,
			initLiveOccupancy,
			initAnnouncementBar,
			initMatchmaking,
			initReviews,
			initFaqAccordion,
		].forEach(safeInit);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
