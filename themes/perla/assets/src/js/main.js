/**
 * Perla – front-end behaviour (no jQuery).
 * Navigation, sticky header, carousels and the "Öppet nu" status.
 */
import { initOpenStatus } from './modules/open-status';
import { initCarousels } from './modules/carousel';

const i18n = window.perlaI18n || { menuOpen: 'Öppna menyn', menuClose: 'Stäng menyn' };

function initNavigation() {
	const toggle = document.querySelector('[data-perla-nav-toggle]');
	const nav = document.getElementById('perla-nav');
	if (!toggle || !nav) {
		return;
	}
	const label = toggle.querySelector('.screen-reader-text');

	const setOpen = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		nav.classList.toggle('is-open', open);
		document.body.classList.toggle('perla-nav-open', open);
		if (label) {
			label.textContent = open ? i18n.menuClose : i18n.menuOpen;
		}
		if (open) {
			const first = nav.querySelector('a, button');
			if (first) {
				first.focus();
			}
		}
	};

	toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && nav.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	// Close when clicking the dimmed backdrop.
	document.addEventListener('click', (event) => {
		if (nav.classList.contains('is-open') && !nav.contains(event.target) && !toggle.contains(event.target)) {
			setOpen(false);
		}
	});

	// Sub menus: toggle buttons (keyboard and touch).
	nav.querySelectorAll('.perla-submenu-toggle').forEach((button) => {
		button.addEventListener('click', () => {
			const item = button.closest('.menu-item-has-children');
			const open = button.getAttribute('aria-expanded') !== 'true';
			button.setAttribute('aria-expanded', String(open));
			item.classList.toggle('is-open', open);
		});
	});

	// Escape closes an open sub menu on desktop.
	nav.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') {
			return;
		}
		const item = event.target.closest('.menu-item-has-children.is-open');
		if (item) {
			const button = item.querySelector('.perla-submenu-toggle');
			item.classList.remove('is-open');
			button.setAttribute('aria-expanded', 'false');
			button.focus();
		}
	});
}

function initStickyHeader() {
	const header = document.querySelector('[data-perla-header]');
	if (!header) {
		return;
	}
	if (document.body.classList.contains('has-sticky-header')) {
		header.classList.add('is-shrink');
	}
	const cta = document.querySelector('.perla-mobile-cta');
	const footer = document.querySelector('.perla-footer');
	let ticking = false;

	const update = () => {
		header.classList.toggle('is-scrolled', window.scrollY > 24);
		if (cta && footer) {
			// Hide the sticky booking bar when the footer is visible.
			cta.classList.toggle('is-hidden', footer.getBoundingClientRect().top < window.innerHeight);
		}
		ticking = false;
	};
	window.addEventListener('scroll', () => {
		if (!ticking) {
			window.requestAnimationFrame(update);
			ticking = true;
		}
	}, { passive: true });
	update();
}

function ready(fn) {
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', fn);
	} else {
		fn();
	}
}

ready(() => {
	initNavigation();
	initStickyHeader();
	initCarousels(document);
	initOpenStatus(document);
});

// Elementor editor: re-run for widgets added in the preview.
window.addEventListener('elementor/frontend/init', () => {
	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/global', (scope) => {
			const el = scope && scope[0] ? scope[0] : scope;
			initCarousels(el);
			initOpenStatus(el);
		});
	}
});
