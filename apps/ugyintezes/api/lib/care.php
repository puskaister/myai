<?php
// Weboldal-karbantartási előfizetések (my-ai.hu/karbantartas/): megrendelés, befizetés,
// felmondás, lejárati emlékeztetők. ÁSZF 15. pont.
// A csomagok ára a public/karbantartas/index.php-ban, az ÁSZF-ben és a my-ai.json-ban is
// szerepel: ha itt változik, ott is írd át.
// Havi előfizetés: a megkezdett (kifizetett) hónap végére mondható fel. Éves: 10 havi díj
// 12 hónapra, a lejárat előtt nem mondható fel, és magától nem újul meg.
declare(strict_types=1);

const CARE_PLANS = [
    'alap'    => ['name' => 'Alap', 'net' => 20000],
    'uzlet'   => ['name' => 'Üzlet', 'net' => 35000],
    'premium' => ['name' => 'Prémium', 'net' => 60000],
];
const CARE_CYCLES = ['monthly' => 'havi', 'yearly' => 'éves'];

const CARE_SQL = "CREATE TABLE IF NOT EXISTS {care} (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    plan VARCHAR(20) NOT NULL,
    cycle VARCHAR(10) NOT NULL,
    price_net INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    contact_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(60) NOT NULL DEFAULT '',
    website VARCHAR(255) NOT NULL DEFAULT '',
    billing_name VARCHAR(150) NOT NULL DEFAULT '',
    billing_address VARCHAR(255) NOT NULL DEFAULT '',
    tax_number VARCHAR(40) NOT NULL DEFAULT '',
    message TEXT NULL,
    admin_note TEXT NULL,
    log TEXT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'pending',
    paid_until DATE NULL,
    notice VARCHAR(40) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_care_status (status, paid_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// Egy időszak nettó díja: éves előfizetésnél 10 havi díj.
function care_price(string $plan, string $cycle): int {
    return CARE_PLANS[$plan]['net'] * ($cycle === 'yearly' ? 10 : 1);
}

function care_price_text(int $net, string $cycle): string {
    $gross = (int) round($net * (1 + (int) get_options()['vat_percent'] / 100));
    return huf($net) . ' + ÁFA / ' . ($cycle === 'yearly' ? 'év' : 'hó') . ' (bruttó ' . huf($gross) . ')';
}

function care_title(array $c): string {
    return (CARE_PLANS[$c['plan']]['name'] ?? $c['plan']) . ' csomag, ' . (CARE_CYCLES[$c['cycle']] ?? $c['cycle']) . ' előfizetés';
}

// N hónappal későbbi nap; a hónap végén nem csúszik át a következő hónapba (jan. 31. + 1 = febr. 28.).
function care_add_months(string $day, int $n): string {
    $first = date('Y-m-01', strtotime($day));
    $target = strtotime("$first +$n month");
    return date('Y-m-', $target) . sprintf('%02d', min((int) date('j', strtotime($day)), (int) date('t', $target)));
}

function care_get(int $id): array {
    $c = q_one('SELECT * FROM {care} WHERE id = ?', [$id]);
    if (!$c) throw new AppError('Nincs ilyen megrendelés.', 404);
    return $c;
}

function care_row(array $c): array {
    $today = date('Y-m-d');
    $left = $c['paid_until'] ? (int) round((strtotime($c['paid_until'] . ' 12:00') - strtotime("$today 12:00")) / 86400) : null;
    return $c + ['title' => care_title($c), 'price' => care_price_text((int) $c['price_net'], $c['cycle']),
                 'days_left' => $left, 'running' => $c['status'] !== 'pending' && $left !== null && $left >= 0];
}

function care_log(array $c, string $line): string {
    return trim((string) $c['log'] . "\n" . date('Y-m-d') . ': ' . $line);
}

// Befizetés: egy időszakkal (1 vagy 12 hónap) hosszabbít, lejárt vagy új előfizetésnél a mai naptól.
function care_pay(int $id): string {
    $c = care_get($id);
    $today = date('Y-m-d');
    $from = $c['paid_until'] && $c['paid_until'] >= $today ? (string) $c['paid_until'] : date('Y-m-d', strtotime('-1 day'));
    $until = care_add_months($from, $c['cycle'] === 'yearly' ? 12 : 1);
    q_exec("UPDATE {care} SET paid_until = ?, status = 'active', log = ? WHERE id = ?",
        [$until, care_log($c, 'befizetés, ' . care_price_text((int) $c['price_net'], $c['cycle']) . ', érvényes: ' . $until), $id]);
    return $until;
}

// Felmondás: a már kifizetett időszak (havinál a megkezdett hónap, évesnél az év) végéig szolgáltatunk.
function care_cancel(int $id): string {
    $c = care_get($id);
    $end = $c['paid_until'] && $c['paid_until'] >= date('Y-m-d') ? (string) $c['paid_until'] : date('Y-m-d');
    q_exec("UPDATE {care} SET status = 'cancelled', log = ? WHERE id = ?", [care_log($c, "felmondva, utolsó nap: $end"), $id]);
    $sent = send_app_email(mail_cfg(), (string) $c['email'], 'Felmondás visszaigazolása – weboldal-karbantartás',
        "Kedves {$c['contact_name']}!\n\nMegkaptuk a(z) {$c['website']} karbantartásának (" . care_title($c) . ") felmondását.\n"
        . 'A szolgáltatás utolsó napja: ' . date('Y. m. d.', strtotime($end)) . ". Utána nem küldünk több díjbekérőt.\n\nKöszönjük, hogy velünk dolgoztál!\n\nmy-ai.hu");
    if (!$sent) error_log('[karbantartás] a felmondás visszaigazolása nem ment ki: #' . $id);
    return $end;
}

// Napi kör: emlékeztető (havi: 7 és 1, éves: 30 és 7 nappal a lejárat előtt) és lejárati értesítés.
// Egy időszakra egy fajta levél csak egyszer megy ki (notice oszlop).
function run_care(string $today): array {
    $stats = ['reminders' => 0, 'expired' => 0, 'failed' => 0];
    db()->query(sql_tables(CARE_SQL)); // frissítés után, az első API-hívás előtt még nincs tábla
    $o = get_options();
    $pay = trim((string) $o['payment_info']);
    foreach (q_all("SELECT * FROM {care} WHERE status = 'active' AND paid_until IS NOT NULL") as $c) {
        $yearly = $c['cycle'] === 'yearly';
        $left = (int) round((strtotime($c['paid_until'] . ' 12:00') - strtotime("$today 12:00")) / 86400);
        $kind = $left < 0 ? 'expired' : (in_array($left, $yearly ? [30, 7] : [7, 1], true) ? "remind$left" : null);
        if ($kind === null || $c['notice'] === "$kind:{$c['paid_until']}") continue;
        $until = date('Y. m. d.', strtotime($c['paid_until']));
        $next = care_price_text((int) $c['price_net'], $c['cycle']);
        $payText = $pay !== '' ? "\n\nFizetési információ:\n$pay" : "\n\nA díjbekérőt emailben küldjük.";
        if ($kind === 'expired') {
            $subject = 'Lejárt a weboldalad karbantartása';
            $body = "A(z) {$c['website']} karbantartási előfizetése $until napon lejárt, ezért a karbantartás szünetel.\nA folytatáshoz a következő időszak díja: $next.$payText";
        } else {
            $subject = "A weboldalad karbantartása $left nap múlva lejár";
            $body = "A(z) {$c['website']} karbantartása (" . care_title($c) . ") $until napig van kifizetve.\nA következő időszak díja: $next.$payText"
                . ($yearly ? "\n\nAz éves előfizetés magától nem újul meg. Ha havi díjra váltanál, vagy nem folytatnád, válaszolj erre a levélre." : '');
        }
        $ok = send_app_email(mail_cfg(), (string) $c['email'], $subject, "Kedves {$c['contact_name']}!\n\n$body\n\nKérdés esetén írj: " . ($o['admin_email'] ?: 'info@my-ai.hu') . "\n\nmy-ai.hu");
        if (!$ok) { $stats['failed']++; continue; }
        q_exec('UPDATE {care} SET notice = ? WHERE id = ?', ["$kind:{$c['paid_until']}", (int) $c['id']]);
        $stats[$kind === 'expired' ? 'expired' : 'reminders']++;
        notify_admin(($kind === 'expired' ? 'Karbantartás lejárt: ' : "Karbantartás lejár $left nap múlva: ") . $c['name'],
            "Ügyfél: {$c['name']} ({$c['website']})\n" . care_title($c) . "\nÉrvényes: $until\nKapcsolattartó: {$c['contact_name']} <{$c['email']}>, {$c['phone']}\n\nAdmin: " . app_base_url() . '/admin/#karbantartas');
    }
    return $stats;
}
