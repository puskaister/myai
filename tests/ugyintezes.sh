#!/usr/bin/env bash
# Végponttól végpontig teszt a Tanítható chatbothoz: demó és chat (statikus),
# megrendelés, előfizetés-kezelés, tudásbázis csak érvényes előfizetésnél,
# lejárati emlékeztetők. A levelek a MAIL_LOG fájlba mennek.
set -u
BASE="${BASE:-http://127.0.0.1:8007}"
DB_PASS="${DB_PASS:?DB_PASS kell}"
MAIL_LOG="${MAIL_LOG:?MAIL_LOG kell}"
J="$(mktemp)"
FAILS=0
pass() { echo "  ok  $1"; }
fail() { echo "  HIBA $1"; echo "::error title=Tanítható chatbot teszt hiba::$1"; FAILS=$((FAILS + 1)); }
check() { if eval "$2"; then pass "$1"; else fail "$1"; fi; }
get()  { curl -s "$BASE/api/?r=$1" -b "$J" -c "$J"; }
post() { curl -s -w '\n%{http_code}' "$BASE/api/?r=$1" -b "$J" -c "$J" -H 'X-Requested-With: fetch' -H 'Content-Type: application/json' -d "$2"; }
body()   { sed '$d' <<<"$1"; }
status() { tail -n1 <<<"$1"; }
KEY=$(php -r 'echo substr(hash_hmac("sha256", "cron|seged_", "tesztjelszo"), 0, 32);')
TODAY=$(TZ=Europe/Budapest date +%F)

echo "== Demó és chat (telepítés előtt is)"
check "demó oldal, chat, widget" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/")" = 200 ] && curl -s "$BASE/chat.html" | grep -q "kb.php" && curl -s "$BASE/widget.js" | grep -q "chat.html"'
check "a my-ai.hu saját tudásbázisa mindig elérhető" 'curl -s "$BASE/kb.php?u=my-ai" | jq -e "(.temak | length) > 5" >/dev/null && curl -s "$BASE/kb.php?u=minta" | jq -e ".temak | length > 0" >/dev/null'
check "a saját válasza már nem „ingyenes”" '! curl -s "$BASE/kb.php?u=my-ai" | grep -q "ingyenes, szabályalapú" && curl -s "$BASE/kb.php?u=my-ai" | grep -q "5 000 Ft + ÁFA"'
check "a my-ai.hu tudástára: logó, minden ár, cégadatok" 'curl -s "$BASE/kb.php?u=my-ai" | jq -e ".logo == \"/assets/immobilis-logo.svg\" and (.temak | length) >= 30" >/dev/null && curl -s "$BASE/kb.php?u=my-ai" | grep -q "29 990 Ft + ÁFA" && curl -s "$BASE/kb.php?u=my-ai" | grep -q "01-09-684414"'
check "a Followup oldal tudásbázisa mindig elérhető (árak, próba)" 'curl -s "$BASE/kb.php?u=followup" | jq -e "(.temak | length) >= 25 and .temak[0].title == \"Mi a Followup?\"" >/dev/null && curl -s "$BASE/kb.php?u=followup" | grep -q "149 000 Ft + ÁFA" && curl -s "$BASE/kb.php?u=followup" | grep -q "10 napig ingyen"'
kbd() { php -r 'require "apps/ugyintezes/api/lib/kb-datum.php"; echo kb_for_date(file_get_contents("apps/ugyintezes/ugyfelek/followup.json"), $argv[1]);' "$1"; }
check "a decemberi akció magától lejár (dec. 31., jan. 1., febr. 1.)" '[ "$(kbd 2026-12-31 | grep -o "ecemberi akció" | wc -l)" = 3 ] && [ "$(kbd 2027-01-01 | grep -o "ecemberi akció" | wc -l)" = 1 ] && [ "$(kbd 2027-02-01 | grep -o "ecemberi akció" | wc -l)" = 0 ] && kbd 2027-02-01 | grep -q "149 000 Ft"'
check "euróban az üzemeltetés havi 29 €" 'curl -s "$BASE/kb.php?u=followup-en" | grep -q "€29 + VAT / month" && curl -s "$BASE/kb.php?u=followup-de" | grep -q "29 € zzgl. MwSt. / Monat" && ! curl -s "$BASE/kb.php?u=followup-en" | grep -qE "€(49|79|269) "' 
check "a chat fejléce logót tud mutatni" 'curl -s "$BASE/chat.html" | grep -q "className=.logo."'
check "cron telepítés előtt: kihagyva" 'curl -s "$BASE/cron.php" | jq -e ".skipped" >/dev/null'

echo "== Telepítés"
out=$(curl -s "$BASE/install.php" -d name=Admin -d email=admin@example.com -d password=titkos123 -d password2=titkos123 --data-urlencode dbpass="$DB_PASS")
check "telepítés" 'grep -q "Kész!" <<<"$out"'
check "díj: 5000 + 27% ÁFA = 6350" 'get price | jq -e ".net == 5000 and .gross == 6350" >/dev/null'

echo "== Megrendelés"
r=$(post order '{"company":"Kovács Iroda Kft.","contact_name":"Kovács Anna","email":"anna@kovacs.hu"}')
check "feltételek elfogadása nélkül 422" '[ "$(status "$r")" = 422 ]'
r=$(post order '{"company":"Spam Kft.","contact_name":"Spam","email":"spam@example.com","accept":true,"website_url_hp":"http://spam"}')
check "csapda mezővel érkező (robot) megrendelés csendben eldobva" '[ "$(status "$r")" = 200 ]'
: > "$MAIL_LOG"
r=$(post order '{"company":"Kovács Iroda Kft.","contact_name":"Kovács Anna","email":"anna@kovacs.hu","phone":"+36 30 111 2222","website":"https://kovacs.hu","billing_address":"1111 Budapest, Fő u. 1.","tax_number":"12345678-1-41","message":"Nyitvatartás, árak","accept":true}')
check "megrendelés elküldve" '[ "$(status "$r")" = 200 ]'
check "visszaigazolás az ügyfélnek, értesítés az adminnak" 'grep -q "To: anna@kovacs.hu" "$MAIL_LOG" && grep -q "To: admin@example.com" "$MAIL_LOG" && grep -q "Köszönjük, megkaptuk" "$MAIL_LOG"'

echo "== Admin: ügyfél, tudásbázis, befizetés"
check "belépés nélkül tiltott" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/?r=admin/customers")" = 401 ]'
r=$(post login '{"email":"admin@example.com","password":"titkos123"}'); check "belépés" '[ "$(status "$r")" = 200 ]'
echo "== Tanítás: a my-ai.hu chatbotja"
K=$(get "admin/kb&bot=my-ai")
check "alap tudástár (fájlból)" 'jq -e ".source == \"file\" and (.kb.temak | length) >= 30" <<<"$K" >/dev/null'
NEW=$(jq -c '.kb | .temak = ([{"title":"Tanított téma","keys":["zebracsikos"],"answer":"Ezt az adminban tanítottuk.","elsobbseg":9}] + .temak)' <<<"$K")
r=$(post admin/kb/save "{\"bot\":\"my-ai\",\"kb\":$NEW}"); check "tanítás mentve" '[ "$(status "$r")" = 200 ]'
check "a chat azonnal a tanított tudással válaszol" 'curl -s "$BASE/kb.php?u=my-ai" | jq -e ".temak[0].title == \"Tanított téma\" and .temak[0].elsobbseg == 5 and .logo" >/dev/null'
check "az admin a tanított változatot mutatja" 'get "admin/kb&bot=my-ai" | jq -e ".source == \"db\"" >/dev/null'
r=$(post admin/kb/save '{"bot":"my-ai","kb":{"temak":[{"title":"","answer":"x"}]}}'); check "hiányos téma elutasítva" '[ "$(status "$r")" = 400 ]'
r=$(post admin/kb/save '{"bot":"my-ai","kb":{"logo":"javascript:alert(1)","temak":[{"title":"a","answer":"b"}]}}'); check "veszélyes logó-cím elutasítva" '[ "$(status "$r")" = 400 ]'
r=$(post admin/kb/reset '{"bot":"my-ai"}'); check "vissza az alapra" '[ "$(status "$r")" = 200 ] && curl -s "$BASE/kb.php?u=my-ai" | jq -e ".temak[0].title != \"Tanított téma\"" >/dev/null'
L=$(get admin/customers)
CID=$(jq '.customers[0].id' <<<"$L"); SLUG=$(jq -r '.customers[0].slug' <<<"$L")
check "a robot megrendelése nem került be" '[ "$(jq ".customers | length" <<<"$L")" = 1 ]'
check "megrendelés a listán, állapot: megrendelve, azonosító a cégnévből" 'jq -e ".customers[0].status == \"pending\" and .customers[0].slug == \"kovacs-iroda-kft\"" <<<"$L" >/dev/null'
check "tudásbázis nélkül a chat nem kap semmit (404)" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/kb.php?u=$SLUG")" = 404 ]'
C=$(get "admin/customer&id=$CID")
check "beépítő kód csak az adminban" 'jq -e ".embed | test(\"widget.js\") and test(\"data-ugyfel=\\\"kovacs-iroda-kft\\\"\")" <<<"$C" >/dev/null'
save() { post admin/customer/save "{\"id\":$CID,\"name\":\"Kovács Iroda Kft.\",\"email\":\"anna@kovacs.hu\",\"contact_name\":\"Kovács Anna\",\"status\":\"$1\",\"paid_until\":\"$2\",\"kb_json\":$3}"; }
KB=$(jq -Rs . <<<'{"nev":"Kovács Iroda","udvozles":"Jó napot!","temak":[{"title":"Nyitvatartás","keys":["nyitva"],"answer":"H–P 8–16"}]}')
r=$(save pending "" '"{nem json"'); check "hibás tudásbázis elutasítva" '[ "$(status "$r")" = 400 ]'
r=$(save pending "" "$KB"); check "tudásbázis mentve" '[ "$(status "$r")" = 200 ]'
check "a tanító felület az ügyfél tudástárát mutatja" 'get "admin/kb&customer=$CID" | jq -e ".kb.temak[0].title == \"Nyitvatartás\" and .live == false" >/dev/null'
check "befizetés előtt a chat szünetel" 'curl -s "$BASE/kb.php?u=$SLUG" | jq -e ".inactive == true" >/dev/null'
r=$(post admin/payment/add "{\"id\":$CID,\"months\":1,\"note\":\"átutalás\"}")
check "befizetés: +1 hónap, aktív" '[ "$(status "$r")" = 200 ] && [ "$(body "$r" | jq -r .paid_until)" \> "$TODAY" ]'
check "érvényes előfizetésnél a chat a tudásbázisból válaszol" 'curl -s "$BASE/kb.php?u=$SLUG" | jq -e ".temak[0].title == \"Nyitvatartás\" and .nev == \"Kovács Iroda\"" >/dev/null'
check "havi bevétel (nettó) a listán" 'get admin/customers | jq -e ".mrr_net == 5000" >/dev/null'
P1=$(get "admin/customer&id=$CID" | jq -r .customer.paid_until)
post admin/payment/add "{\"id\":$CID,\"months\":3}" >/dev/null
P2=$(get "admin/customer&id=$CID" | jq -r .customer.paid_until)
check "hosszabbítás a meglévő lejárattól (+3 hónap)" '[ "$(TZ=Europe/Budapest date -d "$P1 +3 month" +%F)" = "$P2" ]'
r=$(save paused "$P2" "$KB"); check "szüneteltetve → a chat szünetel" 'curl -s "$BASE/kb.php?u=$SLUG" | jq -e ".inactive == true" >/dev/null'

echo "== Ügyfél-fiók: saját belépés, csak a saját chatbot"
J2="$(mktemp)"
pget()  { curl -s "$BASE/api/?r=$1" -b "$J2" -c "$J2"; }
ppost() { curl -s -w '\n%{http_code}' "$BASE/api/?r=$1" -b "$J2" -c "$J2" -H 'X-Requested-With: fetch' -H 'Content-Type: application/json' -d "$2"; }
check "belépés nélkül nem éri el" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/?r=portal/kb")" = 401 ]'
check "a fiók oldal betölt" 'curl -s "$BASE/fiok/" | grep -q "portal.js"'
: > "$MAIL_LOG"
r=$(post admin/customer/invite "{\"id\":$CID}"); check "belépési link elküldve az ügyfélnek" '[ "$(status "$r")" = 200 ] && grep -q "To: anna@kovacs.hu" "$MAIL_LOG"'
TOKEN=$(grep -oE "fiok/\?token=[a-f0-9]{64}" "$MAIL_LOG" | head -1 | cut -d= -f2)
check "a levélben ott a jelszóbeállító link" '[ ${#TOKEN} = 64 ]'
r=$(ppost portal/password '{"token":"'"$TOKEN"'","password":"rovid"}'); check "rövid jelszó elutasítva" '[ "$(status "$r")" = 400 ]'
r=$(ppost portal/password '{"token":"'"$TOKEN"'","password":"ugyfel123"}'); check "jelszó beállítva, belépve" '[ "$(status "$r")" = 200 ] && body "$r" | jq -e ".customer.slug == \"kovacs-iroda-kft\"" >/dev/null'
r=$(ppost portal/password '{"token":"'"$TOKEN"'","password":"masik1234"}'); check "a link csak egyszer használható" '[ "$(status "$r")" = 400 ]'
check "csak a saját tudástárát kapja" 'pget portal/kb | jq -e ".kb.temak[0].title == \"Nyitvatartás\"" >/dev/null'
check "az admin felületet nem éri el" '[ "$(curl -s -o /dev/null -w "%{http_code}" -b "$J2" "$BASE/api/?r=admin/kb&bot=my-ai")" = 401 ]'
r=$(ppost portal/kb/save '{"kb":{"nev":"Kovács Iroda","temak":[{"title":"Parkolás","keys":["parkol"],"answer":"Az udvarban ingyenes."},{"title":"Nyitvatartás","keys":["nyitva"],"answer":"H–P 8–16"}]}}')
check "az ügyfél menti a saját tanítását" '[ "$(status "$r")" = 200 ]'
check "a mentett tanítás megmarad (a chat aktív előfizetésnél ezt adja)" 'pget portal/kb | jq -e ".kb.temak[0].title == \"Parkolás\" and .live == false" >/dev/null'
check "a my-ai.hu chatbotja érintetlen" 'curl -s "$BASE/kb.php?u=my-ai" | jq -e "[.temak[].title] | index(\"Parkolás\") == null" >/dev/null'
check "az admin látja, hogy van belépése" 'get admin/customers | jq -e ".customers[0].has_portal == true and (.customers[0] | has(\"portal_password_hash\") | not)" >/dev/null'
r=$(ppost portal/logout '{}'); r=$(ppost portal/login '{"email":"anna@kovacs.hu","password":"rossz-jelszo"}'); check "rossz jelszó: 401" '[ "$(status "$r")" = 401 ]'
r=$(ppost portal/login '{"email":"anna@kovacs.hu","password":"ugyfel123"}'); check "belépés email + jelszóval" '[ "$(status "$r")" = 200 ]'
: > "$MAIL_LOG"
r=$(ppost portal/forgot '{"email":"anna@kovacs.hu"}'); check "elfelejtett jelszó: link emailben" '[ "$(status "$r")" = 200 ] && grep -q "1 óráig érvényes" "$MAIL_LOG"'

echo "== Weboldal-karbantartás (előfizetés)"
care() { post care/order "{\"plan\":\"$1\",\"cycle\":\"$2\",\"company\":\"$3\",\"contact_name\":\"Karb Anna\",\"email\":\"karb@example.com\",\"website\":\"https://karb.hu\",\"billing_address\":\"1111 Budapest, Fő u. 1.\",\"accept\":${4:-true}}"; }
mysql -h127.0.0.1 -uidopont -p"$DB_PASS" idopont -e "DELETE FROM seged_rate_limits WHERE k LIKE 'order:%'" 2>/dev/null
r=$(care alap monthly "Karb Kft." false); check "karbantartás: ÁSZF nélkül 422" '[ "$(status "$r")" = 422 ]'
r=$(care nincs monthly "Karb Kft."); check "karbantartás: ismeretlen csomag 422" '[ "$(status "$r")" = 422 ]'
mysql -h127.0.0.1 -uidopont -p"$DB_PASS" idopont -e "DELETE FROM seged_rate_limits WHERE k LIKE 'order:%'" 2>/dev/null
: > "$MAIL_LOG"
r=$(care alap monthly "Havi Kft."); check "havi megrendelés: visszaigazolás és értesítés" '[ "$(status "$r")" = 200 ] && grep -q "To: karb@example.com" "$MAIL_LOG" && grep -q "To: admin@example.com" "$MAIL_LOG" && grep -q "20 000 Ft + ÁFA / hó (bruttó 25 400 Ft)" "$MAIL_LOG" && grep -q "megkezdett hónap" "$MAIL_LOG"'
: > "$MAIL_LOG"
r=$(care uzlet yearly "Éves Kft."); check "éves megrendelés: 10 havi díj" '[ "$(status "$r")" = 200 ] && grep -q "350 000 Ft + ÁFA / év (bruttó 444 500 Ft)" "$MAIL_LOG"'
r=$(care premium monthly "Prémium Kft."); check "prémium megrendelés" '[ "$(status "$r")" = 200 ]'
check "belépés nélkül a lista tiltott" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/?r=admin/care")" = 401 ]'
crow() { get admin/care | jq -c ".rows[] | select(.name == \"$1\")"; }
check "három új megrendelés, bevétel még nincs" 'get admin/care | jq -e "(.rows | length) == 3 and .mrr_net == 0 and ([.rows[].status] | unique) == [\"pending\"]" >/dev/null'
M=$(crow "Havi Kft." | jq .id); Y=$(crow "Éves Kft." | jq .id); P=$(crow "Prémium Kft." | jq .id)
r=$(post admin/care/pay "{\"id\":$M}"); MU=$(body "$r" | jq -r .paid_until)
check "havi befizetés: kb. egy hónap" '[ "$(status "$r")" = 200 ] && crow "Havi Kft." | jq -e ".status == \"active\" and .days_left >= 26 and .days_left <= 30" >/dev/null'
r=$(post admin/care/pay "{\"id\":$Y}"); YU=$(body "$r" | jq -r .paid_until)
check "éves befizetés: 12 hónap" 'crow "Éves Kft." | jq -e ".days_left >= 363 and .days_left <= 365" >/dev/null'
check "havi bevétel: 20 000 + 350 000 / 12" 'get admin/care | jq -e ".mrr_net == 49167" >/dev/null'
ccron() { curl -s "$BASE/cron.php?key=$KEY&date=$(TZ=Europe/Budapest date -d "$1" +%F)" | jq -c .care; }
: > "$MAIL_LOG"
check "havi: 7 nappal előtte emlékeztető, csak egyszer" 'ccron "$MU -7 days" | jq -e ".reminders == 1 and .failed == 0" >/dev/null && grep -q "karbantartása" "$MAIL_LOG" && ccron "$MU -7 days" | jq -e ".reminders == 0" >/dev/null'
: > "$MAIL_LOG"
r=$(post admin/care/cancel "{\"id\":$M}")
check "havi felmondás: a kifizetett hónap végén, visszaigazolással" '[ "$(body "$r" | jq -r .ends)" = "$MU" ] && crow "Havi Kft." | jq -e ".status == \"cancelled\" and .running == true" >/dev/null && grep -q "To: karb@example.com" "$MAIL_LOG"'
check "felmondás után nincs lejárati levél" 'ccron "$MU +1 day" | jq -e ".reminders == 0 and .expired == 0" >/dev/null'
check "éves: 30 nappal előtte emlékeztető" 'ccron "$YU -30 days" | jq -e ".reminders == 1" >/dev/null'
check "éves: lejárt értesítés egyszer" 'ccron "$YU +1 day" | jq -e ".expired == 1" >/dev/null && ccron "$YU +1 day" | jq -e ".expired == 0" >/dev/null'
r=$(post admin/care/save "{\"id\":$P,\"plan\":\"alap\",\"cycle\":\"yearly\",\"status\":\"pending\",\"email\":\"karb@example.com\",\"paid_until\":\"\"}")
check "csomagváltás: az új csomag ára" '[ "$(status "$r")" = 200 ] && crow "Prémium Kft." | jq -e ".price_net == 200000 and .paid_until == null" >/dev/null'
r=$(post admin/care/delete "{\"id\":$P}"); check "törlés" '[ "$(status "$r")" = 200 ] && get admin/care | jq -e "(.rows | length) == 2" >/dev/null'

echo "== Letöltőkódok (önálló időpontfoglaló)"
check "kód nélkül: űrlap" 'curl -s "$BASE/letoltes.php" | grep -q "Letöltés kóddal"'
check "érvénytelen kód: 404" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/letoltes.php?kod=IDO-AAAA-BBBB-CCCC")" = 404 ]'
check "termék a listán, a csomag megvan" 'get admin/licenses | jq -e ".products[0].id == \"idopontfoglalo\" and .products[0].ready == true" >/dev/null'
r=$(post admin/license/create '{"product":"idopontfoglalo","buyer_name":"Teszt Gumiszerviz","buyer_email":"rossz-cim"}'); check "hibás email: elutasítva" '[ "$(status "$r")" = 400 ]'
: > "$MAIL_LOG"
r=$(post admin/license/create '{"product":"idopontfoglalo","buyer_name":"Teszt Gumiszerviz","buyer_email":"vevo@example.com","max_downloads":2,"send":true}')
LCODE=$(body "$r" | jq -r .code)
check "kód elkészült és elküldve" '[ "$(status "$r")" = 200 ] && [[ "$LCODE" =~ ^IDO-[A-Z0-9]{4}-[A-Z0-9]{4}-[A-Z0-9]{4}$ ]] && grep -q "To: vevo@example.com" "$MAIL_LOG" && grep -q "letoltes.php?kod=$LCODE" "$MAIL_LOG"'
check "letöltés kóddal (kisbetűvel is), tiszta zip a védő sor nélkül" '[ "$(curl -s -o /dev/null -w "%{http_code} %{content_type}" "$BASE/letoltes.php?kod=$(tr A-Z a-z <<<"$LCODE")")" = "200 application/zip" ] && [ "$(curl -s "$BASE/letoltes.php?kod=$LCODE")" = "PK<?php ez nem futhat ?>-teszt" ]'
check "a csomag közvetlenül megnyitva semmit nem ad ki" '[ "$(curl -s -o /dev/null -w "%{http_code} %{size_download}" "$BASE/csomagok/idopontfoglalo.zip.php")" = "404 0" ]'
curl -s -o /dev/null "$BASE/letoltes.php?kod=$LCODE"
check "a letöltések száma korlátozott" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/letoltes.php?kod=$LCODE")" = 403 ] && get admin/licenses | jq -e ".licenses[0].downloads == 2" >/dev/null'
r=$(post admin/license/create '{"product":"idopontfoglalo","buyer_name":"Másik","buyer_email":"masik@example.com"}'); C2=$(body "$r" | jq -r .code)
post admin/license/toggle "{\"id\":$(get admin/licenses | jq '.licenses[0].id')}" >/dev/null
check "letiltott kód: 403" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/letoltes.php?kod=$C2")" = 403 ]'
echo "== Letöltésszámláló"
UA='Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Safari/605.1.15'
check "eddig csak robot-letöltés volt (curl): nincs számolva" 'get admin/downloads | jq -e "([.products[].total] | add) == 0 and (.daily | length) == 30" >/dev/null'
r=$(post admin/license/create '{"product":"idopontfoglalo","buyer_name":"Számláló","buyer_email":"szamlalo@example.com","max_downloads":5}'); C3=$(body "$r" | jq -r .code)
curl -s -o /dev/null -A "$UA" "$BASE/letoltes.php?kod=$C3"
curl -s -o /dev/null -A "$UA" "$BASE/letoltes.php?kod=$C3"
curl -s -o /dev/null -A "facebookexternalhit/1.1" "$BASE/letoltes.php?kod=$C3"
check "böngészős letöltés számol, linkelőnézet nem" 'get admin/downloads | jq -e "(.products[] | select(.id == \"idopontfoglalo\") | .today == 2 and .total == 2 and .d7 == 2) and .daily[-1].total == 2" >/dev/null'
check "ingyenes appok a listán (0-val)" 'get admin/downloads | jq -e "[.products[].id] | contains([\"latogatoszamlalo\",\"evfordulok\",\"bevasarlolista\"])" >/dev/null'
check "számláló belépés nélkül nem érhető el" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/?r=admin/downloads")" = 401 ]'
check "ügyfél nem éri el a kódokat" '[ "$(curl -s -o /dev/null -w "%{http_code}" -b "$J2" "$BASE/api/?r=admin/licenses")" = 401 ]'

echo "== Lejárati kör"
check "rossz kulcs 403" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/cron.php?key=rossz")" = 403 ]'
IN7=$(TZ=Europe/Budapest date -d "$TODAY +7 day" +%F)
save active "$IN7" "$KB" >/dev/null
: > "$MAIL_LOG"
c=$(curl -s "$BASE/cron.php?key=$KEY")
check "7 nappal a lejárat előtt emlékeztető" 'jq -e ".reminders == 1 and .failed == 0" <<<"$c" >/dev/null && grep -q "7 nap múlva lejár" "$MAIL_LOG" && grep -q "6 350 Ft" "$MAIL_LOG"'
check "ugyanaznap másodszor nem küld" 'curl -s "$BASE/cron.php?key=$KEY" | jq -e ".reminders == 0" >/dev/null'
YDAY=$(TZ=Europe/Budapest date -d "$TODAY -1 day" +%F)
save active "$YDAY" "$KB" >/dev/null
check "lejárt → a chat szünetel" 'curl -s "$BASE/kb.php?u=$SLUG" | jq -e ".inactive == true" >/dev/null'
: > "$MAIL_LOG"
c=$(curl -s "$BASE/cron.php?key=$KEY")
check "lejárati értesítés (ügyfél + admin)" 'jq -e ".expired == 1" <<<"$c" >/dev/null && grep -q "lejárt" "$MAIL_LOG" && grep -q "To: admin@example.com" "$MAIL_LOG"'
check "lejárati értesítés egyszer" 'curl -s "$BASE/cron.php?key=$KEY" | jq -e ".expired == 0" >/dev/null'

echo "== Nálunk üzemeltetett foglalók (havi díj hó 5-ig, 10 nap után felfüggesztés)"
SQL() { mysql -h127.0.0.1 -uidopont -p"$DB_PASS" idopont -e "$1" 2>/dev/null; }
SQL "CREATE TABLE IF NOT EXISTS demo_settings (k VARCHAR(64) NOT NULL PRIMARY KEY, v MEDIUMTEXT NOT NULL); REPLACE INTO demo_settings (k, v) VALUES ('business', '{\"name\":\"Demo Gumi\",\"email\":\"\"}'), ('notify', '{\"admin_email\":\"gumi@example.com\"}')"
hrow() { get admin/hosting | jq -c '.rows[0]'; }
check "lista: a foglaló neve és értesítési címe, még nincs nyilvántartva" 'hrow | jq -e ".dir == \"demofoglalo\" and .name == \"Demo Gumi\" and .email == \"gumi@example.com\" and .status == \"untracked\"" >/dev/null'
check "belépés nélkül tiltott" '[ "$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/?r=admin/hosting")" = 401 ]'
r=$(post admin/hosting/pay '{"dir":"demofoglalo","months":1}')
EOM=$(TZ=Europe/Budapest date -d "$(date +%Y-%m-01) +1 month -1 day" +%F)
check "első befizetés: a folyó hónap végéig fizetve" '[ "$(status "$r")" = 200 ] && [ "$(body "$r" | jq -r .paid_until)" = "$EOM" ] && hrow | jq -e ".status == \"ok\"" >/dev/null'
r=$(post admin/hosting/pay '{"dir":"demofoglalo","months":2}')
EOM2=$(TZ=Europe/Budapest date -d "$(date +%Y-%m-01) +3 months -1 day" +%F)
check "további 2 hónap: a fizetett időszak végétől" '[ "$(body "$r" | jq -r .paid_until)" = "$EOM2" ]'
check "ismeretlen foglaló: 404" '[ "$(status "$(post admin/hosting/pay "{\"dir\":\"nincs\",\"months\":1}")")" = 404 ]'
check "rossz hónapszám: 400" '[ "$(status "$(post admin/hosting/pay "{\"dir\":\"demofoglalo\",\"months\":13}")")" = 400 ]'
hsave() { post admin/hosting/save "{\"dir\":\"demofoglalo\",\"paid_until\":\"$1\",\"mode\":\"${2:-auto}\",\"email\":\"\",\"note\":\"\"}" >/dev/null; }
D() { TZ=Europe/Budapest date -d "$TODAY $1 days" +%F; }
hsave "$(D -3)"
check "határidőn belül (hó 5-ig): fizetendő, nincs levél" 'hrow | jq -e ".status == \"due\"" >/dev/null && curl -s "$BASE/cron.php?key=$KEY" | jq -e ".hosting.late == 0 and .hosting.suspended == 0" >/dev/null'
hsave "$(D -8)"
: > "$MAIL_LOG"
c=$(curl -s "$BASE/cron.php?key=$KEY")
check "határidő után: késik, emlékeztető az ügyfélnek és nekünk" 'hrow | jq -e ".status == \"late\" and .suspend_from != \"\"" >/dev/null && jq -e ".hosting.late == 1" <<<"$c" >/dev/null && grep -q "To: gumi@example.com" "$MAIL_LOG" && grep -q "To: admin@example.com" "$MAIL_LOG"'
check "emlékeztető időszakonként egyszer" 'curl -s "$BASE/cron.php?key=$KEY" | jq -e ".hosting.late == 0" >/dev/null'
hsave "$(D -16)"
: > "$MAIL_LOG"
c=$(curl -s "$BASE/cron.php?key=$KEY")
check "határidő + 10 nap után: felfüggesztve, értesítés" 'hrow | jq -e ".status == \"suspended\"" >/dev/null && jq -e ".hosting.suspended == 1" <<<"$c" >/dev/null && grep -q "To: gumi@example.com" "$MAIL_LOG"'
hsave "$(D -15)"
check "a 10. napon még nincs felfüggesztve" 'hrow | jq -e ".status == \"late\"" >/dev/null'
hsave "$(D -40)" active
check "kézzel bekapcsolva: késés ellenére működik" 'hrow | jq -e ".status == \"active\"" >/dev/null'
hsave "$EOM" suspended
check "kézzel felfüggesztve: fizetett időszakban is" 'hrow | jq -e ".status == \"suspended\"" >/dev/null'
check "a táblában a foglaló ezt olvassa" '[ "$(SQL "SELECT mode FROM seged_hosting WHERE dir = '"'"'demofoglalo'"'"'" | tail -n1)" = suspended ]'

echo
if [ "$FAILS" -gt 0 ]; then echo "$FAILS teszt HIBÁS"; exit 1; fi
echo "Tanítható chatbot: minden teszt rendben."
