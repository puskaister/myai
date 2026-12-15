<?php
return [
    'title' => 'Elveszett céges laptop vagy telefon: az első óra',
    'description' => 'Ellopták a céges laptopot, vagy a taxiban maradt a telefon? Mit tegyél az első órában, és mit állíts be már ma, hogy egy elvesztés ne legyen adatszivárgás.',
    'date' => '2026-12-25',
    'body' => <<<'HTML'
<p>Az ünnepek alatt sokan utaznak, és ilyenkor könnyebb elhagyni valamit: a laptop az autóban marad, a telefon a vonaton. Maga a készülék pótolható. A nagyobb kérdés az, <strong>mi van rajta</strong>, és ki fér hozzá: a céges levelezés, az ügyféllista, a bankolás, a közösségi oldalak.</p>
<p>Ha előre felkészültél, egy elveszett eszköz csak bosszúság. Ha nem, adatszivárgás lehet belőle. Ebben a cikkben előbb azt nézzük meg, mit tegyél, ha már megtörtént, utána pedig azt, mit érdemes beállítani még ma.</p>

<h2>Az első óra: ebben a sorrendben</h2>
<ol>
  <li><strong>Próbáld megkeresni.</strong> iPhone, iPad és Mac esetén a Lokátor, Androidon a Google készülékkeresője, Windowson az „Eszköz keresése” funkció mutatja a helyét, ha be volt kapcsolva. Ha a készülék egy idegen helyen van, ne menj érte egyedül, szólj a rendőrségnek.</li>
  <li><strong>Zárold le távolról.</strong> Ugyanezekből a felületekből a készülék lezárható, és üzenetet is kiírhatsz rá egy telefonszámmal, ha valaki jóhiszeműen megtalálja.</li>
  <li><strong>Jelentkeztesd ki a fiókokból.</strong> A céges levelező (például Microsoft 365 vagy Google Workspace) adminfelületén az adott felhasználó összes munkamenete kiléptethető. Ezután <strong>változtasd meg a jelszavát</strong>, főleg ha a jelszavak el voltak mentve a böngészőben.</li>
  <li><strong>Szólj a banknak</strong>, ha a készülékről netbankoltatok, vagy rajta volt a bankkártya a mobiltárcában. A kártya letiltható, a mobilbanki hozzáférés felfüggeszthető.</li>
  <li><strong>Telefonnál a SIM-kártya:</strong> kérd a mobilszolgáltatótól a letiltását. Sok ellenőrző kód SMS-ben jön, ezért egy idegen kezében lévő SIM veszélyes.</li>
  <li><strong>Ha nem kerül elő, töröld távolról.</strong> Ezt csak akkor tedd meg, ha van friss mentésed, és már nem reménykedsz a megkerülésében, mert törlés után a készülék már nem követhető.</li>
</ol>

<h2>Utána: mi volt rajta?</h2>
<p>Ha a nyugalom visszatért, írd össze, milyen adatok lehettek a készüléken: ügyfelek neve és elérhetősége, szerződések, munkatársak adatai, letöltött csatolmányok. Ha személyes adat érintett, az <strong>adatvédelmi incidens</strong> lehet, amivel kapcsolatban gyorsan kell dönteni. Ezért ne halogasd: még aznap beszélj az adatvédelmi felelősöddel vagy a tanácsadóddal, és jegyezd fel, mi történt, mikor vetted észre, és mit tettél.</p>
<div class="kb-tip">
  <p><strong>Jó hír:</strong> ha a készülék tárolója titkosítva volt, és erős képernyőzár védte, a megtaláló jellemzően nem fér hozzá a rajta lévő fájlokhoz. Ezért éri meg a lenti beállításokat most megcsinálni.</p>
</div>

<h2>Mit állíts be már ma?</h2>
<ul>
  <li><strong>Képernyőzár mindenhol:</strong> PIN-kód vagy jelszó, és néhány perc utáni automatikus zárolás. Laptopon is.</li>
  <li><strong>Titkosítás:</strong> a mai telefonok képernyőzárral együtt titkosítanak. Windowson ellenőrizd, hogy be van-e kapcsolva a BitLocker vagy az eszköztitkosítás, Macen a FileVault.</li>
  <li><strong>Keresés bekapcsolva:</strong> nézd meg minden céges eszközön, hogy a Lokátor, a Google készülékkereső vagy a Windows „Eszköz keresése” funkciója aktív, és tudod, melyik fiókkal lehet elérni.</li>
  <li><strong>Kétlépcsős azonosítás</strong> a levelezésen és a fontos fiókokon, hogy a jelszó önmagában ne legyen elég. Erről szól a <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">kétlépcsős azonosításról írt cikkünk</a>.</li>
  <li><strong>Jelszavak jelszókezelőben</strong>, ne a böngészőben vagy egy fájlban a laptopon. Lásd: <a href="/kiberbiztonsag/blog/jelszokezelo-a-cegben/">Jelszókezelő a cégben</a>.</li>
  <li><strong>Mentés:</strong> ha minden fontos fájlról van friss másolat, a távoli törlés nem fáj. A <a href="/kiberbiztonsag/blog/mentes-3-2-1-szabaly/">3-2-1 szabályról szóló cikkünk</a> segít beállítani.</li>
</ul>

<h2>Egy egyszerű nyilvántartás</h2>
<p>Készíts egy táblázatot a céges eszközökről: típus, sorozatszám, ki használja, be van-e kapcsolva a titkosítás és a keresés, melyik fiókhoz tartozik. Baj esetén ebből percek alatt kiderül, mit kell letiltani. Ugyanez a lista jól jön akkor is, amikor egy munkatárs távozik: erről a <a href="/kiberbiztonsag/blog/kilepo-munkatars-hozzaferesek/">kilépő kolléga ellenőrzőlistája</a> szól.</p>

<h2>Összefoglalva</h2>
<ul>
  <li>Elvesztéskor: keresés, távoli zárolás, kijelentkeztetés és jelszócsere, bank és SIM letiltása, végső esetben távoli törlés.</li>
  <li>Ha személyes adat lehetett rajta, még aznap szólj az adatvédelmi felelősnek, és dokumentáld az eseményt.</li>
  <li>Előre: képernyőzár, titkosítás, bekapcsolt keresés, kétlépcsős azonosítás, mentés és egy eszközlista.</li>
</ul>
<p>Hogy a céged hol áll ezekben, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> megmutatja. Ha szeretnéd, az eszközök beállításában is <a href="/kiberbiztonsag/#szolgaltatas">segítünk</a>.</p>
HTML,
];
