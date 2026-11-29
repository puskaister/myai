<?php
// A kiberbiztonsági oldalak belső menüje (a fő menü alatt): Áttekintés · Gyorsellenőrzés ·
// Domain-figyelés · Hamis számla figyelő · Beállítjuk helyetted · Blog. Stílus: kiberbiztonsag/assets/kiber.css (.kb-subnav).
declare(strict_types=1);

function kiber_subnav(string $active): void {
    $items = [
        'attekintes'      => ['/kiberbiztonsag/', 'Áttekintés', false],
        'gyorsellenorzes' => ['/kiberbiztonsag/gyorsellenorzes/', 'Gyorsellenőrzés', true],
        'domain-figyeles' => ['/kiberbiztonsag/domain-figyeles/', 'Domain-figyelés', true],
        'szamla-figyelo'  => ['/kiberbiztonsag/szamla-figyelo/', 'Hamis számla figyelő', true],
        'szolgaltatas'    => ['/kiberbiztonsag/#szolgaltatas', 'Beállítjuk helyetted', false],
        'blog'            => ['/kiberbiztonsag/blog/', 'Blog', false],
    ]; ?>
  <nav class="kb-subnav" aria-label="Kiberbiztonság">
    <div class="wrap">
      <?php foreach ($items as $key => [$href, $label, $free]): ?>
        <a href="<?= e($href) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $free ? ' <small>ingyenes</small>' : '' ?></a>
      <?php endforeach; ?>
    </div>
  </nav>
<?php
}
