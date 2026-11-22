/**
 * Gallery: category filter and an accessible lightbox (focus trap, Esc, arrows).
 */
import { initGalleryFilters } from './modules/gallery-filter';

const ICON_CLOSE = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>';
const ICON_ARROW = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="perla-icon"><path d="M4 12h16m-6-6 6 6-6 6"/></svg>';

function openLightbox(links, index, opener) {
	let current = index;
	const box = document.createElement('div');
	box.className = 'perla-lightbox';
	box.setAttribute('role', 'dialog');
	box.setAttribute('aria-modal', 'true');
	box.setAttribute('aria-label', 'Bildvisning');
	box.innerHTML = `<figure><img alt=""><figcaption></figcaption></figure>
		<button type="button" class="perla-lightbox__close" aria-label="Stäng">${ICON_CLOSE}</button>
		<button type="button" class="perla-lightbox__prev" aria-label="Föregående bild">${ICON_ARROW}</button>
		<button type="button" class="perla-lightbox__next" aria-label="Nästa bild">${ICON_ARROW}</button>`;
	const img = box.querySelector('img');
	const caption = box.querySelector('figcaption');
	const show = (i) => {
		current = (i + links.length) % links.length;
		const link = links[current];
		const thumb = link.querySelector('img');
		img.src = link.href;
		img.alt = thumb ? thumb.alt : '';
		caption.textContent = link.dataset.caption || '';
	};
	const close = () => {
		box.remove();
		document.removeEventListener('keydown', onKey);
		document.body.style.overflow = '';
		opener.focus();
	};
	const onKey = (event) => {
		if (event.key === 'Escape') {
			close();
		} else if (event.key === 'ArrowRight') {
			show(current + 1);
		} else if (event.key === 'ArrowLeft') {
			show(current - 1);
		} else if (event.key === 'Tab') {
			const focusables = box.querySelectorAll('button');
			const first = focusables[0];
			const last = focusables[focusables.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	};
	box.querySelector('.perla-lightbox__close').addEventListener('click', close);
	box.querySelector('.perla-lightbox__prev').addEventListener('click', () => show(current - 1));
	box.querySelector('.perla-lightbox__next').addEventListener('click', () => show(current + 1));
	box.addEventListener('click', (event) => {
		if (event.target === box) {
			close();
		}
	});
	if (links.length < 2) {
		box.querySelector('.perla-lightbox__prev').hidden = true;
		box.querySelector('.perla-lightbox__next').hidden = true;
	}
	document.body.appendChild(box);
	document.body.style.overflow = 'hidden';
	document.addEventListener('keydown', onKey);
	show(index);
	box.querySelector('.perla-lightbox__close').focus();
}

function initLightbox(root) {
	root.querySelectorAll('.perla-gallery:not([data-lb-ready])').forEach((gallery) => {
		gallery.dataset.lbReady = '1';
		gallery.addEventListener('click', (event) => {
			const link = event.target.closest('[data-perla-lightbox]');
			if (!link) {
				return;
			}
			event.preventDefault();
			const links = [...gallery.querySelectorAll('[data-perla-lightbox]')].filter((a) => !a.closest('[hidden]'));
			openLightbox(links, links.indexOf(link), link);
		});
	});
}

function init(root) {
	initLightbox(root);
	initGalleryFilters(root);
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', () => init(document));
} else {
	init(document);
}
window.addEventListener('elementor/frontend/init', () => {
	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/perla-gallery.default', (scope) => init(scope[0] || scope));
	}
});
