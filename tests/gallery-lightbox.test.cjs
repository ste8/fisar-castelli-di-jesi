const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const source = fs.readFileSync(path.join(__dirname, '../theme/fisar-cdj/assets/js/gallery-lightbox.js'), 'utf8');
// Replace only the external module boundary; exercise the real event handler and fallback.
const loader = 'import(new URL(\'photoswipe.esm.min.js\', vendor).href)';
assert.ok(source.includes(loader));
function harness(fail = false) {
	const result = { imports: 0, styles: 0, viewers: [], fallback: 0, focuses: 0 };
	let listener;
	const first = { querySelectorAll: () => [one, two, foreign] };
	const second = { querySelectorAll: () => [foreign] };
	function entry(gallery, label) {
		const node = {
			dataset: { fisarPhoto: JSON.stringify({ src: `https://example.test/${label}.webp`, width: 1600, height: 1000 }) },
			closest: () => gallery, matches: () => false,
			querySelector: selector => selector === 'img' ? image : trigger,
			contains: other => other === image || other === trigger
		};
		function target(button) {
			return { alt: label, src: `${label}.jpg`, isConnected: true,
				closest: selector => selector === '[data-fisar-photo]' ? node : button ? trigger : null,
				matches: () => button,
				focus: () => { result.focuses++; },
				click: () => { result.fallback++; listener(event(button ? trigger : image)); }
			};
		}
		const image = target(false); const trigger = target(true);
		return { node, image, trigger };
	}
	const a = entry(first, 'one'), b = entry(first, 'two'), c = entry(second, 'foreign');
	const one = a.node, two = b.node, foreign = c.node;
	class Viewer {
		constructor(options) { this.options = options; this.events = {}; this.element = { setAttribute() {} }; result.viewers.push(this); }
		on(name, fn) { this.events[name] = fn; }
		init() { this.events.afterInit(); }
		destroy() { this.events.destroy(); }
	}
	const document = {
		currentScript: { src: 'https://example.test/theme/assets/js/gallery-lightbox.js' },
		createElement: () => ({ remove() {} }),
		head: { append: link => { result.styles++; queueMicrotask(() => link.onload()); } },
		addEventListener: (name, fn, capture) => { assert.equal(name, 'click'); assert.equal(capture, true); listener = fn; }
	};
	vm.runInNewContext(source.replace(loader, 'importModule()'), { document, URL, Promise,
		window: { matchMedia: () => ({ matches: true }) },
		importModule: async () => { result.imports++; if (fail) throw new Error('Offline'); return { default: Viewer }; }
	});
	function event(target, extra = {}) {
		return { target, button: 0, preventDefault() { this.prevented = true; }, stopPropagation() { this.stopped = true; }, ...extra };
	}
	return { result, a, b, c, event, click: (...args) => listener(event(...args)) };
}
(async () => {
	const h = harness();
	await h.click(h.a.image, { metaKey: true });
	assert.equal(h.result.imports, 0, 'Modified clicks keep native/browser behavior.');
	await h.click(h.b.image);
	assert.equal(h.result.viewers.length, 1);
	const viewer = h.result.viewers[0];
	assert.equal(viewer.options.index, 1, 'Opening the second photo selects its own index.');
	assert.deepEqual(Array.from(viewer.options.dataSource, p => p.alt), ['one', 'two'], 'Gallery order is preserved and other galleries are isolated.');
	assert.equal(viewer.options.allowPanToNext, false, 'Panning a zoomed photo does not navigate away.');
	assert.equal(viewer.options.showHideAnimationType, 'none', 'Opening finishes immediately so a quick zoom cannot interrupt its transition.');
	assert.equal(viewer.options.zoomAnimationDuration, 0, 'Reduced motion is respected while zooming.');
	await h.click(h.a.image);
	assert.equal(h.result.viewers.length, 1, 'An already open viewer is not duplicated.');
	viewer.destroy();
	assert.equal(h.result.focuses, 1, 'Closing returns focus to the gallery trigger.');
	await h.click(h.c.trigger);
	assert.equal(h.result.imports, 1, 'Reopening another gallery reuses loaded resources.');
	assert.equal(h.result.viewers[1].options.dataSource.length, 1, 'Keyboard/button activation opens its own gallery.');
	const invalid = harness(); invalid.a.node.dataset.fisarPhoto = '{invalid';
	await invalid.click(invalid.a.image);
	assert.equal(invalid.result.imports, 0, 'Invalid image metadata leaves the native action untouched.');
	const offline = harness(true);
	await offline.click(offline.a.trigger);
	assert.equal(offline.result.fallback, 1, 'Import failure replays the native action exactly once, without recursion.');
	await offline.click(offline.b.image);
	assert.equal(offline.result.imports, 2, 'A failed load can be retried.');
	console.log('PhotoSwipe loader: gallery isolation/order, buttons, modifiers, focus, reduced motion, lazy reuse and offline fallback passed.');
})().catch(error => { console.error(error); process.exitCode = 1; });
