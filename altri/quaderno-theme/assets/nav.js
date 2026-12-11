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
	var marks = document.querySelectorAll('.hl, .entry-content mark, .reveal');
	if (marks.length) {
		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting) { e.target.classList.add('is-on', 'is-in'); io.unobserve(e.target); }
				});
			}, { rootMargin: '0px 0px -12% 0px' });
			marks.forEach(function (m) { io.observe(m); });
		} else {
			marks.forEach(function (m) { m.classList.add('is-on', 'is-in'); });
		}
	}

	var bodyEl = document.body;
	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Chi sono: la prima frase evidenziata
	if (bodyEl.classList.contains('pg-chi-sono')) {
		var first = document.querySelector('.entry-content p');
		if (first && first.firstChild && first.firstChild.nodeType === 3) {
			var txt = first.firstChild.nodeValue;
			var end = txt.search(/[.!?](\s|$)/);
			if (end > 10) {
				var mk = document.createElement('span');
				mk.className = 'hl';
				mk.textContent = txt.slice(0, end + 1);
				first.firstChild.nodeValue = txt.slice(end + 1);
				first.insertBefore(mk, first.firstChild);
				setTimeout(function () { mk.classList.add('is-on'); }, 400);
			}
		}
	}

	// Fotografie: il nome di ogni galleria sotto la foto, dal suo indirizzo
	if (bodyEl.classList.contains('pg-fotografie')) {
		var n = 0;
		document.querySelectorAll('.entry-content a > img').forEach(function (img) {
			var a = img.parentNode;
			var slug = (a.getAttribute('href') || '').replace(/\/+$/, '').split('/').pop();
			if (!slug) { return; }
			n++;
			var cap = document.createElement('span');
			cap.className = 'ph-cap';
			var num = document.createElement('span');
			num.className = 'meta';
			num.textContent = (n < 10 ? '0' : '') + n;
			var name = document.createElement('span');
			name.className = 'hover-hl';
			name.textContent = decodeURIComponent(slug).replace(/-/g, ' ').replace(/^./, function (c) { return c.toUpperCase(); });
			cap.appendChild(num);
			cap.appendChild(name);
			a.appendChild(cap);
		});
	}

	// Telegrammi: il titolo si batte a macchina
	if (bodyEl.classList.contains('pg-telegrammi') && !still) {
		var h = document.querySelector('.page-single .page-title');
		if (h) {
			var full = h.textContent;
			h.setAttribute('aria-label', full);
			h.textContent = '';
			h.classList.add('typing');
			var i = 0;
			var type = function () {
				i++;
				h.textContent = full.slice(0, i);
				if (i < full.length) { setTimeout(type, 70 + Math.random() * 80); }
			};
			setTimeout(type, 350);
		}
	}

	// Barra di lettura negli articoli
	var bar = document.querySelector('.read-bar span');
	var body = document.querySelector('.entry-content');
	if (bar && body) {
		var tick = false;
		var paint = function () {
			var r = body.getBoundingClientRect();
			var total = r.height - window.innerHeight * 0.6;
			var done = Math.min(1, Math.max(0, (-r.top + window.innerHeight * 0.2) / (total > 0 ? total : 1)));
			bar.style.transform = 'scaleX(' + done.toFixed(4) + ')';
			tick = false;
		};
		window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(paint); } }, { passive: true });
		paint();
	}

	// Anteprima del disegno accanto agli scritti (solo con il mouse)
	if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
		var items = document.querySelectorAll('.post-item[data-thumb]');
		if (items.length) {
			var peek = document.createElement('div');
			peek.className = 'peek';
			peek.setAttribute('aria-hidden', 'true');
			var pimg = document.createElement('img');
			pimg.alt = '';
			peek.appendChild(pimg);
			document.body.appendChild(peek);
			items.forEach(function (it) {
				it.addEventListener('mouseenter', function () { pimg.src = it.getAttribute('data-thumb'); peek.classList.add('is-on'); });
				it.addEventListener('mouseleave', function () { peek.classList.remove('is-on'); });
				it.addEventListener('mousemove', function (ev) {
					var x = Math.min(ev.clientX, window.innerWidth - 270);
					peek.style.left = x + 'px';
					peek.style.top = ev.clientY + 'px';
				});
			});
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
