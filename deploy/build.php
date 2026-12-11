<?php
// A feltöltendő dist/ mappa összeállítása a deploy workflow-ban:
//   public/                          → dist/
//   apps/<app>/ minden telepítéshez  → dist/<dir>/ + saját config.php
// A telepítések listája appokként: deploy/<app>.json. Az adatbázis-, SMTP- és
// Anthropic-adatok környezeti változókból (GitHub secretekből) jönnek.
declare(strict_types=1);

$root = dirname(__DIR__);
$dist = "$root/dist";

// app => a mappából kihagyandó fájlok
$apps = [
    'idopontfoglalo' => ['README.md', 'api/config.php'],
    'chatbot'        => ['README.md', 'api/config.php', 'composer.json', 'composer.lock', 'vendor'],
    'latogatok'      => ['README.md', 'api/config.php', 'TELEPITES.md'],
    'evfordulok'     => ['README.md', 'api/config.php'],
    'bevasarlolista' => ['README.md', 'api/config.php'],
    'ugyintezes'     => ['README.md', 'api/config.php'],
];

function fail(string $msg): void {
    fwrite(STDERR, "::error::$msg\n");
    exit(1);
}

function copy_tree(string $from, string $to, array $skip = []): void {
    if (!is_dir($to)) mkdir($to, 0755, true);
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
    foreach ($it as $item) {
        $rel = substr($item->getPathname(), strlen($from) + 1);
        foreach ($skip as $sk) {
            if ($rel === $sk || strpos($rel, $sk . '/') === 0) continue 2; // a mappa teljes tartalma is kimarad
        }
        $target = "$to/$rel";
        if ($item->isDir()) {
            if (!is_dir($target)) mkdir($target, 0755, true);
        } else {
            copy($item->getPathname(), $target);
        }
    }
}

// Egy mappa determinisztikus zipje: rögzített dátumokkal és sorrenddel a zip
// bájtra azonos, ha a tartalom nem változott — így nem töltődik fel feleslegesen.
function zip_dir(string $dir, string $zipPath, string $prefix = '', array $skip = []): string {
    $files = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (!$f->isFile()) continue;
        $rel = substr($f->getPathname(), strlen($dir) + 1);
        foreach ($skip as $sk) {
            if ($rel === $sk || strpos($rel, $sk . '/') === 0) continue 2;
        }
        $files[] = $rel;
    }
    sort($files, SORT_STRING);
    @unlink($zipPath);
    if (!is_dir(dirname($zipPath))) mkdir(dirname($zipPath), 0755, true);
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE) !== true) fail("Nem sikerült létrehozni: $zipPath");
    foreach ($files as $rel) {
        $zip->addFile("$dir/$rel", $prefix . $rel);
        $zip->setMtimeName($prefix . $rel, 315532800); // 1980-01-01
    }
    $zip->close();
    return sha1_file($zipPath);
}

// A vendor/ egyetlen zip-be: FTP-n a több ezer kis fájl órákig tartana (és egy
// hibánál az egész elölről indulna). A szerveren az app első használatkor maga
// csomagolja ki (ensure_vendor()).
function zip_vendor(string $vendorDir, string $zipPath): string {
    return zip_dir($vendorDir, $zipPath);
}

copy_tree("$root/public", $dist);

// Oldaltérkép a keresőknek (my-ai.hu/sitemap.xml, a robots.txt hivatkozik rá). A nyilvános oldalak:
// főoldal, Termékeink, Ingyenes, minden app saját aloldala (_inc/apps.php; a máshová mutatók nélkül), Kiberbiztonság
// + gyorsellenőrzés + domain-figyelés, Egyedi fejlesztés, Rólunk, ÁSZF, adatkezelés. Az átirányító régi címek
// (pl. /appok/) és a belépős app-oldalak (noindex) nincsenek benne.
require "$root/public/_inc/apps.php";
$pages = ['/' => '1.0', '/termekek/' => '0.9', '/karbantartas/' => '0.9', '/ingyenes/' => '0.9'];
foreach (APPS as $slug => $a) if (empty($a['url'])) $pages["/appok/$slug/"] = '0.8';
$pages += ['/kiberbiztonsag/' => '0.8', '/kiberbiztonsag/gyorsellenorzes/' => '0.8', '/kiberbiztonsag/domain-figyeles/' => '0.7', '/kiberbiztonsag/szamla-figyelo/' => '0.8',
           '/fejlesztes/' => '0.8', '/rolunk/' => '0.5', '/aszf/' => '0.3', '/adatkezeles/' => '0.3'];
$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($pages as $path => $prio) {
    $src = $path === '/' ? "$root/public/index.php" : "$root/public" . rtrim($path, '/') . '/index.php';
    if (!is_file($src)) fail("Oldaltérkép: hiányzó oldal $path");
    $xml .= "  <url><loc>https://my-ai.hu$path</loc><priority>$prio</priority></url>\n";
}
file_put_contents("$dist/sitemap.xml", $xml . "</urlset>\n");
echo '  oldaltérkép → /sitemap.xml (' . count($pages) . " oldal)\n";

$db = [
    'host' => getenv('DB_HOST') ?: '172.30.50.11', // DiMa: a MySQL külön szerveren van
    'name' => (string) getenv('DB_NAME'),
    'user' => (string) getenv('DB_USER'),
    'pass' => (string) getenv('DB_PASS'),
    'charset' => 'utf8mb4',
];
$hasDb = $db['name'] !== '' && $db['user'] !== '' && $db['pass'] !== '';
if (!$hasDb) echo "::warning::Nincs DB_NAME / DB_USER / DB_PASS secret — a telepítők a 'hiányzó config' üzenetet mutatják.\n";

$smtp = [
    'host' => getenv('SMTP_HOST') ?: '',
    'port' => (int) (getenv('SMTP_PORT') ?: 465),
    'username' => getenv('SMTP_USER') ?: '',
    'password' => getenv('SMTP_PASS') ?: '',
    'from' => getenv('SMTP_FROM') ?: '',
];
$anthropicKey = (string) getenv('ANTHROPIC_API_KEY');
// Látható visszajelzés (jelszó nélkül), hogy az appok milyen úton küldenek levelet.
echo $smtp['host'] !== '' && $smtp['username'] !== '' && $smtp['password'] !== ''
    ? "::notice title=Levelezés::SMTP beállítva: {$smtp['host']}:{$smtp['port']}, felhasználó: {$smtp['username']}, feladó: " . ($smtp['from'] ?: $smtp['username']) . "\n"
    : "::warning title=Levelezés::Nincs SMTP beállítva (SMTP_HOST / SMTP_USER / SMTP_PASS secret) — az appok a PHP mail()-lel küldenek, ami gyakran spambe kerül vagy nem érkezik meg.\n";

// Kiberbiztonsági gyorsellenőrzés (public/kiberbiztonsag/): az érdeklődők tárolása és a
// teendőlista-levél. A config a _inc mappába kerül (kívülről tiltott, lásd _inc/.htaccess).
if ($hasDb) {
    $kiber = ['db' => $db, 'smtp' => $smtp, 'prefix' => 'kiber_', 'notify' => 'info@my-ai.hu', 'secret' => hash('sha256', 'kiber-secret|' . $db['pass'])];
    file_put_contents("$dist/_inc/kiber-config.php", "<?php\nreturn " . var_export($kiber, true) . ";\n");
    echo "  kiberbiztonság → _inc/kiber-config.php (előtag: kiber_)\n";
}

// A nálunk üzemeltetett foglalók havi díját a Tanítható chatbot admin tartja nyilván
// ({seged_}hosting tábla, ÁSZF 14.): a foglaló innen olvassa, hogy fel van-e függesztve,
// az admin pedig a foglalók listáját kapja. A letölthető önálló csomagban ez nincs benne.
$readList = fn (string $a) => is_file("$root/deploy/$a.json") ? (array) (json_decode((string) file_get_contents("$root/deploy/$a.json"), true)['instances'] ?? []) : [];
$segedPrefix = (string) ($readList('ugyintezes')[0]['prefix'] ?? '');
$bookingInstances = array_map(fn ($i) => ['dir' => (string) ($i['dir'] ?? ''), 'prefix' => (string) ($i['prefix'] ?? '')], $readList('idopontfoglalo'));

$vendorZip = null;
$seenDirs = [];
$seenPrefixes = [];
foreach ($apps as $app => $skip) {
    $listFile = "$root/deploy/$app.json";
    if (!is_file($listFile)) continue;
    $list = json_decode((string) file_get_contents($listFile), true);
    if (!is_array($list['instances'] ?? null)) fail("Hibás deploy/$app.json");
    if ($app === 'chatbot' && $list['instances'] && !is_file("$root/apps/chatbot/vendor/autoload.php")) {
        fail('A chatbothoz előbb futtasd: composer install --no-dev --working-dir=apps/chatbot');
    }
    if ($app === 'chatbot' && $list['instances'] && $anthropicKey === '') {
        echo "::warning::Nincs ANTHROPIC_API_KEY secret — a chatbot telepíthető, de nem válaszol.\n";
    }

    foreach ($list['instances'] as $i => $inst) {
        $dir = (string) ($inst['dir'] ?? '');
        $prefix = (string) ($inst['prefix'] ?? '');
        if (!preg_match('/^[a-z0-9-]{2,40}$/', $dir)) fail("$app #$i: a 'dir' csak kisbetű, szám és kötőjel lehet: '$dir'");
        if (!preg_match('/^[a-z0-9]{2,20}_$/', $prefix)) fail("$app #$i: a 'prefix' kisbetű/szám és aláhúzásra végződik (pl. gumipont_): '$prefix'");
        if (isset($seenDirs[$dir]) || isset($seenPrefixes[$prefix])) fail("$app #$i: ismétlődő dir vagy prefix (az appok között is egyedi kell): $dir / $prefix");
        if (is_dir("$root/public/$dir")) fail("$app #$i: a public/$dir már létezik, ütközne");
        $seenDirs[$dir] = $seenPrefixes[$prefix] = true;

        copy_tree("$root/apps/$app", "$dist/$dir", $skip);
        if ($app === 'chatbot') {
            $vendorZip ??= zip_vendor("$root/apps/chatbot/vendor", "$root/dist-vendor.zip");
            copy("$root/dist-vendor.zip", "$dist/$dir/vendor.zip");
            file_put_contents("$dist/$dir/vendor.version", $vendorZip . "\n");
        }

        if ($hasDb) {
            $config = [
                'db' => $db,
                'prefix' => $prefix,
                'session_name' => ($app === 'idopontfoglalo' ? 'idopont' : $app) . '_' . rtrim($prefix, '_'),
                'smtp' => $smtp,
            ];
            if ($app === 'chatbot') $config['anthropic'] = ['api_key' => $anthropicKey, 'base_url' => ''];
            if ($app === 'idopontfoglalo' && $segedPrefix !== '') $config['hosting'] = ['table' => $segedPrefix . 'hosting', 'key' => $dir];
            if ($app === 'ugyintezes') $config['booking_instances'] = $bookingInstances;
            // a telepítő előre kitöltött értékei (pl. bemutató példányoknál a szakmai csomag és a minta cégnév)
            if (isset($inst['preset']) || isset($inst['name'])) {
                $config['install_defaults'] = ['preset' => preg_replace('/[^a-z0-9_]/', '', (string) ($inst['preset'] ?? '')), 'business' => (string) ($inst['name'] ?? '')];
            }
            file_put_contents("$dist/$dir/api/config.php", "<?php\nreturn " . var_export($config, true) . ";\n");
        }
        echo "  $app → /$dir  (előtag: $prefix)\n";
    }
}
// Letölthető telepítőcsomagok a vásárlóknak (my-ai.hu/letoltes/). A csomagban
// nincs config.php (jelszó), a README helyett a vásárlói útmutató van.
$downloads = [
    'latogatoszamlalo' => ['app' => 'latogatok', 'skip' => ['README.md', 'api/config.php']],
    'evfordulok'       => ['app' => 'evfordulok', 'skip' => ['README.md', 'api/config.php']],
    'bevasarlolista'   => ['app' => 'bevasarlolista', 'skip' => ['README.md', 'api/config.php']],
];
foreach ($downloads as $name => $d) {
    $hash = zip_dir("$root/apps/{$d['app']}", "$dist/letoltes/files/$name.zip", "$name/", $d['skip']);
    file_put_contents("$dist/letoltes/files/$name.version", substr($hash, 0, 12) . "\n");
    echo "  letöltés → /letoltes/files/$name.zip (" . round(filesize("$dist/letoltes/files/$name.zip") / 1024) . " KB)\n";
}
// Fizetős csomagok: csak személyes letöltőkóddal tölthetők le (ugyintezes/letoltes.php,
// a kódokat a Tanítható chatbot admin „Letöltőkódok” fülén lehet kiadni).
// A zip egy .php fájlba kerül egy kilépő PHP-sor és __halt_compiler() mögé: közvetlenül
// megnyitva a szerver lefuttatja és üres 404-et ad — nginx alatt is (ott a .htaccess nem véd);
// a __halt_compiler() miatt a PHP a zip bájtjait nem is próbálja értelmezni.
const PAID_GUARD = "<?php http_response_code(404); exit; __halt_compiler();\n"; // ugyanez: apps/ugyintezes/api/lib/licenses.php
$paid = [
    'idopontfoglalo' => ['app' => 'idopontfoglalo', 'skip' => ['README.md', 'api/config.php']],
];
if (is_dir("$dist/ugyintezes")) {
    $paidDir = "$dist/ugyintezes/csomagok";
    if (!is_dir($paidDir)) mkdir($paidDir, 0755, true);
    foreach ($paid as $name => $d) {
        $tmp = "$root/dist-$name.zip";
        $hash = zip_dir("$root/apps/{$d['app']}", $tmp, "$name/", $d['skip']);
        if (file_put_contents("$paidDir/$name.zip.php", PAID_GUARD . file_get_contents($tmp)) === false) fail("Nem sikerült írni: $paidDir/$name.zip.php");
        unlink($tmp);
        file_put_contents("$paidDir/$name.version", substr($hash, 0, 12) . "\n");
        echo "  fizetős csomag → /ugyintezes/csomagok/$name.zip.php (" . round(filesize("$paidDir/$name.zip.php") / 1024) . " KB, csak kóddal)\n";
    }
    file_put_contents("$paidDir/.htaccess", "Require all denied\n");
}
echo "dist/ kész.\n";
