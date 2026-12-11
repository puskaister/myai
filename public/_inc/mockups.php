<?php
// Az appok illusztrációi (HTML/CSS makettek, nem képfájlok — minden kijelzőn élesek).
// A bennük látható nevek és számok kitalált mintaadatok.
declare(strict_types=1);

function mockup_booking(): void { ?>
<div class="phone-stage" aria-hidden="true">
  <div class="phone">
    <div class="screen">
      <div class="notch"></div>
      <div class="app-top"><b>Minta Gumiszerviz</b><span>Online időpontfoglalás</span></div>
      <div class="app-body">
        <div class="app-card">
          <div class="t">Konzultáció · 45 perc</div>
          <div class="mini-cal">
            <i>H</i><i>K</i><i>Sze</i><i>Cs</i><i>P</i><i>Szo</i><i>V</i>
            <s class="off">6</s><s>7</s><s>8</s><s class="sel">9</s><s>10</s><s>11</s><s class="off">12</s>
            <s>13</s><s>14</s><s class="off">15</s><s>16</s><s>17</s><s>18</s><s class="off">19</s>
          </div>
          <div class="mini-slots"><s>08:00</s><s>08:30</s><s class="sel">09:30</s><s>10:00</s><s>11:00</s><s>13:30</s><s>14:00</s><s>15:30</s></div>
        </div>
        <div class="app-card"><div class="t">Rendszám</div><div style="color:#6b7280">ABC-123</div></div>
        <div class="mini-btn">Időpont lefoglalása</div>
      </div>
    </div>
  </div>
</div>
<?php }

function mockup_evfordulok(): void { ?>
<div class="phone-stage" aria-hidden="true">
  <div class="phone tilt-r">
    <div class="screen">
      <div class="notch"></div>
      <div class="evf-top"><b>Évfordulók</b><span>Fontos dátumok, időben</span></div>
      <div class="evf-body">
        <div class="evf-hl"><div class="e">🎂</div><div><div class="w">HOLNAP</div><div class="t">Anya születésnapja</div><div class="s">66. születésnap · szerda</div></div></div>
        <div class="evf-m">OKTÓBER</div>
        <div class="evf-row"><div class="d"><b>4</b><i>okt</i></div><div><div class="t">🌷 Ferenc névnapja</div><div class="s">Névnap · szombat</div></div><div class="n">5 nap múlva</div></div>
        <div class="evf-row"><div class="d"><b>12</b><i>okt</i></div><div><div class="t">💍 Házassági évforduló</div><div class="s">10. évforduló · vasárnap</div></div><div class="n far">még 13 nap</div></div>
        <div class="evf-row"><div class="d"><b>28</b><i>okt</i></div><div><div class="t">🎂 Bence</div><div class="s">8. születésnap · kedd</div></div><div class="n far">még 29 nap</div></div>
        <div class="evf-m">NOVEMBER</div>
        <div class="evf-row"><div class="d"><b>1</b><i>nov</i></div><div><div class="t">🕯️ Mindenszentek</div><div class="s">Emléknap · szombat</div></div><div class="n far">még 33 nap</div></div>
        <div class="evf-fab">+</div>
      </div>
    </div>
  </div>
</div>
<?php }

function mockup_stats(): void { ?>
<div aria-hidden="true">
  <div class="browser">
    <div class="browser-bar"><i></i><i></i><i></i><span>a-weboldalad.hu/stats</span></div>
    <div class="dash-top">Látogatók<small>Utolsó 30 nap</small></div>
    <div class="dash-body">
      <div class="dash-tiles">
        <div><b>1 284</b><span>látogató</span></div>
        <div><b>3 902</b><span>megtekintés</span></div>
        <div><b>1 p 42</b><span>átlagos idő</span></div>
        <div><b>611</b><span>kattintás</span></div>
      </div>
      <div class="dash-chart">
        <div class="h">Oldalmegtekintések naponta</div>
        <div class="dash-bars"><i style="height:38%"></i><i style="height:52%"></i><i style="height:45%"></i><i style="height:61%"></i><i style="height:58%"></i><i style="height:30%"></i><i style="height:26%"></i><i style="height:49%"></i><i style="height:66%"></i><i style="height:72%"></i><i style="height:63%"></i><i style="height:80%"></i><i style="height:41%"></i><i style="height:35%"></i><i style="height:57%"></i><i style="height:74%"></i><i style="height:69%"></i><i style="height:88%"></i><i style="height:92%"></i><i style="height:47%"></i><i style="height:39%"></i></div>
      </div>
      <div class="dash-lists">
        <div><div class="h">Honnan jöttek</div><p><em style="width:100%"></em><span>google.com</span><span>412</span></p><p><em style="width:61%"></em><span>facebook.com</span><span>251</span></p><p><em style="width:23%"></em><span>instagram.com</span><span>96</span></p></div>
        <div><div class="h">Mire kattintottak</div><p><em style="width:100%"></em><span>Időpontfoglalás</span><span>188</span></p><p><em style="width:57%"></em><span>Telefonszám</span><span>107</span></p><p><em style="width:35%"></em><span>Árak</span><span>66</span></p></div>
      </div>
    </div>
  </div>
</div>
<?php }

function mockup_bevasarlolista(): void { ?>
<div class="phone-stage" aria-hidden="true">
  <div class="phone">
    <div class="screen">
      <div class="notch"></div>
      <div class="bev-top"><b>Bevásárlólista</b><span>Heti bevásárlás · 👥 3</span></div>
      <div class="bev-body">
        <div class="bev-add"><span>Mit kell venni?</span><i>🎤</i></div>
        <div class="bev-heard">„kenyér, tej meg két kiló alma”</div>
        <div class="bev-cat">🥬 ZÖLDSÉG, GYÜMÖLCS</div>
        <div class="bev-row"><s></s><b>Alma</b><em>2 kg</em></div>
        <div class="bev-row"><s></s><b>Paradicsom</b><em>1 kg</em></div>
        <div class="bev-cat">🥖 PÉKÁRU</div>
        <div class="bev-row"><s></s><b>Kenyér</b></div>
        <div class="bev-cat">🥛 TEJTERMÉK, TOJÁS</div>
        <div class="bev-row"><s></s><b>Tej</b><em>2 l</em></div>
        <div class="bev-row done"><s>✓</s><b>Tojás</b><em>10 db</em></div>
      </div>
    </div>
  </div>
</div>
<?php }

function mockup_ugyintezes(): void { ?>
<div class="phone-stage" aria-hidden="true">
  <div class="phone tilt-r">
    <div class="screen">
      <div class="notch"></div>
      <div class="ugy-top"><b>my-ai.hu</b><span>Kérdezz tőlünk · mindig elérhető</span></div>
      <div class="ugy-body">
        <div class="ugy-msg bot">Szia! Weboldal- vagy appkészítésen gondolkodsz?</div>
        <div class="ugy-msg user">Mennyi idő alatt készül el egy app?</div>
        <div class="ugy-msg bot"><b>Határidő</b>
          <ol><li>Gyors egyeztetés</li><li>Hamar kipróbálható első változat</li><li>Finomítás a visszajelzéseid alapján</li></ol>
        </div>
        <div class="ugy-chips"><s>Weboldal</s><s>App telefonra</s><s>Árajánlat</s></div>
        <div class="ugy-input"><span>Írd be a kérdésed…</span><i>➤</i></div>
      </div>
    </div>
  </div>
</div>
<?php }

// Önálló időpontfoglaló: a vásárló saját weboldala, rajta a lebegő gombbal és a felugró foglalóval.
function mockup_onallo(): void { ?>
<div aria-hidden="true">
  <div class="browser site-mock">
    <div class="browser-bar"><i></i><i></i><i></i><span>a-te-weboldalad.hu</span></div>
    <div class="site-page">
      <div class="site-nav"><b>Minta Vállalkozás</b><span>Szolgáltatások</span><span>Árak</span><span>Kapcsolat</span></div>
      <div class="site-hero">
        <div class="site-h">Foglalj időpontot<br>pár kattintással</div>
        <div class="site-l" style="width:78%"></div><div class="site-l" style="width:64%"></div><div class="site-l" style="width:70%"></div>
        <div class="site-cta">Szolgáltatásaink</div>
      </div>
      <div class="site-cols"><div></div><div></div><div></div></div>
      <div class="site-modal">
        <div class="site-modal-top"><b>Időpontfoglalás</b><span>×</span></div>
        <div class="site-modal-body">
          <div class="t">Szezonális gumicsere · 30 perc</div>
          <div class="mini-cal">
            <i>H</i><i>K</i><i>Sze</i><i>Cs</i><i>P</i><i>Szo</i><i>V</i>
            <s>13</s><s>14</s><s class="off">15</s><s class="sel">16</s><s>17</s><s>18</s><s class="off">19</s>
          </div>
          <div class="mini-slots"><s>08:00</s><s class="sel">09:30</s><s>10:00</s><s>13:30</s></div>
          <div class="mini-btn">Időpont lefoglalása</div>
        </div>
      </div>
      <div class="site-fab">📅 Időpontfoglalás</div>
    </div>
  </div>
</div>
<?php }

// Followup: a followup.my-ai.hu záróképe – a boldog férfi, aki kipipálta a napi teendőit.
function mockup_followup(): void { ?>
<img src="/assets/followup-napsutes.jpg" width="523" height="790" alt="" loading="lazy"
  style="display:block;width:100%;max-width:520px;margin:0 auto;aspect-ratio:4/3;object-fit:cover;object-position:center 35%;border-radius:16px;box-shadow:0 24px 50px -24px rgba(4,12,20,.6)">
<?php }

// Szépségszalon: fotó a szalonról, kezében a telefonos foglalóval.
function mockup_szepsegszalon(): void { ?>
<img src="/assets/szepsegszalon.jpg" width="1200" height="669" alt="" loading="lazy"
  style="display:block;width:100%;max-width:620px;height:auto;margin:0 auto;border-radius:16px;box-shadow:0 24px 50px -24px rgba(4,12,20,.6)">
<?php }

// Gumiszerviz: a „Online gumiszerviz időpontfoglalás” plakátkép.
function mockup_gumiszerviz(): void { ?>
<img src="/assets/gumiszerviz.jpg" width="1200" height="669" alt="" loading="lazy"
  style="display:block;width:100%;max-width:620px;height:auto;margin:0 auto;border-radius:16px;box-shadow:0 24px 50px -24px rgba(4,12,20,.6)">
<?php }

// Kiberbiztonsági gyorsellenőrzés: pontszám-mérő és néhány tétel.
function mockup_kiber(): void { ?>
<div aria-hidden="true">
  <div class="browser">
    <div class="browser-bar"><i></i><i></i><i></i><span>my-ai.hu/kiberbiztonsag/gyorsellenorzes</span></div>
    <div class="dash-top">Kiberbiztonsági gyorsellenőrzés<small>cegem.hu</small></div>
    <div class="dash-body" style="grid-template-columns:150px 1fr;align-items:center">
      <div style="width:130px;height:130px;border-radius:50%;background:conic-gradient(#d97706 62%,#e5e7eb 0);display:grid;place-items:center;margin:auto">
        <div style="width:104px;height:104px;border-radius:50%;background:#fff;display:grid;place-items:center;text-align:center;line-height:1.1"><span><b style="font-size:2rem">62</b><br><small style="color:#6b7280">/ 100</small></span></div>
      </div>
      <div style="display:grid;gap:7px;font-size:.72rem">
        <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#dc2626;flex:none"></i>Nincs DMARC-rekord</p>
        <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#dc2626;flex:none"></i>Nincs kétlépcsős azonosítás</p>
        <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#d97706;flex:none"></i>A mentést nem próbálták vissza</p>
        <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#16a34a;flex:none"></i>Érvényes HTTPS-tanúsítvány</p>
        <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#16a34a;flex:none"></i>SPF rendben</p>
      </div>
    </div>
  </div>
</div>
<?php }

// Heti domain-figyelés: egy figyelmeztető levél.
function mockup_figyeles(): void { ?>
<div aria-hidden="true">
  <div class="browser">
    <div class="browser-bar"><i></i><i></i><i></i><span>Beérkezett levelek</span></div>
    <div class="dash-top">Figyelem: változás a(z) cegem.hu beállításaiban<small>my-ai.hu domain-figyelés · hétfő 7:15</small></div>
    <div class="dash-body" style="font-size:.74rem;gap:8px">
      <p style="margin:0;color:#6b7280">A heti ellenőrzés változást talált:</p>
      <p style="margin:0;display:flex;gap:7px"><i style="width:9px;height:9px;border-radius:50%;background:#d97706;flex:none;margin-top:4px"></i>HTTPS-tanúsítvány: még 14 napig érvényes</p>
      <p style="margin:0;display:flex;gap:7px"><i style="width:9px;height:9px;border-radius:50%;background:#dc2626;flex:none;margin-top:4px"></i>Megváltozott a DMARC-rekord. Ha nem ti változtattátok, nézzétek meg!</p>
      <p style="margin:0;display:flex;gap:7px"><i style="width:9px;height:9px;border-radius:50%;background:#16a34a;flex:none;margin-top:4px"></i>SPF, DKIM, MX: nem változott</p>
      <p style="margin:4px 0 0;background:#eef0ff;color:#3730a3;border-radius:8px;padding:7px 9px">Teendők lépésenként · Segítség kell? Válaszolj erre a levélre.</p>
    </div>
  </div>
</div>
<?php }

// Kiberbiztonsági beállítás: kipipált teendőlista.
function mockup_kiberbeallitas(): void { ?>
<div aria-hidden="true">
  <div class="browser">
    <div class="browser-bar"><i></i><i></i><i></i><span>Teendőlista · cegem.hu</span></div>
    <div class="dash-top">Elvégezve: 5 / 5<small>Beállítottuk helyetted</small></div>
    <div class="dash-body" style="font-size:.76rem;gap:8px">
      <?php foreach (['SPF-, DKIM- és DMARC-rekord', 'DMARC szigorítás (p=quarantine)', 'Kétlépcsős azonosítás minden fiókon', 'Automatikus mentés + visszaállítási próba', 'Frissítések bekapcsolva'] as $t): ?>
      <p style="margin:0;display:flex;gap:8px;align-items:center;background:#fff;border-radius:8px;padding:7px 9px"><b style="width:16px;height:16px;border-radius:50%;background:#16a34a;color:#fff;display:grid;place-items:center;font-size:.6rem;flex:none">✓</b><?= $t ?></p>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php }

// Weboldal-karbantartás: a hónap elvégzett feladatai.
function mockup_karbantartas(): void { ?>
<div aria-hidden="true">
  <div class="browser">
    <div class="browser-bar"><i></i><i></i><i></i><span>Havi jelentés · cegem.hu</span></div>
    <div class="dash-top">Minden rendben<small>A weboldalad ebben a hónapban</small></div>
    <div class="dash-body" style="font-size:.76rem;gap:8px">
      <?php foreach (['Biztonsági mentések elkészültek', 'Frissítések telepítve', 'Űrlap és rendelés kipróbálva', 'Tanúsítvány és domain érvényes', '2 óra módosítás elvégezve'] as $t): ?>
      <p style="margin:0;display:flex;gap:8px;align-items:center;background:#fff;color:#111827;border-radius:8px;padding:7px 9px"><b style="width:16px;height:16px;border-radius:50%;background:#4f46e5;color:#fff;display:grid;place-items:center;font-size:.6rem;flex:none">✓</b><?= $t ?></p>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php }

// Hamis számla figyelő: egy figyelmeztető eredmény.
function mockup_szamla(): void { ?>
<div aria-hidden="true">
  <div class="browser">
    <div class="browser-bar"><i></i><i></i><i></i><span>my-ai.hu/kiberbiztonsag/szamla-figyelo</span></div>
    <div class="dash-top">Hamis számla figyelő<small>Minta Szállító Kft. · MSZ-2026/0457</small></div>
    <div class="dash-body" style="font-size:.76rem;gap:8px">
      <p style="margin:0;background:#fde8e8;color:#b91c1c;border-radius:8px;padding:9px 10px"><b style="display:block;font-size:.86rem">Ne utalj, amíg nem ellenőrizted!</b>A bankszámlaszám eltér attól, amit ennél a partnernél ismersz.</p>
      <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#dc2626;flex:none"></i><code>LT40 7330 0000 0009 8765</code>&nbsp;új, külföldi számla</p>
      <p style="margin:0;display:flex;gap:7px;align-items:center"><i style="width:9px;height:9px;border-radius:50%;background:#16a34a;flex:none"></i>Ismert: <code>11773016-00456786</code>&nbsp;(ellenőrizve)</p>
      <p style="margin:2px 0 0;color:#6b7280">Hívd fel a partnert egy korábbról ismert számon.</p>
    </div>
  </div>
</div>
<?php }
