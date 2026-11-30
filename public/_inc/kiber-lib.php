<?php
// Kiberbiztonsági gyorsellenőrzés – szerveroldali közös kód: konfiguráció, adatbázis
// (kiber_ előtagú táblák, első használatkor jönnek létre), levélküldés, pontszám és
// teendőlista (ugyanaz a logika, mint a böngészőben: kiberbiztonsag/assets/gyorsellenorzes.js).
//
// A konfigurációt (DB, SMTP) a deploy írja: _inc/kiber-config.php (deploy/build.php,
// a GitHub secretekből). A _inc mappa kívülről nem érhető el.
declare(strict_types=1);

require_once __DIR__ . '/kiber-questions.php';
require_once __DIR__ . '/domaincheck.php';

const KIBER_PRIO = ['now' => 'Azonnal', 'soon' => '30 napon belül', 'later' => 'Később'];
const KIBER_VALUE = ['igen' => 1.0, 'reszben' => 0.5, 'nem' => 0.0, 'nemtudom' => 0.0];

class KiberError extends Exception {
    public int $status;
    public function __construct(string $message, int $status = 400) { parent::__construct($message); $this->status = $status; }
}

function kiber_config(): array {
    static $c = null;
    if ($c === null) {
        $path = __DIR__ . '/kiber-config.php';
        $c = is_file($path) ? (array) (require $path) : [];
    }
    return $c;
}

// Titok az aláírásokhoz (admin-süti, leiratkozó link): a configból, annak hiányában a DB-jelszóból.
function kiber_secret(): string {
    $c = kiber_config();
    $s = (string) ($c['secret'] ?? '');
    if ($s === '') $s = hash('sha256', 'kiber|' . ($c['db']['pass'] ?? ''));
    return $s;
}

function kiber_db(): mysqli {
    static $db = null;
    if ($db) return $db;
    $c = kiber_config()['db'] ?? null;
    if (!$c || ($c['name'] ?? '') === '') throw new KiberError('A szolgáltatás átmenetileg nem érhető el (hiányzó beállítás).', 503);
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_init();
    if (!@$conn->real_connect($c['host'], $c['user'], $c['pass'], $c['name'], (int) ($c['port'] ?? 3306))) {
        error_log('[kiberbiztonsag] DB kapcsolódási hiba: ' . mysqli_connect_error());
        throw new KiberError('A szolgáltatás átmenetileg nem érhető el. Próbáld újra később.', 503);
    }
    $conn->set_charset('utf8mb4');
    $conn->query("SET time_zone = '" . date('P') . "'");
    $db = $conn;
    kiber_schema();
    return $db;
}

function kiber_t(string $name): string {
    return preg_replace('/[^a-z0-9_]/', '', (string) (kiber_config()['prefix'] ?? 'kiber_')) . $name;
}

function kiber_q(string $sql, array $params = []): mysqli_stmt {
    $sql = preg_replace_callback('/\{(leads|logins|monitors|settings)\}/', fn ($m) => kiber_t($m[1]), $sql);
    $stmt = kiber_db()->prepare($sql);
    if (!$stmt) { error_log('[kiberbiztonsag] SQL: ' . kiber_db()->error); throw new KiberError('Adatbázis hiba.', 500); }
    if ($params) {
        $types = '';
        foreach ($params as $p) $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
        $stmt->bind_param($types, ...array_values($params));
    }
    if (!$stmt->execute()) { error_log('[kiberbiztonsag] SQL: ' . $stmt->error); throw new KiberError('Adatbázis hiba.', 500); }
    return $stmt;
}

function kiber_all(string $sql, array $params = []): array {
    $st = kiber_q($sql, $params);
    // get_result() nélkül (mysqlnd nem mindenhol van): bind_result a mezőnevek alapján
    $meta = $st->result_metadata();
    $rows = [];
    if ($meta) {
        $row = []; $refs = [];
        foreach ($meta->fetch_fields() as $f) { $row[$f->name] = null; $refs[] = &$row[$f->name]; }
        $st->bind_result(...$refs);
        while ($st->fetch()) $rows[] = array_map(fn ($v) => $v, $row);
    }
    $st->close();
    return $rows;
}

function kiber_schema(): void {
    $db = kiber_db();
    $leads = kiber_t('leads');
    $logins = kiber_t('logins');
    $db->query("CREATE TABLE IF NOT EXISTS `$leads` (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        created_at DATETIME NOT NULL,
        email VARCHAR(190) NOT NULL,
        company VARCHAR(190) NOT NULL DEFAULT '',
        domain VARCHAR(253) NOT NULL DEFAULT '',
        score TINYINT UNSIGNED NULL,
        q_score TINYINT UNSIGNED NULL,
        d_score TINYINT UNSIGNED NULL,
        answered TINYINT UNSIGNED NOT NULL DEFAULT 0,
        todos SMALLINT UNSIGNED NOT NULL DEFAULT 0,
        todos_now SMALLINT UNSIGNED NOT NULL DEFAULT 0,
        answers TEXT NOT NULL,
        newsletter TINYINT(1) NOT NULL DEFAULT 0,
        confirmed_at DATETIME NULL,
        unsubscribed_at DATETIME NULL,
        token CHAR(32) NOT NULL,
        ip_hash CHAR(16) NOT NULL DEFAULT '',
        mail_ok TINYINT(1) NOT NULL DEFAULT 0,
        KEY email (email), KEY created (created_at), UNIQUE KEY token (token)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $monitors = kiber_t('monitors');
    $db->query("CREATE TABLE IF NOT EXISTS `$monitors` (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        created_at DATETIME NOT NULL,
        email VARCHAR(190) NOT NULL,
        domain VARCHAR(253) NOT NULL,
        token CHAR(32) NOT NULL,
        confirmed_at DATETIME NULL,
        stopped_at DATETIME NULL,
        last_check_at DATETIME NULL,
        last_score TINYINT UNSIGNED NULL,
        last_snapshot TEXT NULL,
        last_alert_at DATETIME NULL,
        last_summary_at DATETIME NULL,
        checks INT UNSIGNED NOT NULL DEFAULT 0,
        alerts INT UNSIGNED NOT NULL DEFAULT 0,
        UNIQUE KEY token (token), UNIQUE KEY email_domain (email, domain), KEY due (confirmed_at, stopped_at, last_check_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $settings = kiber_t('settings');
    $db->query("CREATE TABLE IF NOT EXISTS `$settings` (
        k VARCHAR(64) PRIMARY KEY,
        v TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->query("CREATE TABLE IF NOT EXISTS `$logins` (
        token_hash CHAR(64) PRIMARY KEY,
        expires_at DATETIME NOT NULL,
        used TINYINT(1) NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// IP-nkénti korlát fájlokkal a temp mappában (a domain-vizsgálattal azonos módszer).
function kiber_rate_limit(string $bucket, int $max, int $window): bool {
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $file = sys_get_temp_dir() . '/myai-kiber-' . $bucket . '-' . substr(hash('sha256', "$bucket|$ip"), 0, 24);
    $now = time();
    $hits = array_filter((array) json_decode((string) @file_get_contents($file), true), fn ($t) => is_int($t) && $t > $now - $window);
    if (count($hits) >= $max) return false;
    $hits[] = $now;
    @file_put_contents($file, json_encode(array_values($hits)), LOCK_EX);
    return true;
}

function kiber_ip_hash(): string {
    return substr(hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), kiber_secret()), 0, 16);
}

function kiber_site_url(): string {
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'my-ai.hu');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    if (preg_match('/^(localhost|\d+\.\d+\.\d+\.\d+)(:\d+)?$/', $host)) return "http://$host"; // helyi teszt
    return ($https || $host === 'my-ai.hu' ? 'https' : 'http') . '://' . $host;
}

// --- pontszám és teendők (a gyorsellenorzes.js-sel azonos szabályok)

function kiber_prio(int $w): string { return $w >= 8 ? 'now' : ($w >= 5 ? 'soon' : 'later'); }

function kiber_level(?int $score): string {
    if ($score === null) return '–';
    if ($score >= 75) return 'Jó alapok, kevés teendővel';
    if ($score >= 50) return 'Közepes védelem, vannak fontos hiányok';
    return 'Sérülékeny, érdemes most lépni';
}

// Csak az ismert kérdésekre adott, érvényes válaszok maradnak meg.
function kiber_clean_answers($answers): array {
    $out = [];
    if (!is_array($answers)) return $out;
    foreach (KIBER_QUESTIONS as $q) {
        $a = $answers[$q['id']] ?? null;
        if (is_string($a) && isset(KIBER_VALUE[$a])) $out[$q['id']] = $a;
    }
    return $out;
}

function kiber_evaluate(array $answers, ?array $domain): array {
    $got = 0.0; $max = 0;
    $todos = [];
    foreach (KIBER_QUESTIONS as $q) {
        $a = $answers[$q['id']] ?? null;
        if ($a === null) continue;
        $max += $q['w']; $got += $q['w'] * KIBER_VALUE[$a];
        if ($a === 'igen') continue;
        $steps = $q['steps'];
        if ($a === 'nemtudom') array_unshift($steps, 'Először derítsd ki: kérdezd meg az informatikusodat vagy a szolgáltatót, hogy ez be van-e állítva. Ha igen, ez a teendő kipipálható.');
        if ($a === 'reszben') array_unshift($steps, 'Részben már megvan: nézd át, hol hiányzik még, és ott pótold.');
        $todos[] = ['prio' => kiber_prio($q['w']), 'w' => $q['w'] * ($a === 'reszben' ? 0.5 : 1), 'title' => $q['fix'], 'steps' => $steps,
                    'src' => KIBER_CATEGORIES[$q['cat']] . ($a === 'nemtudom' ? ' · ellenőrizendő' : '')];
    }
    if ($domain) {
        foreach ($domain['items'] as $it) {
            if (empty($it['fix'])) continue;
            $todos[] = ['prio' => $it['fix']['prio'], 'w' => max($it['max'] - $it['points'], 1), 'title' => $it['fix']['title'], 'steps' => $it['fix']['steps'], 'src' => 'Domain: ' . $domain['domain']];
        }
    }
    $order = ['now' => 0, 'soon' => 1, 'later' => 2];
    usort($todos, fn ($a, $b) => ($order[$a['prio']] <=> $order[$b['prio']]) ?: ($b['w'] <=> $a['w']));
    $qScore = $answers ? (int) round(100 * $got / $max) : null;
    $dScore = $domain['score'] ?? null;
    $score = $qScore === null ? $dScore : ($dScore === null ? $qScore : (int) round($qScore * 0.7 + $dScore * 0.3));
    return ['score' => $score, 'q_score' => $qScore, 'd_score' => $dScore, 'answered' => count($answers), 'todos' => $todos];
}

function kiber_report_text(array $ev, ?array $domain, string $company, string $unsubUrl, ?string $confirmUrl, ?string $monitorUrl = null, bool $monitorActive = false): string {
    $site = SITE_PHONE_EMAIL;
    $L = [];
    $L[] = 'Szia!';
    $L[] = '';
    $L[] = 'Köszönjük, hogy kitöltötted a kiberbiztonsági gyorsellenőrzést' . ($company !== '' ? " ($company)" : '') . '. Itt a teendőlistád, kezdve a legfontosabbal.';
    $L[] = '';
    $L[] = '== EREDMÉNY ==';
    $L[] = 'Összpontszám: ' . ($ev['score'] ?? '–') . '/100 – ' . kiber_level($ev['score']);
    $L[] = 'Kérdőív: ' . ($ev['q_score'] ?? '–') . '/100 (' . $ev['answered'] . '/' . count(KIBER_QUESTIONS) . ' kérdés megválaszolva)';
    if ($domain) {
        $st = ['ok' => 'Rendben', 'warn' => 'Figyelmeztetés', 'bad' => 'Hiba', 'info' => 'Info'];
        $L[] = 'Domain (' . $domain['domain'] . '): ' . $domain['score'] . '/100';
        foreach ($domain['items'] as $it) $L[] = '  [' . ($st[$it['status']] ?? 'Info') . '] ' . $it['label'] . ': ' . $it['detail'];
    }
    $L[] = '';
    if (!$ev['todos']) {
        $L[] = 'A megadott válaszok alapján nincs teendő. Szép munka!';
        $L[] = '';
    }
    foreach (KIBER_PRIO as $p => $label) {
        $group = array_values(array_filter($ev['todos'], fn ($t) => $t['prio'] === $p));
        if (!$group) continue;
        $L[] = '== ' . mb_strtoupper($label, 'UTF-8') . ' (' . count($group) . ') ==';
        foreach ($group as $i => $t) {
            $L[] = '';
            $L[] = ($i + 1) . '. ' . $t['title'] . '  [' . $t['src'] . ']';
            foreach ($t['steps'] as $j => $s) $L[] = '   ' . chr(97 + $j) . ') ' . $s;
        }
        $L[] = '';
    }
    $L[] = '== SEGÍTSÉG ==';
    $L[] = 'Ha nincs informatikusod, a teendők többségét szívesen beállítjuk helyetted. Válaszolj erre a levélre, vagy hívj: ' . $site['phone'] . '.';
    $L[] = '';
    $L[] = 'Újraellenőrzés bármikor: https://my-ai.hu/kiberbiztonsag/gyorsellenorzes/';
    if ($monitorUrl !== null) {
        $L[] = '';
        $L[] = '== DOMAIN-FIGYELÉS INDÍTÁSA ==';
        $L[] = 'Kérted, hogy hetente ellenőrizzük a(z) ' . ($domain['domain'] ?? '') . ' domaint, és szóljunk, ha valami elromlik (lejáró tanúsítvány, megváltozott vagy eltűnt SPF-, DKIM-, DMARC- vagy MX-rekord). Ingyenes, bármikor leállítható. Az indításhoz kattints ide:';
        $L[] = $monitorUrl;
    } elseif ($monitorActive) {
        $L[] = '';
        $L[] = 'A(z) ' . ($domain['domain'] ?? '') . ' domaint már figyeljük, hetente ellenőrizzük.';
    }
    if ($confirmUrl !== null) {
        $L[] = '';
        $L[] = '== FELIRATKOZÁS MEGERŐSÍTÉSE ==';
        $L[] = 'Kérted, hogy időnként írjunk a kiscégeket érintő kiberveszélyekről és az új eszközeinkről. Ehhez kattints erre a linkre (ha nem kattintasz, nem küldünk ilyen levelet):';
        $L[] = $confirmUrl;
    }
    $L[] = '';
    $L[] = '--';
    $L[] = 'my-ai.hu – Immobilis Partners Kft. · ' . $site['email'] . ' · ' . $site['phone'];
    $L[] = 'Ezt a levelet azért kaptad, mert a my-ai.hu gyorsellenőrzésén ezt a címet adtad meg. Nem szeretnél több levelet, vagy töröljük az adataidat? ' . $unsubUrl;
    return implode("\n", $L);
}

const SITE_PHONE_EMAIL = ['email' => 'info@my-ai.hu', 'phone' => '+36 30 584 5937'];

// A teendőlista HTML-levélként: levelezőbarát (táblázatos elrendezés, beágyazott stílusok, 600 px széles),
// a szöveges változattal azonos tartalommal (kiber_report_text). Színek: azonnal piros, 30 napon belül
// borostyán, később szürke; a pontszám színe a szinttől függ.
function kiber_report_html(array $ev, ?array $domain, string $company, string $unsubUrl, ?string $confirmUrl, ?string $monitorUrl = null, bool $monitorActive = false): string {
    $h = fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    $site = SITE_PHONE_EMAIL;
    $font = "font-family:-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;";
    $score = $ev['score'];
    $scoreColor = $score === null ? '#64748b' : ($score >= 75 ? '#15803d' : ($score >= 50 ? '#b45309' : '#dc2626'));
    $prio = ['now' => ['Azonnal', '#dc2626', '#fef2f2'], 'soon' => ['30 napon belül', '#b45309', '#fffbeb'], 'later' => ['Később', '#475569', '#f1f5f9']];
    $counts = ['now' => 0, 'soon' => 0, 'later' => 0];
    foreach ($ev['todos'] as $t) $counts[$t['prio']]++;
    $btn = fn ($url, $label, $bg = '#4f46e5') => '<a href="' . $h($url) . '" style="display:inline-block;background:' . $bg . ';color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;padding:12px 20px;border-radius:10px;' . $font . '">' . $h($label) . '</a>';

    $o = '<!doctype html><html lang="hu"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title>Kiberbiztonsági teendőlista</title></head>';
    $o .= '<body style="margin:0;padding:0;background:#f1f3f8;' . $font . 'color:#0f172a;">';
    $o .= '<div style="display:none;max-height:0;overflow:hidden;">' . $h(($score ?? '–') . '/100 · ' . count($ev['todos']) . ' teendő, ebből ' . $counts['now'] . ' azonnali') . '</div>';
    $o .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f3f8;"><tr><td align="center" style="padding:24px 12px;">';
    $o .= '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;">';

    // fejléc + pontszám
    $o .= '<tr><td style="background:#0f172a;padding:24px 28px;color:#ffffff;">'
        . '<div style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#a5b4fc;font-weight:700;">my-ai.hu · Kiberbiztonsági gyorsellenőrzés</div>'
        . '<div style="font-size:24px;font-weight:800;margin-top:6px;">A teendőlistád' . ($company !== '' ? ': ' . $h($company) : '') . '</div></td></tr>';
    $o .= '<tr><td style="padding:24px 28px 8px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>'
        . '<td width="120" valign="middle" style="width:120px;"><div style="width:104px;height:104px;border-radius:52px;border:8px solid ' . $scoreColor . ';text-align:center;box-sizing:border-box;">'
        . '<div style="font-size:34px;font-weight:800;line-height:1;padding-top:22px;color:' . $scoreColor . ';">' . $h($score ?? '–') . '</div><div style="font-size:12px;color:#64748b;">/ 100</div></div></td>'
        . '<td valign="middle" style="padding-left:12px;"><div style="font-size:18px;font-weight:800;color:' . $scoreColor . ';">' . $h(kiber_level($score)) . '</div>'
        . '<div style="font-size:14px;color:#475569;margin-top:6px;line-height:1.5;">Kérdőív: <b>' . $h($ev['q_score'] ?? '–') . '/100</b> (' . (int) $ev['answered'] . '/' . count(KIBER_QUESTIONS) . ' kérdés)'
        . ($domain ? '<br>Domain (' . $h($domain['domain']) . '): <b>' . $h($domain['score']) . '/100</b>' : '') . '</div></td></tr></table></td></tr>';

    // teendők száma
    $o .= '<tr><td style="padding:12px 28px 4px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>';
    foreach ($prio as $k => [$label, $c, $bg]) {
        $o .= '<td width="33%" style="padding:4px;"><div style="background:' . $bg . ';border-radius:10px;padding:10px 12px;text-align:center;">'
            . '<div style="font-size:24px;font-weight:800;color:' . $c . ';">' . $counts[$k] . '</div><div style="font-size:12px;color:#475569;font-weight:600;">' . $h($label) . '</div></div></td>';
    }
    $o .= '</tr></table></td></tr>';

    // teendők prioritásonként
    if (!$ev['todos']) {
        $o .= '<tr><td style="padding:16px 28px;font-size:16px;">A megadott válaszok alapján nincs teendő. Szép munka!</td></tr>';
    }
    foreach ($prio as $k => [$label, $c, $bg]) {
        $group = array_values(array_filter($ev['todos'], fn ($t) => $t['prio'] === $k));
        if (!$group) continue;
        $o .= '<tr><td style="padding:20px 28px 4px;"><div style="font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:' . $c . ';border-bottom:2px solid ' . $c . ';padding-bottom:6px;">'
            . $h($label) . ' · ' . count($group) . ' teendő</div></td></tr>';
        foreach ($group as $i => $t) {
            $steps = '';
            foreach ($t['steps'] as $j => $st) {
                $steps .= '<tr><td valign="top" style="width:22px;font-size:14px;color:#64748b;font-weight:700;padding:3px 0;">' . chr(97 + $j) . ')</td><td style="font-size:14px;line-height:1.55;color:#334155;padding:3px 0;">' . $h($st) . '</td></tr>';
            }
            $o .= '<tr><td style="padding:10px 28px 6px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border-radius:12px;"><tr>'
                . '<td valign="top" width="44" style="width:44px;padding:14px 0 14px 14px;"><div style="width:28px;height:28px;border-radius:14px;background:' . $c . ';color:#ffffff;font-weight:800;font-size:14px;line-height:28px;text-align:center;">' . ($i + 1) . '</div></td>'
                . '<td valign="top" style="padding:14px 16px 12px 8px;"><div style="font-size:16px;font-weight:700;line-height:1.35;">' . $h($t['title']) . '</div>'
                . '<div style="font-size:12px;color:#64748b;margin:3px 0 8px;">' . $h($t['src']) . '</div>'
                . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $steps . '</table></td></tr></table></td></tr>';
        }
    }

    // domain-eredmény
    if ($domain) {
        $dot = ['ok' => '#15803d', 'warn' => '#d97706', 'bad' => '#dc2626', 'info' => '#94a3b8'];
        $st = ['ok' => 'Rendben', 'warn' => 'Figyelmeztetés', 'bad' => 'Hiba', 'info' => 'Info'];
        $o .= '<tr><td style="padding:24px 28px 4px;"><div style="font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#4f46e5;border-bottom:2px solid #4f46e5;padding-bottom:6px;">'
            . 'A domain vizsgálata · ' . $h($domain['domain']) . '</div></td></tr><tr><td style="padding:4px 28px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0">';
        foreach ($domain['items'] as $it) {
            $c = $dot[$it['status']] ?? '#94a3b8';
            $o .= '<tr><td valign="top" width="20" style="width:20px;padding:10px 0;"><div style="width:10px;height:10px;border-radius:5px;background:' . $c . ';margin-top:5px;"></div></td>'
                . '<td style="padding:10px 0;border-bottom:1px solid #e2e8f0;"><div style="font-size:14px;font-weight:700;">' . $h($it['label']) . ' <span style="font-weight:600;color:' . $c . ';">· ' . $h($st[$it['status']] ?? 'Info') . '</span></div>'
                . '<div style="font-size:13px;color:#475569;line-height:1.5;margin-top:2px;word-break:break-word;">' . $h($it['detail']) . '</div></td></tr>';
        }
        $o .= '</table></td></tr>';
    }

    // domain-figyelés és hírlevél megerősítése
    if ($monitorUrl !== null) {
        $o .= '<tr><td style="padding:24px 28px 4px;"><div style="background:#eef0ff;border-radius:12px;padding:18px 20px;">'
            . '<div style="font-size:16px;font-weight:800;">Domain-figyelés indítása</div>'
            . '<div style="font-size:14px;color:#334155;line-height:1.55;margin:6px 0 14px;">Kérted, hogy hetente ellenőrizzük a(z) <b>' . $h($domain['domain'] ?? '') . '</b> domaint, és szóljunk, ha valami elromlik. Ingyenes, bármikor leállítható.</div>'
            . $btn($monitorUrl, 'Domain-figyelés indítása') . '</div></td></tr>';
    } elseif ($monitorActive) {
        $o .= '<tr><td style="padding:16px 28px 4px;font-size:14px;color:#334155;">A(z) <b>' . $h($domain['domain'] ?? '') . '</b> domaint már figyeljük, hetente ellenőrizzük.</td></tr>';
    }
    if ($confirmUrl !== null) {
        $o .= '<tr><td style="padding:16px 28px 4px;"><div style="background:#f8fafc;border-radius:12px;padding:18px 20px;">'
            . '<div style="font-size:16px;font-weight:800;">Feliratkozás megerősítése</div>'
            . '<div style="font-size:14px;color:#334155;line-height:1.55;margin:6px 0 14px;">Kérted, hogy időnként írjunk a kiscégeket érintő kiberveszélyekről és az új eszközeinkről. Ha nem kattintasz, nem küldünk ilyen levelet.</div>'
            . $btn($confirmUrl, 'Feliratkozás megerősítése', '#0f172a') . '</div></td></tr>';
    }

    // segítség
    $o .= '<tr><td style="padding:24px 28px;"><div style="border:2px solid #e2e8f0;border-radius:12px;padding:18px 20px;">'
        . '<div style="font-size:16px;font-weight:800;">Nincs informatikusod? Beállítjuk helyetted.</div>'
        . '<div style="font-size:14px;color:#334155;line-height:1.55;margin:6px 0 14px;">A teendők többségét egy délután alatt elvégezzük, és elmagyarázzuk, mit miért csináltunk. Válaszolj erre a levélre, vagy hívj: <b>' . $h($site['phone']) . '</b>.</div>'
        . $btn('https://my-ai.hu/kiberbiztonsag/#szolgaltatas', 'Árak és csomagok') . ' &nbsp; <a href="https://my-ai.hu/kiberbiztonsag/gyorsellenorzes/" style="color:#4f46e5;font-size:14px;font-weight:600;">Újraellenőrzés</a></div></td></tr>';

    // lábléc
    $o .= '<tr><td style="background:#f8fafc;padding:18px 28px;font-size:12px;color:#64748b;line-height:1.6;">my-ai.hu – Immobilis Partners Kft. · ' . $h($site['email']) . ' · ' . $h($site['phone'])
        . '<br>Ezt a levelet azért kaptad, mert a my-ai.hu gyorsellenőrzésén ezt a címet adtad meg. <a href="' . $h($unsubUrl) . '" style="color:#64748b;">Leiratkozás vagy az adataid törlése</a></td></tr>';
    $o .= '</table></td></tr></table></body></html>';
    return $o;
}

// --- levélküldés (az appok SMTP-kliensének egyszerűsített változata: apps/*/api/lib/mailer.php)

// $html: ha megadod, a levél multipart/alternative lesz (szöveges + HTML rész; a levelező a HTML-t mutatja).
function kiber_mail(string $to, string $subject, string $body, string $replyTo = '', string $html = ''): bool {
    $smtp = kiber_config()['smtp'] ?? [];
    $host = preg_replace('/^www\./', '', explode(':', (string) ($_SERVER['HTTP_HOST'] ?? 'my-ai.hu'))[0]);
    $from = !empty($smtp['from']) ? (string) $smtp['from'] : (!empty($smtp['username']) && strpos((string) $smtp['username'], '@') ? (string) $smtp['username'] : "no-reply@$host");
    $msgId = '<' . bin2hex(random_bytes(12)) . '@' . (strpos($from, '@') ? substr($from, strpos($from, '@') + 1) : 'my-ai.hu') . '>';
    $headers = 'From: my-ai.hu <' . $from . ">\r\n"
        . ($replyTo !== '' ? "Reply-To: $replyTo\r\n" : '')
        . 'Date: ' . date('r') . "\r\nMessage-ID: $msgId\r\nMIME-Version: 1.0\r\n";
    if ($html !== '') {
        $b = 'b' . bin2hex(random_bytes(12));
        $headers .= "Content-Type: multipart/alternative; boundary=\"$b\"\r\n";
        $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n" . $body
            . "\r\n--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . rtrim(chunk_split(base64_encode($html), 76, "\r\n"))
            . "\r\n--$b--\r\n";
    } else {
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n";
    }
    $subj = mb_encode_mimeheader($subject, 'UTF-8', 'B');

    if (!empty($smtp['host']) && !empty($smtp['username']) && !empty($smtp['password'])) {
        if (kiber_smtp($smtp, $from, $to, "To: $to\r\nSubject: $subj\r\n" . $headers, $body)) return true;
    }
    $ok = filter_var($from, FILTER_VALIDATE_EMAIL) && !preg_match('/@\d+\.\d+\.\d+\.\d+$/', $from)
        ? @mail($to, $subj, $body, rtrim($headers), '-f' . $from)
        : @mail($to, $subj, $body, rtrim($headers));
    if (!$ok) error_log("[kiberbiztonsag] mail() sikertelen: $to");
    return $ok;
}

function kiber_smtp(array $smtp, string $from, string $to, string $headers, string $body): bool {
    $port = (int) ($smtp['port'] ?? 465);
    $ctx = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]]);
    $s = @stream_socket_client(($port === 465 ? 'ssl://' : '') . $smtp['host'] . ':' . $port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$s) { error_log("[kiberbiztonsag smtp] csatlakozás: $errstr"); return false; }
    stream_set_timeout($s, 15);
    $read = function () use ($s): string {
        $r = '';
        while (($line = fgets($s, 515)) !== false) { $r .= $line; if (!isset($line[3]) || $line[3] !== '-') break; }
        return $r;
    };
    $ok = true; $fail = '';
    $step = function (?string $cmd, string $code) use ($s, $read, &$ok, &$fail): void {
        if ($cmd !== null) fwrite($s, $cmd . "\r\n");
        $r = $read();
        if (substr($r, 0, 3) !== $code && $ok) { $ok = false; $fail = trim($r); }
    };
    $step(null, '220');
    $step('EHLO ' . preg_replace('/[^a-z0-9.-]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')), '250');
    $step('AUTH LOGIN', '334');
    $step(base64_encode((string) $smtp['username']), '334');
    $step(base64_encode((string) $smtp['password']), '235');
    $step("MAIL FROM:<$from>", '250');
    $step("RCPT TO:<$to>", '250');
    $step('DATA', '354');
    $step($headers . "\r\n" . preg_replace('/^\./m', '..', str_replace(["\r\n", "\n"], ["\n", "\r\n"], $body)) . "\r\n.", '250');
    fwrite($s, "QUIT\r\n");
    fclose($s);
    if (!$ok) error_log("[kiberbiztonsag smtp] $fail");
    return $ok;
}

// --- beállítások (kulcs–érték)

function kiber_setting(string $k): ?string {
    $r = kiber_all("SELECT v FROM {settings} WHERE k = ?", [$k]);
    return $r ? (string) $r[0]['v'] : null;
}

function kiber_setting_set(string $k, string $v): void {
    kiber_q("INSERT INTO {settings} (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)", [$k, $v])->close();
}

// --- admin-belépés: jelszó (hash az adatbázisban) vagy belépőlink; aláírt süti, 1 évig érvényes,
// minden látogatás meghosszabbítja. A jelszó cseréje minden korábbi sütit érvénytelenít.

const KIBER_ADMIN_COOKIE = 'kiber_admin';
const KIBER_ADMIN_DAYS = 365;

// A jelszó-hash ujjlenyomata: a sütik és a CSRF-token ehhez kötődnek, jelszócserekor mind érvénytelen lesz.
function kiber_admin_fp(): string {
    try { return substr(hash('sha256', (string) kiber_setting('admin_pass')), 0, 16); } catch (KiberError $e) { return 'nodb'; }
}

function kiber_admin_sign(int $exp): string {
    return $exp . '.' . hash_hmac('sha256', "admin|$exp|" . kiber_admin_fp(), kiber_secret());
}

function kiber_is_admin(): bool {
    $c = (string) ($_COOKIE[KIBER_ADMIN_COOKIE] ?? '');
    if (!preg_match('/^(\d+)\.([0-9a-f]{64})$/', $c, $m) || (int) $m[1] < time()) return false;
    return hash_equals(kiber_admin_sign((int) $m[1]), $c);
}

// Csak belépve használt (minden űrlap-művelet kiber_is_admin()-t is ellenőriz); a süti megújítása nem érvényteleníti.
function kiber_csrf(): string { return substr(hash_hmac('sha256', 'csrf|' . kiber_admin_fp(), kiber_secret()), 0, 32); }

// --- domain-figyelés (kiberbiztonsag/figyeles/, api/monitor-cron.php)

const KIBER_MON_RANK = ['ok' => 0, 'info' => 0, 'warn' => 1, 'bad' => 2];

// A napi kör kulcsa: ugyanúgy a DB-jelszóból, mint az appok cron-kulcsa (.github/workflows/kiber-figyeles-cron.yml).
function kiber_cron_key(): string {
    $c = kiber_config();
    return substr(hash_hmac('sha256', 'cron|' . kiber_t(''), (string) ($c['db']['pass'] ?? '')), 0, 32);
}

// A figyelt állapot: tételenként a státusz és a felirat, valamint a nyers MX-, SPF- és DMARC-rekordok
// (ezek változása akkor is érdekes, ha a pontszám nem változik: pl. eltérített levelezés).
function kiber_mon_snapshot(array $res): array {
    $d = $res['domain'];
    $items = [];
    foreach ($res['items'] as $it) $items[$it['id']] = [$it['status'], $it['label']];
    $mx = [];
    foreach ((array) @dns_get_record($d, DNS_MX) as $r) if (!empty($r['target'])) $mx[] = strtolower((string) $r['target']);
    sort($mx);
    $spf = array_values(array_filter(dc_txt($d), fn ($t) => stripos(ltrim($t), 'v=spf1') === 0));
    $dmarc = array_values(array_filter(dc_txt("_dmarc.$d"), fn ($t) => stripos(ltrim($t), 'v=DMARC1') === 0));
    sort($spf); sort($dmarc);
    return ['score' => $res['score'], 'items' => $items, 'mx' => array_values(array_unique($mx)), 'spf' => $spf, 'dmarc' => $dmarc];
}

// Mi romlott vagy változott a legutóbbi ellenőrzés óta? ['worse' => [...], 'better' => [...]] (szöveges sorok)
function kiber_mon_diff(array $old, array $new, array $res): array {
    $worse = []; $better = [];
    $detail = [];
    foreach ($res['items'] as $it) $detail[$it['id']] = $it['detail'];
    $label = ['ok' => 'rendben', 'info' => 'info', 'warn' => 'figyelmeztetés', 'bad' => 'hiba'];
    foreach ((array) ($old['items'] ?? []) as $id => [$st, $lab]) {
        if (!isset($new['items'][$id])) {
            if (($st ?? '') !== 'info') $worse[] = "$lab: ezt a tételt most nem tudtuk ellenőrizni (korábban: " . ($label[$st] ?? $st) . ').';
            continue;
        }
        $ns = $new['items'][$id][0];
        $r0 = KIBER_MON_RANK[$st] ?? 0; $r1 = KIBER_MON_RANK[$ns] ?? 0;
        if ($r1 > $r0) $worse[] = "$lab: " . ($label[$st] ?? $st) . ' → ' . ($label[$ns] ?? $ns) . '. ' . ($detail[$id] ?? '');
        elseif ($r1 < $r0) $better[] = "$lab: " . ($label[$st] ?? $st) . ' → ' . ($label[$ns] ?? $ns) . '.';
    }
    $fmt = fn (array $v) => $v ? implode(' | ', $v) : '(nincs)';
    foreach (['mx' => 'Megváltoztak a levelezőszerverek (MX)', 'spf' => 'Megváltozott az SPF-rekord', 'dmarc' => 'Megváltozott a DMARC-rekord'] as $k => $txt) {
        $a = (array) ($old[$k] ?? []); $b = (array) ($new[$k] ?? []);
        if ($a !== $b) $worse[] = "$txt. Korábban: " . dc_short($fmt($a), 300) . ' Most: ' . dc_short($fmt($b), 300) . ' Ha ezt nem ti változtattátok, azonnal nézzétek meg!';
    }
    return ['worse' => $worse, 'better' => $better];
}

function kiber_mon_items_text(array $res): array {
    $st = ['ok' => 'Rendben', 'warn' => 'Figyelmeztetés', 'bad' => 'Hiba', 'info' => 'Info'];
    $L = ['Pontszám: ' . ($res['score'] ?? '–') . '/100'];
    foreach ($res['items'] as $it) $L[] = '  [' . ($st[$it['status']] ?? 'Info') . '] ' . $it['label'] . ': ' . $it['detail'];
    $fixes = array_values(array_filter($res['items'], fn ($it) => !empty($it['fix'])));
    if ($fixes) {
        $L[] = '';
        $L[] = 'Teendők:';
        foreach ($fixes as $i => $it) {
            $L[] = ($i + 1) . '. ' . $it['fix']['title'] . ' [' . (KIBER_PRIO[$it['fix']['prio']] ?? '') . ']';
            foreach ($it['fix']['steps'] as $j => $s) $L[] = '   ' . chr(97 + $j) . ') ' . $s;
        }
    }
    return $L;
}

function kiber_mon_mail(string $kind, array $mon, array $res, array $diff, string $stopUrl): array {
    $d = $mon['domain'];
    $L = ['Szia!', ''];
    if ($kind === 'start') {
        $subject = "A domain-figyelés elindult: $d";
        $L[] = "Elindult a(z) $d domain heti biztonsági figyelése. Ez a kiinduló állapot, ehhez képest jelezzük, ha valami romlik vagy megváltozik. Havonta egyszer akkor is küldünk egy rövid összefoglalót, ha minden rendben.";
    } elseif ($kind === 'alert') {
        $subject = "Figyelem: változás a(z) $d biztonsági beállításaiban";
        $L[] = "A heti ellenőrzés változást talált a(z) $d domainen:";
        $L[] = '';
        foreach ($diff['worse'] as $w) $L[] = '- ' . $w;
        if ($diff['better']) { $L[] = ''; $L[] = 'Javult:'; foreach ($diff['better'] as $b) $L[] = '- ' . $b; }
    } else {
        $subject = "Havi összefoglaló: $d – " . ($res['score'] ?? '–') . '/100';
        $L[] = "Az elmúlt hónapban hetente ellenőriztük a(z) $d domaint, és nem találtunk romlást." . ($diff['better'] ? ' Ami javult: ' . implode(' ', $diff['better']) : '');
    }
    $L[] = '';
    $L[] = '== JELENLEGI ÁLLAPOT ==';
    array_push($L, ...kiber_mon_items_text($res));
    $L[] = '';
    $L[] = '== SEGÍTSÉG ==';
    $L[] = 'Ha nem tudod, mit kell tenni, válaszolj erre a levélre, vagy hívj: ' . SITE_PHONE_EMAIL['phone'] . '. Szívesen beállítjuk helyetted.';
    $L[] = '';
    $L[] = '--';
    $L[] = 'my-ai.hu – Immobilis Partners Kft. · ' . SITE_PHONE_EMAIL['email'] . ' · ' . SITE_PHONE_EMAIL['phone'];
    $L[] = "Ezt a levelet azért kaptad, mert a(z) $d domain ingyenes figyelését kérted a my-ai.hu-n. Leállítás vagy az adatok törlése: $stopUrl";
    return [$subject, implode("\n", $L)];
}
