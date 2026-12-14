/* Editor de Aula: alterna campos por tipo e envia arquivos pela Biblioteca de Mídia. */
(function () {
	var tipo = document.getElementById('_iibpr_aula_tipo');
	if (!tipo) return;
	var AJUDA = (window.iibprAula && window.iibprAula.ajuda) || {};
	var campo = document.getElementById('_iibpr_aula_bunny_video_id');

	function aplicar() {
		var t = tipo.value;
		document.querySelectorAll('.iibpr-tr-aovivo').forEach(function (r) { r.style.display = t === 'aovivo' ? '' : 'none'; });
		document.querySelectorAll('.iibpr-tr-quiz').forEach(function (r) { r.style.display = t === 'quiz' ? '' : 'none'; });
		document.querySelectorAll('.iibpr-tr-conteudo').forEach(function (r) { r.style.display = (t === 'texto' || t === 'quiz' || t === 'download') ? 'none' : ''; });
		var ajuda = document.getElementById('iibpr-tipo-ajuda'); if (ajuda) ajuda.textContent = AJUDA[t] || '';
	}
	tipo.addEventListener('change', aplicar); aplicar();

	// Botão "Enviar arquivo" ao lado do campo de conteúdo.
	if (campo && window.wp && wp.media) {
		var btn = document.createElement('button');
		btn.type = 'button'; btn.className = 'button'; btn.style.marginLeft = '8px'; btn.textContent = 'Enviar arquivo';
		campo.parentNode.insertBefore(btn, campo.nextSibling);
		btn.addEventListener('click', function () {
			var t = tipo.value;
			var tipos = t === 'audio' ? 'audio' : (t === 'video' || t === 'aovivo') ? 'video' : null;
			var frame = wp.media({ title: 'Escolher ou enviar arquivo', button: { text: 'Usar este arquivo' }, multiple: false, library: tipos ? { type: tipos } : {} });
			frame.on('select', function () { var a = frame.state().get('selection').first().toJSON(); campo.value = a.url; });
			frame.open();
		});
	}
})();
