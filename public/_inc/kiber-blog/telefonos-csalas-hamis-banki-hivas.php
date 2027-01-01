<?php
return [
    'title' => 'Hamis banki hívás: így védd meg a céges számlát',
    'description' => 'A csaló a bank nevében hív, sürget, és kódot vagy appot kér. Így ismeri fel a csapatod a hamis banki hívást, és ezt tedd, ha már megtörtént.',
    'date' => '2027-01-15',
    'body' => <<<'HTML'
<p>Csörög a telefon, a kijelzőn a bankod ügyfélszolgálati száma. A vonal túlsó végén udvarias, magabiztos ügyintéző: „Gyanús tranzakciót észleltünk a cég számláján, azonnal biztonságba kell helyeznünk a pénzt.” Pontosan ezt akarja elérni a csaló: hogy ijedtedben ne gondolkodj, hanem csináld, amit mond. A <strong>hamis banki hívás</strong> (angolul <em>vishing</em>) azért veszélyes egy kiscégnél, mert sokszor nem a vezetőt hívják, hanem azt, aki épp felveszi a telefont, és hozzáfér az internetbankhoz.</p>

<h2>Hogyan zajlik egy ilyen hívás?</h2>
<p>A forgatókönyv szinte mindig hasonló. Az <a href="https://nki.gov.hu/figyelmeztetesek/tajekoztatas/tajekoztatas-banki-ugyintezonek-alcazott-adathalasz-telefonhivasok-vishing-kapcsan/">NKI tájékoztatója</a> és az <a href="https://www.mnb.hu/fogyasztovedelem/digitalis-biztonsag/az-adathalasz-csalasok-legjellemzobb-tipusai/vishing-hamis-banki-hivasok">MNB oldala</a> alapján:</p>
<ul>
  <li><strong>Ijesztő ürügy:</strong> gyanús vagy hibás tranzakció, csalásgyanú, „támadás a számlád ellen”.</li>
  <li><strong>Sürgetés:</strong> most azonnal kell lépni, különben elvész a pénz. Az MNB szerint minél sürgetőbb a hívás, annál gyanúsabb.</li>
  <li><strong>A kérés:</strong> internetbanki jelszó, kártyaadat, az SMS-ben kapott egyszer használatos kód, egy „biztonsági” alkalmazás telepítése, vagy utalás egy „védett” számlára.</li>
</ul>
<p>A csalók gyakran távoli elérést adó programot (például AnyDesk vagy TeamViewer) telepíttetnek, mert ezzel látják a képernyődet és az internetbanki felületet. A hívó ráadásul sokszor ismeri a neved, a céged, akár a számlavezető bankodat is. Ez semmit nem bizonyít: az alapadatokat könnyű megszerezni.</p>

<h2>A kijelzett szám nem bizonyíték</h2>
<p>Ez a legfontosabb, amit a csapatodnak tudnia kell. A hívószám hamisítható: attól, hogy a kijelzőn a bank valódi ügyfélszolgálati száma látszik, a hívás még lehet csalás. Ugyanígy gyanús, ha valaki egy másik banktól hív, és „átkapcsolna” a bankodhoz: az NKI szerint más pénzintézet nem ad tájékoztatást a tranzakcióidról, és nem tud a bankodhoz kapcsolni.</p>

<div class="kb-tip">
  <p><strong>Amit a bank soha nem kér telefonon:</strong> PIN-kódot, a kártya hátoldalán lévő CVV-kódot, internetbanki jelszót, az SMS-ben vagy appban kapott megerősítő kódot, alkalmazás telepítését és pénz átutalását. Ha bármelyiket kérik, az csalás.</p>
</div>

<h2>A szabály a cégben: leteszem és visszahívom</h2>
<p>Ugyanaz a logika, mint a <a href="/kiberbiztonsag/blog/hamis-szamla-uj-bankszamlaszam/">hamis számlánál</a>: ne a hívó által megadott csatornán ellenőrizz. Vezesd be ezt a négy lépést:</p>
<ol>
  <li><strong>Mentsd el előre a bank hivatalos számát</strong> mindenki telefonjába, aki az internetbankhoz hozzáfér. A számot a bank saját weboldaláról vagy a kártya hátoldaláról vedd, ne egy levélből.</li>
  <li><strong>Gyanús hívásnál ne adj meg semmit, és tedd le.</strong> Nem udvariatlanság: a valódi bank megérti.</li>
  <li><strong>Hívd vissza a bankot az elmentett számon</strong>, és kérdezd meg, tényleg kerestek-e.</li>
  <li><strong>Szólj a kollégáknak.</strong> Ha egy csaló hívott, lehet, hogy a többieket is megpróbálja.</li>
</ol>
<p>Írd bele ezt a szabályt a csapat <a href="/kiberbiztonsag/blog/kiberbiztonsag-a-csapatnak/">havi 20 perces átbeszélésébe</a> is. Egy gyakorlás, amikor valaki eljátssza a „bankot”, többet ér, mint egy körlevél.</p>

<h2>Ha már megtörtént: az első lépések</h2>
<ol>
  <li><strong>Azonnal hívd a számlavezető bankodat</strong> a hivatalos számon, kérd a számla, a kártya és az internetbank letiltását, és jelentsd a csalást. Az NKI szerint a bank köteles kivizsgálni az esetet, de a pénz visszaszerzését nem garantálja.</li>
  <li><strong>Tegyél rendőrségi feljelentést</strong> a bejelentés után minél előbb: ez is javítja a visszaszerzés esélyét.</li>
  <li><strong>Ha programot telepítettél</strong>, válaszd le a gépet az internetről, töröld a programot, és cserélj jelszót egy másik, tiszta eszközről.</li>
  <li><strong>Ellenőrizd a többi fiókot is.</strong> Ha a levelezés jelszavát is megadtad, kövesd a <a href="/kiberbiztonsag/blog/feltort-ceges-email-fiok/">feltört e-mail-fiók teendőit</a>.</li>
</ol>

<h2>Ami még segít</h2>
<ul>
  <li><strong>Kétlépcsős azonosítás mindenhol</strong>, ahol lehet. A kódot viszont soha ne mondd meg senkinek: <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">itt írtunk róla</a>, hogyan kapcsold be.</li>
  <li><strong>Utalási limit és jóváhagyás:</strong> nézd meg az internetbankodban, beállítható-e napi limit, vagy hogy nagyobb utaláshoz két ember jóváhagyása kelljen.</li>
  <li><strong>Értesítés minden terhelésről</strong> SMS-ben vagy appban, hogy azonnal lásd, ha valami mozog a számlán.</li>
</ul>
<p>Nem tudod, hol áll a céged az alapokkal? Az ingyenes <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> pár perc alatt megmutatja, hol érdemes kezdeni.</p>
HTML,
];
