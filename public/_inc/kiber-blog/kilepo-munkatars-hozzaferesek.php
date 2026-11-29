<?php
return [
    'title' => 'Kilép a kolléga: ellenőrzőlista a hozzáférésekhez',
    'description' => 'A kilépett munkatárs gyakran hónapokig be tud lépni a céges fiókokba. Ellenőrzőlista arról, mit kell lezárni, átvenni és lecserélni, amikor valaki távozik.',
    'date' => '2026-12-22',
    'body' => <<<'HTML'
<p>Egy kolléga kilép. A búcsú barátságos, a laptop visszakerül, a kulcsokat leadja. Fél év múlva derül ki, hogy a régi céges e-mail-címére még mindig érkeznek a levelek, a közös Facebook-oldalnak még mindig adminja, és a webshop jelszavát, amit „mindenki tudott”, azóta sem cserélte le senki.</p>
<p>A legtöbbször nincs rossz szándék. A gond az, hogy egy feltört régi fiók vagy egy elfelejtett hozzáférés ugyanúgy kiskapu marad. Ezért érdemes a kilépést egy egyszerű listával lezárni.</p>

<h2>Előtte: tudd, mihez fér hozzá</h2>
<p>A kilépéskori rendrakás akkor egyszerű, ha előre tudod, kinek mihez van hozzáférése. Egy egyszerű táblázat is elég: munkatárs, rendszer, jogosultság. Még jobb, ha a közös jelszavak egy jelszókezelőben vannak, mert ott a megosztás egy kattintással visszavonható. Erről korábbi cikkünk szól: <a href="/kiberbiztonsag/blog/jelszokezelo-a-cegben/">Jelszókezelő a cégben</a>.</p>

<h2>Az ellenőrzőlista</h2>

<h3>Az utolsó munkanapon</h3>
<ul>
  <li><strong>Céges e-mail-fiók:</strong> a jelszó cseréje vagy a fiók letiltása. Ne töröld azonnal: a levelekre még szükség lehet.</li>
  <li><strong>Bejelentkezések kiléptetése</strong> minden eszközön (a Google- és a Microsoft-fiókoknál ez a felügyeleti felületen egy gomb), és a kétlépcsős azonosításhoz megadott telefon eltávolítása.</li>
  <li><strong>Közös jelszavak:</strong> a jelszókezelőben a megosztás visszavonása, és azoknak a jelszavaknak a cseréje, amelyeket ismert (különösen netbank, tárhely, domain, számlázó, webshop).</li>
  <li><strong>Eszközök visszavétele:</strong> laptop, telefon, belépőkártya, kulcsok, biztonsági kulcs.</li>
</ul>

<h3>Az első héten</h3>
<ul>
  <li><strong>Levelek átirányítása:</strong> a régi címre érkező leveleket irányítsd egy kollégához, vagy állíts be automatikus választ, hogy kihez forduljanak a partnerek.</li>
  <li><strong>Közösségi média:</strong> a céges Facebook-, Instagram- és LinkedIn-oldalakon a szerepkörének eltávolítása.</li>
  <li><strong>Felhős tárhelyek:</strong> a megosztott mappák és dokumentumok tulajdonjogának átadása (ha az ő nevén voltak, a fiók törlésével elveszhetnek).</li>
  <li><strong>Külső szolgáltatások:</strong> beszállítói portálok, bankkártyák, céges előfizetések, ahol az ő neve vagy e-mail-címe szerepel kapcsolattartóként.</li>
  <li><strong>Távoli hozzáférés:</strong> VPN, távoli asztal, irodai wifi jelszava, ha ismerte és nem vendéghálózat.</li>
</ul>

<h3>Egy hónap múlva</h3>
<ul>
  <li>Ellenőrizd, hogy a régi fiókba nem lépett-e be senki.</li>
  <li>Ha már nincs szükség rá, a fiók archiválása vagy törlése (a fiókonkénti licencdíj is megspórolható).</li>
  <li>Frissítsd a hozzáférési táblázatot.</li>
</ul>

<div class="kb-tip">
  <p><strong>A leggyakoribb kimaradó tétel</strong> a domain- és tárhelykezelő fiók. Ha a weboldalt annak idején egy kolléga vagy egy külsős fejlesztő regisztrálta a saját nevére és e-mail-címére, a domain gyakorlatilag az övé. Nézd meg, kinek a nevén van, és kerüljön a cég nevére.</p>
</div>

<h2>Ne feledkezz meg a külsősökről</h2>
<p>Ugyanez vonatkozik a volt informatikusra, a webfejlesztőre, a könyvelőirodára vagy egy ügynökségre. Amikor véget ér az együttműködés, az ő hozzáféréseiket is zárd le, és cseréld le azokat a jelszavakat, amelyeket ismertek.</p>

<h2>Egy egyszerű szokás, ami sokat ér</h2>
<p>A belépéskor is használd ugyanezt a listát fordítva: amikor új kolléga érkezik, írd fel, mihez kap hozzáférést. Így a kilépéskor csak végig kell menni rajta.</p>

<p>Ha szeretnéd tudni, hol tart a cég alapvédelme, a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> a hozzáférésekről is kérdez. A fiókok védelmének alapja a <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">kétlépcsős azonosítás</a>; ha nincs informatikusod, <a href="/kiberbiztonsag/#szolgaltatas">beállítjuk helyetted</a>.</p>
HTML,
];
