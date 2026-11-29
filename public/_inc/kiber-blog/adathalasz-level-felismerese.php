<?php
return [
    'title' => 'Adathalász levél felismerése: 7 árulkodó jel',
    'description' => 'Lejáró jelszó, csomagértesítő, „nézd meg a számlát”: az adathalász levelek egyre hihetőbbek. 7 jel, amiről felismered őket, és mit tegyél, ha már kattintottál.',
    'date' => '2026-12-11',
    'body' => <<<'HTML'
<p>A legtöbb betörés egy cég rendszereibe nem bonyolult hackeléssel kezdődik, hanem egy levéllel, amire valaki rákattint. Az adathalász levél célja, hogy megadd a jelszavadat egy hamis oldalon, megnyiss egy fertőzött mellékletet, vagy utalj egy csalónak. A rossz hír: a mai adathalász levelek gyakran hibátlan magyarsággal, hiteles logókkal érkeznek. A jó hír: néhány jel szinte mindig elárulja őket.</p>

<h2>1. Sürgetés és fenyegetés</h2>
<p>„24 órán belül lejár a jelszava”, „a fiókját felfüggesztjük”, „azonnali fizetés szükséges”. A csaló azt akarja, hogy gondolkodás nélkül cselekedj. <strong>Minél sürgetőbb egy levél, annál inkább érdemes lassítani.</strong></p>

<h2>2. A feladó címe nem stimmel</h2>
<p>A megjelenő név lehet „Microsoft” vagy „OTP Bank”, de nézd meg a mögötte lévő tényleges címet. Árulkodó, ha ingyenes levelezőről jön (<code>@gmail.com</code> egy „banktól”), vagy ha a domain egy betűben eltér (<code>rn</code> az <code>m</code> helyett, <code>0</code> az <code>o</code> helyett).</p>

<h2>3. A link máshová visz, mint amit mutat</h2>
<p>Számítógépen vidd az egeret a link fölé (ne kattints!), és nézd meg a böngésző alján megjelenő címet. Telefonon tartsd hosszan nyomva a linket. Ha a cím nem a szolgáltató hivatalos domainje, vagy egy hosszú, értelmetlen cím, ne nyisd meg.</p>
<div class="kb-tip">
  <p><strong>Biztonságos szokás:</strong> ha egy levél szerint teendőd van a bankodnál, a tárhelyszolgáltatónál vagy a NAV-nál, ne a levélben lévő linkre kattints, hanem írd be a címet magad, vagy használd a megszokott alkalmazást.</p>
</div>

<h2>4. Váratlan melléklet</h2>
<p>Számla, szállítólevél, „ajánlatkérés” egy ismeretlentől, vagy egy ismerőstől, akitől nem vártál ilyet. Különösen gyanús a tömörített fájl (<code>.zip</code>, <code>.rar</code>), a makrót kérő Office-dokumentum („Engedélyezze a tartalmat a megtekintéshez”) és a <code>.html</code> melléklet, ami bejelentkezési oldalt nyit meg.</p>

<h2>5. Belépést kér egy levél után</h2>
<p>Ha egy levélben lévő linkre kattintva rögtön a Microsoft-, Google- vagy banki bejelentkezés jelenik meg, legyél nagyon óvatos. A hamis bejelentkező oldalak tökéletesen lemásolják az eredetit. Nézd meg a címsort: a valódi Microsoft-bejelentkezés a <code>login.microsoftonline.com</code>, a Google-é az <code>accounts.google.com</code> címen van.</p>

<h2>6. Szokatlan kérés ismerőstől</h2>
<p>A főnök azt írja, vegyél ajándékkártyákat és küldd el a kódokat. A partner új bankszámlaszámot ad meg. Egy kolléga sürgősen kér egy jelszót. Ha a kérés szokatlan, <strong>ellenőrizd egy másik csatornán</strong>: hívd fel egy ismert számon, vagy kérdezd meg személyesen. A bankszámlaszám-cseréről külön cikkünk szól: <a href="/kiberbiztonsag/blog/hamis-szamla-uj-bankszamlaszam/">Hamis számla, új bankszámlaszám: így védekezz</a>.</p>

<h2>7. Túl szép, hogy igaz legyen</h2>
<p>Nyeremény, visszatérítés, „ki nem fizetett jóváírás”, ingyenes ajándék. Ha nem jelentkeztél semmire, nem nyertél semmit.</p>

<h2>Mit tegyél, ha már rákattintottál?</h2>
<p>Nem szégyen: a legjobb szakemberekkel is megtörténik. A lényeg a gyorsaság.</p>
<ol>
  <li><strong>Ha megadtad a jelszavadat:</strong> azonnal változtasd meg (a valódi oldalon, nem a levél linkjén keresztül), és mindenhol, ahol ugyanazt használtad. Ellenőrizd, hogy be van-e kapcsolva a kétlépcsős azonosítás.</li>
  <li><strong>Ha megnyitottál egy mellékletet:</strong> húzd ki a gépet a hálózatból (wifi ki), és szólj annak, aki az informatikát intézi.</li>
  <li><strong>Ha bankkártyaadatot adtál meg:</strong> azonnal hívd a bankot, és tiltasd le a kártyát.</li>
  <li><strong>Nézd meg a postafiókot:</strong> nem jelent-e meg ismeretlen továbbítási vagy szűrőszabály (a támadók gyakran így olvassák tovább a leveleket).</li>
  <li><strong>Szólj a kollégáknak:</strong> valószínűleg ők is megkapták ugyanazt a levelet.</li>
</ol>

<h2>Mi véd még?</h2>
<ul>
  <li><strong>Kétlépcsős azonosítás:</strong> ha a jelszó ki is szivárog, a támadó nem tud belépni. Így kapcsold be: <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">Kétlépcsős azonosítás: 15 perc, ami sokat véd</a>.</li>
  <li><strong>Frissített gépek és böngészők:</strong> a frissítések sok olyan hibát javítanak, amit a fertőzött mellékletek kihasználnának.</li>
  <li><strong>Működő mentés:</strong> ha mégis baj lesz, ebből tudtok visszaállni. Részletek: <a href="/kiberbiztonsag/blog/mentes-3-2-1-szabaly/">a 3-2-1 szabály a gyakorlatban</a>.</li>
  <li><strong>Közös szabály a cégben:</strong> aki gyanús levelet kap, szóljon, és senki ne kapjon szidást, ha kattintott. Csak az a baj, amit eltitkolnak.</li>
</ul>
<p>Hogy nálatok mely védelmek hiányoznak, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> megmutatja.</p>
HTML,
];
