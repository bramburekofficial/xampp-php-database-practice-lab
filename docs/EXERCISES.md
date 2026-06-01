# Cvičení

Tato stránka je hlavní plán práce pro trainee. Každé cvičení je rozdělené na malé kroky, protože cílem není jen opsat kód, ale pochopit celý flow: browser → HTML formulář → POST request → PHP → validace → PDO → databáze → phpMyAdmin.

Stejný obsah najdeš také lokálně na stránce:

~~~text
http://localhost/xampp-php-database-practice-lab/pages/exercises.php
~~~

Pracuj ve větvi:

~~~bash
git checkout -b feature/php-database-form
~~~


## 1. Spusť XAMPP, Apache a MySQL

### Cíl

Spustit lokální vývojové prostředí, aby PHP stránky a databáze mohly běžet na tvém počítači.

### Proč to děláme

Bez Apache se PHP soubor nezpracuje jako serverová stránka. Bez MySQL/MariaDB se formulář nemá kam uložit. Toto cvičení je základ pro všechno další.

### Co se naučíš

- co je XAMPP Control Panel
- k čemu slouží Apache
- k čemu slouží MySQL/MariaDB
- jak poznat, že lokální server běží

### Soubory, kterých se to týká

- README.md
- docs/SETUP-XAMPP.md
- pages/setup-xampp.php
- v tomto cvičení většinou neupravuješ kód

### Kroky krok za krokem

1. Otevři XAMPP Control Panel.
2. Najdi řádek Apache a klikni na Start.
3. Najdi řádek MySQL a klikni na Start.
4. Počkej, až se oba moduly označí jako běžící.
5. Otevři browser a zkus http://localhost/.
6. Pokud se něco nespustí, otevři Troubleshooting a najdi problém s Apache, MySQL nebo portem.

### Jak to otestovat

- V XAMPP Control Panelu vidíš, že Apache běží.
- V XAMPP Control Panelu vidíš, že MySQL běží.
- URL http://localhost/ se otevře v browseru.
- Umíš říct, že Apache obsluhuje web a MySQL/MariaDB ukládá data.

### Kritéria hotovo

- Apache běží.
- MySQL běží.
- localhost odpovídá.
- Trainee ví, proč budou pro tento projekt potřeba oba moduly.

### Co má být v pull requestu

- krátký popis, jak jsi spustil/a XAMPP
- screenshot XAMPP Control Panelu nebo lokální stránky
- poznámka, pokud jsi musel/a řešit port nebo jiný problém

### Časté chyby

- spuštěný je jen Apache, ale MySQL neběží
- spuštěný je jen MySQL, ale web přes localhost nefunguje
- port 80 používá jiná aplikace
- trainee otevře soubor z disku místo localhost

### Jak to mentor ověří

- zeptá se, co dělá Apache
- zeptá se, co dělá MySQL/MariaDB
- nechá trainee otevřít localhost
- zkontroluje, že trainee umí najít XAMPP log nebo Troubleshooting




## 2. Ověř, že PHP běží přes localhost

### Cíl

Otevřít projekt přes localhost a pochopit, proč PHP stránka potřebuje server.

### Proč to děláme

Když otevřeš PHP soubor dvojklikem, browser ho neumí správně zpracovat. PHP musí spustit server, v tomto projektu Apache z XAMPP.

### Co se naučíš

- rozdíl mezi file:// a http://localhost/
- proč PHP běží na serveru
- jak otevřít kořen projektu v htdocs
- jak poznat, že stránka prošla přes Apache

### Soubory, kterých se to týká

- index.php
- includes/header.php
- includes/footer.php
- pages/setup-xampp.php
- README.md

### Kroky krok za krokem

1. Zkontroluj, že projekt je ve složce C:\xampp\htdocs\xampp-php-database-practice-lab.
2. Spusť Apache v XAMPP.
3. Otevři http://localhost/xampp-php-database-practice-lab/.
4. Klikni v navigaci na Teorie, Instalace XAMPP a Cvičení.
5. Všimni si, že URL začíná na http://localhost, ne na file://.
6. Zkus vlastními slovy vysvětlit, proč PHP potřebuje Apache.

### Jak to otestovat

- Homepage se otevře přes localhost.
- Navigace funguje.
- V browseru nevidíš PHP zdrojový kód.
- CSS se načítá a stránka není úplně bez stylů.

### Kritéria hotovo

- projekt běží na lokální URL
- hlavní stránky se otevírají
- trainee chápe rozdíl mezi otevřením souboru a requestem přes server

### Co má být v pull requestu

- screenshot homepage s viditelnou localhost URL
- krátké vysvětlení, proč PHP neotevíráme dvojklikem
- poznámka, kde je projekt v htdocs

### Časté chyby

- projekt je v Documents nebo Downloads, ale ne v htdocs
- URL obsahuje překlep v názvu složky
- Apache není spuštěný
- browser zobrazuje PHP kód místo hotové stránky

### Jak to mentor ověří

- zkontroluje URL v adresním řádku
- nechá trainee otevřít dvě různé stránky z navigace
- zeptá se, co znamená localhost
- zeptá se, proč PHP musí běžet přes server




## 3. Vytvoř databázi v phpMyAdmin

### Cíl

Importovat databázi practice_form_db a tabulku inquiries pomocí souboru database/schema.sql.

### Proč to děláme

Formulářová data se nemají ztratit po obnovení stránky. Databáze je místo, kam se později uloží každá cvičná poptávka.

### Co se naučíš

- jak otevřít phpMyAdmin
- co je databáze a tabulka
- co znamená sloupec a řádek
- jak importovat SQL soubor
- proč používáme utf8mb4 pro češtinu

### Soubory, kterých se to týká

- database/schema.sql
- docs/DATABASE.md
- pages/database.php
- docs/SETUP-XAMPP.md

### Kroky krok za krokem

1. Spusť Apache a MySQL v XAMPP.
2. Otevři http://localhost/phpmyadmin/.
3. Najdi záložku Import.
4. Vyber soubor database/schema.sql z projektu.
5. Spusť import.
6. V levém menu najdi databázi practice_form_db.
7. Otevři tabulku inquiries a projdi její sloupce.

### Jak to otestovat

- V phpMyAdmin existuje databáze practice_form_db.
- Uvnitř existuje tabulka inquiries.
- Tabulka má sloupce id, name, email, phone, service, message, consent a created_at.
- Diakritika v názvech stránek projektu se zobrazuje správně.

### Kritéria hotovo

- database/schema.sql byl importován
- practice_form_db existuje
- inquiries existuje
- trainee umí vysvětlit aspoň id, email, message a created_at

### Co má být v pull requestu

- screenshot databáze nebo tabulky v phpMyAdmin
- krátké vysvětlení, co je řádek a co je sloupec
- odpověď, proč je created_at užitečné

### Časté chyby

- import byl spuštěný nad špatným souborem
- MySQL neběží
- trainee vytvoří jiný název databáze
- tabulka inquiries chybí
- import skončí chybou, ale trainee ji nepřečte

### Jak to mentor ověří

- otevře phpMyAdmin a zkontroluje databázi
- zeptá se na význam tabulky inquiries
- nechá trainee ukázat sloupce
- ověří, že trainee ví, kde bude hledat uložené formuláře




## 4. Připrav HTML formulář s metodou POST

### Cíl

Zkontrolovat HTML formulář, jeho metodu POST, action submit.php a správné názvy polí.

### Proč to děláme

PHP v submit.php najde hodnoty podle name atributů. Pokud má formulář špatnou metodu nebo špatné názvy polí, server nedostane data tak, jak očekává.

### Co se naučíš

- co znamená method="POST"
- co znamená action="submit.php"
- proč input potřebuje name atribut
- jak souvisí HTML formulář a $_POST v PHP

### Soubory, kterých se to týká

- practice-form.php
- submit.php
- pages/php-form-flow.php
- docs/PHP-FORM-FLOW.md

### Kroky krok za krokem

1. Otevři practice-form.php.
2. Najdi tag form.
3. Zkontroluj, že formulář používá method="POST".
4. Zkontroluj, že action míří na submit.php.
5. Zkontroluj pole name, email, phone, service, message a consent.
6. Otevři formulář přes localhost a odešli testovací hodnoty.
7. Podívej se, že se otevře submit.php se starter zprávou.

### Jak to otestovat

- Formulář se otevře na lokální URL.
- Po kliknutí na Odeslat se načte submit.php.
- submit.php pozná POST request a zobrazí placeholder zprávu.
- Povinná pole jsou ve formuláři označená.

### Kritéria hotovo

- formulář používá POST
- formulář posílá na submit.php
- name atributy odpovídají budoucím klíčům v $_POST
- trainee ví, proč phone může být nepovinný

### Co má být v pull requestu

- screenshot formuláře
- seznam polí, která formulář odesílá
- vysvětlení, proč je name atribut důležitý

### Časté chyby

- formulář má method GET
- action míří na špatný soubor
- input má id, ale chybí mu name
- checkbox consent se neřeší, když není zaškrtnutý

### Jak to mentor ověří

- zkontroluje HTML formuláře
- nechá trainee ukázat method, action a name
- odešle formulář a sleduje submit.php
- zeptá se, co bude v $_POST




## 5. Načti data z formuláře v PHP

### Cíl

V submit.php načíst hodnoty z $_POST a připravit je pro validaci.

### Proč to děláme

PHP musí nejdřív bezpečně získat data z requestu. Teprve potom může rozhodnout, jestli jsou data platná a jestli se smí uložit.

### Co se naučíš

- co je superglobální pole $_POST
- jak se input name atribut mapuje na klíč v $_POST
- jaký je rozdíl mezi chybějícím polem a prázdnou hodnotou
- proč nezaškrtnutý checkbox nemusí být v $_POST vůbec
- jak si lokálně bezpečně zobrazit POST data při učení

### Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/PHP-FORM-FLOW.md
- pages/php-form-flow.php

### Kroky krok za krokem

1. Otevři practice-form.php a podívej se na name atributy jednotlivých polí.
2. Otevři submit.php a nejdřív ověř, že request method je POST.
3. Načti name, email, phone, service a message z $_POST podle stejných názvů.
4. Použij trim pro textové hodnoty, aby mezery na začátku a konci nedělaly zmatek.
5. Consent načti opatrně, protože nezaškrtnutý checkbox nemusí přijít v $_POST vůbec.
6. Rozlišuj chybějící pole a prázdnou hodnotu: chybějící pole není v poli $_POST, prázdná hodnota je typicky prázdný string.
7. Pro lokální učení si můžeš dočasně vypsat POST data, ale výpis před PR odstraň nebo jasně označ jako debug.
8. var_dump je užitečný jen lokálně při učení. Nenechávej ho jako finální uživatelský výstup.
9. Ještě nepřidávej INSERT do databáze.

### Jak to otestovat

- Odešli formulář s vyplněnými hodnotami.
- Zkontroluj, že submit.php rozpozná POST request.
- Ověř, že názvy v $_POST odpovídají name atributům z formuláře.
- Zkus odeslat formulář bez consent a všimni si, že checkbox se může chovat jinak než textové pole.
- Zkus zadat hodnotu s mezerami na začátku nebo konci a ověř, že ji trim připraví pro validaci.

### Kritéria hotovo

- submit.php čte hodnoty z $_POST
- textové hodnoty se ořezávají přes trim
- kód nepadá, když consent chybí
- trainee umí vysvětlit rozdíl mezi chybějícím polem a prázdnou hodnotou
- zatím se nic neukládá do databáze

### Co má být v pull requestu

- popis, jaká pole submit.php čte
- vysvětlení, proč používáš trim
- poznámka, jak řešíš nezaškrtnutý consent
- potvrzení, že v PR nezůstal nechtěný var_dump výpis

### Časté chyby

- překlep v klíči $_POST
- použití id místo name
- kód očekává consent vždy, i když checkbox není zaškrtnutý
- trainee zamění prázdnou hodnotu za chybějící pole
- var_dump zůstane ve finální verzi stránky
- trainee začne ukládat do databáze před validací

### Jak to mentor ověří

- porovná name atributy ve formuláři s klíči v $_POST
- zeptá se, proč trim pomáhá
- zkusí odeslat formulář bez consent
- zeptá se na rozdíl mezi chybějícím polem a prázdným stringem
- ověří, že ještě není hotový finální INSERT bez validace

### Nápověda a pseudokód

- Pseudokód: pokud request není POST, vrať uživatele na formulář.
- Pseudokód: hodnotu čti z $_POST podle stejného názvu, jaký má pole ve formuláři.
- Pseudokód: consent ber jako true jen tehdy, když dorazí očekávaná hodnota.



## 6. Přidej PHP validaci formuláře

### Cíl

Doplnit serverovou validaci povinných polí, e-mailu a consent checkboxu.

### Proč to děláme

HTML required a JavaScript jsou užitečné pro pohodlí, ale uživatel je může obejít. Serverová validace v PHP rozhoduje, jestli se data opravdu smějí uložit.

### Co se naučíš

- jak vytvořit pole chyb
- jak používat trim před kontrolou prázdných hodnot
- jak kontrolovat required fields, tedy povinná pole
- jak použít empty checks pro jednoduchou kontrolu prázdna
- jak použít filter_var pro e-mail
- proč validujeme consent checkbox na serveru
- proč chyby vypisujeme bezpečně pomocí htmlspecialchars

### Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/THEORY.md
- pages/theory.php
- pages/theory-check.php

### Kroky krok za krokem

1. V submit.php vytvoř pole pro chyby, například errors.
2. Před validací ořízni textové hodnoty pomocí trim.
3. Zkontroluj povinná pole: name, email, service, message a consent.
4. Pro každé povinné textové pole udělej empty check, tedy kontrolu, jestli po trim nezůstalo prázdné.
5. E-mail zkontroluj pomocí filter_var a pravidla pro validaci e-mailu.
6. Consent checkbox zkontroluj zvlášť, protože nezaškrtnutý checkbox nemusí v $_POST existovat.
7. Každou chybu přidej do pole chyb jako krátkou českou zprávu.
8. Pokud existují chyby, zobraz je uživateli bezpečně pomocí htmlspecialchars.
9. Pokud chyby existují, nepokračuj k PDO ani INSERT části.

### Jak to otestovat

- Odešli prázdný formulář.
- Odešli formulář se špatným e-mailem.
- Odešli formulář bez consent checkboxu.
- Odešli formulář, kde je povinné pole vyplněné jen mezerami.
- Odešli validní formulář a ověř, že projde k další části kódu.
- Ověř, že nevalidní formulář nevytvoří žádný záznam v databázi.

### Kritéria hotovo

- povinná pole se validují na serveru
- trim se používá před kontrolou prázdných textů
- e-mail se validuje přes filter_var
- consent se validuje přes PHP
- chyby se sbírají do pole
- chybové výpisy jsou bezpečné pro HTML
- neplatná data se neukládají do DB

### Co má být v pull requestu

- popis validačních pravidel
- screenshot nebo popis testu s neplatnými daty
- odpověď, proč nestačí HTML required
- potvrzení, že invalidní formulář nevkládá řádek do DB

### Časté chyby

- validace je jen v JavaScriptu
- filter_var se nepoužije pro e-mail
- trim chybí a mezery projdou jako hodnota
- consent checkbox se nevaliduje
- chyby se nesbírají do pole, ale kód se hned rozpadne na mnoho if bloků
- chybový výpis nepoužívá htmlspecialchars
- kód ukládá data i při chybách

### Jak to mentor ověří

- otestuje prázdný formulář
- otestuje špatný e-mail
- otestuje nezaškrtnutý consent
- otestuje povinné pole vyplněné pouze mezerami
- zkontroluje, že validace běží před databází
- zkontroluje, že nevalidní formulář nevytvoří DB řádek

### Nápověda a pseudokód

- Pseudokód: vytvoř pole errors.
- Pseudokód: pro každé povinné pole ověř, jestli po trim není prázdné.
- Pseudokód: když errors není prázdné, vypiš chyby a nepokračuj k databázi.
- Pseudokód: při výpisu chyb použij htmlspecialchars.



## 7. Připoj PHP k databázi přes PDO

### Cíl

Vytvořit lokální config/db.php a použít PDO pro připojení k databázi practice_form_db.

### Proč to děláme

PHP potřebuje bezpečný a opakovatelný způsob připojení k databázi. PDO je běžné PHP rozhraní pro databázovou práci.

### Co se naučíš

- co je PDO a proč ho používáme pro databázi
- co znamená DSN, tedy připojovací řetězec s informací o hostu, databázi a charsetu
- co znamená host, database, user a password
- proč config/db.php ignoruje Git
- jak poznat connection error
- jak otestovat připojení bez vkládání dat
- proč do repozitáře nepatří hesla ani produkční credentials

### Soubory, kterých se to týká

- config/db.example.php
- config/db.php
- submit.php
- .gitignore
- docs/SETUP-XAMPP.md

### Kroky krok za krokem

1. Zkopíruj config/db.example.php jako config/db.php.
2. V config/db.php zkontroluj host. V XAMPP je to obvykle localhost.
3. Zkontroluj database. Pro tento projekt musí být practice_form_db.
4. Zkontroluj user. V základním XAMPP to často bývá root.
5. Zkontroluj password. V základním XAMPP často bývá prázdný řetězec.
6. Podívej se na DSN. Je to text, který říká PDO, kam a jak se má připojit.
7. Ověř, že MySQL běží a databáze practice_form_db existuje.
8. V submit.php načti config/db.php až po úspěšné validaci.
9. Připojení otestuj jen tím, že se skript dostane za require config/db.php bez chyby. Ještě nemusíš vkládat data.
10. Zkontroluj, že config/db.php není ve výstupu git status.

### Jak to otestovat

- Spusť formulář přes localhost.
- Odešli validní data tak, aby se kód dostal k připojení.
- Pokud je připojení špatně, přečti chybovou hlášku a oprav config.
- Zkus záměrně špatný název databáze jen lokálně a sleduj, jak vypadá connection error. Potom ho vrať zpět.
- Spusť git status a ověř, že config/db.php není připravený ke commitu.

### Kritéria hotovo

- config/db.php existuje lokálně
- PDO se připojí k practice_form_db
- trainee umí jednoduše vysvětlit DSN
- trainee ví, co znamená host, database, user a password
- config/db.php není commitnutý
- připojení jde otestovat i bez INSERT dotazu

### Co má být v pull requestu

- popis, že config/db.php byl vytvořen lokálně
- žádné reálné heslo v PR
- potvrzení, že config/db.php není v Gitu
- krátké vysvětlení, co je PDO
- krátké vysvětlení, co je DSN

### Časté chyby

- config/db.php je omylem commitnutý
- databáze se jmenuje jinak než practice_form_db
- MySQL neběží
- heslo neodpovídá lokálnímu XAMPP
- trainee použije produkční credentials místo lokálního XAMPP
- připojení se spouští i při neplatném formuláři
- connection error se ignoruje a trainee hned řeší INSERT

### Jak to mentor ověří

- zkontroluje .gitignore
- zkontroluje git status
- zeptá se na PDO a DSN
- zeptá se na význam host, database, user a password
- ověří, že připojení navazuje až po validaci
- ověří, že trainee nepoužívá reálné nebo produkční heslo

### Nápověda a pseudokód

- Pseudokód: až po validaci načti config/db.php.
- Pseudokód: když připojení selže, zobraz začátečnicky srozumitelnou zprávu a zkontroluj XAMPP.
- Pseudokód: připojení testuj dřív, než začneš řešit INSERT.



## 8. Ulož poptávku do databáze

### Cíl

Po úspěšné validaci uložit poptávku do tabulky inquiries pomocí prepared statement a ověřit záznam v phpMyAdmin.

### Proč to děláme

Toto je závěrečný flow celého projektu. Data projdou z browseru do PHP, PHP je zvaliduje, připojí se přes PDO a bezpečně je uloží do databáze.

### Co se naučíš

- že INSERT se spouští až po úspěšné validaci
- že se používá tabulka inquiries
- které sloupce se vkládají: name, email, phone, service, message, consent
- proč je prepared statement povinný
- co dělá execute: spustí připravený dotaz s předanými hodnotami
- jak otestovat úspěšný insert
- jak otestovat, že nevalidní formulář nevytvoří řádek
- jak zkontrolovat nový row v phpMyAdmin

### Soubory, kterých se to týká

- submit.php
- thank-you.php
- config/db.php
- database/schema.sql
- docs/SQL-CHEATSHEET.md
- pages/sql-cheatsheet.php

### Kroky krok za krokem

1. Nejdřív ověř, že cvičení 1 až 7 fungují.
2. V submit.php pokračuj k databázi jen tehdy, když pole chyb z validace je prázdné.
3. Načti config/db.php, aby byl dostupný PDO objekt.
4. Připrav INSERT pro tabulku inquiries.
5. Vkládej sloupce name, email, phone, service, message a consent.
6. Použij prepared statement. SQL dotaz neskládej pomocí spojování stringů s hodnotami od uživatele.
7. Předej do dotazu hodnoty z validovaného formuláře.
8. Použij execute k provedení připraveného dotazu s těmito hodnotami.
9. Po úspěšném uložení přesměruj uživatele na thank-you.php.
10. Otevři phpMyAdmin a najdi nový řádek v tabulce inquiries.

### Jak to otestovat

- Odešli validní formulář.
- Zkontroluj, že se otevře thank-you.php.
- Otevři phpMyAdmin, databázi practice_form_db a tabulku inquiries.
- Ověř, že nový řádek obsahuje správné hodnoty ve sloupcích name, email, phone, service, message a consent.
- Odešli nevalidní formulář, například bez e-mailu nebo bez consent.
- Znovu zkontroluj phpMyAdmin a ověř, že nevalidní formulář nevytvořil nový řádek.

### Kritéria hotovo

- validní formulář vytvoří nový řádek v inquiries
- nevalidní formulář se neuloží
- INSERT běží až po validaci
- používá se prepared statement
- execute se opravdu zavolá až s validovanými daty
- po úspěchu se zobrazí thank-you.php
- záznam je vidět v phpMyAdmin
- config/db.php není commitnutý

### Co má být v pull requestu

- screenshot lokálního formuláře
- screenshot phpMyAdmin se záznamem v tabulce inquiries
- popis testu validního formuláře
- popis testu nevalidního formuláře, který nesmí vytvořit row
- odpověď, proč nepoužíváme ručně složené SQL
- potvrzení, že config/db.php není v commitu

### Časté chyby

- SQL typo v názvu tabulky nebo příkazu
- wrong column name, například jiné jméno sloupce než ve schema.sql
- forgot execute, tedy dotaz je připravený, ale nikdy se nespustí
- forgot require config/db.php, takže není dostupné PDO připojení
- trying to insert before validation, tedy vkládání běží i pro špatná data
- using string concatenation instead of prepared statement
- config/db.php committed by mistake
- redirect proběhne před uložením
- trainee nekontroluje záznam v phpMyAdmin

### Jak to mentor ověří

- odešle validní formulář
- zkontroluje thank-you stránku
- otevře phpMyAdmin a ověří nový řádek v inquiries
- odešle nevalidní formulář a ověří, že nový row nepřibyl
- zkontroluje, že SQL používá prepared statement
- zeptá se, co dělá execute
- zkontroluje, že config/db.php není v Gitu
- nechá trainee vysvětlit browser → PHP → DB flow

### Nápověda a pseudokód

- Pseudokód: pokud errors není prázdné, zobraz chyby a skonči.
- Pseudokód: require config/db.php proveď až po úspěšné validaci.
- Pseudokód: připrav INSERT s placeholdery, ne s hodnotami nalepenými do SQL stringu.
- Pseudokód: execute dostane hodnoty z validovaného formuláře.
- Pseudokód: po úspěchu použij redirect na thank-you.php.
