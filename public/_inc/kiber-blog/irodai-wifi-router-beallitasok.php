<?php
return [
    'title' => 'Irodai wifi és router: 7 beállítás egy délután alatt',
    'description' => 'Az irodai router ritkán kap figyelmet, pedig minden gép rajta lóg. Hét beállítás, amit egy délután alatt megcsinálhatsz, informatikus nélkül is.',
    'date' => '2026-12-29',
    'body' => <<<'HTML'
<p>Az irodai routert valaki egyszer beüzemelte, és azóta senki nem nyúlt hozzá. Közben minden céges gép, a nyomtató, a kamera és a vendégek telefonja is rajta keresztül éri el az internetet. Ha a router gyenge pont, akkor az egész iroda az.</p>
<p>A jó hír: a legfontosabb beállításokhoz nem kell informatikusnak lenned. Egy délután, a router kezelőfelülete és ez a lista elég hozzá.</p>

<h2>Előtte: jusson be a kezelőfelületre</h2>
<p>A router alján vagy hátulján általában van egy matrica: rajta a kezelőfelület címe (gyakran egy számsor, például 192.168.1.1), és a gyári felhasználónév és jelszó. Ha a routert az internetszolgáltató adta, előfordulhat, hogy egyes beállításokat csak ő módosíthat: ilyenkor hívd fel, és kérd tőle a lenti pontokat. Mielőtt bármit átállítasz, fotózd le a jelenlegi beállításokat, hogy vissza tudd állítani őket.</p>

<h2>A 7 beállítás</h2>
<ol>
  <li><strong>Cseréld le a router saját jelszavát.</strong> Nem a wifi jelszaváról van szó, hanem arról, amivel a kezelőfelületre lépsz be. Ha ez még a gyári, bárki, aki a hálózaton van, átírhatja a beállításokat. Legyen hosszú, egyedi, és kerüljön a <a href="/kiberbiztonsag/blog/jelszokezelo-a-cegben/">céges jelszókezelőbe</a>.</li>
  <li><strong>Frissítsd a router szoftverét.</strong> A kezelőfelületen keresd a „Firmware” vagy „Frissítés” menüt. Ha van automatikus frissítés, kapcsold be. Ha a gyártó már évek óta nem ad ki frissítést a típushoz, érdemes új routerben gondolkodni.</li>
  <li><strong>Erős titkosítás a wifin.</strong> A biztonsági beállításoknál a WPA3 vagy legalább a WPA2 legyen kiválasztva. Ha a listában WEP vagy „nyitott” hálózat szerepel, azonnal válts.</li>
  <li><strong>Új, hosszú wifijelszó.</strong> Egy négy-öt szóból álló, könnyen kimondható mondat jobb, mint egy rövid, bonyolult jelszó. Ha évek óta ugyanaz a jelszó, és közben kollégák jöttek-mentek, most cseréld le. A <a href="/kiberbiztonsag/blog/kilepo-munkatars-hozzaferesek/">kilépő munkatárs ellenőrzőlistájában</a> is szerepel a wifijelszó.</li>
  <li><strong>Vendéghálózat a vendégeknek.</strong> A legtöbb router tud külön vendéghálózatot. Erre csatlakozzanak az ügyfelek, a futárok és a magáneszközök: ők így elérik az internetet, de a céges gépeket és a nyomtatót nem látják.</li>
  <li><strong>Kapcsold ki a WPS-t.</strong> Ez a gombnyomásos vagy PIN-kódos csatlakozás kényelmes, de a PIN-kódos változata régóta ismert gyenge pont. Ha nem használjátok, kapcsold ki.</li>
  <li><strong>Távoli kezelés és UPnP ki.</strong> A „Távoli kezelés” (Remote Management) azt jelenti, hogy a router beállításai az internet felől is elérhetők. Ha nincs rá tudatos szükség, legyen kikapcsolva. Az UPnP-t is érdemes kikapcsolni: ezzel a hálózaton lévő eszközök maguktól nyithatnak kaput kifelé. Ha utána valami nem működik (például egy kamera távoli elérése), azt célzottan, egyenként engedélyezd.</li>
</ol>

<div class="kb-tip">
  <p><strong>Tipp:</strong> a wifi nevéből (SSID) ne derüljön ki a cég neve vagy a router típusa. Egy semleges név kevesebbet árul el egy arra járónak.</p>
</div>

<h2>A hálózaton lévő eszközök</h2>
<p>A router kezelőfelületén általában van egy lista a csatlakozott eszközökről. Nézd át: ismersz minden sort? A nyomtató, a kamera, az okostévé a tárgyalóban mind kis számítógép, saját jelszóval és frissítésekkel. Ezeknél is cseréld le a gyári jelszót, és ha lehet, tedd őket a vendéghálózatra vagy egy külön hálózatra, hogy ne a céges gépek mellett legyenek.</p>

<h2>Otthonról dolgozó kollégák</h2>
<p>Aki otthonról dolgozik, az otthoni routerén keresztül éri el a céges levelezést és fájlokat. Küldd el nekik ezt a listát is: ugyanaz a hét pont otthon is érvényes. Ha egy laptop kávézóban vagy szállodában csatlakozik nyilvános wifire, ott a legfontosabb, hogy a levelezésen és a fontos fiókokon legyen <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">kétlépcsős azonosítás</a>, és ne kelljen semmit a nyilvános hálózaton megosztani.</p>

<h2>Évente egyszer nézd újra</h2>
<p>Tegyél egy emlékeztetőt a naptáradba: évente egyszer, vagy minden munkatárs távozásakor ellenőrizd a listát. A frissítést, a jelszavakat és a csatlakozott eszközöket tíz perc alatt át lehet nézni, ha egyszer már rendet raktál.</p>

<h2>Összefoglalva</h2>
<ul>
  <li>Router jelszava és szoftvere: új jelszó, friss szoftver, automatikus frissítés.</li>
  <li>Wifi: WPA3 vagy WPA2, hosszú jelszó, külön vendéghálózat.</li>
  <li>Kikapcsolni: WPS, távoli kezelés, UPnP, ha nincs rájuk szükség.</li>
  <li>Eszközök: gyári jelszavak cseréje, ismeretlen eszközök kiszűrése.</li>
</ul>
<p>Hogy a céged a többi területen hol áll, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> megmutatja. Ha a céges domained beállításait is figyelnéd, próbáld ki a <a href="/kiberbiztonsag/domain-figyeles/">domain-figyelést</a>. Ha a router beállításában elakadsz, <a href="/kiberbiztonsag/#szolgaltatas">segítünk</a>.</p>
HTML,
];
