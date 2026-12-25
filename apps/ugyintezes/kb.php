<?php
// A chatablak (chat.html) innen kéri a tudásbázist: kb.php?u=<ügyfél-azonosító>.
// – a beépített demó, a my-ai.hu és a Followup oldalak buboréka (minta, my-ai, followup, followup-en, followup-de) mindig működik, fájlból
//   (a my-ai az admin felületen tanított változatot adja, ha van);
// – egy ügyfélé csak érvényes (kifizetett, aktív) előfizetésnél, különben "szünetel".
declare(strict_types=1);

require __DIR__ . '/api/lib/core.php';
require_once __DIR__ . '/api/lib/kb-datum.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');

$id = strtolower((string) ($_GET['u'] ?? 'minta'));
if (!preg_match('/^[a-z0-9-]{1,40}$/', $id)) $id = 'minta';

if ($id === OWN_KB) {
    try { $own = app_installed() ? own_kb_override() : null; } catch (Throwable $e) { $own = null; }
    if ($own) { echo $own; exit; }
}
if (in_array($id, BUILTIN_KBS, true)) {
    echo kb_for_date((string) file_get_contents(__DIR__ . '/ugyfelek/' . $id . '.json'), (new DateTimeImmutable('now', new DateTimeZone('Europe/Budapest')))->format('Y-m-d'));
    exit;
}

// A gumipont.hu saját buboréka: a tudásbázisát (témák, kulcsszavak, válaszok) a
// gumipont.hu saját adatbázisa és admin felülete kezeli, mi csak élőben lekérjük
// és rövid ideig gyorsítótárazzuk — ha a gumipont.hu épp nem elérhető, egy korábbi
// gyorsítótárazott vagy a becsomagolt tartalék fájl szolgál ki.
if ($id === 'gumipont') {
    $cacheFile = __DIR__ . '/uploads/_kb_cache_gumipont.json';
    $cacheTtl = 300;
    if (!is_file($cacheFile) || (time() - filemtime($cacheFile)) >= $cacheTtl) {
        $remote = false;
        if (function_exists('curl_init')) {
            $ch = curl_init('https://gumipont.hu/api/chatbot/public_kb.php');
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4, CURLOPT_FOLLOWLOCATION => true]);
            $res = curl_exec($ch);
            if ($res !== false && curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200) $remote = $res;
            curl_close($ch);
        }
        if ($remote === false && ini_get('allow_url_fopen')) {
            $ctx = stream_context_create(['http' => ['timeout' => 4, 'ignore_errors' => true]]);
            $remote = @file_get_contents('https://gumipont.hu/api/chatbot/public_kb.php', false, $ctx);
        }
        if ($remote !== false && json_decode($remote, true)) {
            @file_put_contents($cacheFile, $remote);
        }
    }
    if (is_file($cacheFile)) { readfile($cacheFile); exit; }
    readfile(__DIR__ . '/ugyfelek/gumipont.json');
    exit;
}

try {
    $c = app_installed() ? q_one('SELECT name, color, kb_json, status, paid_until FROM {customers} WHERE slug = ?', [$id]) : null;
} catch (Throwable $e) {
    $c = null;
}
if (!$c || empty($c['kb_json'])) {
    http_response_code(404);
    echo json_encode(['error' => 'not found']);
    exit;
}
if (!is_subscription_active($c)) {
    echo json_encode(['inactive' => true, 'nev' => $c['name'],
        'uzenet' => 'A chat jelenleg nem elérhető. Kérjük, keresse ügyfélszolgálatunkat a weboldalon található elérhetőségeken.'], JSON_UNESCAPED_UNICODE);
    exit;
}
$kb = json_decode((string) $c['kb_json'], true) ?: ['temak' => []];
if (empty($kb['nev'])) $kb['nev'] = $c['name'];
if (empty($kb['szin']) && $c['color'] !== '') $kb['szin'] = $c['color'];
echo json_encode($kb, JSON_UNESCAPED_UNICODE);
