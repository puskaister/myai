<?php
// Kiberbiztonsági blog (my-ai.hu/kiberbiztonsag/blog/). Minden cikk egy fájl a kiber-blog/
// mappában (<slug>.php, egy tömböt ad vissza: title, description, date, body), és egy apró
// oldal a kiberbiztonsag/blog/<slug>/ mappában. Időzített megjelenés: a cikk a 'date' napján
// reggel 7-kor (magyar idő) jelenik meg magától; addig 404, és nincs a listában, az RSS-ben és
// a blog oldaltérképében sem (sitemap.php, a robots.txt hivatkozik rá).
declare(strict_types=1);

const BLOG_BASE = '/kiberbiztonsag/blog/';
const BLOG_PUBLISH_HOUR = '07:00';

function blog_tz(): DateTimeZone { static $tz = null; return $tz ??= new DateTimeZone('Europe/Budapest'); }

// Az összes cikk (megjelentek és időzítettek), a legújabb elöl.
function blog_all(): array {
    static $all = null;
    if ($all !== null) return $all;
    $all = [];
    foreach (glob(__DIR__ . '/kiber-blog/*.php') ?: [] as $file) {
        $slug = basename($file, '.php');
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) continue;
        $p = (array) (require $file);
        $at = new DateTimeImmutable($p['date'] . ' ' . BLOG_PUBLISH_HOUR, blog_tz());
        $words = str_word_count(strip_tags($p['body']), 0, 'áéíóöőúüűÁÉÍÓÖŐÚÜŰ');
        $all[$slug] = $p + [
            'slug' => $slug,
            'url' => BLOG_BASE . $slug . '/',
            'at' => $at,
            'published' => $at <= new DateTimeImmutable('now', blog_tz()),
            'minutes' => max(2, (int) round($words / 200)),
        ];
    }
    uasort($all, fn ($a, $b) => $b['at'] <=> $a['at']);
    return $all;
}

function blog_published(): array { return array_filter(blog_all(), fn ($p) => $p['published']); }

function blog_date(DateTimeImmutable $d): string {
    $m = ['január', 'február', 'március', 'április', 'május', 'június', 'július', 'augusztus', 'szeptember', 'október', 'november', 'december'];
    return $d->format('Y') . '. ' . $m[(int) $d->format('n') - 1] . ' ' . (int) $d->format('j') . '.';
}

// Cikk-kártyák (lista, kiberbiztonsági főoldal).
function blog_cards(array $posts): void { ?>
      <div class="kb-post-list">
        <?php foreach ($posts as $p): ?>
          <article class="card kb-post-card">
            <p class="kb-post-meta"><time datetime="<?= e($p['at']->format('Y-m-d')) ?>"><?= e(blog_date($p['at'])) ?></time> · <?= (int) $p['minutes'] ?> perc olvasás</p>
            <h3><a href="<?= e($p['url']) ?>"><?= e($p['title']) ?></a></h3>
            <p><?= e($p['description']) ?></p>
            <a class="kb-post-more" href="<?= e($p['url']) ?>" aria-label="Elolvasom: <?= e($p['title']) ?>">Elolvasom →</a>
          </article>
        <?php endforeach; ?>
      </div>
<?php
}

function blog_css(): string {
    return '/kiberbiztonsag/assets/kiber.css?v=' . @filemtime(dirname(__DIR__) . '/kiberbiztonsag/assets/kiber.css');
}

// Egy cikk oldala; ismeretlen vagy még meg nem jelent cikknél 404.
function blog_render_post(string $slug): void {
    require_once __DIR__ . '/layout.php';
    require_once __DIR__ . '/kiber-nav.php';
    $p = blog_all()[$slug] ?? null;
    if (!$p || !$p['published']) {
        http_response_code(404);
        page_start('A cikk nem található – my-ai.hu', 'Ez a cikk nem található.', 'kiberbiztonsag', ['noindex' => true]); ?>
  <section class="page-head"><div class="wrap"><h1>A cikk nem található</h1><p class="lead">Lehet, hogy még nem jelent meg, vagy elírták a címét.</p><p style="margin-top:20px"><a class="btn btn-primary" href="<?= BLOG_BASE ?>">A blog cikkei →</a></p></div></section>
<?php   page_end();
        return;
    }
    $url = 'https://my-ai.hu' . $p['url'];
    $iso = $p['at']->format(DATE_ATOM);
    page_start($p['title'] . ' | my-ai.hu', $p['description'], 'kiberbiztonsag', [
        'type' => 'article',
        'published' => $iso,
        'modified' => isset($p['updated']) ? (new DateTimeImmutable($p['updated'] . ' 12:00', blog_tz()))->format(DATE_ATOM) : $iso,
        'rss' => true,
        'jsonld' => [
            breadcrumb_schema([['Kiberbiztonság', '/kiberbiztonsag/'], ['Blog', BLOG_BASE], [$p['title'], $p['url']]]),
            ['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $p['title'], 'description' => $p['description'],
             'datePublished' => $iso, 'dateModified' => $iso, 'inLanguage' => 'hu', 'mainEntityOfPage' => $url, 'url' => $url,
             'wordCount' => str_word_count(strip_tags($p['body']), 0, 'áéíóöőúüűÁÉÍÓÖŐÚÜŰ'),
             'author' => ['@type' => 'Organization', 'name' => 'my-ai.hu', 'url' => 'https://my-ai.hu/'],
             'publisher' => ['@type' => 'Organization', 'name' => 'my-ai.hu – Immobilis Partners Kft.', 'url' => 'https://my-ai.hu/']],
        ],
    ]);
    // előző / következő megjelent cikk
    $list = array_values(blog_published());
    $i = array_search($slug, array_column($list, 'slug'), true);
    $newer = $i > 0 ? $list[$i - 1] : null;
    $older = $list[$i + 1] ?? null; ?>
  <link rel="stylesheet" href="<?= e(blog_css()) ?>">
<?php kiber_subnav('blog'); ?>
  <article class="kb-article">
    <div class="wrap">
      <nav class="crumbs" aria-label="Morzsamenü"><a href="/kiberbiztonsag/">Kiberbiztonság</a> <span aria-hidden="true">›</span> <a href="<?= BLOG_BASE ?>">Blog</a></nav>
      <header>
        <h1><?= e($p['title']) ?></h1>
        <p class="kb-post-meta"><time datetime="<?= e($iso) ?>"><?= e(blog_date($p['at'])) ?></time> · <?= (int) $p['minutes'] ?> perc olvasás</p>
        <p class="lead"><?= e($p['description']) ?></p>
      </header>
      <div class="kb-article-body">
<?= $p['body'] ?>
      </div>
      <aside class="kb-post-cta" aria-label="Ingyenes gyorsellenőrzés">
        <h2>Hol tart a te céged?</h2>
        <p>A 10 perces ingyenes gyorsellenőrzés megmutatja, mely beállítások hiányoznak nálatok, és fontossági sorrendbe teszi a teendőket. Ha nincs informatikusod, <a href="/kiberbiztonsag/#szolgaltatas">beállítjuk helyetted</a>.</p>
        <a class="btn btn-primary" href="/kiberbiztonsag/gyorsellenorzes/">Ingyenes gyorsellenőrzés →</a>
      </aside>
<?php $related = array_slice(array_filter(blog_published(), fn ($r) => $r['slug'] !== $slug), 0, 3); if ($related): ?>
      <section class="kb-related" aria-label="Kapcsolódó cikkek">
        <h2>További cikkek</h2>
        <ul>
          <?php foreach ($related as $r): ?><li><a href="<?= e($r['url']) ?>"><?= e($r['title']) ?></a></li><?php endforeach; ?>
        </ul>
      </section>
<?php endif; ?>
      <nav class="kb-post-nav" aria-label="Előző és következő cikk">
        <?php if ($older): ?><a href="<?= e($older['url']) ?>"><small>← Előző cikk</small><?= e($older['title']) ?></a><?php else: ?><span></span><?php endif; ?>
        <?php if ($newer): ?><a href="<?= e($newer['url']) ?>" class="next"><small>Következő cikk →</small><?= e($newer['title']) ?></a><?php endif; ?>
      </nav>
    </div>
  </article>
<?php
    contact_section('Kérdésed van a cikk témájában?', 'Írj vagy hívj, szívesen segítünk. Ha nincs informatikusod, a beállításokat el is végezzük helyetted.');
    page_end();
}
