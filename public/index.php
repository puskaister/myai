<?php
// my-ai.hu főoldal: bemutatkozás, három kapu (Termékeink, Ingyenes, Kiberbiztonság), kiemelt
// termékek, kiberbiztonsági sáv, „Hogyan működik”, kapcsolat. A közös fejléc, menü, lábléc és
// stílus: _inc/layout.php és assets/site.css; a termékek adatai: _inc/apps.php.
// Az egyedi fejlesztés saját oldalra költözött (/fejlesztes/).
declare(strict_types=1);

require __DIR__ . '/_inc/layout.php';

page_start(
    'my-ai.hu – Appok és kiberbiztonság kisvállalkozásoknak',
    'Kész appok a vállalkozásod arculatával (időpontfoglaló, tanítható chatbot, Followup), ingyenes eszközök és ingyenes kiberbiztonsági gyorsellenőrzés. Telefonon és weben, informatikus nélkül is.',
    '',
    ['title' => 'my-ai.hu – Appok és kiberbiztonság kisvállalkozásoknak', 'description' => 'Kész appok, ingyenes eszközök és kiberbiztonsági gyorsellenőrzés kisvállalkozásoknak.']
);
?>
  <script>
    // A régi főoldali horgonyok az új oldalakra visznek (korábbi linkek, posztok).
    (function () {
      var go = { '#fejlesztes': '/fejlesztes/', '#appok': '/termekek/' }[location.hash];
      if (go) location.replace(go);
    })();
  </script>

  <section class="hero">
    <div class="wrap">
      <div>
        <span class="eyebrow">Web- és appfejlesztés 1999 óta</span>
        <h1>Appok és kiberbiztonság <span class="grad">kisvállalkozásoknak.</span></h1>
        <p class="lead">Kész appok a te arculatoddal, ingyenes eszközök, és egy ingyenes kiberbiztonsági gyorsellenőrzés. Telefonon és weben, informatikus nélkül is.</p>
        <div class="cta">
          <a class="btn btn-primary" href="/termekek/">Termékeink →</a>
          <a class="btn btn-ghost" href="/kiberbiztonsag/gyorsellenorzes/">Ingyenes gyorsellenőrzés</a>
        </div>
      </div>
      <div class="since-card" aria-label="Amit nálunk találsz">
        <ul class="since-list home-doors">
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg><a href="/termekek/"><b>Kész appok</b>időpontfoglaló, tanítható chatbot, Followup</a></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12v9H4v-9"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 010-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 000-5C13 2 12 7 12 7z"/></svg><a href="/ingyenes/"><b>Ingyenes eszközök</b>Évfordulók, Bevásárlólista, Látogatószámláló</a></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/><path d="M9 12l2 2 4-4"/></svg><a href="/kiberbiztonsag/"><b>Kiberbiztonság</b>gyorsellenőrzés és heti domain-figyelés, ingyen</a></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/></svg><a href="/fejlesztes/"><b>Egyedi fejlesztés</b>weboldal, app, üzleti rendszer, rövid határidővel</a></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="soft">
    <div class="wrap">
      <div class="center">
        <span class="eyebrow">Merre tovább?</span>
        <h2>Három út, válaszd ki a tiédet</h2>
      </div>
      <div class="grid three">
        <a class="card door" href="/termekek/">
          <span class="badge">Vállalkozásoknak</span>
          <h3>Termékeink</h3>
          <p>Időpontfoglaló, tanítható chatbot, Followup: kész megoldások a te arculatoddal, beállítással együtt.</p>
          <span class="door-more">29 990 Ft-tól · Megnézem →</span>
        </a>
        <a class="card door" href="/ingyenes/">
          <span class="badge">Ingyenes</span>
          <h3>Ingyenes eszközök</h3>
          <p>Letölthető appok a saját tárhelyedre, valamint a kiberbiztonsági gyorsellenőrzés és a heti domain-figyelés.</p>
          <span class="door-more">5 eszköz · Megnézem →</span>
        </a>
        <a class="card door" href="/kiberbiztonsag/">
          <span class="badge">Kiberbiztonság</span>
          <h3>Mennyire védett a céged?</h3>
          <p>10 perces ellenőrzés pontszámmal és teendőlistával, utána heti figyelés. Informatikus nélkül is.</p>
          <span class="door-more">Ingyenes · Elkezdem →</span>
        </a>
      </div>
    </div>
  </section>

  <section id="kiemelt">
    <div class="wrap">
      <div class="section-head">
        <h2>Kiemelt termékek</h2>
        <p>a legnépszerűbbek</p>
        <a href="/termekek/">Összes termék →</a>
      </div>
<?php apps_grid(null, ['gumiszerviz', 'tanithato-chatbot', 'followup']); ?>
    </div>
  </section>

  <section style="padding-top:0">
    <div class="wrap">
      <div class="kb-band">
        <div>
          <span class="eyebrow">Kiberbiztonság kiscégeknek</span>
          <h2>Mennyire védett a vállalkozásod?</h2>
          <p>15 kérdés és a céges domain automatikus vizsgálata. A pontszámot rögtön látod, a teendőlistát e-mailben küldjük. Utána hetente figyeljük a domaint.</p>
          <div class="cta"><a class="btn" href="/kiberbiztonsag/gyorsellenorzes/">Ingyenes gyorsellenőrzés →</a></div>
        </div>
        <div class="kb-band-gauge" aria-label="Minta pontszám: 62 a 100-ból"><span><b>62</b><small>/ 100 · minta</small></span></div>
      </div>
    </div>
  </section>

  <section id="hogyan" class="soft">
    <div class="wrap">
      <div class="center">
        <span class="eyebrow">Hogyan működik</span>
        <h2>Három lépésben a saját megoldásodig</h2>
      </div>
      <div class="grid three steps">
        <div class="card step">
          <h3>Egyeztetünk</h3>
          <p>Elmondod, hogyan dolgozol: milyen szolgáltatásaid vannak, mikor vagy nyitva, mire van szükséged.</p>
        </div>
        <div class="card step">
          <h3>Beállítjuk a te arculatoddal</h3>
          <p>Rövid határidővel elkészül a kipróbálható változat a logóddal, színeiddel és tartalmaiddal — és egy saját cím, amit megoszthatsz az ügyfeleiddel.</p>
        </div>
        <div class="card step">
          <h3>Az ügyfeleid használják</h3>
          <p>Weboldalról, Facebookról, QR-kódról nyitják meg, és ha szeretnék, a telefonjuk kezdőképernyőjére teszik.</p>
        </div>
      </div>
      <p class="center" style="margin-top:28px;color:var(--muted)">Valami egyedi kell? Weboldal, app, üzleti rendszer: <a href="/fejlesztes/" style="color:var(--accent);font-weight:650">Egyedi fejlesztés →</a></p>
    </div>
  </section>

<?php
contact_section('Kérdésed van? Írj vagy hívj.', 'Megbeszéljük, mire van szüksége a vállalkozásodnak: kész termék, egyedi fejlesztés vagy kiberbiztonsági beállítás.');
page_end();
