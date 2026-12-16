(function () {
	// Menu su telefono
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.querySelector('.main-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.textContent = open ? 'Chiudi' : 'Menu';
		});
	}

	// Torna su: compare dopo un po' di pagina, l'anello giallo segna quanto hai letto
	var top = document.querySelector('[data-totop]');
	if (top) {
		var on = false, tick = false;
		var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var check = function () {
			tick = false;
			var y = window.scrollY;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			top.style.setProperty('--p', max > 0 ? Math.min(100, Math.round(y / max * 100)) : 0);
			var s = y > 700;
			if (s !== on) { on = s; top.classList.toggle('on', s); top.tabIndex = s ? 0 : -1; }
		};
		window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(check); } }, { passive: true });
		window.addEventListener('resize', check);
		check();
		top.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: still ? 'auto' : 'smooth' });
			var dest = document.querySelector('.site-title a');
			if (dest) { dest.focus({ preventScroll: true }); }
		});
	}

	// Home: il titolo si batte a macchina (solo alla prima visita), poi passa l'evidenziatore e si incolla la foto
	var root = document.documentElement;
	var heroTitle = document.querySelector('.hero__title');
	if (heroTitle && root.classList.contains('tw-hero')) {
		var hero = heroTitle.closest('.hero');
		var waitHl = heroTitle.querySelectorAll('.hl');
		waitHl.forEach(function (m) { m.classList.add('hl-wait'); });
		heroTitle.setAttribute('aria-label', heroTitle.textContent.replace(/\s+/g, ' ').trim());
		var chars = [];
		var walk = document.createTreeWalker(heroTitle, NodeFilter.SHOW_TEXT, null);
		var nodes = [];
		while (walk.nextNode()) { nodes.push(walk.currentNode); }
		nodes.forEach(function (tn) {
			var frag = document.createDocumentFragment();
			tn.nodeValue.split('').forEach(function (c) {
				var sp = document.createElement('span');
				sp.className = 'ch';
				sp.setAttribute('aria-hidden', 'true');
				sp.textContent = c;
				frag.appendChild(sp);
				chars.push(sp);
			});
			tn.parentNode.replaceChild(frag, tn);
		});
		var caret = document.createElement('span');
		caret.className = 'tw-caret';
		caret.setAttribute('aria-hidden', 'true');
		if (hero) { hero.classList.add('is-typing'); }
		heroTitle.classList.add('tw-ready');
		var k = 0;
		var finish = function () {
			if (caret.parentNode) { caret.parentNode.removeChild(caret); }
			waitHl.forEach(function (m) { m.classList.remove('hl-wait'); m.classList.add('is-on', 'is-in'); });
			if (hero) { setTimeout(function () { hero.classList.remove('is-typing'); }, 250); }
			try { sessionStorage.setItem('quaderno-titolo', '1'); } catch (e) {}
		};
		var step = function () {
			if (k >= chars.length) { setTimeout(finish, 180); return; }
			var ch = chars[k];
			ch.classList.add('on');
			ch.parentNode.insertBefore(caret, ch.nextSibling);
			k++;
			var c = ch.textContent;
			setTimeout(step, (c === ',' || c === '.' || c === '\n') ? 220 : 28 + Math.random() * 26);
		};
		chars.length ? setTimeout(step, 250) : finish();
	} else if (heroTitle) {
		heroTitle.classList.add('tw-ready');
	}

	// Evidenziatore: la passata gialla si stende quando la frase entra nello schermo
	var marks = document.querySelectorAll('.hl:not(.hl-wait), .entry-content mark, .reveal');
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

	// Scrivimi: la macchina da scrivere
	var tw = document.querySelector('.tw');
	if (tw) {
		var paper = tw.querySelector('.tw__paper');
		var keys = tw.querySelectorAll('.tw-key');
		var col = 0;
		var press = function (ev) {
			if (!keys.length) { return; }
			var k = (ev && ev.key === ' ') ? tw.querySelector('.tw-space') : keys[Math.floor(Math.random() * (keys.length - 1))];
			if (!k) { return; }
			k.classList.add('down');
			setTimeout(function () { k.classList.remove('down'); }, 110);
			if (still) { return; }
			if (ev && ev.key === 'Enter') { col = 0; } else if (ev && ev.key && ev.key.length === 1) { col = (col + 1) % 46; }
			paper.style.transform = 'translateX(' + (-col * 0.6).toFixed(1) + 'px)';
		};
		tw.querySelectorAll('textarea, input[type=text], input[type=email]').forEach(function (f) {
			f.addEventListener('keydown', press);
		});
		paper.addEventListener('submit', function (ev) {
			if (!window.fetch || !window.FormData) { return; }
			ev.preventDefault();
			var status = tw.querySelector('.tw__status');
			status.textContent = '';
			tw.classList.add('is-sending');
			paper.style.transform = '';
			fetch(paper.getAttribute('data-ajax'), { method: 'POST', body: new FormData(paper), credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (j) {
					tw.classList.remove('is-sending');
					if (j && j.success) {
						tw.classList.add('is-sent');
						paper.reset();
					} else {
						status.textContent = (j && j.data && j.data.message) ? j.data.message : 'Qualcosa non è andato: riprova.';
					}
				})
				.catch(function () {
					tw.classList.remove('is-sending');
					status.textContent = 'La posta non è partita. Riprova tra poco.';
				});
		});
	}

	// Home: il filo di Filo attraversa l'evidenziatore e fa un nodo sulla parola
	var band = document.querySelector('.filo-band');
	if (band) {
		var path = band.querySelector('.filo-band__thread path');
		var mark = band.querySelector('.filo-band__mark');
				var draw = function () {
			if (!path || !mark) { return; }
			var txt = band.querySelector('.filo-band__text');
			var b = band.getBoundingClientRect(), m = mark.getBoundingClientRect(), t = txt.getBoundingClientRect();
			var W = b.width;
			var hy = m.top - b.top + m.height * 0.6;
			var gy = t.top - b.top - 13;
			var mr = Math.min(W - 20, m.right - b.left + 24);
			var ml = Math.max(0, m.left - b.left - 46);
			// attraversa l'evidenziatore e corre nello spazio sopra il testo, senza mai toccare le righe
			var d = 'M ' + ml + ' ' + (gy + 2) +
				' C ' + (ml + 30) + ' ' + (hy + 10) + ', ' + (mr - 60) + ' ' + (hy + 8) + ', ' + mr + ' ' + (gy - 4);
			var tr = t.right - b.left;
			var bulb = band.querySelector('.filo-logo__bulb .sock');
			var word = band.querySelector('.filo-logo__word');
			var bb = bulb ? bulb.getBoundingClientRect() : null;
			if (bb && word && W - tr > 90) {
				// nodo nel margine a destra del testo, poi scende e si attacca alla base della lampadina
				var kx = Math.max(tr + 34, mr + 40);
				var bx = bb.left - b.left + bb.width / 2, by = bb.bottom - b.top + 1;
				var lw = word.getBoundingClientRect().right - b.left + 6, tb = t.bottom - b.top;
				d += ' C ' + (mr + 40) + ' ' + (gy + 6) + ', ' + (kx - 50) + ' ' + (gy - 8) + ', ' + kx + ' ' + gy +
					' c 8 6, 18 -2, 12 -10 c -6 -8, -18 0, -10 8 c 4 4, 10 6, 14 12' +
					' C ' + (kx + 40) + ' ' + (gy + 50) + ', ' + (kx + 24) + ' ' + (tb + 18) + ', ' + (kx - 50) + ' ' + (tb + 34) +
					' C ' + (kx - 170) + ' ' + (tb + 52) + ', ' + (lw + 110) + ' ' + (by + 18) + ', ' + (lw + 6) + ' ' + (by + 18) +
					' C ' + (lw - 50) + ' ' + (by + 18) + ', ' + (bx + 6) + ' ' + (by + 24) + ', ' + bx + ' ' + by;
			} else {
				d += ' C ' + (mr + 40) + ' ' + (gy + 6) + ', ' + (W * 0.75) + ' ' + (gy - 8) + ', ' + W + ' ' + (gy + 1);
			}
			path.setAttribute('d', d);
		};
		draw();
		window.addEventListener('resize', function () { draw(); });
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(draw); }
		if ('IntersectionObserver' in window) {
			var bio = new IntersectionObserver(function (es) {
				es.forEach(function (e) { if (e.isIntersecting) { band.classList.add('is-on'); setTimeout(function () { band.classList.add('lit'); }, still ? 0 : 2300); bio.disconnect(); } });
			}, { rootMargin: '0px 0px -25% 0px' });
			bio.observe(band);
		} else { band.classList.add('is-on', 'lit'); }
	}

	// Libreria: tocca un libro, esce dallo scaffale e compare la sua scheda
	var lib = document.querySelector('.libreria');
	if (lib) {
		var card = lib.querySelector('.scheda');
		var cur = null;
		var put = function () { if (cur) { cur.classList.remove('is-out'); cur.setAttribute('aria-expanded', 'false'); } cur = null; card.hidden = true; };
		lib.querySelectorAll('.libro').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
		lib.addEventListener('click', function (e) {
			var b = e.target.closest('.libro');
			if (!b) { return; }
			if (b === cur) { put(); return; }
			put();
			cur = b; b.classList.add('is-out'); b.setAttribute('aria-expanded', 'true');
			var d = b.dataset, r = parseInt(d.rating, 10) || 0, m = d.month || '';
			var when = b.classList.contains('libro--ora') ? 'Sul comodino, lo sto leggendo' :
				b.closest('.pila') ? 'In pila, da leggere' :
				m ? 'Letto ' + (/^[aeiou]/.test(m) ? 'ad ' : 'a ') + m : 'Letto';
			card.querySelector('.scheda__quando').textContent = when;
			card.querySelector('.scheda__titolo').textContent = d.title;
			card.querySelector('.scheda__autore').textContent = d.author;
			var voto = card.querySelector('.scheda__voto');
			voto.hidden = !r;
			var t = card.querySelector('.scheda__tacche'); t.innerHTML = '';
			for (var i = 1; i <= 10; i++) { var k = document.createElement('i'); if (i <= r) { k.className = 'on'; } t.appendChild(k); }
			card.querySelector('.scheda__num').textContent = r + '/10';
			var a = card.querySelector('.scheda__link');
			if (d.url) { a.href = d.url; a.hidden = false; } else { a.hidden = true; }
			card.hidden = false;
		});
		card.querySelector('.scheda__chiudi').addEventListener('click', function () { var b = cur; put(); if (b) { b.focus(); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && cur) { var b = cur; put(); b.focus(); } });
		document.addEventListener('click', function (e) { if (cur && !e.target.closest('.libro, .scheda')) { put(); } });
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
