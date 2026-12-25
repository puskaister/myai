<?php
// Időszakos válaszok a beépített tudásbázisokban: egy téma "akcio" mezője
// ({"ig": "ÉÉÉÉ-HH-NN", "answer": "..."}) a megadott napig (bezárólag) felváltja a rendes választ,
// utána magától az "answer" látszik.
declare(strict_types=1);

function kb_for_date(string $json, string $today): string
{
    $kb = json_decode($json, true);
    if (!is_array($kb) || !isset($kb['temak']) || !is_array($kb['temak'])) return $json;
    foreach ($kb['temak'] as &$t) {
        if (!isset($t['akcio'])) continue;
        if ($today <= (string) $t['akcio']['ig']) $t['answer'] = $t['akcio']['answer'];
        unset($t['akcio']);
    }
    unset($t);
    return json_encode($kb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
