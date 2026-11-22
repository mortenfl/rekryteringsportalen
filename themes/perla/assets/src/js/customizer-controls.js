/**
 * Theme Adjustments controls: colour schemes fill the colour pickers, and the
 * front page section list can be reordered with up/down buttons.
 */
(function (api) {
	const schemes = window.perlaSchemes || {};
	let applying = false;

	api.bind('ready', () => {
		// Colour schemes.
		api('perla_color_scheme', (setting) => {
			setting.bind((scheme) => {
				if (!schemes[scheme]) {
					return;
				}
				applying = true;
				Object.entries(schemes[scheme]).forEach(([key, color]) => {
					const target = api(`perla_color_${key}`);
					if (target) {
						target.set(color);
					}
				});
				applying = false;
			});
		});
		Object.keys(schemes['rose-gold'] || {}).forEach((key) => {
			api(`perla_color_${key}`, (setting) => {
				setting.bind(() => {
					if (!applying && api('perla_color_scheme')() !== 'custom') {
						api('perla_color_scheme').set('custom');
					}
				});
			});
		});

		// Sortable sections.
		document.querySelectorAll('.perla-sortable').forEach((list) => {
			const input = list.parentElement.querySelector('input[type="hidden"]');
			const save = () => {
				input.value = [...list.children].map((li) => li.dataset.key).join(',');
				input.dispatchEvent(new Event('change', { bubbles: true }));
			};
			list.addEventListener('click', (event) => {
				const button = event.target.closest('button');
				if (!button) {
					return;
				}
				const item = button.closest('li');
				if (button.classList.contains('perla-up') && item.previousElementSibling) {
					item.parentNode.insertBefore(item, item.previousElementSibling);
				} else if (button.classList.contains('perla-down') && item.nextElementSibling) {
					item.parentNode.insertBefore(item.nextElementSibling, item);
				}
				button.focus();
				save();
			});
		});
	});
})(window.wp.customize);
