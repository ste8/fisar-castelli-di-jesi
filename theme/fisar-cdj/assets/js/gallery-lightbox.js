/* Native blocks remain the fallback. PhotoSwipe is loaded locally on the first opening. */
(() => {
	'use strict';
	const vendor = new URL('vendor/photoswipe/', document.currentScript.src);
	const gallerySelector = '.wp-block-gallery, .gallery';
	let resources;
	let opening = false;
	let viewer;
	let fallbackTarget;

	function loadResources() {
		if (!resources) {
			const stylesheet = document.createElement('link');
			stylesheet.rel = 'stylesheet';
			stylesheet.href = new URL('photoswipe.css', vendor).href;
			const stylesReady = new Promise((resolve, reject) => {
				stylesheet.onload = resolve;
				stylesheet.onerror = reject;
			});
			document.head.append(stylesheet);
			resources = Promise.all([import(new URL('photoswipe.esm.min.js', vendor).href), stylesReady])
				.then(([module]) => module.default)
				.catch(error => {
					resources = undefined;
					stylesheet.remove();
					throw error;
				});
		}
		return resources;
	}

	function imageData(entry) {
		try {
			const data = JSON.parse(entry.dataset.fisarPhoto);
			const image = entry.querySelector('img');
			if (!image || !data.src || !(data.width > 0) || !(data.height > 0)) return null;
			return { ...data, alt: image.alt, msrc: image.currentSrc || image.src, element: entry };
		} catch (_) {
			return null;
		}
	}

	document.addEventListener('click', async event => {
		if (event.target === fallbackTarget) { fallbackTarget = undefined; return; }
		if (event.defaultPrevented || event.button > 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
		const entry = event.target.closest('[data-fisar-photo]');
		const gallery = entry?.closest(gallerySelector);
		if (!gallery) return;
		const image = entry.querySelector('img');
		const trigger = event.target.closest('.lightbox-trigger, a');
		if (event.target !== image && !(trigger && entry.contains(trigger) && (trigger.matches('.lightbox-trigger') || trigger.contains(image)))) return;
		const entries = [...gallery.querySelectorAll('[data-fisar-photo]')]
			.filter(item => item.closest(gallerySelector) === gallery)
			.map(item => ({ entry: item, data: imageData(item) })).filter(item => item.data);
		const index = entries.findIndex(item => item.entry === entry);
		if (index < 0) return;
		event.preventDefault();
		event.stopPropagation();
		if (opening || viewer) return;
		opening = true;
		const clicked = trigger || image;
		const focusTarget = entry.matches('a') ? entry : entry.querySelector('.lightbox-trigger, a');
		try {
			const PhotoSwipe = await loadResources();
			viewer = new PhotoSwipe({
				dataSource: entries.map(item => item.data), index,
				// Immediate opening also avoids a zoom tap interrupting PhotoSwipe's opening transition.
				showHideAnimationType: 'none',
				zoomAnimationDuration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 333,
				allowPanToNext: false, returnFocus: false,
				closeTitle: 'Chiudi', zoomTitle: 'Ingrandisci o riduci',
				arrowPrevTitle: 'Foto precedente', arrowNextTitle: 'Foto successiva',
				errorMsg: 'Impossibile caricare la foto.'
			});
			viewer.on('afterInit', () => viewer.element.setAttribute('aria-label', 'Galleria fotografica'));
			viewer.on('destroy', () => {
				viewer = undefined;
				if (focusTarget?.isConnected) focusTarget.focus({ preventScroll: true });
			});
			viewer.init();
		} catch (_) {
			if (viewer) { viewer.destroy(); viewer = undefined; }
			// Replay the original action once so a failed import/CSS still opens the native viewer/link.
			fallbackTarget = clicked;
			clicked.click();
		} finally {
			opening = false;
		}
	}, true);
})();
