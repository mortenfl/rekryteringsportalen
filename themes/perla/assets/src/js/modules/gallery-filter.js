/**
 * Category filter chips for the gallery.
 *
 * @param {ParentNode} root
 */
export function initGalleryFilters(root) {
	root.querySelectorAll('.perla-chips:not([data-ready])').forEach((chips) => {
		chips.dataset.ready = '1';
		const gallery = chips.nextElementSibling;
		if (!gallery) {
			return;
		}
		chips.addEventListener('click', (event) => {
			const chip = event.target.closest('[data-filter]');
			if (!chip) {
				return;
			}
			const filter = chip.dataset.filter;
			chips.querySelectorAll('[data-filter]').forEach((c) => {
				const active = c === chip;
				c.classList.toggle('is-active', active);
				c.setAttribute('aria-pressed', String(active));
			});
			gallery.querySelectorAll('.perla-gallery__item').forEach((item) => {
				const cats = (item.dataset.cats || '').split(' ');
				item.hidden = filter !== '*' && !cats.includes(filter);
			});
		});
	});
}
