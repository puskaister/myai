<?php
return [
    'title' => 'Mentés kiscégeknek: a 3-2-1 szabály',
    'description' => 'Zsarolóvírus, ellopott laptop, véletlen törlés: a működő mentés minden ellen véd. A 3-2-1 szabály egyszerűen, és miért kell kipróbálni a visszaállítást.',
    'date' => '2026-12-08',
    'body' => <<<'HTML'
<p>„Van mentésünk” – mondja szinte minden cégvezető. A kérdés az, hogy <strong>mikor próbáltátok utoljára visszaállítani?</strong> A legtöbbször kiderül, hogy soha. Pedig egy mentés csak akkor ér valamit, ha baj esetén tényleg vissza lehet hozni belőle az adatokat, és elég gyorsan ahhoz, hogy a cég működjön.</p>

<h2>Mi ellen véd a mentés?</h2>
<ul>
  <li><strong>Zsarolóvírus:</strong> titkosítja a gépeken és a közös mappákban lévő fájlokat, és váltságdíjat kér. Ha van tiszta mentésed, nem kell fizetned.</li>
  <li><strong>Lopás, elvesztés, meghibásodás:</strong> ellopott laptop, tönkrement merevlemez, kávé a billentyűzeten.</li>
  <li><strong>Emberi hiba:</strong> véletlenül törölt mappa, felülírt táblázat. Ez a leggyakoribb.</li>
</ul>

<h2>A 3-2-1 szabály</h2>
<p>A mentés aranyszabálya egyszerű, és kiscégeknél is jól alkalmazható:</p>
<ul>
  <li><strong>3 példány:</strong> az eredeti adatok és még két másolat.</li>
  <li><strong>2 különböző helyen tárolva:</strong> például a gépen és egy külső lemezen, vagy egy hálózati tárolón (NAS) és a felhőben.</li>
  <li><strong>1 példány a telephelyen kívül:</strong> felhőben vagy egy másik helyszínen. Ha az irodában tűz vagy betörés van, ez megmarad.</li>
</ul>
<div class="kb-tip">
  <p><strong>Zsarolóvírus ellen még egy szabály:</strong> legyen olyan másolat, amit a fertőzött gép nem tud módosítani. Ez lehet egy külső lemez, amit a mentés után lecsatlakoztatsz, vagy egy felhős mentés <em>verziókövetéssel</em> (a régebbi változatok napokig, hetekig visszaállíthatók).</p>
</div>

<h2>A szinkronizálás nem mentés</h2>
<p>Gyakori félreértés: „minden fent van a OneDrive-on (vagy Google Drive-on, Dropboxon), tehát van mentésünk”. A szinkronizálás minden változást átvisz, a rosszat is: ha a zsarolóvírus titkosítja a fájlokat a gépen, a titkosított változat szinkronizálódik a felhőbe. Ha kitörölsz egy mappát, a felhőből is törlődik.</p>
<p>A felhős tárhelyek <strong>verziókövetése és lomtára</strong> sokat segít (a legtöbbnél napokig vagy hetekig visszaállítható egy korábbi állapot), de érdemes megnézni, nálatok mennyi ideig őrzi a régi változatokat, és hogy ez elég-e.</p>

<h2>Mit ments?</h2>
<ul>
  <li><strong>Dokumentumok és közös mappák:</strong> szerződések, árajánlatok, táblázatok.</li>
  <li><strong>Könyvelési és számlázó adatok</strong>, ha helyben futó programot használtok (a felhős számlázók általában maguk mentenek, de érdemes rákérdezni, és időnként exportálni).</li>
  <li><strong>E-mailek:</strong> a felhős levelezők is törölhetnek véglegesen, ha valaki kiüríti a lomtárat.</li>
  <li><strong>Weboldal és webshop:</strong> a tárhelyszolgáltató mentését nézd meg, milyen régi állapotot tud visszaállítani.</li>
</ul>

<h2>Milyen gyakran?</h2>
<p>Tedd fel a kérdést: <strong>hány napnyi munkát tudnátok elveszíteni fájdalom nélkül?</strong> A legtöbb kiscégnél a válasz „legfeljebb egy napot”, ezért a napi automatikus mentés a jó kiindulópont. Ami automatikus, az megtörténik; ami kézi, azt egy idő után elfelejtik.</p>

<h2>A visszaállítási próba</h2>
<p>Negyedévente egyszer szánj rá fél órát:</p>
<ol>
  <li>Válassz ki egy fájlt vagy mappát (például a múlt heti árajánlatokat).</li>
  <li>Állítsd vissza a mentésből egy másik helyre (ne írd felül az eredetit).</li>
  <li>Nyisd meg: tényleg a jó változat, és olvasható?</li>
  <li>Jegyezd fel, mennyi ideig tartott, és ki tudta elvégezni.</li>
</ol>
<p>Ha a próba közben kiderül, hogy a mentés hetek óta nem fut, vagy senki nem tudja a jelszavát, az a legjobb pillanat: most derült ki, és nem a baj idején.</p>

<h2>Egy egyszerű, működő összeállítás kiscégnek</h2>
<ul>
  <li>A dokumentumok egy felhős tárhelyen vannak, bekapcsolt verziókövetéssel.</li>
  <li>Emellett egy <strong>külön felhős mentés</strong> vagy egy NAS menti naponta a fontos mappákat.</li>
  <li>Havonta egy <strong>külső lemezre</strong> is készül egy másolat, amit utána lecsatlakoztattok, és nem az irodában tartotok.</li>
  <li>Negyedévente visszaállítási próba.</li>
</ul>

<p>Ha szeretnéd, a mentést a visszaállítási próbával együtt <a href="/kiberbiztonsag/#szolgaltatas">beállítjuk helyetted</a>. Hogy a mentésen kívül mi hiányzik még, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> megmutatja. A fiókok védelméről a <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">kétlépcsős azonosítás</a> cikkünkben olvashatsz.</p>
HTML,
];
