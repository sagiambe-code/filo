
/* Il gioco «Il visitatore sta per andarsene». */
(function () {
  var g = document.querySelector('[data-gioco]');
  if (!g) return;
  var DUR = 25000, POS = [[150, 560], [24, 300], [170, 200]];
  var q = function (s) { return g.querySelector(s); };
  var el = {
    sec: q('[data-g-sec]'), barra: q('[data-g-barra]'), brutto: q('[data-g-brutto]'), bello: q('[data-g-bello]'),
    foto: q('[data-g-foto]'), testo: q('[data-g-testo]'), pdf: q('[data-g="pdf"]'), cestino: q('[data-g-cestino]'),
    cestinoT: q('[data-g-cestino-t]'), num: q('[data-g="tel"]'), popup: q('[data-g="popup"]'), pt: q('[data-g-pt]'),
    ps: q('[data-g-ps]'), start: q('[data-g-start]'), perso: q('[data-g-perso]'), squillo: q('[data-g-squillo]'),
    n: q('[data-g-n]'), fine: q('[data-g-fine]'), fineT: q('[data-g-fine-t]')
  };
  var TESTO_BRUTTO = el.testo.textContent;
  var TESTO_OK = 'Progettiamo ristrutturazioni e case nuove a Trapani e provincia, dal primo sopralluogo al cantiere.';
  var s, timer;

  function reset() {
    clearInterval(timer);
    s = { fase: 'attesa', t: DUR, f: {}, popup: 0, pdf: 0, fughe: 0 };
    el.brutto.hidden = false; el.bello.hidden = true; el.squillo.hidden = true; el.perso.hidden = true;
    el.start.hidden = false; el.fine.hidden = true;
    el.foto.classList.remove('ok'); el.testo.classList.remove('ok'); el.testo.textContent = TESTO_BRUTTO;
    el.pdf.hidden = false; el.pdf.classList.remove('via'); el.cestino.hidden = true; el.cestino.classList.remove('glub'); el.cestinoT.textContent = 'Glub…';
    el.num.hidden = false; muovi(0);
    el.popup.hidden = true; el.popup.classList.remove('via');
    el.pt.textContent = 'ISCRIVITI ALLA NEWSLETTER'; el.ps.textContent = 'Le ultime tendenze dell’interior design ogni settimana';
    g.querySelectorAll('[data-g-nota]').forEach(function (li) { li.classList.remove('ok'); });
    var u0 = g.querySelector('[data-g-ultimo]'), n0 = g.querySelector('[data-g-n2]'); if (u0) u0.textContent = 'Sono cinque: tocca quello che non va.'; if (n0) n0.textContent = '0';
    dipingi();
  }
  function muovi(i) { var p = POS[Math.min(i, 2)]; el.num.style.left = p[0] + 'px'; el.num.style.top = p[1] + 'px'; }
  function dipingi() {
    var pct = Math.max(0, Math.round(s.t / DUR * 100));
    el.barra.style.width = pct + '%';
    el.barra.style.background = pct > 50 ? '#2E7D4F' : (pct > 25 ? '#D99A2B' : '#D9432B');
    el.sec.textContent = Math.ceil(s.t / 1000) + ' s';
    el.n.textContent = Object.keys(s.f).length;
  }
  function sistema(k) {
    if (s.fase !== 'gioco' || s.f[k]) return;
    s.f[k] = true;
    var li = g.querySelector('[data-g-nota="' + k + '"]'); if (li) li.classList.add('ok');
    var u = g.querySelector('[data-g-ultimo]'), n2 = g.querySelector('[data-g-n2]'), tt = li && li.querySelector('.gc-ok strong');
    if (u && tt) u.textContent = 'Sistemato: ' + tt.textContent.toLowerCase() + '.';
    if (n2) n2.textContent = Object.keys(s.f).length;
    s.t = Math.min(DUR, s.t + 4000);
    dipingi();
    if (Object.keys(s.f).length === 5) fine(true);
  }
  function fine(vinto) {
    clearInterval(timer);
    s.fase = vinto ? 'vinto' : 'perso';
    if (vinto) { el.brutto.hidden = true; el.popup.hidden = true; el.bello.hidden = false; el.squillo.hidden = false; }
    else { el.perso.hidden = false; }
    el.fineT.textContent = vinto ? 'Il visitatore è rimasto.' : 'Il visitatore se n’è andato.';
    el.fine.hidden = false;
  }
  function inizia() {
    s.fase = 'gioco'; el.start.hidden = true; el.popup.hidden = false;
    timer = setInterval(function () {
      s.t -= 100; if (s.t <= 0) { s.t = 0; dipingi(); fine(false); return; }
      dipingi();
    }, 100);
  }

  g.querySelectorAll('[data-g-inizia]').forEach(function (b) { b.addEventListener('click', inizia); });
  g.querySelectorAll('[data-g-riprova]').forEach(function (b) { b.addEventListener('click', function () { reset(); }); });
  el.popup.addEventListener('click', function () {
    if (s.fase !== 'gioco') return;
    if (s.popup === 0) {
      s.popup = 1; el.popup.classList.add('via');
      setTimeout(function () {
        if (s.fase !== 'gioco') return;
        el.pt.textContent = 'SICURO SICURO?'; el.ps.textContent = 'Le tendenze dell’interior design ti mancheranno';
        el.popup.classList.remove('via'); s.popup = 2;
      }, 900);
    } else if (s.popup === 2) {
      s.popup = 3; el.popup.classList.add('via');
      setTimeout(function () { el.popup.hidden = true; sistema('popup'); }, 450);
    }
  });
  q('[data-g="foto"]').addEventListener('click', function () { if (s.fase === 'gioco') { el.foto.classList.add('ok'); sistema('foto'); } });
  q('[data-g="testo"]').addEventListener('click', function () { if (s.fase === 'gioco') { el.testo.textContent = TESTO_OK; el.testo.classList.add('ok'); sistema('testo'); } });
  el.pdf.addEventListener('click', function () {
    if (s.fase !== 'gioco' || s.pdf) return;
    s.pdf = 1; el.pdf.classList.add('via'); el.cestino.hidden = false; el.cestino.classList.add('glub');
    setTimeout(function () { el.pdf.hidden = true; el.cestinoT.textContent = 'Cestino: 48 MB in meno. Che fatica.'; sistema('pdf'); }, 1000);
  });
  function scappa() { if (s.fase === 'gioco' && s.fughe < 2) { s.fughe++; muovi(s.fughe); return true; } return false; }
  el.num.addEventListener('mouseenter', scappa);
  el.num.addEventListener('click', function () {
    if (s.fase !== 'gioco') return;
    if (!scappa()) { el.num.hidden = true; sistema('tel'); }
  });
  reset();
})();
