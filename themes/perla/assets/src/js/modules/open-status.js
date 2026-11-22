/**
 * Recalculates "Öppet nu" in the visitor's browser (Europe/Stockholm time), so the
 * status is right even when the page comes from a cache.
 */
const DAYS = ['söndag', 'måndag', 'tisdag', 'onsdag', 'torsdag', 'fredag', 'lördag'];

function nowIn(tz) {
	const parts = new Intl.DateTimeFormat('sv-SE', {
		timeZone: tz,
		year: 'numeric',
		month: '2-digit',
		day: '2-digit',
		hour: '2-digit',
		minute: '2-digit',
		hourCycle: 'h23',
	}).formatToParts(new Date());
	const get = (type) => parts.find((p) => p.type === type).value;
	const date = `${get('year')}-${get('month')}-${get('day')}`;
	return { date, time: `${get('hour')}:${get('minute')}`, day: new Date(`${date}T12:00:00Z`).getUTCDay() };
}

function addDays(date, days) {
	const d = new Date(`${date}T12:00:00Z`);
	d.setUTCDate(d.getUTCDate() + days);
	return { date: d.toISOString().slice(0, 10), day: d.getUTCDay() };
}

const fmt = (t) => t.replace(':', '.');

/**
 * @param {{tz:string, week:Array, exc:Object}} data
 * @returns {{open:boolean, text:string}}
 */
export function computeStatus(data) {
	const now = nowIn(data.tz || 'Europe/Stockholm');
	const rangesFor = (date, day) => (Object.prototype.hasOwnProperty.call(data.exc || {}, date) ? data.exc[date] : data.week[day] || []);
	const today = rangesFor(now.date, now.day);

	for (const [from, to] of today) {
		if (now.time >= from && now.time < to) {
			return { open: true, text: `Öppet nu – stänger kl. ${fmt(to)}` };
		}
	}
	const closed = today.length ? 'Stängt för idag' : 'Stängt idag';
	for (let i = 0; i < 14; i++) {
		const d = i === 0 ? { date: now.date, day: now.day } : addDays(now.date, i);
		for (const [from] of rangesFor(d.date, d.day)) {
			if (i === 0 && now.time >= from) {
				continue;
			}
			if (i === 0) {
				return { open: false, text: `Stängt just nu – öppnar kl. ${fmt(from)} idag` };
			}
			if (i === 1) {
				return { open: false, text: `${closed} – öppnar i morgon kl. ${fmt(from)}` };
			}
			return { open: false, text: `${closed} – öppnar på ${DAYS[d.day]} kl. ${fmt(from)}` };
		}
	}
	return { open: false, text: 'Stängt' };
}

/**
 * @param {ParentNode} root
 */
export function initOpenStatus(root) {
	const nodes = root.querySelectorAll('[data-perla-status]');
	if (!nodes.length || typeof Intl === 'undefined') {
		return;
	}
	const render = () => {
		nodes.forEach((node) => {
			try {
				const status = computeStatus(JSON.parse(node.dataset.perlaStatus));
				node.classList.toggle('is-open', status.open);
				node.classList.toggle('is-closed', !status.open);
				const text = node.querySelector('.perla-status__text');
				if (text && text.textContent !== status.text) {
					text.textContent = status.text;
				}
			} catch (e) {
				// Keep the server-rendered text.
			}
		});
	};
	render();
	window.setInterval(render, 60000);
}
