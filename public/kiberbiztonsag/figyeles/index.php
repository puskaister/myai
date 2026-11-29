<?php
// Domain-figyelés: ?a=megerosites (indítás) és ?a=leallitas (leállítás / törlés) a levelek linkjeiből.
// Megnyitásra csak egy gomb jelenik meg, a művelet POST-ra történik (a levelezők linkellenőrzői
// így nem indítanak és nem állítanak le semmit). E-mail-címenként egyszerre egy domain figyelhető:
// egy új megerősítése a korábbit leállítja.
declare(strict_types=1);

require dirname(__DIR__, 2) . '/_inc/layout.php';
require dirname(__DIR__, 2) . '/_inc/kiber-lib.php';

header('X-Robots-Tag: noindex');
$token = preg_replace('/[^0-9a-f]/', '', (string) ($_REQUEST['t'] ?? ''));
$action = (string) ($_REQUEST['a'] ?? '');
$msg = null; $err = null; $mon = null;

try {
    if (strlen($token) === 32) {
        $mon = kiber_all("SELECT id, email, domain, confirmed_at, stopped_at FROM {monitors} WHERE token = ?", [$token])[0] ?? null;
    }
    if (!$mon) {
        $err = 'Ez a link érvénytelen vagy már nem él. Ha segítség kell, írj nekünk: ' . SITE['email'];
    } elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $do = (string) ($_POST['do'] ?? '');
        if ($do === 'confirm') {
            kiber_q("UPDATE {monitors} SET confirmed_at = COALESCE(confirmed_at, NOW()), stopped_at = NULL WHERE id = ?", [(int) $mon['id']])->close();
            kiber_q("UPDATE {monitors} SET stopped_at = NOW() WHERE email = ? AND id <> ? AND stopped_at IS NULL AND confirmed_at IS NOT NULL", [$mon['email'], (int) $mon['id']])->close();
            $msg = "Elindítottuk a(z) {$mon['domain']} figyelését. 24 órán belül megkapod az első állapotjelentést, utána hetente ellenőrizzük, és szólunk, ha valami romlik.";
        } elseif ($do === 'stop') {
            kiber_q("UPDATE {monitors} SET stopped_at = NOW() WHERE id = ?", [(int) $mon['id']])->close();
            $msg = "Leállítottuk a(z) {$mon['domain']} figyelését. Több ilyen levelet nem küldünk.";
        } elseif ($do === 'delete') {
            kiber_q("DELETE FROM {monitors} WHERE email = ?", [$mon['email']])->close();
            $msg = 'Leállítottuk a figyelést, és töröltük a címedhez tartozó figyelési adatokat. (A gyorsellenőrzés eredményeit a teendőlista-levél alján lévő linkkel törölheted.)';
            $mon = null;
        }
    }
} catch (KiberError $e) {
    $err = $e->getMessage();
}

page_start('Domain-figyelés – my-ai.hu', 'A domain-figyelés indítása és leállítása.', 'kiberbiztonsag');
?>
  <section class="page-head">
    <div class="wrap">
      <span class="eyebrow">Kiberbiztonság</span>
      <h1><?= $action === 'megerosites' ? 'Domain-figyelés indítása' : 'Domain-figyelés leállítása' ?></h1>
    </div>
  </section>
  <section style="padding-top:8px">
    <div class="wrap" style="max-width:640px">
      <div class="card form">
<?php if ($err !== null): ?>
        <p class="order-msg alert"><?= e($err) ?></p>
<?php elseif ($msg !== null): ?>
        <p class="order-msg ok"><?= e($msg) ?></p>
        <p><a href="/kiberbiztonsag/">Vissza a kiberbiztonsági oldalra →</a></p>
<?php elseif ($action === 'megerosites'): ?>
        <p>Elindítod a(z) <b><?= e($mon['domain']) ?></b> domain ingyenes heti figyelését? Az értesítéseket a(z) <b><?= e($mon['email']) ?></b> címre küldjük.</p>
        <p class="kb-muted" style="color:var(--muted)">Csak nyilvános adatokat nézünk (DNS-rekordok, tanúsítvány, a weboldal fejlécei), ugyanazt, mint a gyorsellenőrzés. E-mail-címenként egy domain figyelhető.</p>
        <form method="post"><input type="hidden" name="t" value="<?= e($token) ?>"><input type="hidden" name="a" value="megerosites"><input type="hidden" name="do" value="confirm">
          <button class="btn btn-primary" type="submit">Igen, indítsátok el</button></form>
<?php else: ?>
        <p>A(z) <b><?= e($mon['domain']) ?></b> figyelése <?= $mon['stopped_at'] ? 'már le van állítva' : ($mon['confirmed_at'] ? 'jelenleg aktív' : 'még nincs elindítva') ?>. Mit szeretnél?</p>
<?php if (!$mon['stopped_at'] && $mon['confirmed_at']): ?>
        <form method="post"><input type="hidden" name="t" value="<?= e($token) ?>"><input type="hidden" name="a" value="leallitas"><input type="hidden" name="do" value="stop">
          <button class="btn btn-primary" type="submit">Leállítom a figyelést</button></form>
<?php endif; ?>
        <form method="post" onsubmit="return confirm('Biztosan törlöd a figyelési adataidat?')"><input type="hidden" name="t" value="<?= e($token) ?>"><input type="hidden" name="a" value="leallitas"><input type="hidden" name="do" value="delete">
          <button class="btn btn-ghost" type="submit">Leállítás és a figyelési adatok törlése</button></form>
<?php endif; ?>
      </div>
    </div>
  </section>
<?php
page_end();
