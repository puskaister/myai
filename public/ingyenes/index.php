<?php
// Ingyenes (my-ai.hu/ingyenes/): az online kiberbiztonsági eszközök és a letölthető appok.
declare(strict_types=1);
require dirname(__DIR__) . '/_inc/layout.php';
page_start('Ingyenes eszközök kisvállalkozásoknak | my-ai.hu', 'Ingyenes kiberbiztonsági gyorsellenőrzés és heti domain-figyelés, valamint letölthető appok a saját tárhelyedre: Évfordulók, Bevásárlólista, Látogatószámláló.', 'ingyenes', ['jsonld' => [breadcrumb_schema([['Ingyenes', '/ingyenes/']])]]);
?>
  <section class="page-head">
    <div class="wrap">
      <span class="eyebrow">Ingyenes</span>
      <h1>Ingyenes eszközök, regisztráció nélkül</h1>
      <p class="lead">Három online kiberbiztonsági eszköz és hasznos kis appok, amiket a saját tárhelyedre letölthetsz. Azért adjuk őket ingyen, hogy kipróbáld, hogyan dolgozunk.</p>
    </div>
  </section>

  <section style="padding-top:32px">
    <div class="wrap">
      <div class="section-head">
        <h2>Online, azonnal használható</h2>
        <p>kiberbiztonság kisvállalkozásoknak</p>
      </div>
<?php apps_grid(null, ['gyorsellenorzes', 'szamla-figyelo', 'domain-figyeles']); ?>
    </div>
  </section>

  <section class="soft">
    <div class="wrap">
      <div class="section-head">
        <h2>Letölthető appok</h2>
        <p>a saját tárhelyedre, havidíj nélkül</p>
      </div>
<?php apps_grid(null, ['evfordulok', 'bevasarlolista', 'latogatoszamlalo']); ?>
    </div>
  </section>

  <section>
    <div class="wrap">
      <div class="card upsell">
        <div>
          <h2>Többre van szükséged?</h2>
          <p>Időpontfoglaló, tanítható chatbot, Followup, kiberbiztonsági beállítás: a vállalkozásoknak szóló termékeinket beállítjuk a te arculatoddal.</p>
        </div>
        <a class="btn btn-primary" href="/termekek/#vallalkozasoknak">Termékeink →</a>
      </div>
    </div>
  </section>
<?php
contact_section();
page_end();
