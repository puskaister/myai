<?php
// Termékeink (my-ai.hu/termekek/): felül a vállalkozásoknak szóló (fizetős) termékek,
// alul az ingyenesek. A kártyák a _inc/apps.php APPS listájából épülnek ('tier').
declare(strict_types=1);
require dirname(__DIR__) . '/_inc/layout.php';
$free = array_filter(APPS, fn ($a) => $a['tier'] === 'free');
$paid = array_filter(APPS, fn ($a) => $a['tier'] === 'paid');
page_start('Termékeink vállalkozásoknak | my-ai.hu', 'Kész megoldások vállalkozásoknak a te arculatoddal: időpontfoglaló, tanítható chatbot, Followup, kiberbiztonsági beállítás. Mellettük ingyenes eszközök.', 'termekek', ['jsonld' => [breadcrumb_schema([['Termékeink', '/termekek/']])]]);
?>
  <section class="page-head">
    <div class="wrap">
      <span class="eyebrow">Termékeink</span>
      <h1>Kész megoldások, a te arculatodra szabva</h1>
      <p class="lead">Telefonon és weben is működnek, App Store nélkül. Felül a vállalkozásoknak szóló termékeink, alul az ingyenes eszközök.</p>
      <div class="cta" style="justify-content:center;margin-top:20px">
        <a class="btn btn-primary" href="#vallalkozasoknak">Vállalkozásoknak (<?= count($paid) ?>)</a>
        <a class="btn btn-ghost" href="#ingyenes">Ingyenes (<?= count($free) ?>)</a>
      </div>
    </div>
  </section>

  <section id="vallalkozasoknak" style="padding-top:32px">
    <div class="wrap">
      <div class="section-head">
        <h2>Vállalkozásoknak</h2>
        <p>beállítással és támogatással együtt</p>
      </div>
<?php apps_grid('paid'); ?>
    </div>
  </section>

  <section id="ingyenes" class="soft">
    <div class="wrap">
      <div class="section-head">
        <h2>Ingyenes</h2>
        <p>letölthető appok és online eszközök</p>
        <a href="/ingyenes/">Mind az Ingyenes oldalon →</a>
      </div>
<?php apps_grid('free'); ?>
    </div>
  </section>
<?php
contact_section('Nem találod, amit keresel?', 'Egyedi appot is készítünk, rövid határidővel. Írj vagy hívj, és megbeszéljük.');
page_end();
