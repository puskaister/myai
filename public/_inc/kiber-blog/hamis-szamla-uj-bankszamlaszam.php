<?php
return [
    'title' => 'Hamis számla, új bankszámlaszám: így védekezz',
    'description' => 'A „partner” levélben közli, hogy megváltozott a bankszámlaszáma, és a pénz a csalóhoz megy. Így ismerd fel a trükköt, és így előzd meg egyetlen szabállyal.',
    'date' => '2026-11-29',
    'body' => <<<'HTML'
<p>Az egyik legdrágább csalás, ami kisvállalkozást érhet, nem igényel semmilyen különleges technikát. Egy levél érkezik egy ismert szállítótól vagy partnertől: „Tájékoztatjuk, hogy bankszámlaszámunk megváltozott, a következő számlát kérjük már az új számlára utalni.” A levél stílusa ismerős, az aláírás stimmel, a csatolt számla is hitelesnek tűnik. A pénz elmegy, és csak hetekkel később derül ki, amikor a valódi partner rákérdez a tartozásra, hogy egy csaló számlájára utaltatok.</p>

<h2>Hogyan működik a „bankszámlaszám-csere” csalás?</h2>
<p>A szakirodalom üzleti e-mail-kompromittálásnak (angolul <em>business email compromise</em>, BEC) hívja. Három gyakori változata van:</p>
<ul>
  <li><strong>Feltört postafiók.</strong> A csaló bejut a partner (vagy a te) e-mail-fiókjába, hetekig olvassa a leveleket, és a megfelelő pillanatban, egy valódi levélváltás közepén küldi el a „módosított” számlát. Ez a legnehezebben felismerhető, mert a levél tényleg a valódi címről érkezik.</li>
  <li><strong>Hasonló domain.</strong> A levél egy nagyon hasonló címről jön: <code>szallito-kft.hu</code> helyett <code>szall1to-kft.hu</code> vagy <code>szallitokft.hu</code>. Mobilon, sietve szinte lehetetlen észrevenni.</li>
  <li><strong>Hamisított feladó.</strong> Ha a partner domainjén nincs beállítva az SPF, a DKIM és a DMARC, a csaló a valódi címet is megadhatja feladóként, és a levél sok esetben átjut a szűrőkön.</li>
</ul>

<h2>Az egyetlen szabály, ami szinte mindig megállítja</h2>
<div class="kb-tip">
  <p><strong>Új vagy megváltozott bankszámlaszámra csak akkor utalunk, ha telefonon visszahívtuk a partnert egy már korábbról ismert számon, és ő szóban megerősítette.</strong></p>
</div>
<p>A kulcs a „korábbról ismert szám”: nem a levélben szereplő telefonszám, hanem az, amelyik a szerződésben, a korábbi számlákon vagy a telefonod névjegyzékében van. A csaló ugyanis a saját számát írja a levélbe, és ott természetesen „megerősíti” a változást.</p>
<p>Ez a szabály azért működik ilyen jól, mert nem kell hozzá technikai tudás, és nem lehet kijátszani egy jobban megírt levéllel. Akkor is véd, ha a partner postafiókját törték fel, vagyis amikor minden technikai jel rendben lévőnek mutatja a levelet.</p>

<h2>Így vezesd be a cégben</h2>
<ol>
  <li><strong>Írd le egy mondatban</strong>, és küldd el mindenkinek, aki utalhat vagy számlát fogad be: könyvelőnek, asszisztensnek, ügyvezetőnek.</li>
  <li><strong>Nincs kivétel.</strong> A csalók gyakran sürgetnek („ma kell utalni, különben leáll a szállítás”) vagy a főnökre hivatkoznak („a vezérigazgató kérte, ne hívd, tárgyaláson van”). A szabály épp ezekre a helyzetekre szól.</li>
  <li><strong>Jelöld meg a partnertörzsben</strong> (számlázó- vagy könyvelőprogramban), hogy a bankszámlaszámot mikor és ki ellenőrizte visszahívással.</li>
  <li><strong>Az első utalás legyen kicsi.</strong> Ha egy új partnernek nagyobb összeget utalsz, egy kisebb tételt előre is küldhetsz, és telefonon visszaigazoltathatod, hogy megérkezett.</li>
</ol>

<div class="kb-tip">
  <p><strong>Segít a figyelő is:</strong> az ingyenes <a href="/kiberbiztonsag/szamla-figyelo/">hamis számla figyelőbe</a> utalás előtt behúzhatod a számlát, és szól, ha a bankszámlaszám eltér attól, amit a partnernél korábban visszahívással ellenőriztél. A számla nem hagyja el a gépedet.</p>
</div>

<h2>Árulkodó jelek a levélben</h2>
<p>A visszahívás a fő védelem, de ezek a jelek segítenek gyanút fogni:</p>
<ul>
  <li>A bankszámlaszám-változásról <strong>e-mailben</strong> értesítenek, nem hivatalos levélben vagy a szerződés módosításával.</li>
  <li>Az új számla <strong>külföldi bankban</strong> van, vagy más a kedvezményezett neve, mint a cégnév.</li>
  <li><strong>Sürgetés vagy titkolózás:</strong> „ne szólj senkinek”, „most azonnal”, „a könyvelő ne tudjon róla”.</li>
  <li>A feladó címe <strong>egy-két betűben eltér</strong>, vagy a „Válasz” gomb más címre küldené a választ, mint ahonnan a levél jött.</li>
  <li>Szokatlan megfogalmazás, más nyelvhelyesség, mint a partner korábbi leveleiben.</li>
</ul>

<h2>Mit tegyél, ha már megtörtént?</h2>
<ol>
  <li><strong>Azonnal hívd a bankodat</strong>, és kérd az utalás visszahívását vagy zárolását. Minél hamarabb szólsz, annál nagyobb az esély, hogy a pénz még megállítható.</li>
  <li><strong>Tegyél feljelentést a rendőrségen</strong>, és őrizd meg a leveleket (ne töröld őket, a fejléc fontos bizonyíték).</li>
  <li><strong>Szólj a partnernek</strong> egy ismert telefonszámon: lehet, hogy az ő postafiókját törték fel, és más ügyfeleiket is megpróbálják becsapni.</li>
  <li><strong>Ellenőrizd a saját fiókjaidat:</strong> cserélj jelszót, kapcsold be a kétlépcsős azonosítást, és nézd meg, nincs-e ismeretlen továbbítási szabály a postafiókban.</li>
</ol>

<h2>Technikai védelem a saját cégednek</h2>
<p>A visszahívás a te pénzedet védi. Hogy a <em>te</em> nevedben ne lehessen hamis számlát küldeni az ügyfeleidnek, ahhoz a céges domainen három beállítás kell: <strong>SPF, DKIM és DMARC</strong>. Ezek megmondják a fogadó levelezőszervereknek, kik küldhetnek levelet a domained nevében, és mi történjen a hamisítványokkal. A <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> második lépése egy perc alatt megmutatja, hogy nálatok be vannak-e állítva.</p>
<p>Ha később valaki véletlenül elrontja vagy törli ezeket a rekordokat, a <a href="/kiberbiztonsag/domain-figyeles/">heti domain-figyelés</a> szól. Ha nem szeretnél DNS-rekordokkal bajlódni, a beállítást <a href="/kiberbiztonsag/#szolgaltatas">elvégezzük helyetted</a>.</p>
<p>A feltört postafiók ellen pedig a legtöbbet a <strong>kétlépcsős azonosítás</strong> ér: ha a jelszó ki is szivárog, a támadó a telefonod nélkül nem tud belépni.</p>
HTML,
];
