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

- v tomto cvičení většinou neupravuješ soubory
- README.md
- docs/SETUP-XAMPP.md
- pages/setup-xampp.php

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
- jak číst hodnoty podle name atributů
- proč používat trim
- proč checkbox nemusí být v $_POST, když není zaškrtnutý

### Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/PHP-FORM-FLOW.md
- pages/php-form-flow.php

### Kroky krok za krokem

1. Otevři submit.php.
2. Nejdřív ověř, že request method je POST.
3. Načti name, email, phone, service a message z $_POST.
4. Použij trim pro textové hodnoty.
5. Consent načti opatrně, protože nezaškrtnutý checkbox nemusí přijít vůbec.
6. Dočasně si můžeš vypsat bezpečný debug, ale před PR ho ukliď nebo vysvětli.
7. Ještě nepřidávej INSERT do databáze.

### Jak to otestovat

- Odešli formulář s vyplněnými hodnotami.
- Zkontroluj, že submit.php rozpozná POST request.
- Ověř, že názvy v $_POST odpovídají name atributům z formuláře.
- Zkus odeslat formulář bez consent a všimni si, jak se checkbox chová.

### Kritéria hotovo

- submit.php čte hodnoty z $_POST
- textové hodnoty se ořezávají přes trim
- kód nepadá, když consent chybí
- zatím se nic neukládá do databáze

### Co má být v pull requestu

- popis, jaká pole submit.php čte
- vysvětlení, proč používáš trim
- poznámka, jak řešíš nezaškrtnutý consent

### Časté chyby

- překlep v klíči $_POST
- použití id místo name
- kód očekává consent vždy, i když checkbox není zaškrtnutý
- trainee začne ukládat do databáze před validací

### Jak to mentor ověří

- porovná name atributy ve formuláři s klíči v $_POST
- zeptá se, proč trim pomáhá
- zkusí odeslat formulář bez consent
- ověří, že ještě není hotový finální INSERT bez validace


## 6. Přidej PHP validaci formuláře

### Cíl

Doplnit serverovou validaci povinných polí, e-mailu a consent checkboxu.

### Proč to děláme

HTML required a JavaScript jsou užitečné pro pohodlí, ale uživatel je může obejít. Serverová validace v PHP rozhoduje, jestli se data opravdu smějí uložit.

### Co se naučíš

- jak vytvořit pole chyb
- jak kontrolovat povinná pole
- jak použít filter_var pro e-mail
- proč validujeme consent na serveru
- proč chyby vypisujeme bezpečně

### Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/THEORY.md
- pages/theory.php
- pages/theory-check.php

### Kroky krok za krokem

1. V submit.php vytvoř pole pro chyby.
2. Zkontroluj, že name není prázdné.
3. Zkontroluj, že email není prázdný a má správný formát přes filter_var.
4. Zkontroluj, že service není prázdné.
5. Zkontroluj, že message není prázdná.
6. Zkontroluj, že consent je zaškrtnutý.
7. Pokud existují chyby, zobraz je uživateli bezpečně pomocí htmlspecialchars.
8. Pokud chyby existují, nepokračuj k databázi.

### Jak to otestovat

- Odešli prázdný formulář.
- Odešli formulář se špatným e-mailem.
- Odešli formulář bez consent checkboxu.
- Odešli validní formulář a ověř, že projde k další části kódu.

### Kritéria hotovo

- povinná pole se validují na serveru
- e-mail se validuje přes PHP
- consent se validuje přes PHP
- neplatná data se neukládají
- chybové výpisy jsou bezpečné pro HTML

### Co má být v pull requestu

- popis validačních pravidel
- screenshot nebo popis testu s neplatnými daty
- odpověď, proč nestačí HTML required

### Časté chyby

- validace je jen v JavaScriptu
- filter_var se nepoužije pro e-mail
- chybový výpis nepoužívá htmlspecialchars
- kód ukládá data i při chybách

### Jak to mentor ověří

- otestuje prázdný formulář
- otestuje špatný e-mail
- otestuje nezaškrtnutý consent
- zkontroluje, že validace běží před databází


## 7. Připoj PHP k databázi přes PDO

### Cíl

Vytvořit lokální config/db.php a použít PDO pro připojení k databázi practice_form_db.

### Proč to děláme

PHP potřebuje bezpečný a opakovatelný způsob připojení k databázi. PDO je běžné PHP rozhraní pro databázovou práci.

### Co se naučíš

- co je PDO
- co je DSN
- proč config/db.php není v Gitu
- jak číst chybu připojení
- proč připojení spouštíme až po validaci

### Soubory, kterých se to týká

- config/db.example.php
- config/db.php
- submit.php
- .gitignore
- docs/SETUP-XAMPP.md

### Kroky krok za krokem

1. Zkopíruj config/db.example.php jako config/db.php.
2. V config/db.php zkontroluj host, database, user a password.
3. Pro základní XAMPP bývá user root a password prázdný řetězec.
4. Ověř, že MySQL běží.
5. V submit.php načti config/db.php až po úspěšné validaci.
6. Ověř, že proměnná s PDO připojením je dostupná pro další krok.
7. Zkontroluj, že config/db.php není ve výstupu git status.

### Jak to otestovat

- Spusť formulář přes localhost.
- Odešli validní data.
- Pokud je připojení špatně, přečti chybovou hlášku a oprav config.
- Spusť git status a ověř, že config/db.php není připravený ke commitu.

### Kritéria hotovo

- config/db.php existuje lokálně
- PDO se připojí k practice_form_db
- config/db.php není commitnutý
- trainee ví, co znamená host, database, user a password

### Co má být v pull requestu

- popis, že config/db.php byl vytvořen lokálně
- žádné reálné heslo v PR
- potvrzení, že config/db.php není v Gitu
- krátké vysvětlení, co je PDO

### Časté chyby

- config/db.php je omylem commitnutý
- databáze se jmenuje jinak než practice_form_db
- MySQL neběží
- heslo neodpovídá lokálnímu XAMPP
- připojení se spouští i při neplatném formuláři

### Jak to mentor ověří

- zkontroluje .gitignore
- zkontroluje git status
- zeptá se na PDO a DSN
- ověří, že připojení navazuje až po validaci


## 8. Ulož poptávku do databáze

### Cíl

Po úspěšné validaci uložit poptávku do tabulky inquiries pomocí prepared statement a ověřit záznam v phpMyAdmin.

### Proč to děláme

Toto je závěrečný flow celého projektu. Data projdou z browseru do PHP, PHP je zvaliduje, připojí se přes PDO a bezpečně je uloží do databáze.

### Co se naučíš

- jak připravit INSERT
- co je prepared statement
- proč neskládáme SQL z dat uživatele
- jak ověřit uložený řádek v phpMyAdmin
- jak po úspěchu přesměrovat na thank-you.php

### Soubory, kterých se to týká

- submit.php
- thank-you.php
- config/db.php
- database/schema.sql
- docs/SQL-CHEATSHEET.md
- pages/sql-cheatsheet.php

### Kroky krok za krokem

1. Nejdřív ověř, že cvičení 1 až 7 fungují.
2. V submit.php pokračuj jen tehdy, když validace nemá chyby.
3. Připrav SQL INSERT pro sloupce name, email, phone, service, message a consent.
4. Použij prepared statement.
5. Předej do dotazu hodnoty z validovaného formuláře.
6. Po úspěšném uložení přesměruj uživatele na thank-you.php.
7. Otevři phpMyAdmin a najdi nový řádek v tabulce inquiries.

### Jak to otestovat

- Odešli validní formulář.
- Zkontroluj, že se otevře thank-you.php.
- Otevři phpMyAdmin a tabulku inquiries.
- Ověř, že nový řádek obsahuje správné hodnoty.
- Zkus nevalidní formulář a ověř, že se neuloží.

### Kritéria hotovo

- validní formulář vytvoří nový řádek
- nevalidní formulář se neuloží
- používá se prepared statement
- po úspěchu se zobrazí thank-you.php
- záznam je vidět v phpMyAdmin

### Co má být v pull requestu

- screenshot lokálního formuláře
- screenshot phpMyAdmin se záznamem
- popis testu validního i nevalidního formuláře
- odpověď, proč nepoužíváme ručně složené SQL

### Časté chyby

- SQL se skládá přímo z hodnot uživatele
- chybí execute
- názvy sloupců nesedí s tabulkou
- redirect proběhne před uložením
- trainee nekontroluje záznam v phpMyAdmin

### Jak to mentor ověří

- odešle validní formulář
- zkontroluje thank-you stránku
- otevře phpMyAdmin a ověří nový řádek
- zkontroluje, že SQL používá prepared statement
- nechá trainee vysvětlit browser → PHP → DB flow
