<?php
// Blogcikk oldala; a tartalom: _inc/kiber-blog/<ennek a mappának a neve>.php
declare(strict_types=1);
require dirname(__DIR__, 3) . '/_inc/kiber-blog.php';
blog_render_post(basename(__DIR__));
