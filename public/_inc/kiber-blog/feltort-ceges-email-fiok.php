<?php
return [
    'title' => 'Feltörték a céges e-mailt? Teendők lépésről lépésre',
    'description' => 'Furcsa levelek mentek ki a nevedben, vagy egy partner új számlaszámról kérdez? Így zárd ki a betolakodót, és ezeket nézd át, hogy ne térjen vissza.',
    'date' => '2027-01-05',
    'body' => <<<'HTML'
<p>Egy partner visszaír: „Tényleg új a bankszámlaszámotok?” Te nem küldtél ilyet. Vagy reggel tucatnyi kézbesítési hibaüzenet vár olyan címekről, akiknek sosem írtál. Ezek a jelek arra utalnak, hogy valaki más is belépett a céges postafiókodba.</p>
<p>Ilyenkor a gyorsaság a lényeg, de a sorrend is számít. Ha csak a jelszót cseréled le, a betolakodó gyakran bent marad egy továbbítási szabályon vagy egy elfelejtett belépésen keresztül. Ez a cikk végigvezet a teendőkön.</p>

<h2>Gyanús jelek, amikre figyelj</h2>
<ul>
  <li>Az elküldött levelek között olyan üzenetek vannak, amiket nem te írtál.</li>
  <li>Partnerek furcsa leveleket, számlákat vagy fizetési kéréseket kapnak a nevedben.</li>
  <li>Levelek tűnnek el, vagy olvasottként jelennek meg, mielőtt megnyitottad volna őket.</li>
  <li>Értesítést kapsz belépésről ismeretlen helyről vagy eszközről.</li>
  <li>Nem tudsz belépni, mert valaki megváltoztatta a jelszót.</li>
</ul>

<h2>Az első óra: ebben a sorrendben</h2>
<ol>
  <li><strong>Egy biztosan tiszta eszközről dolgozz.</strong> Ha az a gép fertőzött, amelyikről eddig a levelezést használtad, az új jelszót is ellophatják. Használj egy másik számítógépet vagy a telefonodat.</li>
  <li><strong>Változtasd meg a jelszót</strong> egy hosszú, új jelszóra, amit máshol sehol nem használsz. Ha ugyanezt a jelszót más fiókhoz is használtad, azokat is cseréld le.</li>
  <li><strong>Jelentkeztess ki mindenhonnan.</strong> A Microsoft 365 és a Google Workspace fiókbeállításaiban, illetve az adminfelületen az összes munkamenet kiléptethető. Enélkül a betolakodó a jelszócsere után is bent maradhat.</li>
  <li><strong>Kapcsold be, vagy ellenőrizd a kétlépcsős azonosítást.</strong> Nézd meg, nem adott-e hozzá a támadó saját telefonszámot vagy hitelesítő alkalmazást. Ha még nincs bekapcsolva, most tedd meg: <a href="/kiberbiztonsag/blog/ketlepcsos-azonositas-bekapcsolasa/">így állítsd be</a>.</li>
  <li><strong>Ha nem tudsz belépni,</strong> használd a szolgáltató fiók-visszaállítási folyamatát, vagy kérd meg azt, aki a céges levelezést kezeli, hogy állítsa vissza a fiókot.</li>
</ol>

<h2>Amit a támadó hátrahagyhatott</h2>
<p>A tapasztalt csalók nem csak olvasnak: beállítanak dolgokat, hogy később is hozzáférjenek, vagy hogy te ne vedd észre őket. Nézd át a levelezés beállításaiban:</p>
<ul>
  <li><strong>Továbbítás:</strong> nincs-e bekapcsolva automatikus továbbítás egy ismeretlen címre.</li>
  <li><strong>Szabályok és szűrők:</strong> nincs-e olyan szabály, ami bizonyos leveleket (például a „számla”, „utalás” vagy „bank” szót tartalmazókat) törli, archiválja vagy egy eldugott mappába tesz.</li>
  <li><strong>Helyreállítási adatok:</strong> a tartalék e-mail cím és telefonszám a tiéd-e.</li>
  <li><strong>Hozzáférések:</strong> nincs-e új delegált felhasználó, csatlakoztatott alkalmazás vagy alkalmazásjelszó, amit nem te adtál meg.</li>
  <li><strong>Aláírás és válaszcím:</strong> nem módosította-e valaki, hogy a válaszok máshová menjenek.</li>
</ul>
<div class="kb-tip">
  <p><strong>Tipp:</strong> mielőtt bármit törölsz, készíts képernyőképet a gyanús szabályokról és levelekről. Ha később ki kell deríteni, mi történt, vagy bejelentést kell tenni, ezekre szükség lesz.</p>
</div>

<h2>Szólj a partnereknek, és nézd meg, mi ment ki</h2>
<p>A feltört postafiókkal a csalók legtöbbször pénzt akarnak: a te nevedben kérnek utalást egy új számlaszámra. Ezért:</p>
<ul>
  <li>Nézd át az elküldött és a törölt leveleket: kinek ment ki fizetési kérés, számla vagy csatolmány.</li>
  <li>Az érintett partnereket <strong>telefonon</strong> is értesítsd, és kérd meg őket, hogy a mostani levelekben kapott számlaszámra ne utaljanak. Hogy mire figyeljenek, arról a <a href="/kiberbiztonsag/blog/hamis-szamla-uj-bankszamlaszam/">hamis számláról szóló cikkünk</a> szól.</li>
  <li>Ha már történt utalás, azonnal hívd a bankodat: minél hamarabb jelzed, annál nagyobb az esély a pénz visszatartására.</li>
  <li>Vizsgáltasd át víruskeresővel azt a gépet, amelyikről a fiókot használtad.</li>
</ul>

<h2>Személyes adatok: ne halogasd</h2>
<p>Egy céges postafiókban szinte mindig vannak ügyféladatok: nevek, címek, telefonszámok, szerződések. Ha ezekhez illetéktelen hozzáfért, az <strong>adatvédelmi incidens</strong> lehet, amiről gyorsan kell dönteni. Még aznap beszélj az adatvédelmi felelősöddel vagy tanácsadóddal, és írd le: mikor vetted észre, mi történt, milyen adatok lehettek érintettek, és mit tettél.</p>

<h2>Hogy ne ismétlődjön meg</h2>
<ul>
  <li>Kétlépcsős azonosítás minden céges postafiókon, a munkatársakén is.</li>
  <li>Egyedi, hosszú jelszavak jelszókezelőben: <a href="/kiberbiztonsag/blog/jelszokezelo-a-cegben/">Jelszókezelő a cégben</a>.</li>
  <li>Az SPF, DKIM és DMARC beállítása, hogy a domainedről nehezebb legyen hamis levelet küldeni: <a href="/kiberbiztonsag/blog/spf-dkim-dmarc-erthetoen/">így működik</a>.</li>
  <li>Havonta egy pillantás a továbbítási szabályokra és a belépési előzményekre.</li>
</ul>
<p>A domainedet és a levelezési beállításaidat a <a href="/kiberbiztonsag/domain-figyeles/">domain-figyelés</a> tartja szemmel, a beérkező számlák bankszámlaszámát pedig a <a href="/kiberbiztonsag/szamla-figyelo/">számla-figyelő</a> ellenőrzi. Hogy összességében hol tart a céged, azt a 10 perces <a href="/kiberbiztonsag/gyorsellenorzes/">gyorsellenőrzés</a> mutatja meg. Ha segítség kell a beállításokhoz, <a href="/kiberbiztonsag/#szolgaltatas">keress minket</a>.</p>
HTML,
];
