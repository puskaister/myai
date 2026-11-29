<?php
// Heti domain-figyelés bemutató oldala (my-ai.hu/kiberbiztonsag/domain-figyeles/). Indítani a
// gyorsellenőrzés végén lehet (pipa a teendőlista-űrlapon); a megerősítő és leállító linkek
// oldala a figyeles/, a napi kör az api/monitor-cron.php.
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/layout.php';
require dirname(__DIR__, 2) . '/_inc/kiber-nav.php';

$css = '/kiberbiztonsag/assets/kiber.css?v=' . @filemtime(dirname(__DIR__) . '/assets/kiber.css');
page_start(
    'Ingyenes domain-figyelés: SPF, DKIM, DMARC | my-ai.hu',
    'Hetente megvizsgáljuk a céged domainjét, és szólunk, ha lejár a tanúsítvány, vagy megváltozik az SPF-, DKIM-, DMARC- vagy MX-rekord. Ingyenes.',
    'kiberbiztonsag', ['jsonld' => [breadcrumb_schema([['Kiberbiztonság', '/kiberbiztonsag/'], ['Domain-figyelés', '/kiberbiztonsag/domain-figyeles/']])]]);
?>
  <link rel="stylesheet" href="<?= e($css) ?>">
<?php kiber_subnav('domain-figyeles'); ?>

  <section class="hero">
    <div class="wrap">
      <div>
        <span class="eyebrow">Ingyenes · heti figyelés</span>
        <h1>Szólunk, mielőtt baj lesz <span class="grad">a domaineddel.</span></h1>
        <p class="lead">Hetente újravizsgáljuk a céged domainjét, és e-mailben jelezzük, ha lejár a tanúsítvány, vagy megváltozik, eltűnik az SPF-, DKIM-, DMARC- vagy MX-rekord. Ha minden rendben, havonta egy rövid összefoglalót küldünk.</p>
        <div class="cta">
          <a class="btn btn-primary" href="/kiberbiztonsag/gyorsellenorzes/">Indítás a gyorsellenőrzésnél →</a>
        </div>
        <div class="platforms">
          <span class="chip">E-mail-címenként 1 domain</span>
          <span class="chip">Bármikor leállítható</span>
          <span class="chip">Csak nyilvános adatok</span>
        </div>
      </div>
      <div class="app-hero-art"><?php mockup_figyeles(); ?></div>
    </div>
  </section>

  <section class="soft">
    <div class="wrap">
      <div class="center">
        <span class="eyebrow">Mit figyelünk?</span>
        <h2>Ugyanazt, mint a gyorsellenőrzés, csak hetente</h2>
      </div>
      <div class="grid four">
        <div class="card"><h3>HTTPS-tanúsítvány</h3><p>Szólunk 21 és 7 nappal a lejárat előtt, és ha a tanúsítvány érvénytelen lesz.</p></div>
        <div class="card"><h3>SPF, DKIM, DMARC</h3><p>Ha megváltozik vagy eltűnik, a régi és az új értéket is megmutatjuk.</p></div>
        <div class="card"><h3>Levelezőszerverek (MX)</h3><p>Egy váratlan MX-változás a levelezés eltérítését is jelentheti.</p></div>
        <div class="card"><h3>Weboldal-beállítások</h3><p>http → https átirányítás, HSTS és a biztonsági fejlécek.</p></div>
      </div>
      <p class="center kb-muted" style="margin-top:24px">Téves riasztás ellen: ha valami romlani látszik, pár másodperc múlva még egyszer megvizsgáljuk, és csak akkor írunk, ha a hiba megmaradt.</p>
    </div>
  </section>

  <section>
    <div class="wrap">
      <div class="center">
        <span class="eyebrow">Így indítod el</span>
        <h2>Három lépés, pár perc</h2>
      </div>
      <div class="grid three steps">
        <div class="card step"><h3>Gyorsellenőrzés</h3><p>Vizsgáld meg a domaint a gyorsellenőrzés 2. lépésében.</p></div>
        <div class="card step"><h3>Pipa a végén</h3><p>A teendőlista kérésénél jelöld be: „Ingyenes heti domain-figyelés”.</p></div>
        <div class="card step"><h3>Megerősítés</h3><p>A levélben lévő linkkel elindítod; 24 órán belül megjön az első állapotjelentés.</p></div>
      </div>
      <div class="center" style="margin-top:32px">
        <a class="btn btn-primary" href="/kiberbiztonsag/gyorsellenorzes/">Elkezdem a gyorsellenőrzést →</a>
        <p class="kb-muted" style="margin-top:12px">Ha a figyelés hibát talál, és nem tudod, mit kell tenni: <a href="/kiberbiztonsag/#szolgaltatas">beállítjuk helyetted</a>.</p>
      </div>
    </div>
  </section>
<?php
contact_section('Kérdésed van a figyelésről?', 'Írj vagy hívj, szívesen segítünk.');
page_end();
