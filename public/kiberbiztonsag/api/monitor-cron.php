<?php
// Domain-figyelés napi köre: GET ?key=… (kiber_cron_key(), a GitHub Actions hívja:
// .github/workflows/kiber-figyeles-cron.yml). Egy hívás legfeljebb néhány esedékes domaint
// vizsgál (a PHP futási idő miatt); a válasz "remaining" mezője szerint a hívó addig ismétli,
// amíg el nem fogy. Minden megerősített figyelés hetente egyszer kerül sorra.
//
// Első ellenőrzés: kiinduló állapot + „elindult” levél. Utána: ha valami romlott vagy az MX/SPF/
// DMARC megváltozott, figyelmeztető levél (egy második vizsgálat után, hogy egy átmeneti
// DNS-hiba ne okozzon téves riasztást); különben 30 naponként egy rövid összefoglaló.
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');
date_default_timezone_set('Europe/Budapest');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

require dirname(__DIR__, 2) . '/_inc/kiber-lib.php';

const MON_BATCH = 3;            // domain / hívás
const MON_INTERVAL_HOURS = 160; // ~hetente (a napi futás csúszhat, ezért kicsit kevesebb, mint 168)

function out(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

try {
    if (!hash_equals(kiber_cron_key(), (string) ($_GET['key'] ?? ''))) out(403, ['error' => 'Hibás kulcs.']);
    set_time_limit(170);

    // A meg nem erősített, 30 napnál régebbi kérések törlése.
    kiber_q("DELETE FROM {monitors} WHERE confirmed_at IS NULL AND created_at < NOW() - INTERVAL 30 DAY")->close();

    $due = "confirmed_at IS NOT NULL AND stopped_at IS NULL AND (last_check_at IS NULL OR last_check_at < NOW() - INTERVAL " . MON_INTERVAL_HOURS . " HOUR)";
    $rows = kiber_all("SELECT id, email, domain, token, last_snapshot, last_summary_at FROM {monitors} WHERE $due ORDER BY last_check_at IS NOT NULL, last_check_at LIMIT " . MON_BATCH);
    $stat = ['checked' => 0, 'started' => 0, 'alerts' => 0, 'summaries' => 0, 'failed' => 0, 'errors' => []];
    $notify = (string) (kiber_config()['notify'] ?? 'info@my-ai.hu');

    foreach ($rows as $m) {
        // Lefoglalás: egy párhuzamos hívás ne vegye elő ugyanezt.
        $st = kiber_q("UPDATE {monitors} SET last_check_at = NOW() WHERE id = ? AND ($due)", [(int) $m['id']]);
        $claimed = $st->affected_rows === 1;
        $st->close();
        if (!$claimed) continue;

        $stat['checked']++;
        $res = dc_run($m['domain']);
        $snap = kiber_mon_snapshot($res);
        $old = $m['last_snapshot'] ? json_decode((string) $m['last_snapshot'], true) : null;
        $kind = null;
        $diff = ['worse' => [], 'better' => []];

        if (!is_array($old)) {
            $kind = 'start';
        } else {
            $diff = kiber_mon_diff($old, $snap, $res);
            if ($diff['worse']) {
                sleep(5); // megerősítés egy második vizsgálattal
                $res2 = dc_run($m['domain']);
                $snap2 = kiber_mon_snapshot($res2);
                $diff2 = kiber_mon_diff($old, $snap2, $res2);
                [$res, $snap, $diff] = [$res2, $snap2, $diff2];
            }
            if ($diff['worse']) $kind = 'alert';
            elseif (!$m['last_summary_at'] || strtotime((string) $m['last_summary_at']) < time() - 30 * 86400) $kind = 'summary';
        }

        $ok = true;
        if ($kind !== null) {
            $stopUrl = kiber_site_url() . '/kiberbiztonsag/figyeles/?a=leallitas&t=' . $m['token'];
            [$subject, $body] = kiber_mon_mail($kind, $m, $res, $diff, $stopUrl);
            $ok = kiber_mail($m['email'], $subject, $body, $notify);
            if ($ok) $stat[$kind === 'start' ? 'started' : ($kind === 'alert' ? 'alerts' : 'summaries')]++;
            else { $stat['failed']++; $stat['errors'][] = 'levél: ' . $m['domain']; }
            // Nekünk is szólunk a riasztásról: ilyenkor a legvalószínűbb, hogy segítség kell.
            if ($ok && $kind === 'alert' && $notify !== '') {
                kiber_mail($notify, "Figyelés riasztás: {$m['domain']} ({$m['email']})",
                    "A domain-figyelés változást talált, az ügyfél levelet kapott róla.\n\nE-mail: {$m['email']}\nDomain: {$m['domain']}\nPontszám: " . ($res['score'] ?? '–') . "/100\n\n- " . implode("\n- ", $diff['worse']) . "\n", $m['email']);
            }
        }

        // Ha a levél nem ment ki, a régi állapot marad, és kb. egy nap múlva újra próbálkozunk.
        if ($ok) {
            kiber_q("UPDATE {monitors} SET last_score = ?, last_snapshot = ?, checks = checks + 1,
                     alerts = alerts + ?, last_alert_at = IF(? = 1, NOW(), last_alert_at),
                     last_summary_at = IF(? = 1, NOW(), last_summary_at) WHERE id = ?", [
                $res['score'], json_encode($snap, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
                $kind === 'alert' ? 1 : 0, $kind === 'alert' ? 1 : 0, ($kind === 'start' || $kind === 'summary') ? 1 : 0, (int) $m['id'],
            ])->close();
        } else {
            // kb. egy nap múlva újra esedékes (nem még ebben a körben: az végtelen ismétlés lenne)
            kiber_q("UPDATE {monitors} SET last_check_at = NOW() - INTERVAL " . (MON_INTERVAL_HOURS - 20) . " HOUR WHERE id = ?", [(int) $m['id']])->close();
        }
    }

    $stat['remaining'] = (int) (kiber_all("SELECT COUNT(*) AS n FROM {monitors} WHERE $due")[0]['n'] ?? 0);
    $stat['active'] = (int) (kiber_all("SELECT COUNT(*) AS n FROM {monitors} WHERE confirmed_at IS NOT NULL AND stopped_at IS NULL")[0]['n'] ?? 0);
    out(200, $stat);
} catch (KiberError $e) {
    out($e->status, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('[kiberbiztonsag] monitor-cron: ' . $e->getMessage());
    out(500, ['error' => 'Váratlan hiba.']);
}
