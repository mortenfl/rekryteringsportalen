/**
 * Scroll-snap carousels: the track scrolls natively (touch, trackpad, keyboard);
 * the buttons scroll one "page" and are disabled at the ends.
 *
 * @param {ParentNode} root
 */
export function initCarousels(root) {
	root.querySelectorAll('.perla-carousel:not([data-ready])').forEach((carousel) => {
		carousel.dataset.ready = '1';
		const track = carousel.querySelector('.perla-carousel__track');
		const prev = carousel.querySelector('.perla-carousel__prev');
		const next = carousel.querySelector('.perla-carousel__next');
		if (!track || !prev || !next) {
			return;
		}
		const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		const step = () => track.clientWidth * 0.9;

		const update = () => {
			const max = track.scrollWidth - track.clientWidth - 2;
			prev.disabled = track.scrollLeft <= 2;
			next.disabled = track.scrollLeft >= max;
			carousel.querySelector('.perla-carousel__nav').hidden = max <= 0;
		};
		prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: reduced ? 'auto' : 'smooth' }));
		next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: reduced ? 'auto' : 'smooth' }));
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	});
}
