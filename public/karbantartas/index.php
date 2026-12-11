<?php
// Weboldal-karbantartás (my-ai.hu/karbantartas/): mit veszít, akinek nincs, három csomag,
// havi vagy éves előfizetés, megrendelő űrlap (az /ugyintezes/ app API-jára: care/order).
// Az árak az apps/ugyintezes/api/lib/care.php-val és az ÁSZF 15. pontjával egyezzenek.
declare(strict_types=1);
require dirname(__DIR__) . '/_inc/layout.php';

$plans = [
    'alap' => ['Alap', 20000, 'Bemutatkozó oldalnak', 1, '', ['Heti biztonsági mentés', 'Havi frissítés', 'Elérhetőség, tanúsítvány és domainlejárat figyelése', 'Válasz 2 munkanapon belül']],
    'uzlet' => ['Üzlet', 35000, 'Webshopnak, időpontfoglalós oldalnak', 2, 'Az Alap csomag, és még:', ['Napi mentés, heti frissítés', 'Űrlap, rendelés és foglalás havi próbája', 'Havi rövid jelentés', 'Válasz 1 munkanapon belül']],
    'premium' => ['Prémium', 60000, 'Ha az oldal kiesése bevételkiesés', 5, 'Az Üzlet csomag, és még:', ['Havi biztonsági ellenőrzés', 'Negyedéves próba-visszaállítás mentésből', 'Negyedéves egyeztetés a fejlesztésekről', 'Hibánál válasz 4 munkaórán belül']],
];
$ft = fn (int $n): string => number_format($n, 0, ',', ' ') . ' Ft';
$gross = fn (int $n): string => $ft((int) round($n * 1.27));

// cím, mi vész el, mit teszünk mi, melyik csomagban
$losses = [
    ['Leáll az oldal, és nem tudsz róla', 'Az érdeklődő hibaüzenetet lát, és a konkurenciát hívja. Te akkor tudod meg, amikor valaki végre szól.', 'Figyeljük az elérhetőséget, és ha baj van, intézkedünk.', 'Mindegyik csomagban'],
    ['Nincs miből visszaállítani', 'Egy hibás frissítés vagy szerverhiba után elveszhetnek a szövegek, a képek és a rendelések. Kezdheted elölről.', 'Rendszeresen mentünk, így van mihez visszanyúlni.', 'Hetente, Üzlettől naponta'],
    ['Feltörik az elavult rendszert', 'Idegen reklámok, vírusfigyelmeztetés a böngészőben, eltűnés a Google találatai közül.', 'Telepítjük a frissítéseket, mielőtt a rést kihasználnák.', 'Mindegyik csomagban'],
    ['Lejár a domain vagy a tanúsítvány', '„A kapcsolat nem biztonságos” felirat fogadja a vevőt, lejárt domainnél pedig a céges levelezés is megállhat.', 'Figyeljük a lejáratokat, és időben szólunk.', 'Mindegyik csomagban'],
    ['Csendben elromlik az űrlap', 'Az oldal szép, csak az ajánlatkérés, a rendelés vagy a foglalás nem ér célba. Hetekig azt hiszed, nincs érdeklődő.', 'Havonta végigpróbáljuk, ahogy egy vevő tenné.', 'Üzlet és Prémium'],
    ['Kikerülnek az ügyféladatok', 'Az adatvédelmi incidenst a GDPR szerint főszabályként 72 órán belül be kell jelenteni. Bírság és elvesztett bizalom járhat vele.', 'Havi biztonsági ellenőrzéssel keressük a gyenge pontokat.', 'Prémium'],
];

page_start(
    'Weboldal-karbantartás havi 20 000 Ft + ÁFA-tól | my-ai.hu',
    'Biztonsági mentés, frissítés, figyelés és kisebb módosítások havi vagy éves előfizetéssel. Nézd meg, mennyibe kerül, ha leáll a weboldalad, és rendeld meg online.',
    'karbantartas',
    ['title' => 'Weboldal-karbantartás – my-ai.hu', 'jsonld' => [breadcrumb_schema([['Termékeink', '/termekek/'], ['Weboldal-karbantartás', '/karbantartas/']])]]
);
?>
  <section class="care-hero">
    <div class="wrap">
      <div>
        <h1>Mennyibe kerül, ha leáll a weboldalad?</h1>
        <p>Karbantartás nélkül előbb-utóbb kiderül, és általában a legrosszabbkor. Mi mentjük, frissítjük és figyeljük az oldaladat, mielőtt baj lenne.</p>
        <div class="cta">
          <a class="btn" href="#csomagok">Csomagok 20 000 Ft-tól</a>
          <a class="btn care-ghost" href="#vesztesegek">Mit kockáztatsz?</a>
        </div>
      </div>
      <div class="care-calc">
        <label for="calc-rev">A weboldal havi bevétele <output id="calc-rev-out">600 000 Ft</output></label>
        <input id="calc-rev" type="range" min="100000" max="5000000" step="50000" value="600000">
        <label for="calc-days">Ennyi napig nem működik <output id="calc-days-out">3 nap</output></label>
        <input id="calc-days" type="range" min="1" max="14" value="3">
        <p class="care-loss" aria-live="polite"><b id="calc-loss">60 000 Ft</b> kiesett bevétel</p>
        <p class="care-vs">Ennyiből <strong id="calc-months">3 hónapig</strong> futna az Alap csomag nettó díja.</p>
        <small>Becslés: havi bevétel / 30 nap × leállás. A javítás ára és az elveszett vevők ezen felül jönnek.</small>
      </div>
    </div>
  </section>

  <section id="vesztesegek">
    <div class="wrap">
      <div class="center">
        <h2>Amit karbantartás nélkül elveszíthetsz</h2>
        <p class="lead">Hat gyakori baj. Egyik sem látványos, amíg meg nem történik.</p>
      </div>
      <div class="grid three">
        <?php foreach ($losses as [$t, $lose, $we, $in]): ?>
        <article class="card care-risk">
          <h3><?= e($t) ?></h3>
          <p><?= e($lose) ?></p>
          <p class="care-fix"><b>Velünk:</b> <?= e($we) ?> <span><?= e($in) ?></span></p>
        </article>
        <?php endforeach; ?>
      </div>
      <p class="meta center">A karbantartás a kockázatot csökkenti, teljesen kizárni senki sem tudja. De friss mentéssel és gyors segítséggel sokkal hamarabb túl vagy a bajon.</p>
    </div>
  </section>

  <section id="csomagok" class="soft">
    <div class="wrap">
      <div class="center">
        <h2>Válaszd ki a csomagodat</h2>
        <p class="lead">Éves előfizetésnél 12 hónapot kapsz 10 havi díjért.</p>
        <div class="care-switch" role="group" aria-label="Havi vagy éves előfizetés">
          <button type="button" data-cycle="monthly" aria-pressed="true">Havi</button>
          <button type="button" data-cycle="yearly" aria-pressed="false">Éves <span>2 hónap ajándék</span></button>
        </div>
      </div>
      <div class="care-plans">
        <?php foreach ($plans as $id => [$name, $net, $who, $hours, $plus, $items]): ?>
        <article class="care-plan<?= $id === 'uzlet' ? ' is-top' : '' ?>">
          <h3><?= e($name) ?><?php if ($id === 'uzlet'): ?> <span class="care-tag">Ajánlott</span><?php endif; ?></h3>
          <p class="care-who"><?= e($who) ?></p>
          <div class="care-m"><b class="care-price"><?= $ft($net) ?></b><span>+ ÁFA / hó (bruttó <?= $gross($net) ?>)</span></div>
          <div class="care-y"><b class="care-price"><?= $ft($net * 10) ?></b><span>+ ÁFA / év (bruttó <?= $gross($net * 10) ?>)</span></div>
          <div class="care-hours" aria-hidden="true"><?php for ($i = 1; $i <= 5; $i++): ?><i<?= $i <= $hours ? ' class="on"' : '' ?>></i><?php endfor; ?></div>
          <strong class="care-h">Havi <?= $hours ?> óra módosítás</strong>
          <ul>
            <?php if ($plus !== ''): ?><li class="plus"><?= e($plus) ?></li><?php endif; ?>
            <?php foreach ($items as $it): ?><li><?= e($it) ?></li><?php endforeach; ?>
          </ul>
          <a class="btn <?= $id === 'uzlet' ? 'care-cta-top' : 'btn-primary' ?>" href="#megrendeles" data-plan="<?= $id ?>"><?= e($name) ?> megrendelése</a>
        </article>
        <?php endforeach; ?>
      </div>
      <div class="care-know">
        <div><h3>Mire jó az óra?</h3><p>Szöveg- és képcsere, új ár vagy nyitvatartás, új termék, új aloldal, kisebb javítás. A fel nem használt idő a hónap végén elvész. A csomagon felüli munka eseti díja 15 000 Ft + ÁFA / megkezdett óra (bruttó 19 050 Ft), előre egyeztetett árajánlattal.</p></div>
        <div><h3>Felmondás</h3><p>A havi előfizetés bármikor felmondható, a megkezdett hónap végére. Az éves a 12 hónap lejártával ér véget, és magától nem újul meg.</p></div>
        <div><h3>Mi nincs benne?</h3><p>A tárhely, a domain és a fizetős bővítmények díja, valamint a nagyobb fejlesztés. Arra külön árajánlatot adunk.</p></div>
      </div>
    </div>
  </section>

  <section id="megrendeles">
    <div class="wrap care-order">
      <div>
        <h2>Megrendelés</h2>
        <p class="lead" style="margin-top:12px">Most nem kell fizetned. Előbb megnézzük az oldaladat.</p>
        <ol class="steps-list">
          <li>Elküldöd a megrendelést, és emailben visszaigazoljuk.</li>
          <li>Átnézzük a weboldalt, és elküldjük a díjbekérőt.</li>
          <li>A díj beérkezése után egyeztetjük a hozzáféréseket, elkészítjük az első mentést, és indul a karbantartás.</li>
        </ol>
        <p class="meta">A szolgáltatást vállalkozásoknak és szervezeteknek nyújtjuk. Kérdésed van? <a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a>, <a href="tel:+36305845937"><?= e(SITE['phone']) ?></a></p>
      </div>
      <form class="card form" id="care-form" novalidate>
        <fieldset class="care-pick">
          <legend>Csomag</legend>
          <?php foreach ($plans as $id => [$name]): ?>
          <label><input type="radio" name="plan" value="<?= $id ?>"<?= $id === 'uzlet' ? ' checked' : '' ?>><span><?= e($name) ?></span></label>
          <?php endforeach; ?>
        </fieldset>
        <fieldset class="care-pick">
          <legend>Előfizetés</legend>
          <label><input type="radio" name="cycle" value="monthly" checked><span>Havi</span></label>
          <label><input type="radio" name="cycle" value="yearly"><span>Éves</span></label>
        </fieldset>
        <p class="care-sum" aria-live="polite"><b id="sum-price">35 000 Ft + ÁFA / hó</b><span id="sum-note">bruttó 44 450 Ft, havonta előre. Felmondható a megkezdett hónap végére.</span><span style="display:block;margin-top:6px">Eseti díj: 15 000 Ft + ÁFA / megkezdett óra</span></p>
        <div class="grid two" style="margin-top:0;gap:12px">
          <label>Cég / vállalkozás neve *<input name="company" required maxlength="150" autocomplete="organization"></label>
          <label>Kapcsolattartó neve *<input name="contact_name" required maxlength="120" autocomplete="name"></label>
          <label>Email *<input name="email" type="email" required maxlength="190" autocomplete="email"></label>
          <label>Telefon<input name="phone" type="tel" maxlength="60" autocomplete="tel"></label>
        </div>
        <label>A karbantartandó weboldal címe *<input name="website" required maxlength="255" inputmode="url" placeholder="cegem.hu"></label>
        <div class="grid two" style="margin-top:0;gap:12px">
          <label>Számlázási név (ha más)<input name="billing_name" maxlength="150"></label>
          <label>Adószám<input name="tax_number" maxlength="40"></label>
        </div>
        <label>Számlázási cím *<input name="billing_address" required maxlength="255" autocomplete="street-address"></label>
        <label>Üzenet (nem kötelező)<textarea name="message" rows="3" maxlength="3000" placeholder="pl. WordPress oldal, most lassú. Jelszót ide ne írj."></textarea></label>
        <input name="website_url_hp" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
        <label style="display:flex;gap:10px;align-items:flex-start;font-weight:500">
          <input type="checkbox" name="accept" style="width:20px;height:20px;margin-top:3px">
          <span>Az <a href="/aszf/#karbantartas" target="_blank">ÁSZF-et</a> elfogadom, az <a href="/adatkezeles/" target="_blank">adatkezelési tájékoztatót</a> megismertem. Tudomásul veszem, hogy a megrendelés fizetési kötelezettséggel jár.</span>
        </label>
        <p class="order-msg" role="status" style="margin:0"></p>
        <button class="btn btn-primary" type="submit">Előfizetés megrendelése</button>
      </form>
    </div>
  </section>

  <script>
  (function () {
    var NET = <?= json_encode(array_map(fn ($p) => $p[1], $plans)) ?>;
    var $ = function (id) { return document.getElementById(id); };
    var ft = function (n) { return String(Math.round(n)).replace(/\B(?=(\d{3})+$)/g, ' ') + ' Ft'; };

    // kalkulátor
    function calc() {
      var rev = Number($('calc-rev').value), days = Number($('calc-days').value), loss = Math.round(rev / 30 * days / 1000) * 1000;
      $('calc-rev-out').textContent = ft(rev);
      $('calc-days-out').textContent = days + ' nap';
      $('calc-loss').textContent = ft(loss);
      var m = Math.floor(loss / NET.alap);
      $('calc-months').textContent = m < 1 ? 'nem egészen 1 hónapig' : m + ' hónapig';
    }
    $('calc-rev').addEventListener('input', calc);
    $('calc-days').addEventListener('input', calc);
    calc();

    // csomag és időszak: a kártyák, a kapcsoló és az űrlap együtt mozognak
    var form = $('care-form'), packs = $('csomagok');
    function sync() {
      var yearly = form.elements.cycle.value === 'yearly', net = NET[form.elements.plan.value] * (yearly ? 10 : 1);
      packs.classList.toggle('yearly', yearly);
      packs.querySelectorAll('[data-cycle]').forEach(function (b) { b.setAttribute('aria-pressed', String((b.dataset.cycle === 'yearly') === yearly)); });
      $('sum-price').textContent = ft(net) + ' + ÁFA / ' + (yearly ? 'év' : 'hó');
      $('sum-note').textContent = 'bruttó ' + ft(net * 1.27) + (yearly ? ', egy évre előre. A 12 hónap lejártáig nem mondható fel.' : ', havonta előre. Felmondható a megkezdett hónap végére.');
    }
    form.addEventListener('change', sync);
    packs.addEventListener('click', function (e) {
      var b = e.target.closest('[data-cycle]'), p = e.target.closest('[data-plan]');
      if (b) form.elements.cycle.value = b.dataset.cycle;
      if (p) form.elements.plan.value = p.dataset.plan;
      if (b || p) sync();
    });
    sync();

    // megrendelés
    var msg = form.querySelector('.order-msg'), btn = form.querySelector('button[type=submit]');
    function show(cls, text) { msg.className = 'order-msg ' + cls; msg.textContent = text; }
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var data = {};
      new FormData(form).forEach(function (v, k) { data[k] = v; });
      data.accept = form.elements.accept.checked;
      form.querySelectorAll('[aria-invalid]').forEach(function (i) { i.removeAttribute('aria-invalid'); });
      show('', 'Küldés…');
      btn.disabled = true;
      fetch('/ugyintezes/api/?r=care/order', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' }, body: JSON.stringify(data) })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
          btn.disabled = false;
          if (res.ok) {
            form.reset(); sync();
            show('ok', 'Köszönjük, megkaptuk a megrendelést! A visszaigazolást elküldtük emailben, és hamarosan jelentkezünk.');
            return;
          }
          show('alert', (res.j && res.j.error) || 'Nem sikerült elküldeni. Kérjük, próbáld újra, vagy írj az info@my-ai.hu címre.');
          var first = res.j && res.j.fields && form.elements[Object.keys(res.j.fields)[0]];
          if (first && first.focus) { first.setAttribute('aria-invalid', 'true'); first.focus(); }
        })
        .catch(function () { btn.disabled = false; show('alert', 'Nem sikerült elérni a szervert. Próbáld újra, vagy írj az info@my-ai.hu címre.'); });
    });
  })();
  </script>
<?php
page_end();
