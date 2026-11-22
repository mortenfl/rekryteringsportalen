/**
 * Click-to-load for third-party embeds (map, booking widget). Nothing is requested from
 * the third party until the visitor clicks, or a consent plugin reports consent.
 */
function load(wrapper) {
	const template = wrapper.querySelector('template');
	if (!template) {
		return;
	}
	const fragment = template.content.cloneNode(true);
	// Scripts inside a template do not run when cloned; recreate them.
	fragment.querySelectorAll('script').forEach((old) => {
		const script = document.createElement('script');
		[...old.attributes].forEach((attr) => script.setAttribute(attr.name, attr.value));
		script.text = old.text;
		old.replaceWith(script);
	});
	wrapper.replaceChildren(fragment);
	wrapper.classList.remove('perla-embed--consent');
	wrapper.removeAttribute('data-perla-consent');
}

function loadAll() {
	document.querySelectorAll('[data-perla-consent]').forEach(load);
}

document.addEventListener('click', (event) => {
	const button = event.target.closest('[data-perla-consent-load]');
	if (button) {
		load(button.closest('[data-perla-consent]'));
	}
});

// Complianz and CookieYes fire events when consent is given.
document.addEventListener('cmplz_status_change', (event) => {
	if (event.detail && event.detail.category === 'marketing' && event.detail.value === 'allow') {
		loadAll();
	}
});
document.addEventListener('cookieyes_consent_update', (event) => {
	if (event.detail && Array.isArray(event.detail.accepted) && event.detail.accepted.includes('advertisement')) {
		loadAll();
	}
});
window.addEventListener('CookiebotOnAccept', () => {
	if (window.Cookiebot && window.Cookiebot.consent && window.Cookiebot.consent.marketing) {
		loadAll();
	}
});
