<?php
return [
    'title' => 'Jelszókezelő a cégben: búcsú az Excel-táblától',
    'description' => 'Ugyanaz a jelszó mindenhol, cetli a monitoron, közös Excel-tábla: ismerős? Mire jó a jelszókezelő, hogyan válassz, és hogyan vezesd be egy kiscégben.',
    'date' => '2026-12-18',
    'body' => <<<'HTML'
<p>Egy átlagos kisvállalkozásban könnyen összejön ötven-száz fiók: levelezés, netbank, számlázó, webshop, tárhely, közösségi média, beszállítói portálok, NAV. Ennyi különböző, erős jelszót senki nem tud fejben tartani. Ezért születik meg a „céges jelszó”, amit mindenhol használnak, a cetli a monitoron, vagy a közös Excel-tábla „jelszavak.xlsx” néven.</p>
<p>A gond az, hogy ha egyetlen helyről kiszivárog egy jelszó, és az máshol is ugyanaz, a támadó mindenhová bejut. A jelszókezelő ezt oldja meg.</p>

<h2>Mi az a jelszókezelő?</h2>
<p>Egy titkosított „széf” a jelszavaidnak. Neked egyetlen erős fő jelszót kell megjegyezned, a többit a program tárolja, és belépéskor ki is tölti. Egy jó jelszókezelő:</p>
<ul>
  <li><strong>erős, egyedi jelszót generál</strong> minden fiókhoz (és megjegyzi helyetted);</li>
  <li><strong>kitölti a belépést</strong> a böngészőben és a telefonon, így gyorsabb is, mint a gépelés;</li>
  <li><strong>adathalász oldalon nem tölt ki semmit</strong>, mert felismeri, hogy a cím nem az igazi. Ez csendben véd a hamis bejelentkező oldalak ellen;</li>
  <li><strong>szól, ha egy jelszavad kiszivárgott</strong>, vagy ha több helyen ugyanazt használod;</li>
  <li><strong>biztonságosan megosztja</strong> a közös fiókok jelszavát a kollégákkal, és vissza is vonható, ha valaki kilép.</li>
</ul>

<h2>Miért nem jó az Excel vagy a füzet?</h2>
<ul>
  <li>Az Excel-tábla általában titkosítatlanul van a gépen vagy a közös mappában: aki a géphez hozzáfér (vagy a zsarolóvírus), az mindent megkap.</li>
  <li>Nem látszik, ki nézte meg, és ki kapott hozzáférést.</li>
  <li>Ha valaki kilép, nem tudod visszavonni, amit már látott, csak minden jelszót lecserélni.</li>
  <li>A füzet nem véd a jelszó-újrahasznosítás ellen, és elveszhet.</li>
</ul>

<h2>Milyen jelszókezelőt válassz?</h2>
<p>Kiscégnek olyan kell, amely többfelhasználós, tud közös „gyűjteményeket” (például „Pénzügy”, „Weboldal”, „Közösségi média”), és van böngészőbővítménye és telefonos alkalmazása. Ismert, sokak által használt lehetőségek például a <strong>Bitwarden</strong>, az <strong>1Password</strong> és a <strong>Keeper</strong> üzleti csomagjai; aki saját gépen tárolná az adatbázist, a nyílt forrású <strong>KeePassXC</strong>-t is választhatja. A böngészők beépített jelszómentése (Google, Apple, Microsoft) egy embernek kényelmes, de csapatban a megosztás és a hozzáférések kezelése nehézkes.</p>
<p>Választáskor ezeket nézd meg:</p>
<ul>
  <li>Végpontok közötti titkosítás: a szolgáltató sem látja a jelszavaidat.</li>
  <li>Kétlépcsős azonosítás a fő fiókra.</li>
  <li>Megosztás csoportoknak, és a hozzáférés visszavonása egy kattintással.</li>
  <li>Vészhelyzeti hozzáférés: ha a tulajdonos nem elérhető, valaki más is hozzáférjen a legfontosabbakhoz.</li>
</ul>

<h2>Bevezetés egy délután alatt</h2>
<ol>
  <li><strong>Hozd létre a céges fiókot</strong>, és állíts be erős fő jelszót (egy hosszú, könnyen megjegyezhető mondat jobb, mint egy rövid, bonyolult szó), és kapcsold be hozzá a kétlépcsős azonosítást.</li>
  <li><strong>Kezdd a legfontosabbakkal:</strong> levelezés, netbank, tárhely és domain, számlázó. Ezeknek a jelszavát cseréld le egy generált, egyedi jelszóra.</li>
  <li><strong>Hozz létre közös gyűjteményeket</strong>, és csak annak add meg, akinek tényleg kell.</li>
  <li><strong>Hívd meg a kollégákat</strong>, és mutasd meg nekik a böngészőbővítményt. Ha egyszer kipróbálták, hogy a program kitölti helyettük a belépést, nem akarnak visszatérni a régi módszerhez.</li>
  <li><strong>A régi Excel-táblát</strong> a jelszavak átvitele után töröld (a lomtárból is).</li>
  <li>A többi fiókot <strong>fokozatosan</strong>, belépéskor cseréld: amikor legközelebb belépsz valahová, a jelszókezelő felajánlja az erős jelszó mentését.</li>
</ol>
<div class="kb-tip">
  <p><strong>A fő jelszó a kulcs mindenhez:</strong> sehol máshol ne használd, ne írd fel a gép mellé, és mindenképp kapcsold be hozzá a kétlépcsős azonosítást. Így kapcsold be: <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">Kétlépcsős azonosítás: 15 perc, ami sokat véd</a>.</p>
</div>

<h2>Kiszivárgott-e már a jelszavad?</h2>
<p>A jelszókezelők többsége figyelmezteti a felhasználót a kiszivárgott jelszavakra. A <strong>haveibeenpwned.com</strong> oldalon egy e-mail-címre is rákereshetsz, hogy szerepelt-e ismert adatszivárgásban. Ha igen, cseréld le annak a fióknak a jelszavát, és mindenhol, ahol ugyanazt használtad.</p>

<p>A jelszókezelő mellett a többi alapvédelem is számít. Hogy nálatok mi hiányzik, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> megmutatja, és ha kéred, a bevezetésben is <a href="/kiberbiztonsag/#szolgaltatas">segítünk</a>.</p>
HTML,
];
