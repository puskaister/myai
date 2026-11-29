<?php
return [
    'title' => 'SPF, DKIM, DMARC érthetően, informatikus nélkül',
    'description' => 'Miért kerül spambe a céges leveled, és hogyan küldhet bárki levelet a nevedben? Az SPF, a DKIM és a DMARC magyarul, lépésről lépésre, beállítási sorrenddel.',
    'date' => '2026-12-01',
    'body' => <<<'HTML'
<p>Két gyakori panasz, ugyanaz a gyökere. Az egyik: „a leveleink rendszeresen a címzettek spam mappájában landolnak”. A másik: „valaki a cégünk nevében küldött csaló leveleket az ügyfeleinknek”. Mindkettő mögött legtöbbször az áll, hogy a céges domainen nincs (vagy hibásan van) beállítva az <strong>SPF</strong>, a <strong>DKIM</strong> és a <strong>DMARC</strong>.</p>
<p>A jó hír: ezek egyszeri beállítások a domain DNS-ében. Nem kell hozzá szoftvert telepíteni, és ha egyszer jól be vannak állítva, évekig nem kell hozzájuk nyúlni.</p>

<h2>Miért lehet egyáltalán hamisítani a feladót?</h2>
<p>Az e-mail az 1980-as évekből származik, amikor senki nem gondolt visszaélésekre. A feladó címe a levélben olyan, mint a borítékon a feladó: bármit ráírhatsz. A három beállítás ezt a hiányosságot pótolja: a fogadó szerver ellenőrizni tudja, hogy a levél tényleg attól jön-e, akinek mondja magát.</p>

<h2>SPF: ki küldhet levelet a domain nevében?</h2>
<p>Az SPF egy lista, amit a domainhez teszel közzé: „a cegem.hu nevében ezek a szerverek küldhetnek levelet”. Egy TXT-rekord a DNS-ben, például:</p>
<p><code>v=spf1 include:_spf.google.com -all</code></p>
<ul>
  <li>Az <code>include:</code> részek a levelezőszolgáltatót (Google Workspace, Microsoft 365, a tárhelyed levelezése) és minden más küldőt (hírlevélküldő, számlázó, webshop) jelölik.</li>
  <li>A végén a <code>-all</code> azt jelenti: más nem küldhet. A <code>~all</code> enyhébb („gyanús”), átmenetileg megfelelő.</li>
  <li><strong>Gyakori hiba:</strong> két külön SPF-rekord. Domainenként csak egy lehet, a többi <code>include:</code>-ot ugyanabba a rekordba kell írni, különben az egész érvénytelen.</li>
</ul>

<h2>DKIM: digitális aláírás minden levélen</h2>
<p>A DKIM-nél a levelezőszervered minden kimenő levelet digitálisan aláír, a hozzá tartozó nyilvános kulcsot pedig a DNS-ben teszed közzé. A fogadó szerver ellenőrzi az aláírást: ha stimmel, a levél tényleg a te rendszeredből jött, és útközben senki nem módosította.</p>
<p>A DKIM-et a <strong>levelezőszolgáltatónál kell bekapcsolni</strong>: Google Workspace-nél az Admin konzolban, Microsoft 365-nél a Defender portálon, tárhelyes levelezésnél a tárhely kezelőfelületén. A szolgáltató megadja a DNS-be felveendő rekordot (TXT vagy CNAME), utána be kell kapcsolni az aláírást.</p>

<h2>DMARC: mi történjen a hamisított levelekkel?</h2>
<p>A DMARC köti össze a kettőt, és megmondja a fogadó szervereknek, mit tegyenek, ha egy levél nem megy át az ellenőrzésen. Egy TXT-rekord <code>_dmarc</code> néven, például:</p>
<p><code>v=DMARC1; p=none; rua=mailto:dmarc@cegem.hu</code></p>
<ul>
  <li><code>p=none</code>: csak figyelj, és küldj jelentést. Ezzel érdemes kezdeni.</li>
  <li><code>p=quarantine</code>: a hamisítvány menjen a spam mappába.</li>
  <li><code>p=reject</code>: a hamisítványt utasítsd el.</li>
  <li>A <code>rua=</code> cím kapja a napi összesítő jelentéseket arról, ki küldött levelet a domained nevében, és átment-e az ellenőrzésen.</li>
</ul>
<div class="kb-tip">
  <p><strong>Fontos:</strong> a <code>p=none</code> még nem véd, csak figyel. A védelem a <code>p=quarantine</code> vagy <code>p=reject</code> beállítással kezdődik. Sok cég megáll a <code>none</code>-nál, és azt hiszi, kész.</p>
</div>

<h2>A biztonságos beállítási sorrend</h2>
<ol>
  <li><strong>Gyűjtsd össze, mi küld levelet</strong> a domain nevében: a levelező, a webshop, a számlázó, a hírlevélküldő, a weboldal kapcsolati űrlapja.</li>
  <li><strong>SPF:</strong> egyetlen rekord, benne minden küldő, a végén <code>~all</code> vagy <code>-all</code>.</li>
  <li><strong>DKIM:</strong> bekapcsolás a levelezőnél (és ha tudják, a többi küldőnél is).</li>
  <li><strong>DMARC <code>p=none</code></strong> jelentéscímmel.</li>
  <li><strong>2–4 hét figyelés:</strong> a jelentésekből kiderül, ha egy saját küldőd még nem megy át az ellenőrzésen. Ezt javítsd.</li>
  <li><strong>Szigorítás:</strong> <code>p=quarantine</code>, majd ha minden rendben, <code>p=reject</code>.</li>
</ol>
<p>A sorrend azért fontos, mert ha rögtön szigorú DMARC-ot állítasz be, és közben a számlázód még nincs benne az SPF-ben, a saját számláid kerülnek a spambe.</p>

<h2>Miért most aktuális?</h2>
<p>A nagy levelezőszolgáltatók (például a Gmail és a Yahoo) 2024 óta szigorúbban kezelik a hitelesítés nélküli leveleket, különösen a nagyobb tömegben küldőknél. A trend egyértelmű: a beállítás nélküli domainek levelei egyre gyakrabban kerülnek a spambe, a hamisítványok pedig egyre könnyebben átjutnak ott, ahol nincs DMARC.</p>

<h2>Hogyan ellenőrizd a saját domainedet?</h2>
<p>A <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> második lépésében add meg a céges domaint: egy perc alatt megmutatja, van-e SPF, DKIM és DMARC, és hogy a DMARC tényleg véd-e, vagy csak figyel. A <a href="/kiberbiztonsag/domain-figyeles/">heti domain-figyelés</a> pedig szól, ha később valaki véletlenül elrontja vagy törli valamelyiket.</p>
<p>Ha nem szeretnél DNS-rekordokkal bajlódni: a beállítást a 3–4 hét utáni szigorítással együtt <a href="/kiberbiztonsag/#szolgaltatas">elvégezzük helyetted</a>.</p>
<p>Ha a hamis számlás csalások ellen is szeretnél védekezni, olvasd el az előző cikkünket: <a href="/kiberbiztonsag/blog/hamis-szamla-uj-bankszamlaszam/">Hamis számla, új bankszámlaszám: így védekezz</a>.</p>
HTML,
];
