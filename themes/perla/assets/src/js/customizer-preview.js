/**
 * Theme Adjustments live preview: CSS variables and short texts update without reload.
 */
(function (api) {
	const data = window.perlaPreview || { vars: {}, fonts: {}, year: '' };
	const root = document.documentElement;
	const shadows = {
		none: 'none',
		soft: '0 10px 30px -12px rgba(94, 58, 63, 0.18)',
		medium: '0 16px 40px -14px rgba(94, 58, 63, 0.32)',
	};

	const format = (value, type) => {
		switch (type) {
			case 'color':
				return value;
			case 'font':
				return data.fonts[value] || '';
			case 'shadow':
				return shadows[value] || shadows.soft;
			case 'percent':
				return String(parseFloat(value) / 100);
			case '':
				return String(parseFloat(value));
			default:
				return parseFloat(value) + type;
		}
	};

	Object.keys(data.vars).forEach((setting) => {
		const [cssVar, type] = data.vars[setting];
		api(setting, (value) => {
			value.bind((to) => root.style.setProperty(cssVar, format(to, type)));
		});
	});

	const text = (setting, selector, transform) => {
		api(setting, (value) => {
			value.bind((to) => {
				document.querySelectorAll(selector).forEach((el) => {
					el.textContent = transform ? transform(to) : to;
				});
			});
		});
	};
	text('perla_topbar_text', '.perla-topbar__text');
	text('perla_header_cta_label', '.perla-header__cta span:not(.screen-reader-text)');
	text('perla_footer_copyright', '.perla-footer__copyright', (to) => to.replace('{year}', data.year));
	['hero_eyebrow', 'hero_title', 'hero_subtitle', 'season_title'].forEach((key) => text(`perla_${key}`, `[data-perla-live="${key}"]`));
	text('perla_steps_title', '.perla-section--steps .perla-section-heading__title');
})(window.wp.customize);
