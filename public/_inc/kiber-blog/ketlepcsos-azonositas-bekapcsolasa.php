<?php
return [
    'title' => 'Kétlépcsős azonosítás: 15 perc, ami sokat véd',
    'description' => 'A kiszivárgott jelszó nem elég a belépéshez, ha be van kapcsolva a kétlépcsős azonosítás. Így kapcsold be Google- és Microsoft-fiókon, és az egész cégben.',
    'date' => '2026-12-04',
    'body' => <<<'HTML'
<p>Ha egyetlen biztonsági beállítást választhatnál a cégednek, ez legyen az. A kétlépcsős azonosítás (más néven kétfaktoros vagy többfaktoros hitelesítés, angol rövidítéssel 2FA vagy MFA) azt jelenti, hogy a belépéshez a jelszó mellett egy második bizonyíték is kell: egy kód a telefonodon, egy jóváhagyás az alkalmazásban, vagy egy biztonsági kulcs.</p>
<p>Miért ilyen fontos? Mert a jelszavak rendszeresen kiszivárognak: egy idegen weboldal adatszivárgásából, egy adathalász oldalról vagy egy fertőzött gépről. Ha a fiókon be van kapcsolva a kétlépcsős azonosítás, a támadó a jelszóval önmagában nem megy semmire.</p>

<h2>Melyik fiókokkal kezdd?</h2>
<p>Nem kell mindent egyszerre. Ez a sorrend a legtöbb kiscégnél jól működik:</p>
<ol>
  <li><strong>Céges e-mail</strong> (Google Workspace, Microsoft 365, tárhelyes levelezés). Ez a legfontosabb: az e-mail-fiókkal szinte minden más fiók jelszava visszaállítható.</li>
  <li><strong>Netbank</strong> (itt általában már kötelező).</li>
  <li><strong>Domain- és tárhelykezelő</strong>: aki ide bejut, átirányíthatja a weboldalt és a leveleket.</li>
  <li><strong>Számlázó, könyvelő, webshop</strong> admin felülete.</li>
  <li><strong>Közösségi média</strong> céges oldalai (Facebook, Instagram, LinkedIn).</li>
</ol>

<h2>Bekapcsolás Google-fiókon</h2>
<ol>
  <li>Nyisd meg a <strong>myaccount.google.com</strong> oldalt, és válaszd a <strong>Biztonság</strong> menüt.</li>
  <li>Kattints a <strong>Kétlépcsős azonosítás</strong> pontra, és kövesd a lépéseket.</li>
  <li>Második lépésnek a legkényelmesebb a telefonon megjelenő Google-értesítés vagy egy hitelesítő alkalmazás (például Google Authenticator vagy Microsoft Authenticator).</li>
  <li>Töltsd le és tedd el a <strong>tartalék kódokat</strong>, ha elveszne a telefon.</li>
</ol>
<p><strong>Google Workspace rendszergazdáknak:</strong> az Admin konzolban (Biztonság → Hitelesítés → Kétlépcsős azonosítás) a bekapcsolás engedélyezhető, egy határidő után pedig kötelezővé tehető minden felhasználónak.</p>

<h2>Bekapcsolás Microsoft 365-ön</h2>
<ol>
  <li>A felhasználó a saját fiókjában a <strong>Biztonsági adatok</strong> oldalon (mysignins.microsoft.com) adhatja meg a második lépést, legegyszerűbben a Microsoft Authenticator alkalmazást.</li>
  <li>Kis cégnél a rendszergazda a Microsoft Entra felügyeleti központban a <strong>biztonsági alapértelmezések</strong> (security defaults) bekapcsolásával egy kattintással kötelezővé teheti mindenkinek.</li>
</ol>

<h2>SMS, alkalmazás vagy kulcs?</h2>
<ul>
  <li><strong>SMS-kód:</strong> sokkal jobb, mint a semmi, de a leggyengébb: a kódot el lehet csalni egy adathalász oldalon, és ritkán a telefonszámot is átvehetik.</li>
  <li><strong>Hitelesítő alkalmazás</strong> (kód vagy jóváhagyás): a legjobb ár-érték arány. Ingyenes, internet nélkül is működik.</li>
  <li><strong>Biztonsági kulcs</strong> vagy jelkulcs (passkey): a legerősebb, mert adathalász oldalon sem lehet ellopni. Vezetőknek és rendszergazdáknak érdemes.</li>
</ul>
<div class="kb-tip">
  <p><strong>Figyelj a „fárasztásos” támadásra:</strong> ha a telefonod magától, kérés nélkül kér jóváhagyást egy belépéshez, az azt jelenti, hogy valaki ismeri a jelszavadat. Soha ne hagyd jóvá, és azonnal cserélj jelszót.</p>
</div>

<h2>Hogyan vezesd be a dolgozóknál?</h2>
<ul>
  <li><strong>Szánj rá egy közös negyedórát:</strong> mindenki hozza a telefonját, és együtt kapcsoljátok be. Így senki nem marad le, és a kérdések azonnal megoldódnak.</li>
  <li><strong>Magyarázd el a miértet:</strong> nem a dolgozókat ellenőrizzük, hanem a fiókjukat védjük a jelszólopástól.</li>
  <li><strong>Gondolj a kilépésre és a telefoncserére:</strong> a tartalék kódokat tegyék el, és legyen valaki, aki vissza tudja állítani a hozzáférést.</li>
  <li><strong>Közös fiókoknál</strong> (például info@ cím) a második lépés legyen egy hitelesítő alkalmazás a cég telefonján, vagy használj jelszókezelőt, ami a kódot is tárolja.</li>
</ul>

<h2>Mennyi idő és pénz?</h2>
<p>Fiókonként 10–15 perc, és a legtöbb szolgáltatásnál ingyenes. Ha nincs informatikusod, vagy egyszerre szeretnéd minden dolgozónál rendben tudni, <a href="/kiberbiztonsag/#szolgaltatas">beállítjuk helyetted</a>, és a dolgozóknak is megmutatjuk, hogyan használják.</p>
<p>Hogy nálatok mi hiányzik még, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> megmutatja. A céges levelek hamisítása elleni védelemről az <a href="/kiberbiztonsag/blog/spf-dkim-dmarc-erthetoen/">SPF, DKIM és DMARC</a> cikkünkben írtunk.</p>
HTML,
];
