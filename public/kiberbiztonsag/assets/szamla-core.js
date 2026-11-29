// Hamis számla figyelő – felismerő logika (böngészőben és Node-ban is fut: tests/szamla-core.test.js).
// Bankszámlaszámok (magyar 8-8 / 8-8-8 jegyű, IBAN) és adószámok kiolvasása egy számla szövegéből,
// ellenőrző számjegyek vizsgálata, és az eredmény összevetése a partner korábbi számlaszámaival.
(function (root, factory) {
  if (typeof module === 'object' && module.exports) module.exports = factory();
  else root.SzamlaCore = factory();
})(typeof self !== 'undefined' ? self : this, function () {
  'use strict';

  // Az IBAN hossza országonként (a leggyakoribbak; ismeretlen országnál csak az ellenőrző összeget nézzük).
  var IBAN_LEN = { HU: 28, AT: 20, BE: 16, BG: 22, CH: 21, CY: 28, CZ: 24, DE: 22, DK: 18, EE: 20, ES: 24, FI: 18, FR: 27, GB: 22,
    GR: 27, HR: 21, IE: 22, IT: 27, LT: 20, LU: 20, LV: 21, MT: 31, NL: 18, NO: 15, PL: 28, PT: 25, RO: 24, RS: 22, SE: 24, SI: 19, SK: 24, UA: 29 };

  // Magyar bankok a számlaszám első három számjegye alapján (csak a biztosan ismertek; tájékoztató jellegű).
  var HU_BANKS = { '100': 'Magyar Államkincstár', '101': 'MBH Bank (korábban Budapest Bank)', '103': 'MBH Bank (korábban MKB)',
    '104': 'K&H Bank', '107': 'CIB Bank', '109': 'UniCredit Bank', '116': 'Erste Bank', '117': 'OTP Bank', '120': 'Raiffeisen Bank', '121': 'Gránit Bank' };

  // Magyar bankszámlaszám ellenőrző számjegye: 9,7,3,1 súlyokkal szorzott jegyek összege osztható 10-zel
  // (külön az első 8 jegyre, és külön a maradék 8 vagy 16 jegyre).
  function cdvOk(digits) {
    var w = [9, 7, 3, 1], s = 0;
    for (var i = 0; i < digits.length; i++) s += Number(digits[i]) * w[i % 4];
    return s % 10 === 0;
  }
  function huAccountOk(d) {
    return (d.length === 16 || d.length === 24) && cdvOk(d.slice(0, 8)) && cdvOk(d.slice(8));
  }
  // 16 jegyű számla = ugyanaz 8 nullával a végén: az összehasonlításhoz egységesen 24 jegy.
  function huKey(d) { return d.length === 16 ? d + '00000000' : d; }
  function huDisplay(d) { return d.match(/.{8}/g).join('-'); }

  function ibanOk(iban) {
    var s = iban.slice(4) + iban.slice(0, 4), r = 0;
    for (var i = 0; i < s.length; i++) {
      var c = s.charCodeAt(i), v = c >= 65 ? String(c - 55) : s[i];
      for (var j = 0; j < v.length; j++) r = (r * 10 + Number(v[j])) % 97;
    }
    return r === 1;
  }
  function ibanDisplay(iban) { return iban.replace(/(.{4})/g, '$1 ').trim(); }

  // Adószám: 8 jegy (az utolsó ellenőrző számjegy) – ÁFA-kód – megyekód.
  function taxOk(t8) {
    var w = [9, 7, 3, 1, 9, 7, 3], s = 0;
    for (var i = 0; i < 7; i++) s += Number(t8[i]) * w[i];
    return (10 - (s % 10)) % 10 === Number(t8[7]);
  }

  function extract(text) {
    var t = String(text || '').replace(/[   ]/g, ' ').replace(/[‐-―]/g, '-');
    var accounts = [], seen = {};
    function add(a) { if (!seen[a.key]) { seen[a.key] = true; accounts.push(a); } }

    // 1. IBAN (és kivesszük a szövegből, hogy a magyar keresés ne találja meg újra)
    var ibanRe = /\b([A-Z]{2}\d{2}(?:[ ]?[A-Z0-9]){11,32})/g, m;
    var rest = t.toUpperCase().replace(ibanRe, function (raw) {
      var norm = raw.replace(/ /g, ''), cc = norm.slice(0, 2), len = IBAN_LEN[cc];
      if (len) { if (norm.length < len) return raw; norm = norm.slice(0, len); }
      else if (norm.length < 15 || norm.length > 34 || !/^[A-Z]{2}\d{2}[A-Z0-9]+$/.test(norm)) return raw;
      var ok = ibanOk(norm);
      if (!ok && !len) return raw; // ismeretlen ország és rossz összeg: valószínűleg nem IBAN
      var a = { type: 'iban', country: cc, raw: ibanDisplay(norm), valid: ok, foreign: cc !== 'HU', key: 'IBAN:' + norm };
      if (cc === 'HU' && ok) {
        var bban = norm.slice(4);
        a.valid = huAccountOk(bban);
        a.key = 'HU:' + huKey(bban);
        a.bank = HU_BANKS[bban.slice(0, 3)] || '';
        a.giro = huDisplay(bban);
      }
      add(a);
      return ' '.repeat(raw.length);
    });

    // 2. Magyar számlaszám: 8-8 vagy 8-8-8 jegy, kötőjellel, szóközzel vagy egyben.
    var huRe = /(?:^|[^\d])(\d{8})([ \-]?)(\d{8})(?:([ \-]?)(\d{8}))?(?!\d)/g;
    while ((m = huRe.exec(rest))) {
      // harmadik blokk csak azonos tagolással jöhet, és nem lehet egy utána következő adószám eleje (12345678-2-42)
      if (m[5] && (m[4] !== m[2] || /^-\d/.test(rest.slice(huRe.lastIndex, huRe.lastIndex + 2)))) {
        huRe.lastIndex -= m[4].length + 8;
        m[5] = undefined; m[4] = '';
      }
      var d24 = m[5] ? m[1] + m[3] + m[5] : '', d16 = m[1] + m[3];
      var formatted = m[2] !== '' || (m[4] || '') !== '';
      var d = d24 && huAccountOk(d24) ? d24 : (huAccountOk(d16) ? d16 : '');
      if (d) {
        add({ type: 'hu', country: 'HU', raw: huDisplay(d), valid: true, foreign: false, key: 'HU:' + huKey(d), bank: HU_BANKS[d.slice(0, 3)] || '' });
      } else if (formatted) {
        // kötőjellel/szóközzel tagolt, tehát számlaszámnak szánták, de nem stimmel az ellenőrző számjegy
        var bad = d24 || d16;
        add({ type: 'hu', country: 'HU', raw: huDisplay(bad), valid: false, foreign: false, key: 'HU:' + huKey(bad), bank: HU_BANKS[bad.slice(0, 3)] || '' });
      }
      if (m[5] && d === d16) huRe.lastIndex -= 8; // a harmadik blokk egy következő szám eleje lehet
    }

    // 3. Adószámok (eladó és vevő is szerepelhet a számlán)
    var taxIds = [], taxSeen = {}, taxRe = /(?:^|[^\d])(\d{8})-(\d)-(\d{2})(?!\d)/g;
    while ((m = taxRe.exec(t))) {
      var id = m[1] + '-' + m[2] + '-' + m[3];
      if (!taxSeen[id] && taxOk(m[1])) { taxSeen[id] = true; taxIds.push(id); }
    }
    return { accounts: accounts, taxIds: taxIds };
  }

  // Összevetés a partnerlistával. partners: [{id, name, taxIds:[], accounts:[{key, raw, verifiedAt}]}]
  // Az eredmény: a felismert partner és számlaszámonként egy állapot (ok | unverified | new | other | invalid | foreign).
  function assess(found, partners, ownTaxIds) {
    var own = {}; (ownTaxIds || []).forEach(function (x) { own[x] = true; });
    var taxIds = found.taxIds.filter(function (x) { return !own[x]; });
    var byTax = null, byAcc = {};
    (partners || []).forEach(function (p) {
      if (!byTax && p.taxIds && p.taxIds.some(function (x) { return taxIds.indexOf(x) >= 0; })) byTax = p;
      (p.accounts || []).forEach(function (a) { byAcc[a.key] = { partner: p, acc: a }; });
    });
    var partner = byTax;
    if (!partner) found.accounts.some(function (a) { if (byAcc[a.key]) { partner = byAcc[a.key].partner; return true; } return false; });
    var hadHu = partner && (partner.accounts || []).some(function (a) { return a.key.indexOf('HU:') === 0; });

    var items = found.accounts.map(function (a) {
      var hit = byAcc[a.key], st;
      if (!a.valid) st = 'invalid';
      else if (hit && partner && hit.partner.id !== partner.id) st = 'other';
      else if (hit) st = hit.acc.verifiedAt ? 'ok' : 'unverified';
      else if (partner) st = 'new';
      else st = a.foreign ? 'foreign' : 'first';
      if (st === 'new' && a.foreign && hadHu) st = 'new';
      return { acc: a, status: st, other: st === 'other' ? hit.partner : null, verifiedAt: hit ? hit.acc.verifiedAt || null : null };
    });

    var rank = { invalid: 4, other: 4, new: 4, foreign: 2, first: 2, unverified: 2, ok: 0 };
    var level = items.reduce(function (m, i) { return Math.max(m, rank[i.status]); }, 0);
    if (!items.length) level = -1;
    if (items.length > 1 && level < 2) level = 2; // több különböző számlaszám egy számlán: figyelmeztetés
    return { partner: partner, taxIds: taxIds, items: items, verdict: level >= 4 ? 'danger' : (level >= 2 ? 'warn' : (level === 0 ? 'ok' : 'none')) };
  }

  return { extract: extract, assess: assess, cdvOk: cdvOk, huAccountOk: huAccountOk, ibanOk: ibanOk, taxOk: taxOk, HU_BANKS: HU_BANKS };
});
