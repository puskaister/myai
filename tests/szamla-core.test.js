// A Hamis számla figyelő felismerő logikájának tesztjei: node tests/szamla-core.test.js
// A számlaszámok kitaláltak, csak az ellenőrző számjegyük érvényes (nem valódi számlák).
'use strict';
const assert = require('assert');
const C = require('../public/kiberbiztonsag/assets/szamla-core.js');

// érvényes ellenőrző számjegy egy 7 (vagy 15/23) jegyű előtaghoz
function cdv(prefix) {
  const w = [9, 7, 3, 1];
  let s = 0;
  for (let i = 0; i < prefix.length; i++) s += Number(prefix[i]) * w[i % 4];
  for (let d = 0; d < 10; d++) if ((s + d * w[prefix.length % 4]) % 10 === 0) return prefix + d;
  throw new Error('nincs ellenőrző számjegy');
}
function iban(cc, bban) {
  const s = bban + cc + '00';
  let r = 0;
  for (const ch of s) { const v = /[A-Z]/.test(ch) ? String(ch.charCodeAt(0) - 55) : ch; for (const x of v) r = (r * 10 + Number(x)) % 97; }
  return cc + String(98 - r).padStart(2, '0') + bban;
}
function tax(p7, vat, county) {
  const w = [9, 7, 3, 1, 9, 7, 3];
  let s = 0; for (let i = 0; i < 7; i++) s += Number(p7[i]) * w[i];
  return p7 + ((10 - (s % 10)) % 10) + '-' + vat + '-' + county;
}

const A1 = cdv('1177301') + cdv('1234567'); // OTP-s, 16 jegyű
const A2 = cdv('1160000') + cdv('9876543'); // Erste-s, 16 jegyű
const A3 = cdv('1040000') + cdv('1111111') + cdv('2222222'); // K&H-s, 24 jegyű
const fmt = (d) => d.match(/.{8}/g).join('-');
const T1 = tax('1234567', '2', '42'), TOWN = tax('7654321', '2', '13');
const IB_HU = iban('HU', A2 + '00000000');
const IB_LT = iban('LT', '7330000000012345');
let n = 0;
const t = (name, fn) => { fn(); n++; console.log('  ok  ' + name); };

t('ellenőrző számjegy', () => {
  assert(C.huAccountOk(A1) && C.huAccountOk(A3));
  assert(!C.huAccountOk(A1.slice(0, 15) + ((Number(A1[15]) + 1) % 10)));
  assert(C.ibanOk(IB_HU) && C.ibanOk(IB_LT) && !C.ibanOk(IB_LT.slice(0, -1) + '9'));
  assert(C.taxOk(T1.slice(0, 8)) && !C.taxOk('12345670'.replace(/0$/, T1[7] === '0' ? '1' : '0')));
});

t('kötőjeles, szóközös és egybeírt magyar számlaszám', () => {
  const r = C.extract(`Bankszámlaszám: ${fmt(A1)}\nMásik: ${A3.slice(0, 8)} ${A3.slice(8, 16)} ${A3.slice(16)}\nEgyben: ${A2}`);
  assert.deepStrictEqual(r.accounts.map((a) => a.raw), [fmt(A1), fmt(A3), fmt(A2)]);
  assert(r.accounts.every((a) => a.valid && !a.foreign));
  assert.strictEqual(r.accounts[0].bank, 'OTP Bank');
});

t('hibás ellenőrző számjegy: csak tagolt számnál jelez', () => {
  const bad = A1.slice(0, 15) + ((Number(A1[15]) + 1) % 10);
  const r = C.extract(`Számlaszám: ${fmt(bad)}  Rendelésszám: ${bad}`);
  assert.strictEqual(r.accounts.length, 1);
  assert.strictEqual(r.accounts[0].valid, false);
});

t('magyar és külföldi IBAN', () => {
  const r = C.extract(`IBAN: ${IB_HU.replace(/(.{4})/g, '$1 ')} és külföldi: ${IB_LT} SWIFT: XXXXLT2X`);
  assert.strictEqual(r.accounts.length, 2);
  assert.strictEqual(r.accounts[0].key, 'HU:' + A2 + '00000000');
  assert.strictEqual(r.accounts[0].giro, fmt(A2 + '00000000'));
  assert(r.accounts[1].foreign && r.accounts[1].valid && r.accounts[1].country === 'LT');
});

t('ugyanaz a számla 16 jegyben és IBAN-ként csak egyszer', () => {
  const r = C.extract(`${fmt(A2)}\n${IB_HU}`);
  assert.strictEqual(r.accounts.length, 1);
});

t('számlaszám után szóközzel adószám: nem olvad össze 24 jeggyé', () => {
  const r = C.extract(`Számlaszám: 11773016-00456786 23456787-2-43`);
  assert.deepStrictEqual(r.accounts.map((a) => a.raw), ['11773016-00456786']);
  assert.deepStrictEqual(r.taxIds, ['23456787-2-43']);
});

t('adószámok (érvényes ellenőrző számjeggyel)', () => {
  const r = C.extract(`Eladó adószáma: ${T1}  Vevő adószáma: ${TOWN}  Telefon: 06-30-123-45-67 hibás: 12345678-2-42`);
  assert(r.taxIds.includes(T1) && r.taxIds.includes(TOWN));
  assert(!r.taxIds.includes('12345678-2-42') || C.taxOk('12345678'));
});

const P = [{ id: 'p1', name: 'Szállító Kft.', taxIds: [T1], accounts: [{ key: 'HU:' + A1 + '00000000', raw: fmt(A1), verifiedAt: '2026-11-01' }] },
           { id: 'p2', name: 'Másik Bt.', taxIds: [], accounts: [{ key: 'HU:' + A3, raw: fmt(A3), verifiedAt: '2026-10-01' }] }];

t('ismert partner, ellenőrzött számla → rendben', () => {
  const r = C.assess(C.extract(`Adószám: ${T1} Vevő: ${TOWN} Számlaszám: ${fmt(A1)}`), P, [TOWN]);
  assert.strictEqual(r.partner.id, 'p1');
  assert.strictEqual(r.verdict, 'ok');
});

t('ismert partner, új számlaszám → veszély', () => {
  const r = C.assess(C.extract(`Adószám: ${T1} Számlaszám: ${fmt(A2)}`), P, []);
  assert.strictEqual(r.items[0].status, 'new');
  assert.strictEqual(r.verdict, 'danger');
});

t('ismert partner, külföldi IBAN → veszély', () => {
  const r = C.assess(C.extract(`Adószám: ${T1} IBAN: ${IB_LT}`), P, []);
  assert.strictEqual(r.items[0].status, 'new');
  assert.strictEqual(r.verdict, 'danger');
});

t('más partner számlaszáma → veszély', () => {
  const r = C.assess(C.extract(`Adószám: ${T1} Számlaszám: ${fmt(A3)}`), P, []);
  assert.strictEqual(r.items[0].status, 'other');
  assert.strictEqual(r.items[0].other.id, 'p2');
});

t('adószám nélkül a számlaszám alapján felismeri a partnert', () => {
  const r = C.assess(C.extract(`Számlaszám: ${fmt(A1)}`), P, []);
  assert.strictEqual(r.partner.id, 'p1');
  assert.strictEqual(r.verdict, 'ok');
});

t('új partner → figyelmeztetés (első számla, ellenőrizni kell)', () => {
  const r = C.assess(C.extract(`Adószám: ${tax('1111111', '2', '41')} Számlaszám: ${fmt(A2)}`), P, []);
  assert.strictEqual(r.partner, null);
  assert.strictEqual(r.items[0].status, 'first');
  assert.strictEqual(r.verdict, 'warn');
});

t('nincs számlaszám → none; hibás → veszély', () => {
  assert.strictEqual(C.assess(C.extract('Készpénzes számla, nincs utalás.'), P, []).verdict, 'none');
  const bad = A1.slice(0, 15) + ((Number(A1[15]) + 1) % 10);
  assert.strictEqual(C.assess(C.extract(`Adószám: ${T1} ${fmt(bad)}`), P, []).verdict, 'danger');
});

console.log(`Minden számla-figyelő teszt rendben (${n}).`);
