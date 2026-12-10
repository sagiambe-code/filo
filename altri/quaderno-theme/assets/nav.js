(function () {
	// Menu su telefono
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.querySelector('.main-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// Evidenziatore: la passata gialla si stende quando la frase entra nello schermo
	var marks = document.querySelectorAll('.hl');
	if (marks.length) {
		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting) { e.target.classList.add('is-on'); io.unobserve(e.target); }
				});
			}, { rootMargin: '0px 0px -12% 0px' });
			marks.forEach(function (m) { io.observe(m); });
		} else {
			marks.forEach(function (m) { m.classList.add('is-on'); });
		}
	}

	// Lampadina: accesa = chiaro, spenta = scuro
	var bulb = document.querySelector('.bulb');
	if (!bulb) { return; }
	var root = document.documentElement;
	var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

	function isDark() {
		var t = root.getAttribute('data-theme');
		return t === 'dark' || (!t && mq && mq.matches);
	}
	function label() {
		var text = isDark() ? bulb.getAttribute('data-label-on') : bulb.getAttribute('data-label-off');
		bulb.setAttribute('aria-label', text);
		bulb.setAttribute('title', text);
	}

	bulb.addEventListener('click', function () {
		var next = isDark() ? 'light' : 'dark';
		root.setAttribute('data-theme', next);
		try { localStorage.setItem('quaderno-tema', next); } catch (e) {}
		label();
	});
	if (mq && mq.addEventListener) { mq.addEventListener('change', label); }
	label();
})();
