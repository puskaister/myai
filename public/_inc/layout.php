<?php
// Közös elrendezés a my-ai.hu oldalaihoz: <head>, fejléc + menü, kapcsolat-sáv,
// lábléc. Használat:
//   require $_SERVER['DOCUMENT_ROOT'] . '/_inc/layout.php';   (vagy relatív úttal)
//   page_start('Cím', 'Leírás', 'appok');  … tartalom …  page_end();
declare(strict_types=1);

require_once __DIR__ . '/apps.php';
require_once __DIR__ . '/mockups.php';

// http → https (a böngészőben megnyitott oldalakon; helyi gépen / IP-címen nem)
(function (): void {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if (PHP_SAPI === 'cli' || $https || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || $host === ''
        || preg_match('/^(localhost|\d+\.\d+\.\d+\.\d+|\[[0-9a-f:]+\])(:\d+)?$/i', $host)) return;
    header('Location: https://' . $host . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
})();

// www.my-ai.hu → my-ai.hu (egy hivatalos cím a keresőknek; a canonical is erre mutat)
if (strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) === 'www.my-ai.hu' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    header('Location: https://my-ai.hu' . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
}

// Az oldal hivatalos címe (canonical): mindig https://my-ai.hu + útvonal, lekérdezés nélkül.
function canonical_url(): string {
    return 'https://my-ai.hu' . (strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?') ?: '/');
}


const SITE = [
    'name'    => 'my-ai.hu',
    'email'   => 'info@my-ai.hu',   // ha üres, a kapcsolat-sáv rejtve marad
    'phone'   => '+36 30 584 5937',
    'linkedin'=> 'https://www.linkedin.com/company/immobilis-p/', // a cég LinkedIn-oldala
    'demoUrl' => '/foglalas/',
];

// Strukturált adatok (schema.org, JSON-LD) a keresőknek: a cég (a főoldalon) és morzsamenü.
function site_schema(): array {
    return [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'my-ai.hu – Immobilis Partners Kft.',
        'url' => 'https://my-ai.hu/',
        'email' => SITE['email'],
        'telephone' => SITE['phone'],
        'foundingDate' => '1999',
        'sameAs' => [SITE['linkedin']],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Molnár utca 65/b', 'postalCode' => '1238', 'addressLocality' => 'Budapest', 'addressCountry' => 'HU'],
    ];
}

// $items: [[név, útvonal], …] a főoldal után; az utolsó az aktuális oldal.
function breadcrumb_schema(array $items): array {
    $list = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Főoldal', 'item' => 'https://my-ai.hu/']];
    foreach ($items as $i => [$name, $path]) $list[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $name, 'item' => 'https://my-ai.hu' . $path];
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function has_contact(): bool {
    return SITE['email'] !== '' || SITE['phone'] !== '';
}

// $active: a menüpont kulcsa, ami aktívként jelenik meg (termekek, karbantartas, ingyenes, kiberbiztonsag, fejlesztes, rolunk)
function page_start(string $title, string $description, string $active = '', array $og = []): void {
    header('Content-Type: text/html; charset=utf-8');
    // Biztonsági fejlécek a saját oldalakon (az appok widgetjei a saját mappájukat ágyazzák be, azt ez nem érinti).
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    $css = '/assets/site.css?v=' . @filemtime(dirname(__DIR__) . '/assets/site.css');
    $nav = [
        'termekek'   => ['/termekek/', 'Termékeink'],
        'karbantartas' => ['/karbantartas/', 'Karbantartás'], // kiemelt (nav-hot)
        'ingyenes'   => ['/ingyenes/', 'Ingyenes'],
        'kiberbiztonsag' => ['/kiberbiztonsag/', 'Kiberbiztonság'],
        'fejlesztes' => ['/fejlesztes/', 'Egyedi fejlesztés'],
        'rolunk'     => ['/rolunk/', 'Rólunk'],
    ];
    ?>
<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e(canonical_url()) ?>">
<meta property="og:title" content="<?= e($og['title'] ?? $title) ?>">
<meta property="og:description" content="<?= e($og['description'] ?? $description) ?>">
<meta property="og:type" content="<?= e($og['type'] ?? 'website') ?>">
<meta property="og:url" content="<?= e(canonical_url()) ?>">
<meta property="og:site_name" content="my-ai.hu">
<meta property="og:locale" content="hu_HU">
<?php if (!empty($og['image'])): ?><meta property="og:image" content="<?= e($og['image']) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary">
<?php if (!empty($og['published'])): ?><meta property="article:published_time" content="<?= e($og['published']) ?>">
<meta property="article:modified_time" content="<?= e($og['modified'] ?? $og['published']) ?>">
<?php endif; ?>
<?php if (!empty($og['rss'])): ?><link rel="alternate" type="application/rss+xml" title="my-ai.hu kiberbiztonsági blog" href="https://my-ai.hu/kiberbiztonsag/blog/rss.php">
<?php endif; ?>
<?php if (!empty($og['noindex'])): ?><meta name="robots" content="noindex">
<?php endif; ?>
<?php foreach (array_merge($active === '' && canonical_url() === 'https://my-ai.hu/' ? [site_schema()] : [], $og['jsonld'] ?? []) as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<meta name="theme-color" content="#4f46e5">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%234f46e5'/%3E%3Crect x='20' y='10' width='24' height='44' rx='6' fill='none' stroke='white' stroke-width='4'/%3E%3Ccircle cx='32' cy='46' r='2.5' fill='white'/%3E%3C/svg%3E">
<link rel="stylesheet" href="<?= e($css) ?>">
<script src="/stats/consent.js" data-privacy="/adatkezeles/" defer></script>
<script src="/stats/t.js" defer></script>
</head>
<body>

<header class="nav">
  <div class="wrap">
    <a class="logo" href="/"><span class="logo-mark" aria-hidden="true"></span><?= e(SITE['name']) ?></a>
    <div class="nav-right">
      <nav class="nav-links" id="nav-links" aria-label="Fő navigáció">
        <?php foreach ($nav as $key => [$href, $label]): ?>
          <a<?= $key === 'karbantartas' ? ' class="nav-hot"' : '' ?> href="<?= e($href) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
        <?php if (has_contact()): ?><a class="btn btn-primary nav-cta" href="/#kapcsolat">Kapcsolat</a><?php endif; ?>
      </nav>
      <button type="button" class="menu-btn" aria-controls="nav-links" aria-expanded="false" aria-label="Menü">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
</header>

<main>
<?php
}

// Kapcsolat-sáv (a főoldal alján és a részletes oldalakon).
function contact_section(string $title = 'Egyedi weboldalt vagy appot szeretnél?', string $text = 'Írj vagy hívj — megbeszéljük, mire van szüksége a vállalkozásodnak, és rövid határidővel elkészítjük.'): void {
    if (!has_contact()) return; ?>
  <section id="kapcsolat">
    <div class="wrap">
      <div class="contact">
        <h2><?= e($title) ?></h2>
        <p><?= e($text) ?></p>
        <div class="cta" style="justify-content:center">
          <?php if (SITE['email'] !== ''): ?><a class="btn" href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a><?php endif; ?>
          <?php if (SITE['phone'] !== ''): ?><a class="btn btn-ghost" href="tel:<?= e(preg_replace('/[^0-9+]/', '', SITE['phone'])) ?>"><?= e(SITE['phone']) ?></a><?php endif; ?>
        </div>
      </div>
    </div>
  </section>
<?php
}

function page_end(): void { ?>
</main>

<footer>
  <div class="wrap">
    <span>© <?= date('Y') ?> <?= e(SITE['name']) ?></span>
    <span class="footer-links">
      <a href="/termekek/">Termékeink</a>
      <a href="/ingyenes/">Ingyenes</a>
      <a href="/kiberbiztonsag/">Kiberbiztonság</a>
      <a href="/fejlesztes/">Egyedi fejlesztés</a>
      <a href="/karbantartas/">Weboldal-karbantartás</a>
      <a href="/adatkezeles/">Adatkezelési tájékoztató</a>
      <a href="/aszf/">ÁSZF</a>
      <a href="/rolunk/">Rólunk és impresszum</a>
      <a href="https://nagyszinezo.hu/" rel="noopener" target="_blank">Nagy színező időseknek</a>
      <a href="<?= e(SITE['linkedin']) ?>" rel="noopener" target="_blank">LinkedIn</a>
      <button type="button" class="footer-btn" onclick="window.myaiConsent && myaiConsent.open()">Süti-beállítások</button>
    </span>
  </div>
</footer>

<!-- my-ai.hu chatbot (Tanítható chatbot, szabályalapú; tudásbázis: apps/ugyintezes/ugyfelek/my-ai.json) -->
<script src="/ugyintezes/widget.js" data-ugyfel="my-ai" data-szin="#4f46e5" data-felirat="Kérdezz tőlünk" defer></script>

<script>
  // Mobil menü: nyitás/zárás, és zárás, ha egy menüpontra kattintanak.
  (function () {
    var btn = document.querySelector('.menu-btn');
    var nav = document.getElementById('nav-links');
    if (!btn || !nav) return;
    function set(open) { nav.classList.toggle('open', open); btn.setAttribute('aria-expanded', String(open)); }
    btn.addEventListener('click', function () { set(!nav.classList.contains('open')); });
    nav.addEventListener('click', function (e) { if (e.target.closest('a')) set(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
  })();
  // Kapcsolat gomb: ha az oldalon van kapcsolat-sáv, oda görget, különben a főoldaléra visz.
  (function () {
    var cta = document.querySelector('.nav-cta'), box = document.getElementById('kapcsolat');
    if (cta && box) cta.setAttribute('href', '#kapcsolat');
  })();
</script>
</body>
</html>
<?php
}
