/**
 * Cherry Sports — Kiraz Fiziği, Kutlama Patlaması ve 3D Cam Kart Eğimi
 *
 * 1. Tıklamada Kiraz Yağmuru (3-5 SVG kiraz / çiçek yaprağı, yerçekimi fiziği, maks 35 parçacık)
 * 2. window.triggerCherryBurst() (Rezervasyon / üyelik onayında 26 parçacıklı kutlama)
 * 3. .cherry-tilt-card 3D eğim + yumuşak yansıma
 * 4. WCAG Animasyonları Durdur (body.cherry-no-anim / html.a11y-no-motion / prefers-reduced-motion)
 *
 * @package CherrySports
 */
(function () {
	'use strict';

	const reducedMq = window.matchMedia('(prefers-reduced-motion: reduce)');
	const finePointerMq = window.matchMedia('(hover: hover) and (pointer: fine)');
	const MAX_PARTICLES = 35;

	function isMotionDisabled() {
		return (
			reducedMq.matches ||
			document.documentElement.classList.contains('a11y-no-motion') ||
			document.body.classList.contains('cherry-no-anim')
		);
	}

	const MINI_CHERRY_SVG =
		'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
		'<path d="M8 12C9 7.5 11.5 4.5 15 3" stroke="#5C242E" stroke-width="1.6" stroke-linecap="round"/>' +
		'<path d="M16 14C16.2 9.5 15.8 6 15 3" stroke="#5C242E" stroke-width="1.6" stroke-linecap="round"/>' +
		'<path d="M15 3C17.2 1.2 20.5 1.5 22 3.2C20 5.4 17.2 5.4 15 3Z" fill="#74C69D"/>' +
		'<circle cx="16" cy="17.5" r="4.5" fill="#EA3323"/>' +
		'<circle cx="8.2" cy="16.2" r="4.8" fill="#EA3323" stroke="#FFF5F7" stroke-width="0.9"/>' +
		'<ellipse cx="6.5" cy="14.2" rx="1.6" ry="1" transform="rotate(-30 6.5 14.2)" fill="#FFFFFF" fill-opacity="0.82"/>' +
		'</svg>';

	const PETAL_SVG =
		'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
		'<path d="M12 2C7 7 6 14 12 22C18 14 17 7 12 2Z" fill="#FFB7C5" stroke="#FFF5F7" stroke-width="1.2"/>' +
		'<circle cx="12" cy="12" r="2" fill="#E8DCC4"/>' +
		'</svg>';

	const SPARKLE_SVG =
		'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
		'<path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" fill="#E8DCC4" stroke="#EA3323" stroke-width="1"/>' +
		'</svg>';

	let layer = null;
	const particles = [];
	let rafId = null;

	function ensureLayer() {
		if (layer) {
			return layer;
		}
		layer = document.createElement('div');
		layer.className = 'cherry-fx-layer';
		layer.setAttribute('aria-hidden', 'true');
		document.body.appendChild(layer);
		return layer;
	}

	function removeParticle(index) {
		const p = particles[index];
		if (p && p.el && p.el.parentNode) {
			p.el.parentNode.removeChild(p.el);
		}
		particles.splice(index, 1);
	}

	function clearAllParticles() {
		while (particles.length) {
			removeParticle(particles.length - 1);
		}
		if (rafId) {
			window.cancelAnimationFrame(rafId);
			rafId = null;
		}
	}

	function spawnParticle(opts) {
		if (isMotionDisabled()) {
			return;
		}
		while (particles.length >= MAX_PARTICLES) {
			removeParticle(0);
		}

		const el = document.createElement('span');
		el.className = 'cherry-fx-particle';
		el.innerHTML = opts.svg;
		ensureLayer().appendChild(el);

		particles.push({
			el: el,
			x: opts.x,
			y: opts.y,
			vx: opts.vx,
			vy: opts.vy,
			g: opts.g,
			rot: opts.rot,
			vr: opts.vr,
			scale: opts.scale,
			life: 0,
			maxLife: opts.maxLife,
			sway: opts.sway || 0,
		});

		if (!rafId) {
			rafId = window.requestAnimationFrame(stepParticles);
		}
	}

	function stepParticles() {
		if (isMotionDisabled() || !particles.length) {
			clearAllParticles();
			return;
		}

		const vh = window.innerHeight;
		for (let i = particles.length - 1; i >= 0; i--) {
			const p = particles[i];
			p.life += 1;
			p.vy += p.g;
			p.x += p.vx + (p.sway ? Math.sin(p.life * 0.12) * p.sway : 0);
			p.y += p.vy;
			p.rot += p.vr;

			const progress = p.life / p.maxLife;
			const opacity = progress < 0.7 ? 1 : Math.max(0, 1 - (progress - 0.7) / 0.3);

			p.el.style.transform =
				'translate3d(' +
				p.x.toFixed(1) +
				'px,' +
				p.y.toFixed(1) +
				'px,0) rotate(' +
				p.rot.toFixed(1) +
				'deg) scale(' +
				p.scale.toFixed(2) +
				')';
			p.el.style.opacity = opacity.toFixed(2);

			if (p.life >= p.maxLife || p.y > vh + 48) {
				removeParticle(i);
			}
		}

		if (particles.length) {
			rafId = window.requestAnimationFrame(stepParticles);
		} else {
			rafId = null;
		}
	}

	/* 1. Tıklamada Kiraz Yağmuru */
	function initClickDrop() {
		const fxCfg = window.cherryFxConfig || {};
		if (fxCfg.rainEnabled === false) {
			return;
		}
		document.addEventListener('click', function (e) {
			if (isMotionDisabled()) {
				return;
			}
			if (e.target && e.target.closest('input, textarea, select, option, [contenteditable]')) {
				return;
			}
			if (e.clientX === 0 && e.clientY === 0) {
				return;
			}

			const count = 3 + Math.floor(Math.random() * 3); // 3 - 5 parçacık
			for (let i = 0; i < count; i++) {
				const isCherry = i % 2 === 0;
				spawnParticle({
					svg: isCherry ? MINI_CHERRY_SVG : PETAL_SVG,
					x: e.clientX - 10 + (Math.random() - 0.5) * 14,
					y: e.clientY - 10,
					vx: (Math.random() - 0.5) * 3.8,
					vy: -3.2 - Math.random() * 2.8,
					g: 0.19 + Math.random() * 0.06,
					rot: Math.random() * 360,
					vr: (Math.random() - 0.5) * 7,
					scale: 0.78 + Math.random() * 0.36,
					maxLife: 48 + Math.floor(Math.random() * 22),
				});
			}
		});
	}

	/* 2. Kutlama Efekti: window.triggerCherryBurst() */
	window.triggerCherryBurst = function () {
		if (isMotionDisabled()) {
			return;
		}
		const vw = window.innerWidth;
		const total = 26;
		const svgs = [MINI_CHERRY_SVG, PETAL_SVG, SPARKLE_SVG];

		for (let i = 0; i < total; i++) {
			window.setTimeout(function () {
				spawnParticle({
					svg: svgs[i % svgs.length],
					x: Math.random() * Math.max(240, vw - 24),
					y: -24 - Math.random() * 40,
					vx: (Math.random() - 0.5) * 1.4,
					vy: 1.4 + Math.random() * 2.4,
					g: 0.075 + Math.random() * 0.04,
					rot: Math.random() * 360,
					vr: (Math.random() - 0.5) * 5.5,
					scale: 0.9 + Math.random() * 0.45,
					sway: 0.7 + Math.random() * 0.9,
					maxLife: 120 + Math.floor(Math.random() * 50),
				});
			}, i * 32);
		}
	};

	/* 3. 3D Cam Kart Eğim Efekti (.cherry-tilt-card) */
	function initTiltCards() {
		if (!finePointerMq.matches) {
			return;
		}

		document.querySelectorAll('.cherry-tilt-card').forEach(function (card) {
			card.addEventListener('pointermove', function (e) {
				if (isMotionDisabled()) {
					card.style.transform = '';
					return;
				}
				const rect = card.getBoundingClientRect();
				const px = (e.clientX - rect.left) / rect.width;
				const py = (e.clientY - rect.top) / rect.height;
				const rx = (0.5 - py) * 9;
				const ry = (px - 0.5) * 10;

				card.style.transform =
					'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
				card.style.setProperty('--glare-x', (px * 100).toFixed(1) + '%');
				card.style.setProperty('--glare-y', (py * 100).toFixed(1) + '%');
				card.style.setProperty('--glare-o', '1');
			});

			card.addEventListener('pointerleave', function () {
				card.style.transform = '';
				card.style.setProperty('--glare-o', '0');
			});
		});
	}

	/* 4. Manyetik Ana CTA Butonları (±5px yumuşak çekim, sadece masaüstü fare) */
	function initMagneticButtons() {
		if (!finePointerMq.matches) {
			return;
		}
		const maxOffset = 5;

		document.querySelectorAll('.btn--primary, .btn-primary, .cherry-magnetic').forEach(function (btn) {
			btn.addEventListener('pointermove', function (e) {
				if (isMotionDisabled()) {
					btn.style.transform = '';
					return;
				}
				const rect = btn.getBoundingClientRect();
				const relX = (e.clientX - rect.left) / rect.width - 0.5;
				const relY = (e.clientY - rect.top) / rect.height - 0.5;
				const dx = Math.max(-maxOffset, Math.min(maxOffset, relX * maxOffset * 2));
				const dy = Math.max(-maxOffset, Math.min(maxOffset, relY * maxOffset * 2));
				btn.style.transform = 'translate3d(' + dx.toFixed(2) + 'px,' + dy.toFixed(2) + 'px,0)';
			});

			btn.addEventListener('pointerleave', function () {
				btn.style.transform = '';
			});
		});
	}

	function initMotionWatch() {
		const observer = new MutationObserver(function () {
			if (isMotionDisabled()) {
				clearAllParticles();
				document.querySelectorAll('.cherry-tilt-card, .btn--primary, .btn-primary, .cherry-magnetic').forEach(function (el) {
					el.style.transform = '';
					el.style.setProperty('--glare-o', '0');
				});
			}
		});
		observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
		observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });
	}

	function bootFx() {
		initClickDrop();
		initTiltCards();
		initMagneticButtons();
		initMotionWatch();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', bootFx);
	} else {
		bootFx();
	}
})();
