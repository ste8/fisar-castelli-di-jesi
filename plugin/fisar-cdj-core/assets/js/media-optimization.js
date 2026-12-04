(() => {
	'use strict';
	const root = document.getElementById('fisar-media-optimization');
	if (!root) return;
	const start = root.querySelector('[data-start]');
	const stop = root.querySelector('[data-stop]');
	const status = root.querySelector('[data-status]');
	const errors = root.querySelector('[data-errors]');
	let cursor = 0;
	let processed = 0;
	let failures = 0;
	let running = false;
	stop.addEventListener('click', () => {
		running = false;
		stop.disabled = true;
		status.textContent = 'Interruzione dopo l’immagine in lavorazione…';
	});
	start.addEventListener('click', async () => {
		if (running) return;
		running = true;
		start.disabled = true;
		stop.hidden = false;
		stop.classList.remove('hidden');
		stop.disabled = false;
		let done = false;
		try {
			while (running && !done) {
				status.textContent = `Ottimizzazione in corso: ${processed} immagini controllate, ${failures} errori.`;
				const response = await fetch(fisarMediaOptimization.url, {
					method: 'POST', credentials: 'same-origin',
					body: new URLSearchParams({action: 'fisar_media_optimization', nonce: fisarMediaOptimization.nonce, before: String(cursor)})
				});
				const result = await response.json();
				if (!response.ok || !result.success) throw new Error(result.data?.message || 'Richiesta non riuscita. Riprova per continuare.');
				cursor = result.data.cursor;
				processed += result.data.processed;
				done = result.data.done;
				for (const message of result.data.errors) {
					const item = document.createElement('li');
					item.textContent = message;
					errors.append(item);
					failures++;
				}
			}
			status.textContent = `${done ? 'Completato' : 'Interrotto'}: ${processed} immagini controllate, ${failures} errori.${failures ? ' Le immagini indicate conservano la versione originale.' : ''}`;
			if (done) cursor = 0;
		} catch (error) {
			status.textContent = `Operazione interrotta: ${error.message}`;
		} finally {
			running = false;
			start.disabled = false;
			start.textContent = done ? 'Ricontrolla immagini' : 'Riprendi ottimizzazione';
			stop.hidden = true;
			stop.classList.add('hidden');
		}
	});
})();
