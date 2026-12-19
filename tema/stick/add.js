
/* Pulsante fisso «Scrivi alla bottega» (telefono) */
(function () {
	var s = document.querySelector('[data-stick]');
	if (!s) { return; }
	var pg = document.querySelector('.pg');
	if (pg) { pg.appendChild(s); }
	var hero = document.getElementById('top') || document.querySelector('main section, section');
	var stop = [document.getElementById('scrivimi'), document.querySelector('.wpcf7'), document.querySelector('footer')].filter(Boolean);
	var past = !hero, near = {};
	var upd = function () {
		var vicino = false;
		for (var k in near) { if (near[k]) { vicino = true; } }
		s.classList.toggle('on', past && !vicino);
	};
	if (!('IntersectionObserver' in window)) { past = true; upd(); return; }
	if (hero) {
		new IntersectionObserver(function (e) {
			past = !e[0].isIntersecting && e[0].boundingClientRect.top < 0;
			upd();
		}).observe(hero);
	}
	stop.forEach(function (el, i) {
		new IntersectionObserver(function (e) { near[i] = e[0].isIntersecting; upd(); }).observe(el);
	});
})();
