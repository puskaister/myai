<?php
// Hamis számla figyelő (my-ai.hu/kiberbiztonsag/szamla-figyelo/): ingyenes, böngészőben futó eszköz.
// A számlát (PDF vagy szöveg) a böngésző olvassa ki (pdf.js a saját tárhelyről), a bankszámlaszámot
// összeveti a partner korábbi, visszahívással ellenőrzött számlaszámával. A partnerlista a
// böngészőben marad (localStorage), a szerverre semmi nem jut el. Logika: assets/szamla-core.js.
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/layout.php';
require dirname(__DIR__, 2) . '/_inc/kiber-nav.php';

$v = fn (string $p) => $p . '?v=' . @filemtime(dirname(__DIR__, 2) . $p);
page_start(
    'Hamis számla figyelő – ingyenes ellenőrzés | my-ai.hu',
    'Ellenőrizd utalás előtt: a számlán lévő bankszámlaszám egyezik-e a partner korábbi számlaszámával? Ingyenes, a számla nem hagyja el a gépedet.',
    'kiberbiztonsag',
    ['jsonld' => [
        breadcrumb_schema([['Kiberbiztonság', '/kiberbiztonsag/'], ['Hamis számla figyelő', '/kiberbiztonsag/szamla-figyelo/']]),
        ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'Hamis számla figyelő', 'url' => 'https://my-ai.hu/kiberbiztonsag/szamla-figyelo/',
         'applicationCategory' => 'SecurityApplication', 'operatingSystem' => 'Web', 'inLanguage' => 'hu',
         'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'HUF'],
         'provider' => ['@type' => 'Organization', 'name' => 'my-ai.hu', 'url' => 'https://my-ai.hu/']],
    ]]
);
?>
  <link rel="stylesheet" href="<?= e($v('/kiberbiztonsag/assets/kiber.css')) ?>">
<?php kiber_subnav('szamla-figyelo'); ?>

  <section class="page-head">
    <div class="wrap">
      <span class="eyebrow">Ingyenes eszköz</span>
      <h1>Hamis számla figyelő</h1>
      <p class="lead">Utalás előtt húzd ide a számlát: megnézzük, hogy a rajta lévő bankszámlaszám egyezik-e a partner korábbi, általad ellenőrzött számlaszámával. Ha új vagy más a szám, szólunk, mielőtt a pénz egy csalóhoz kerülne.</p>
      <div class="platforms" style="justify-content:center">
        <span class="chip">A számla nem hagyja el a gépedet</span>
        <span class="chip">Regisztráció nélkül</span>
        <span class="chip">PDF vagy bemásolt szöveg</span>
      </div>
    </div>
  </section>

  <section class="kb-section">
    <div class="wrap sz-layout">
      <div class="card sz-input">
        <h2>1. A számla</h2>
        <label class="sz-drop" id="sz-drop" for="sz-file">
          <input type="file" id="sz-file" accept=".pdf,.txt,application/pdf,text/plain" class="kb-sr">
          <b>Húzd ide a számla PDF-jét</b>
          <span>vagy kattints a kiválasztáshoz</span>
        </label>
        <label for="sz-text" class="sz-or">vagy másold be a számla szövegét:</label>
        <textarea id="sz-text" rows="7" placeholder="Pl.: Szállító Kft. · Adószám: 12345678-2-42 · Bankszámlaszám: 11773016-00456786"></textarea>
        <div class="sz-actions">
          <button class="btn btn-primary" type="button" id="sz-check">Ellenőrzés</button>
          <span class="kb-muted">Kipróbálnád? <button class="kb-linkbtn" type="button" data-sample="1">1. mintaszámla</button> · <button class="kb-linkbtn" type="button" data-sample="2">2. minta: új számlaszámmal</button></span>
        </div>
        <p class="kb-muted sz-status" id="sz-status" aria-live="polite"></p>
      </div>

      <div class="card sz-result" id="sz-result" aria-live="polite">
        <h2>2. Az eredmény</h2>
        <p class="kb-muted" id="sz-empty">Itt jelenik meg, hogy a számlán lévő bankszámlaszám ismert-e, és utalhatsz-e nyugodtan.</p>
        <div id="sz-out" hidden></div>
      </div>
    </div>
  </section>

  <section class="soft" id="partnerek">
    <div class="wrap">
      <div class="section-head">
        <h2>3. Ismert partnerek</h2>
        <p>csak ebben a böngészőben tárolva</p>
      </div>
      <div class="sz-partners-bar">
        <label for="sz-own">Saját céged adószáma <span class="kb-opt-label">(hogy a számlán szereplő vevőt ne vegyük partnernek)</span>
          <input type="text" id="sz-own" inputmode="numeric" placeholder="12345678-2-42" autocomplete="off"></label>
      </div>
      <div class="sz-table-wrap"><table class="sz-table" id="sz-table"></table></div>
      <details class="sz-add">
        <summary>Partner kézi felvétele</summary>
        <div class="sz-add-grid">
          <label for="sz-add-name">Partner neve<input type="text" id="sz-add-name" autocomplete="off"></label>
          <label for="sz-add-tax">Adószám <span class="kb-opt-label">(nem kötelező)</span><input type="text" id="sz-add-tax" autocomplete="off" placeholder="12345678-2-42"></label>
          <label for="sz-add-acc">Bankszámlaszám vagy IBAN<input type="text" id="sz-add-acc" autocomplete="off" placeholder="11773016-00456786"></label>
          <label class="kb-check" for="sz-add-ok"><input type="checkbox" id="sz-add-ok"><span>Visszahívással ellenőriztem</span></label>
          <button class="btn btn-ghost" type="button" id="sz-add-btn">Felvétel</button>
        </div>
        <p class="kb-muted" id="sz-add-msg" aria-live="polite"></p>
      </details>
      <p class="sz-io">
        <button class="kb-linkbtn" type="button" id="sz-export">Partnerlista mentése fájlba</button> ·
        <label class="kb-linkbtn" for="sz-import">Partnerlista betöltése fájlból<input type="file" id="sz-import" accept=".json,application/json" class="kb-sr"></label>
      </p>
      <p class="kb-muted">A partnerlista ebben a böngészőben marad. Ha másik gépen is használnád, mentsd fájlba, és ott töltsd be.</p>
    </div>
  </section>

  <section>
    <div class="wrap">
      <div class="center">
        <span class="eyebrow">Az aranyszabály</span>
        <h2>Új bankszámlaszámra csak visszahívás után utalunk</h2>
        <p class="lead">A figyelő azt mutatja meg, ha valami megváltozott. A döntő lépés a telefon: hívd fel a partnert egy korábbról ismert számon (ne a számlán vagy a levélben szereplőn), és kérdezd meg, tényleg új-e a számlaszámuk.</p>
      </div>
      <div class="grid three">
        <div class="card"><h3>Mit néz meg?</h3><p>A magyar számlaszámok és az IBAN ellenőrző számjegyét, a külföldi bankszámlát, és hogy a szám egyezik-e a partner korábban ellenőrzött számlaszámával.</p></div>
        <div class="card"><h3>Mit nem tud?</h3><p>Nem látja a leveleidet, és nem tudja megmondani, hogy egy új partner számlaszáma valódi-e. Ezért kell az első számlánál is visszahívni.</p></div>
        <div class="card"><h3>Hol vannak az adataim?</h3><p>Sehol nálunk. A számlát a böngésződ olvassa ki, a partnerlista a böngésződ tárhelyén van. Az oldal bezárása után sem kerül hozzánk semmi.</p></div>
      </div>
      <p class="center kb-muted" style="margin-top:24px">Részletesen a csalásról: <a href="/kiberbiztonsag/blog/hamis-szamla-uj-bankszamlaszam/">Hamis számla, új bankszámlaszám: így védekezz</a>. Hogy a te céged nevében ne lehessen hamis számlát küldeni: <a href="/kiberbiztonsag/gyorsellenorzes/">ingyenes gyorsellenőrzés</a>.</p>
    </div>
  </section>

  <script src="<?= e($v('/kiberbiztonsag/assets/szamla-core.js')) ?>"></script>
  <script src="/kiberbiztonsag/assets/vendor/pdfjs/pdf.min.js" defer></script>
  <script src="<?= e($v('/kiberbiztonsag/assets/szamla-figyelo.js')) ?>" defer></script>
<?php
contact_section('Csalás gyanúja? Segítünk.', 'Ha a figyelő új számlaszámot jelez, és bizonytalan vagy, hívj minket. Ha már utaltál, azonnal hívd a bankodat.');
page_end();
