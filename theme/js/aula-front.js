/* Aula: quiz, "marcar como concluída", velocidade do áudio e contagem regressiva do ao vivo. */
(function () {
	var cfg = window.iibprStream || {};
	function salvar(seconds, pct) {
		if (!cfg.restUrl) return Promise.resolve();
		return fetch(cfg.restUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': cfg.nonce }, credentials: 'same-origin',
			body: JSON.stringify({ aula_id: cfg.aulaId, seconds: seconds, pct: pct }) }).catch(function () {});
	}
	document.querySelectorAll('.iibpr-mark-done').forEach(function (b) {
		b.addEventListener('click', function () {
			salvar(0, 100).then(function () {
				b.textContent = 'Aula concluída'; b.classList.remove('bg-iibpr-green', 'text-white'); b.classList.add('bg-neutral-800', 'text-iibpr-light');
				var n = document.getElementById('iibpr-next-lesson'); if (n) setTimeout(function () { location.href = n.href; }, 900);
			});
		});
	});
	document.querySelectorAll('[data-iibpr-speed]').forEach(function (b) {
		b.addEventListener('click', function () { var a = document.getElementById('iibpr-player-video'); if (a) a.playbackRate = parseFloat(b.getAttribute('data-iibpr-speed')); });
	});
	var a = document.querySelector('audio#iibpr-player-video');
	if (a) {
		var last = 0;
		a.addEventListener('timeupdate', function () { var now = Date.now(); if (now - last > 10000 && a.duration) { last = now; salvar(a.currentTime, (a.currentTime / a.duration) * 100); } });
		a.addEventListener('ended', function () { salvar(a.duration || 0, 100); });
		if (cfg.resumeAt > 5) a.addEventListener('loadedmetadata', function () { a.currentTime = cfg.resumeAt; });
	}
	document.querySelectorAll('[data-iibpr-countdown]').forEach(function (el) {
		var alvo = parseInt(el.getAttribute('data-iibpr-countdown'), 10) * 1000;
		function t() { var d = alvo - Date.now(); if (d <= 0) { el.textContent = 'Começou! Entre na sala.'; return; }
			var h = Math.floor(d / 36e5), m = Math.floor(d % 36e5 / 6e4), s = Math.floor(d % 6e4 / 1e3);
			el.textContent = 'Começa em ' + (h > 47 ? Math.floor(h / 24) + ' dias' : h + 'h ' + m + 'min ' + s + 's'); }
		t(); setInterval(t, 1000);
	});
	document.querySelectorAll('.iibpr-quiz').forEach(function (f) {
		f.addEventListener('submit', function (e) {
			e.preventDefault();
			var ok = JSON.parse(f.getAttribute('data-ok')), total = ok.length, acertos = 0, faltou = false;
			ok.forEach(function (c, i) { var r = f.querySelector('input[name=q' + i + ']:checked'); if (!r) faltou = true; else if (parseInt(r.value, 10) === c) acertos++; });
			var out = f.querySelector('.iibpr-quiz-result');
			if (faltou) { out.textContent = 'Responda todas as perguntas para enviar.'; return; }
			var pct = Math.round(acertos / total * 100), min = parseInt(f.getAttribute('data-min'), 10);
			if (pct >= min) { out.textContent = 'Você acertou ' + acertos + ' de ' + total + ' (' + pct + '%). Aprovado!'; salvar(0, 100); }
			else out.textContent = 'Você acertou ' + acertos + ' de ' + total + ' (' + pct + '%). Nota mínima: ' + min + '%. Revise o conteúdo e tente de novo.';
		});
	});
})();
