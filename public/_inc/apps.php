<?php
// A termékek egy helyen: ebből épül a Termékeink (/termekek/) és az Ingyenes (/ingyenes/)
// oldal kártyarácsa, a főoldal kiemelt termékei és a részletes oldalak fejléce.
// 'tier': paid (Vállalkozásoknak) vagy free (Ingyenes). Új app = új elem itt, egy új
// /appok/<slug>/index.php oldal, és egy mockup_<slug>() makett. Az 'url'-es elemeknek
// saját oldaluk van máshol (followup.hu, kiberbiztonság), ezek nem kerülnek a sitemapbe /appok/ alatt.
declare(strict_types=1);

const APPS = [
    'gumiszerviz' => [
        'name'    => 'Gumiszerviz időpontfoglaló',
        'short'   => 'Az ügyfeleid pár koppintással foglalnak gumicserére, centírozásra vagy defektjavításra, te egy helyen látsz mindent — a szervized saját arculatával.',
        'badge'   => '29 990 Ft + ÁFA beállítás + 2 990 Ft/hó',
        'tier'    => 'paid',
        'mockup'  => 'mockup_gumiszerviz',
        'for'     => 'Gumiszerviz',
    ],
    'szepsegszalon' => [
        'name'    => 'Szépségszalon időpontfoglaló',
        'short'   => 'A vendégeid a telefonjukról foglalnak arckezelésre, hajra vagy manikűrre, te pedig egy helyen látod a napod — a szalonod nevével és színeivel.',
        'badge'   => '29 990 Ft + ÁFA beállítás + 2 990 Ft/hó',
        'tier'    => 'paid',
        'mockup'  => 'mockup_szepsegszalon',
        'for'     => 'Szépségszalon',
    ],
    'onallo-idopontfoglalo' => [
        'name'    => 'Önálló időpontfoglaló',
        'short'   => 'Az időpontfoglaló teljes rendszere a saját tárhelyedre: megveszed, elviszed, és egy sorral a weboldaladba építed — havidíj nélkül.',
        'badge'   => '29 990 Ft + ÁFA, egyszeri',
        'tier'    => 'paid',
        'mockup'  => 'mockup_onallo',
        'for'     => 'Fodrász, kozmetikus, fogorvos, rendelő, autószerviz, edző, tanácsadó… – arra alakítjuk, amire szükséged van',
    ],
    'followup' => [
        'name'    => 'Followup – napi teendők',
        'short'   => 'Számlák, kintlévőségek, NAV-határidők és érdeklődők egy helyen. Minden reggel egyetlen lista: mit fizess ki, kit hívj fel, és a felszólító leveleket is megírja — te csak jóváhagyod.',
        'badge'   => '10 napig ingyen kipróbálható',
        'tier'    => 'paid',
        'mockup'  => 'mockup_followup',
        'for'     => 'Kis- és középvállalkozások',
        'url'     => 'https://followup.hu/hu/rend.php',   // saját oldala van, a kártya oda visz
    ],
    'evfordulok' => [
        'name'    => 'Évfordulók',
        'short'   => 'Születésnapok, névnapok, évfordulók egy helyen — előtte napon emailben szólunk. Telefonra telepíthető.',
        'badge'   => 'Ingyenesen letölthető',
        'tier'    => 'free',
        'mockup'  => 'mockup_evfordulok',
        'for'     => 'Család, barátok, ügyfél-születésnapok',
    ],
    'bevasarlolista' => [
        'name'    => 'Bevásárlólista',
        'short'   => 'Mondd be, és felírja: „kenyér, tej meg két kiló alma”. Közös lista a családdal, bolti sorrendben.',
        'badge'   => 'Ingyenesen letölthető · szóbeli bevitel',
        'tier'    => 'free',
        'mockup'  => 'mockup_bevasarlolista',
        'for'     => 'Család, pár, lakótársak',
    ],
    'tanithato-chatbot' => [
        'name'    => 'Tanítható chatbot',
        'short'   => 'Chatbot a weboldaladra, ami a te válaszaidból felel az érdeklődők kérdéseire — éjjel-nappal, AI-díj nélkül. A beállítást és a beépítést mi végezzük.',
        'badge'   => '5 000 Ft + ÁFA / hó',
        'tier'    => 'paid',
        'mockup'  => 'mockup_ugyintezes',
        'for'     => 'Szolgáltató, webshop, iroda, ügyfélszolgálat',
    ],
    'latogatoszamlalo' => [
        'name'    => 'Látogatószámláló',
        'short'   => 'Saját webstatisztika: látogatók, eltöltött idő, kattintások — külső szolgáltatás nélkül, a saját tárhelyeden.',
        'badge'   => 'Ingyenesen letölthető',
        'tier'    => 'free',
        'mockup'  => 'mockup_stats',
        'for'     => 'Bármely weboldal',
    ],
    'kiber-beallitas' => [
        'name'    => 'Kiberbiztonsági beállítás',
        'short'   => 'SPF, DKIM, DMARC, kétlépcsős azonosítás, mentés: a gyorsellenőrzés teendőinek többségét egy délután alatt elvégezzük, és elmagyarázzuk, mit miért csináltunk.',
        'badge'   => '19 900 Ft-tól · csomag 79 900 Ft + ÁFA',
        'tier'    => 'paid',
        'mockup'  => 'mockup_kiberbeallitas',
        'for'     => 'Informatikus nélküli kiscégek',
        'url'     => '/kiberbiztonsag/#szolgaltatas',
    ],
    'karbantartas' => [
        'name'    => 'Weboldal-karbantartás',
        'short'   => 'Mentjük, frissítjük és figyeljük a weboldaladat, és elvégezzük a kisebb módosításokat. Három csomag, havi vagy éves előfizetéssel.',
        'badge'   => '20 000 Ft + ÁFA / hó-tól',
        'tier'    => 'paid',
        'mockup'  => 'mockup_karbantartas',
        'for'     => 'Céges weboldal, webshop, foglalós oldal',
        'url'     => '/karbantartas/',
    ],
    'gyorsellenorzes' => [
        'name'    => 'Kiberbiztonsági gyorsellenőrzés',
        'short'   => '15 kérdés és a céges domain automatikus vizsgálata. A pontszámot rögtön látod, a részletes teendőlistát e-mailben küldjük.',
        'badge'   => 'Ingyenes · online, 10 perc',
        'tier'    => 'free',
        'mockup'  => 'mockup_kiber',
        'for'     => 'Kisvállalkozások',
        'url'     => '/kiberbiztonsag/gyorsellenorzes/',
    ],
    'szamla-figyelo' => [
        'name'    => 'Hamis számla figyelő',
        'short'   => 'Utalás előtt húzd be a számlát: jelez, ha a bankszámlaszám eltér attól, amit a partnernél korábban ellenőriztél. A számla nem hagyja el a gépedet.',
        'badge'   => 'Ingyenes · a böngészőben fut',
        'tier'    => 'free',
        'mockup'  => 'mockup_szamla',
        'for'     => 'Aki számlát fizet',
        'url'     => '/kiberbiztonsag/szamla-figyelo/',
    ],
    'domain-figyeles' => [
        'name'    => 'Heti domain-figyelés',
        'short'   => 'Hetente újravizsgáljuk a domaint, és szólunk, ha lejár a tanúsítvány, vagy megváltozik, eltűnik az SPF-, DKIM-, DMARC- vagy MX-rekord.',
        'badge'   => 'Ingyenes · bármikor leállítható',
        'tier'    => 'free',
        'mockup'  => 'mockup_figyeles',
        'for'     => 'Céges domainek',
        'url'     => '/kiberbiztonsag/domain-figyeles/',
    ],
];

// Kártyarács: kép (makett), cím, pár szó, Tovább gomb. A kártya a /appok/<slug>/
// oldalra visz, vagy – ha az appnak saját weboldala van – az 'url' címre.
// $tier: csak paid / free; $only: csak ezek a slugok, ebben a sorrendben.
function apps_grid(?string $tier = null, ?array $only = null): void {
    $list = $only !== null ? array_intersect_key(APPS, array_flip($only)) : APPS;
    if ($only !== null) $list = array_replace(array_intersect_key(array_flip($only), $list), $list);
    if ($tier !== null) $list = array_filter($list, fn ($a) => $a['tier'] === $tier); ?>
      <div class="app-grid">
        <?php foreach ($list as $slug => $app): $href = $app['url'] ?? "/appok/$slug/"; ?>
          <article class="app-card">
            <a class="app-thumb" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
              <div class="thumb-inner"><?php ($app['mockup'])(); ?></div>
            </a>
            <div class="app-card-body">
              <span class="badge"><?= e($app['badge']) ?></span>
              <h3><a href="<?= e($href) ?>"><?= e($app['name']) ?></a></h3>
              <p><?= e($app['short']) ?></p>
              <p class="app-for"><?= e($app['for']) ?></p>
              <a class="btn btn-primary" href="<?= e($href) ?>" aria-label="Tovább: <?= e($app['name']) ?>">Tovább →</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
<?php
}

// A részletes oldalak fejléce: cím, bevezető, gombok, makett.
function app_hero(string $slug, string $eyebrow, string $lead, array $buttons): void {
    $app = APPS[$slug];
    $crumb = $app['tier'] === 'free' ? ['Ingyenes', '/ingyenes/'] : ['Termékeink', '/termekek/']; ?>
  <script type="application/ld+json"><?= json_encode(breadcrumb_schema([$crumb, [$app['name'], "/appok/$slug/"]]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
  <section class="app-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="Morzsamenü"><?= $app['tier'] === 'free' ? '<a href="/ingyenes/">Ingyenes</a>' : '<a href="/termekek/">Termékeink</a>' ?> <span aria-hidden="true">›</span> <?= e($app['name']) ?></nav>
      <div class="app-hero-grid">
        <div>
          <span class="eyebrow"><?= e($eyebrow) ?></span>
          <h1><?= e($app['name']) ?></h1>
          <p class="lead"><?= e($lead) ?></p>
          <div class="cta">
            <?php foreach ($buttons as $i => [$href, $label]): ?>
              <a class="btn <?= $i === 0 ? 'btn-primary' : 'btn-ghost' ?>" href="<?= e($href) ?>"><?= $label ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="app-hero-art"><?php ($app['mockup'])(); ?></div>
      </div>
    </div>
  </section>
<?php
}

// Letölthető csomag adatai (a deploy készíti a /letoltes/files/ mappába).
// 'button': a letöltés gomb felirata ikonnal; üres 'size' = nincs csomag (pl. helyi gépen).
function download_info(string $name): array {
    $files = dirname(__DIR__) . '/letoltes/files';
    $zip = "$files/$name.zip";
    $size = is_file($zip) ? max(1, (int) round(filesize($zip) / 1024)) . ' KB' : '';
    return [
        'url'     => '/letoltes/?fajl=' . $name,
        'size'    => $size,
        'version' => is_file("$files/$name.version") ? trim((string) file_get_contents("$files/$name.version")) : '',
        'updated' => is_file($zip) ? date('Y. m. d.', (int) filemtime($zip)) : '',
        'button'  => '<svg viewBox="0 0 24 24" aria-hidden="true" style="width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg> Letöltés' . ($size !== '' ? ' (zip, ' . e($size) . ')' : ''),
    ];
}

// Letöltés gomb + verzió sor a telepítési szakasz végére.
function download_block(array $dl, string $track): void {
    if ($dl['size'] === '') return; ?>
        <div class="cta" style="margin-top:22px"><a class="btn btn-primary" href="<?= e($dl['url']) ?>" data-track="<?= e($track) ?>"><?= $dl['button'] ?></a></div>
        <p class="meta">Verzió: <?= e($dl['version']) ?> · Frissítve: <?= e($dl['updated']) ?> · A részletes telepítési útmutató a csomagban van (TELEPITES.md).</p>
<?php
}
