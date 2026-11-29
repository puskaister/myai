// Hamis számla figyelő – felület. A felismerés: szamla-core.js (SzamlaCore), PDF: pdf.js (saját tárhelyről).
// A partnerlista és a saját adószám csak a böngészőben (localStorage) van; a szerverre semmi nem megy.
(function () {
  'use strict';
  var KEY = 'myai-szamla-figyelo-v1';
  var C = window.SzamlaCore;
  var $ = function (id) { return document.getElementById(id); };
  var state = load();
  var last = null; // az utolsó ellenőrzés eredménye

  function load() {
    try {
      var s = JSON.parse(localStorage.getItem(KEY) || '{}');
      return { partners: Array.isArray(s.partners) ? s.partners : [], own: Array.isArray(s.own) ? s.own : [] };
    } catch (e) { return { partners: [], own: [] }; }
  }
  function save() { try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (e) { /* privát mód */ } }
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function today() { var d = new Date(); return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); }
  function huDate(iso) { if (!iso) return ''; var p = iso.split('-'); return p[0] + '. ' + p[1] + '. ' + p[2] + '.'; }
  function uid() { return 'p' + Date.now().toString(36) + Math.random().toString(36).slice(2, 6); }

  // --- mintaszámlák (kitalált adatok, érvényes ellenőrző számjeggyel)
  var SAMPLES = {
    1: 'SZÁMLA\nSzámlaszám: MSZ-2026/0412\nEladó: Minta Szállító Kft., 1111 Budapest, Példa utca 1.\nAdószám: 23456787-2-43\nVevő: Saját Cég Bt.\nAdószám: 34567898-2-13\nFizetési mód: átutalás\nBankszámlaszám: 11773016-00456786 (OTP Bank)\nVégösszeg: 254 000 Ft',
    2: 'SZÁMLA\nSzámlaszám: MSZ-2026/0457\nEladó: Minta Szállító Kft., 1111 Budapest, Példa utca 1.\nAdószám: 23456787-2-43\nVevő: Saját Cég Bt.\nAdószám: 34567898-2-13\nFIGYELEM! Bankszámlaszámunk megváltozott, kérjük, az alábbi számlára utaljon:\nIBAN: LT40 7330 0000 0009 8765\nVégösszeg: 1 270 000 Ft'
  };

  // --- PDF és szöveges fájl beolvasása (a böngészőben)
  function readFile(file) {
    var st = $('sz-status');
    if (!file) return;
    if (/\.txt$/i.test(file.name) || file.type === 'text/plain') {
      file.text().then(function (t) { $('sz-text').value = t; st.textContent = file.name + ' beolvasva.'; check(); });
      return;
    }
    if (!window.pdfjsLib) { st.textContent = 'A PDF-olvasó még töltődik, próbáld újra egy pillanat múlva.'; return; }
    st.textContent = file.name + ' olvasása…';
    window.pdfjsLib.GlobalWorkerOptions.workerSrc = '/kiberbiztonsag/assets/vendor/pdfjs/pdf.worker.min.js';
    file.arrayBuffer().then(function (buf) {
      return window.pdfjsLib.getDocument({ data: buf, isEvalSupported: false }).promise;
    }).then(function (pdf) {
      var pages = [];
      for (var i = 1; i <= Math.min(pdf.numPages, 10); i++) {
        pages.push(pdf.getPage(i).then(function (p) { return p.getTextContent(); }).then(function (tc) {
          var out = '', lastY = null;
          tc.items.forEach(function (it) { var y = it.transform ? it.transform[5] : null; if (lastY !== null && y !== null && Math.abs(y - lastY) > 2) out += '\n'; else if (out) out += ' '; out += it.str; lastY = y; });
          return out;
        }));
      }
      return Promise.all(pages);
    }).then(function (texts) {
      var t = texts.join('\n').trim();
      if (!t) { st.textContent = 'Ebből a PDF-ből nem olvasható ki szöveg (valószínűleg beszkennelt kép). Másold be kézzel a bankszámlaszámot és az adószámot.'; return; }
      $('sz-text').value = t; st.textContent = file.name + ' beolvasva.'; check();
    }).catch(function () { st.textContent = 'A PDF-et nem sikerült megnyitni. Másold be a számla szövegét.'; });
  }

  var drop = $('sz-drop');
  ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('over'); }); });
  ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('over'); }); });
  drop.addEventListener('drop', function (e) { readFile(e.dataTransfer.files[0]); });
  $('sz-file').addEventListener('change', function () { readFile(this.files[0]); this.value = ''; });
  $('sz-check').addEventListener('click', check);
  document.querySelectorAll('[data-sample]').forEach(function (b) {
    b.addEventListener('click', function () { $('sz-text').value = SAMPLES[b.dataset.sample]; $('sz-status').textContent = 'Mintaszámla betöltve (kitalált adatok).'; check(); });
  });

  // --- ellenőrzés és eredmény
  var LABEL = {
    ok: ['ok', 'Ismert, visszahívással ellenőrzött számlaszám'],
    unverified: ['warn', 'Ismert számlaszám, de még nincs visszahívással ellenőrizve'],
    new: ['bad', 'ÚJ számlaszám ennél a partnernél'],
    other: ['bad', 'Ez a számlaszám egy MÁSIK partneredhez tartozik'],
    invalid: ['bad', 'Hibás számlaszám: nem stimmel az ellenőrző számjegy'],
    foreign: ['warn', 'Külföldi bankszámla'],
    first: ['warn', 'Új partner: ezt a számlaszámot még nem ellenőrizted']
  };
  var VERDICT = {
    danger: ['bad', 'Ne utalj, amíg nem ellenőrizted!', 'A számlán lévő bankszámlaszám eltér attól, amit ennél a partnernél ismersz, vagy hibás. Ez a hamis számlás csalás tipikus jele.'],
    warn: ['warn', 'Utalás előtt ellenőrizd visszahívással', 'Ezt a számlaszámot még nem erősítette meg senki. Hívd fel a partnert egy korábbról ismert telefonszámon, és kérdezd meg, ez-e a számlaszámuk.'],
    ok: ['ok', 'Rendben, ez az ismert számlaszám', 'A partner ugyanazt a bankszámlaszámot adta meg, amit korábban visszahívással ellenőriztél.'],
    none: ['info', 'Nem találtunk bankszámlaszámot', 'Ha a számla átutalásos, másold be kézzel a bankszámlaszámot és az adószámot tartalmazó részt.']
  };

  function check() {
    var text = $('sz-text').value;
    if (!text.trim()) { $('sz-status').textContent = 'Előbb húzd ide a számlát, vagy másold be a szövegét.'; return; }
    var found = C.extract(text);
    last = { found: found, res: C.assess(found, state.partners, state.own) };
    render();
  }

  function render() {
    if (!last) return;
    var res = last.res, v = VERDICT[res.verdict];
    var h = '<div class="sz-verdict ' + v[0] + '"><b>' + esc(v[1]) + '</b><p>' + esc(v[2]) + '</p></div>';
    h += '<p class="sz-partner">' + (res.partner ? 'Partner: <b>' + esc(res.partner.name) + '</b>' : (res.taxIds.length ? 'Ismeretlen partner (adószám: ' + esc(res.taxIds.join(', ')) + ')' : 'Ismeretlen partner')) + '</p>';
    if (res.items.length) {
      h += '<ul class="sz-items">' + res.items.map(function (it) {
        var l = LABEL[it.status], a = it.acc;
        var extra = [a.bank, a.foreign ? 'ország: ' + a.country : '', a.giro ? 'belföldi formában: ' + a.giro : '',
          it.status === 'ok' && it.verifiedAt ? 'ellenőrizve: ' + huDate(it.verifiedAt) : '', it.other ? 'partner: ' + it.other.name : ''].filter(Boolean).join(' · ');
        return '<li class="sz-item ' + l[0] + '"><span class="kb-dot"></span><div><code>' + esc(a.raw) + '</code><b>' + esc(l[1]) + '</b>' + (extra ? '<small>' + esc(extra) + '</small>' : '') + '</div></li>';
      }).join('') + '</ul>';
    }
    if (res.verdict === 'danger') {
      h += '<div class="sz-steps"><b>Mit tegyél most?</b><ol>' +
        '<li>Hívd fel a partnert egy <strong>korábbról ismert</strong> telefonszámon (szerződés, régi számla, névjegy), ne a számlán vagy a levélben szereplőn.</li>' +
        '<li>Kérdezd meg, tényleg megváltozott-e a bankszámlaszámuk. Ha igen, itt mentsd el az újat.</li>' +
        '<li>Ha nem tudnak róla: ne utalj, őrizd meg a levelet, és szólj nekik, mert valószínűleg az ő postafiókjukat törték fel.</li>' +
        '<li>Ha már utaltál, azonnal hívd a bankodat, és kérd az utalás visszahívását.</li></ol></div>';
    }
    var savable = res.items.filter(function (it) { return it.acc.valid && it.status !== 'ok' && it.status !== 'other'; });
    if (savable.length) {
      h += '<div class="sz-save">' + (res.partner ? '' : '<label for="sz-pname">Partner neve<input type="text" id="sz-pname" autocomplete="off" placeholder="pl. Minta Szállító Kft."></label>') +
        '<button class="btn btn-primary" type="button" id="sz-save">Visszahívással ellenőriztem, elmentem</button>' +
        '<p class="kb-muted">Csak akkor mentsd, ha a partner telefonon megerősítette a számlaszámot. A következő számlánál már ehhez hasonlítunk.</p></div>';
    }
    $('sz-empty').hidden = true;
    var out = $('sz-out'); out.innerHTML = h; out.hidden = false;
    var btn = $('sz-save');
    if (btn) btn.addEventListener('click', function () { saveVerified(savable); });
  }

  function saveVerified(items) {
    var res = last.res, p = res.partner;
    if (!p) {
      var name = ($('sz-pname').value || '').trim();
      if (!name) { $('sz-pname').focus(); $('sz-status').textContent = 'Add meg a partner nevét.'; return; }
      p = { id: uid(), name: name, taxIds: res.taxIds.slice(0, 1), accounts: [] };
      state.partners.push(p);
    } else {
      p = state.partners.filter(function (x) { return x.id === p.id; })[0];
    }
    items.forEach(function (it) {
      var ex = p.accounts.filter(function (a) { return a.key === it.acc.key; })[0];
      if (ex) ex.verifiedAt = today();
      else p.accounts.push({ key: it.acc.key, raw: it.acc.raw, verifiedAt: today(), addedAt: today() });
    });
    save(); renderPartners(); check();
    $('sz-status').textContent = 'Elmentve: ' + p.name + '.';
  }

  // --- partnerlista
  function renderPartners() {
    var t = $('sz-table');
    if (!state.partners.length) { t.innerHTML = '<tr><td class="kb-muted">Még nincs partner. Ellenőrizz egy számlát, vagy vegyél fel egy partnert kézzel.</td></tr>'; return; }
    t.innerHTML = '<tr><th>Partner</th><th>Adószám</th><th>Bankszámlaszámok</th><th></th></tr>' + state.partners.map(function (p) {
      return '<tr><td><b>' + esc(p.name) + '</b></td><td>' + esc((p.taxIds || []).join(', ') || '–') + '</td><td>' +
        p.accounts.map(function (a) { return '<code>' + esc(a.raw) + '</code> <small>' + (a.verifiedAt ? 'ellenőrizve: ' + huDate(a.verifiedAt) : 'nincs ellenőrizve') + '</small>'; }).join('<br>') +
        '</td><td><button class="kb-linkbtn" type="button" data-del="' + esc(p.id) + '">törlés</button></td></tr>';
    }).join('');
  }
  $('sz-table').addEventListener('click', function (e) {
    var id = e.target.getAttribute && e.target.getAttribute('data-del');
    if (!id) return;
    if (e.target.dataset.armed !== '1') { e.target.dataset.armed = '1'; e.target.textContent = 'biztosan?'; return; }
    state.partners = state.partners.filter(function (p) { return p.id !== id; });
    save(); renderPartners(); if (last) check();
  });

  var own = $('sz-own');
  own.value = state.own.join(', ');
  own.addEventListener('change', function () {
    state.own = (own.value.match(/\d{8}-\d-\d{2}/g) || []);
    own.value = state.own.join(', ');
    save(); if (last) check();
  });

  $('sz-add-btn').addEventListener('click', function () {
    var msg = $('sz-add-msg'), name = $('sz-add-name').value.trim(), tax = $('sz-add-tax').value.trim(), raw = $('sz-add-acc').value.trim();
    var f = C.extract(raw), acc = f.accounts[0];
    if (!name) { msg.textContent = 'Add meg a partner nevét.'; return; }
    if (!acc || !acc.valid) { msg.textContent = 'Ez nem érvényes bankszámlaszám vagy IBAN. Ellenőrizd a számjegyeket.'; return; }
    var taxIds = C.extract(tax).taxIds;
    if (tax && !taxIds.length) { msg.textContent = 'Az adószám formátuma: 12345678-2-42.'; return; }
    var p = state.partners.filter(function (x) { return x.name.toLowerCase() === name.toLowerCase(); })[0];
    if (!p) { p = { id: uid(), name: name, taxIds: [], accounts: [] }; state.partners.push(p); }
    taxIds.forEach(function (x) { if (p.taxIds.indexOf(x) < 0) p.taxIds.push(x); });
    if (!p.accounts.some(function (a) { return a.key === acc.key; })) p.accounts.push({ key: acc.key, raw: acc.raw, verifiedAt: $('sz-add-ok').checked ? today() : null, addedAt: today() });
    save(); renderPartners();
    msg.textContent = 'Felvéve: ' + name + '.';
    ['sz-add-name', 'sz-add-tax', 'sz-add-acc'].forEach(function (id) { $(id).value = ''; }); $('sz-add-ok').checked = false;
    if (last) check();
  });

  $('sz-export').addEventListener('click', function () {
    var blob = new Blob([JSON.stringify({ app: 'my-ai.hu hamis számla figyelő', saved: today(), partners: state.partners, own: state.own }, null, 2)], { type: 'application/json' });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob); a.download = 'partnerek-' + today() + '.json';
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
  });
  $('sz-import').addEventListener('change', function () {
    var file = this.files[0]; this.value = '';
    if (!file) return;
    file.text().then(function (t) {
      var d = JSON.parse(t);
      if (!d || !Array.isArray(d.partners)) throw new Error('x');
      var clean = d.partners.filter(function (p) { return p && typeof p.name === 'string' && Array.isArray(p.accounts); }).map(function (p) {
        return { id: String(p.id || uid()), name: p.name.slice(0, 120), taxIds: (p.taxIds || []).filter(function (x) { return /^\d{8}-\d-\d{2}$/.test(x); }),
          accounts: p.accounts.filter(function (a) { return a && /^(HU:\d{24}|IBAN:[A-Z0-9]{15,34})$/.test(a.key); }).map(function (a) {
            return { key: a.key, raw: String(a.raw || '').slice(0, 60), verifiedAt: /^\d{4}-\d{2}-\d{2}$/.test(a.verifiedAt || '') ? a.verifiedAt : null, addedAt: a.addedAt || null }; }) };
      });
      state.partners = clean; if (Array.isArray(d.own)) state.own = d.own.filter(function (x) { return /^\d{8}-\d-\d{2}$/.test(x); });
      own.value = state.own.join(', ');
      save(); renderPartners(); if (last) check();
      $('sz-add-msg').textContent = clean.length + ' partner betöltve.';
    }).catch(function () { $('sz-add-msg').textContent = 'Ez nem a figyelőből mentett partnerlista.'; });
  });

  renderPartners();
  document.documentElement.setAttribute('data-sz', 'ready'); // a CI böngészős tesztje ezt keresi
})();
