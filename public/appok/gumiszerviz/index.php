<?php
// Gumiszerviz időpontfoglaló – részletes oldal (my-ai.hu/appok/gumiszerviz/).
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/layout.php';

page_start('Gumiszerviz időpontfoglaló – my-ai.hu', 'Online időpontfoglaló gumiszervizeknek, nálunk üzemeltetve 29 990 Ft + ÁFA beállítás és 2 990 Ft + ÁFA / hó, vagy önálló változat a saját tárhelyre egyszeri 29 990 Ft + ÁFA: az ügyfél pár koppintással foglal, csak a szabad időpontok választhatók, email visszaigazolás, admin felület. Saját arculattal, telefonon is.', 'termekek');
app_hero('gumiszerviz', '29 990 Ft + ÁFA · havidíjjal nálunk, vagy a saját tárhelyedre · gumiszervizeknek',
    'Az ügyfél pár koppintással foglal gumicserére, centírozásra vagy defektjavításra, te pedig egy helyen látsz mindent.',
    [[SITE['demoUrl'], 'Élő demó megnyitása →'], ['#arak', 'Árak és változatok']]);
?>
  <section class="soft">
    <div class="wrap">
      <h2>Foglalás éjjel-nappal, telefonálgatás nélkül</h2>
      <p class="lead" style="margin-top:12px">A vállalkozásod saját nevével, logójával és színeivel. Minden beállítás az admin felületről módosítható — programozás nélkül.</p>
      <div style="margin-top:22px">
      <ul class="checks feature-list">
        <li>Csak a valóban szabad időpontok foglalhatók — ütközés és dupla foglalás nélkül</li>
        <li>Párhuzamos helyek (pl. 2 emelő) és ebédszünet kezelése</li>
        <li>Automatikus vagy kézi jóváhagyás, email visszaigazolással</li>
        <li>Az ügyfél online lemondhatja és a naptárába mentheti</li>
        <li>Saját mezők az űrlapon, pl. rendszám, autó típusa, gumiméret</li>
        <li>Telefonos foglalások rögzítése és gyors keresés az admin felületen</li>
      </ul>
      </div>
    </div>
  </section>

  <section>
    <div class="wrap">
      <h2>Mit nyersz vele?</h2>
      <div class="grid four">
        <div class="card">
          <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg></div>
          <h3>Naptár és szabad helyek</h3>
          <p>Nyitvatartás, szabadságok, ünnepnapok — a rendszer mindig csak azt kínálja, ami tényleg szabad.</p>
        </div>
        <div class="card">
          <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="M4 7l8 6 8-6"/></svg></div>
          <h3>Automatikus értesítések</h3>
          <p>Visszaigazolás az ügyfélnek, értesítés neked minden új foglalásról és lemondásról.</p>
        </div>
        <div class="card">
          <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
          <h3>Kevesebb kimaradás</h3>
          <p>Az ügyfél a naptárába menti az időpontot, és ha nem jön, egy kattintással lemondja — így az időpont újra foglalható.</p>
        </div>
        <div class="card">
          <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/><path d="M9 12l2 2 4-4"/></svg></div>
          <h3>Biztonságos</h3>
          <p>Minden cég adatai külön kezelve, védett admin belépés, robotok elleni védelem.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="soft">
    <div class="wrap">
      <h2>Hogyan kapod meg?</h2>
      <ol class="steps-list">
        <li><strong>Kipróbálod</strong> az élő demót — ügyfélként és (kérésre) adminként is.</li>
        <li><strong>Beállítjuk a te arculatoddal:</strong> név, logó, színek, szolgáltatások, nyitvatartás, extra mezők (pl. rendszám).</li>
        <li><strong>Megkapod a saját címedet</strong> (a my-ai.hu-n vagy a saját domaineden), amit megoszthatsz a weboldaladon, Facebookon, QR-kódon.</li>
      </ol>
    </div>
  </section>

  <section id="arak">
    <div class="wrap">
      <h2>Két változat: havidíjjal nálunk, vagy egyszeri díjjal a saját tárhelyeden</h2>
      <div class="grid two" style="margin-top:22px">
        <div class="card">
          <h3>Nálunk üzemeltetve</h3>
          <p style="font-size:1.6rem;font-weight:800;margin:6px 0 2px">29 990 Ft + ÁFA</p>
          <p class="muted" style="margin:0 0 2px">egyszeri beállítási díj (bruttó 38 087 Ft)</p>
          <p style="font-weight:700;margin:0 0 2px">+ 2 990 Ft + ÁFA / hó üzemeltetési díj</p>
          <p class="muted" style="margin:0 0 12px">bruttó 3 797 Ft / hó — <strong>minden üzemeltetési gond a miénk</strong></p>
          <ul class="checks">
            <li>Mi állítjuk be a te arculatoddal</li>
            <li>A my-ai.hu-n fut (pl. my-ai.hu/cegneved), tárhely nélkül</li>
            <li>Minden üzemeltetési gond a miénk: tárhely, frissítések, hibaelhárítás</li>
            <li>Weboldalba építhető gombbal vagy linkkel</li>
          </ul>
          <a class="btn btn-primary" href="#kapcsolat">Ajánlatot kérek</a>
          <p class="meta" style="margin-top:12px">A havi díj minden hónapban előre, számla ellenében, a hónap 5. napjáig fizetendő. Feltételek: <a href="/aszf/">ÁSZF</a> 14. pont.</p>
        </div>
        <div class="card" id="onallo">
          <h3>Önálló változat a saját tárhelyedre</h3>
          <p style="font-size:1.6rem;font-weight:800;margin:6px 0 2px">29 990 Ft + ÁFA</p>
          <p class="muted" style="margin:0 0 12px">egyszeri díj (bruttó 38 087 Ft), havidíj nélkül</p>
          <ul class="checks">
            <li>A teljes rendszer telepítőcsomagja: elviszed, a saját tárhelyeden fut</li>
            <li>Az adatok nálad maradnak, havidíj nélkül</li>
            <li>A saját weboldaladba építheted: lebegő „Időpontfoglalás” gomb vagy beágyazva</li>
            <li>Részletes telepítési útmutató</li>
            <li>Kell hozzá: PHP 7.4+ és MySQL tárhely, HTTPS</li>
            <li>Igény szerint a tárhelyedre telepítjük: egyszeri 19 000 Ft + ÁFA (bruttó 24 130 Ft)</li>
          </ul>
          <a class="btn btn-primary" href="mailto:info@my-ai.hu?subject=<?= rawurlencode('Önálló időpontfoglaló megrendelése') ?>">Megrendelem</a>
          <p class="meta" style="margin-top:12px">A díjbekérő kifizetése után emailben személyes letöltőkódot küldünk. <a href="/appok/onallo-idopontfoglalo/">Részletek és követelmények →</a></p>
        </div>
      </div>
      <form class="card form" method="get" action="/ugyintezes/letoltes.php" style="margin-top:22px;max-width:620px">
        <h3 style="margin:0">Már megvásároltad? Letöltés kóddal</h3>
        <div class="row" style="display:flex;gap:10px;flex-wrap:wrap">
          <input name="kod" required placeholder="IDO-XXXX-XXXX-XXXX" aria-label="Letöltőkód" autocomplete="off" style="flex:1;min-width:200px;text-transform:uppercase">
          <button class="btn btn-primary" type="submit">Letöltés</button>
        </div>
      </form>
    </div>
  </section>

<?php
contact_section('Szeretnél saját időpontfoglalót?', 'Írj vagy hívj — rövid határidővel beállítjuk a vállalkozásod arculatával.');
page_end();
