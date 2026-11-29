<?php
// A kiberbiztonsági blog cikklistája (my-ai.hu/kiberbiztonsag/blog/). A cikkek: _inc/kiber-blog/.
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/layout.php';
require dirname(__DIR__, 2) . '/_inc/kiber-nav.php';
require dirname(__DIR__, 2) . '/_inc/kiber-blog.php';

$posts = blog_published();
$ld = ['@context' => 'https://schema.org', '@type' => 'Blog', 'name' => 'Kiberbiztonság kiscégeknek – blog', 'url' => 'https://my-ai.hu' . BLOG_BASE, 'inLanguage' => 'hu',
       'publisher' => ['@type' => 'Organization', 'name' => 'my-ai.hu', 'url' => 'https://my-ai.hu/'],
       'blogPost' => array_values(array_map(fn ($p) => ['@type' => 'BlogPosting', 'headline' => $p['title'], 'url' => 'https://my-ai.hu' . $p['url'], 'datePublished' => $p['at']->format(DATE_ATOM)], array_slice($posts, 0, 20)))];
page_start('Kiberbiztonsági blog kisvállalkozásoknak | my-ai.hu',
    'Gyakorlati kiberbiztonsági tanácsok kiscégeknek, informatikus nélkül: adathalászat, hamis számlák, jelszavak, mentés, SPF, DKIM, DMARC. Hetente két új cikk.',
    'kiberbiztonsag', ['rss' => true, 'jsonld' => [breadcrumb_schema([['Kiberbiztonság', '/kiberbiztonsag/'], ['Blog', BLOG_BASE]]), $ld]]);
?>
  <link rel="stylesheet" href="<?= e(blog_css()) ?>">
<?php kiber_subnav('blog'); ?>
  <section class="page-head">
    <div class="wrap">
      <span class="eyebrow">Blog</span>
      <h1>Kiberbiztonság kiscégeknek</h1>
      <p class="lead">Gyakorlati tanácsok informatikus nélkül: mit állíts be, mire figyelj, és hogyan ismerd fel a csalásokat. Hetente két új cikk, kedden és pénteken.</p>
      <p style="margin-top:14px"><a href="/kiberbiztonsag/blog/rss.php">RSS-hírcsatorna</a></p>
    </div>
  </section>
  <section style="padding-top:24px">
    <div class="wrap">
<?php if ($posts): blog_cards($posts); else: ?>
      <p class="center kb-muted">Hamarosan itt jelennek meg az első cikkek.</p>
<?php endif; ?>
    </div>
  </section>
<?php
contact_section('Kérdésed van a kiberbiztonságról?', 'Írj vagy hívj: átnézzük veled a helyzetet, és megmondjuk, mivel érdemes kezdeni.');
page_end();
