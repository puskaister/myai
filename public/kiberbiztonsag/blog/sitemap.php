<?php
// A blog oldaltérképe (a robots.txt hivatkozik rá): mindig az éppen megjelent cikkekkel, így az
// időzített cikkek a megjelenésük napján, újabb feltöltés nélkül is bekerülnek.
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/kiber-blog.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
$posts = blog_published();
$latest = $posts ? reset($posts)['at']->format('Y-m-d') : date('Y-m-d');
echo "  <url><loc>https://my-ai.hu/kiberbiztonsag/blog/</loc><lastmod>$latest</lastmod><priority>0.7</priority></url>\n";
foreach ($posts as $p) {
    echo '  <url><loc>https://my-ai.hu' . htmlspecialchars($p['url'], ENT_XML1) . '</loc><lastmod>' . ($p['updated'] ?? $p['at']->format('Y-m-d')) . "</lastmod><priority>0.6</priority></url>\n";
}
echo "</urlset>\n";
