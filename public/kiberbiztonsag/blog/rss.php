<?php
// RSS-hírcsatorna a megjelent blogcikkekről (a legújabb 20).
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/kiber-blog.php';

header('Content-Type: application/rss+xml; charset=utf-8');
$x = fn (string $s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
$posts = array_slice(blog_published(), 0, 20);
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
  <title>my-ai.hu – Kiberbiztonság kiscégeknek</title>
  <link>https://my-ai.hu/kiberbiztonsag/blog/</link>
  <atom:link href="https://my-ai.hu/kiberbiztonsag/blog/rss.php" rel="self" type="application/rss+xml"/>
  <description>Gyakorlati kiberbiztonsági tanácsok kisvállalkozásoknak, informatikus nélkül.</description>
  <language>hu</language>
<?php foreach ($posts as $p): ?>
  <item>
    <title><?= $x($p['title']) ?></title>
    <link>https://my-ai.hu<?= $x($p['url']) ?></link>
    <guid>https://my-ai.hu<?= $x($p['url']) ?></guid>
    <pubDate><?= $p['at']->format(DATE_RSS) ?></pubDate>
    <description><?= $x($p['description']) ?></description>
  </item>
<?php endforeach; ?>
</channel>
</rss>
