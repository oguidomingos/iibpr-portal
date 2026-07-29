/**
 * IIBPR Streaming — rows horizontais (Netflix) + progresso via Bunny player.js.
 *
 * Config injetada por wp_localize_script como `iibprStream`:
 *   { restUrl, nonce, courseId, aulaId, resumeAt }
 */

/* -------------------- Rows horizontais -------------------- */
function initRows() {
	document.querySelectorAll('[data-iibpr-row]').forEach((row) => {
		const track = row.querySelector('[data-iibpr-track]');
		if (!track) return;
		row.querySelectorAll('[data-iibpr-scroll]').forEach((btn) => {
			btn.addEventListener('click', () => {
				const dir = btn.getAttribute('data-iibpr-scroll') === 'prev' ? -1 : 1;
				track.scrollBy({ left: dir * track.clientWidth * 0.9, behavior: 'smooth' });
			});
		});
	});
}

/* -------------------- Progresso: helper de envio -------------------- */
function makeSaver(cfg) {
	return (seconds, pct) => {
		if (!cfg.restUrl) return;
		fetch(cfg.restUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': cfg.nonce,
			},
			credentials: 'same-origin',
			body: JSON.stringify({ aula_id: cfg.aulaId, seconds, pct }),
		}).catch(() => {});
	};
}

function goNext(delay) {
	const next = document.getElementById('iibpr-next-lesson');
	if (next) {
		setTimeout(() => {
			window.location.href = next.href;
		}, delay);
	}
}

/* -------------------- Progresso: <video> nativo (fallback) -------------------- */
function initNativeVideo() {
	const cfg = window.iibprStream;
	const video = document.getElementById('iibpr-player-video');
	if (!cfg || !video) return false;

	const save = makeSaver(cfg);
	let lastSent = 0;

	video.addEventListener('loadedmetadata', () => {
		if (cfg.resumeAt && cfg.resumeAt > 5 && cfg.resumeAt < video.duration - 5) {
			video.currentTime = cfg.resumeAt;
		}
	});

	video.addEventListener('timeupdate', () => {
		const total = video.duration || 0;
		const pct = total ? Math.min(100, (video.currentTime / total) * 100) : 0;
		const now = Date.now();
		if (now - lastSent >= 10000) {
			lastSent = now;
			save(video.currentTime, pct);
		}
	});

	video.addEventListener('ended', () => {
		save(video.duration || 0, 100);
		goNext(1500);
	});

	return true;
}

/* -------------------- Progresso (Bunny player.js) -------------------- */
function initPlayer() {
	if (initNativeVideo()) return;
	const cfg = window.iibprStream;
	const iframe = document.getElementById('iibpr-player');
	if (!cfg || !iframe || typeof window.playerjs === 'undefined') return;

	const player = new window.playerjs.Player(iframe);
	let duration = 0;
	let lastSent = 0;

	const save = (seconds, pct) => {
		if (!cfg.restUrl) return;
		fetch(cfg.restUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': cfg.nonce,
			},
			credentials: 'same-origin',
			body: JSON.stringify({ aula_id: cfg.aulaId, seconds, pct }),
		}).catch(() => {});
	};

	player.on('ready', () => {
		player.getDuration((d) => {
			duration = d || 0;
		});
		if (cfg.resumeAt && cfg.resumeAt > 5) {
			player.setCurrentTime(cfg.resumeAt);
		}
	});

	player.on('timeupdate', (t) => {
		const seconds = t.seconds || 0;
		const total = t.duration || duration || 0;
		const pct = total ? Math.min(100, (seconds / total) * 100) : 0;
		const now = Date.now();
		if (now - lastSent >= 10000) {
			lastSent = now;
			save(seconds, pct);
		}
	});

	player.on('ended', () => {
		save(duration, 100);
		const next = document.getElementById('iibpr-next-lesson');
		if (next) {
			setTimeout(() => {
				window.location.href = next.href;
			}, 1500);
		}
	});
}

function boot() {
	initRows();
	initPlayer();
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', boot);
} else {
	boot();
}
