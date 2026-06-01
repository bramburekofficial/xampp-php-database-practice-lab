<?php
$pageTitle = 'Cvičení | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">
    <section class="content-section">
        <p class="section-label">Cvičení</p>
        <h1>Osm kroků k uložení formuláře do databáze</h1>
        <p>
            Tato stránka je plný lokální plán práce. Trainee nemusí otevírat GitHub issues,
            aby pochopil/a zadání. Issues na GitHubu slouží jako kratší task cards,
            ale detailní instrukce jsou tady a v docs/EXERCISES.md.
        </p>
        <p>
            Hlavní flow projektu je: browser → HTML formulář → POST request → PHP → validace → PDO → databáze → phpMyAdmin.
        </p>
        <div class="hero-actions">
            <a class="button primary" href="/xampp-php-database-practice-lab/practice-form.php">Otevřít formulář</a>
            <a class="button secondary" href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a>
            <a class="button secondary" href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a>
            <a class="button secondary" href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a>
            <a class="button secondary" href="/xampp-php-database-practice-lab/pages/sql-cheatsheet.php">SQL tahák</a>
            <a class="button secondary" href="/xampp-php-database-practice-lab/docs/EXERCISES.md">Markdown verze</a>
        </div>
    </section>

    <article class="content-section" id="exercise-01">
        <p class="section-label">Cvičení 1</p>
        <h2>Spusť XAMPP, Apache a MySQL</h2>

        <h3>Cíl</h3>
        <p>Spustit lokální vývojové prostředí, aby PHP stránky a databáze mohly běžet na tvém počítači.</p>

        <h3>Proč to děláme</h3>
        <p>Bez Apache se PHP soubor nezpracuje jako serverová stránka. Bez MySQL/MariaDB se formulář nemá kam uložit. Toto cvičení je základ pro všechno další.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co je XAMPP Control Panel</li>
            <li>k čemu slouží Apache</li>
            <li>k čemu slouží MySQL/MariaDB</li>
            <li>jak poznat, že lokální server běží</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>v tomto cvičení většinou neupravuješ soubory</li>
            <li>README.md</li>
            <li>docs/SETUP-XAMPP.md</li>
            <li>pages/setup-xampp.php</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Otevři XAMPP Control Panel.</li>
            <li>Najdi řádek Apache a klikni na Start.</li>
            <li>Najdi řádek MySQL a klikni na Start.</li>
            <li>Počkej, až se oba moduly označí jako běžící.</li>
            <li>Otevři browser a zkus http://localhost/.</li>
            <li>Pokud se něco nespustí, otevři Troubleshooting a najdi problém s Apache, MySQL nebo portem.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>V XAMPP Control Panelu vidíš, že Apache běží.</li>
            <li>V XAMPP Control Panelu vidíš, že MySQL běží.</li>
            <li>URL http://localhost/ se otevře v browseru.</li>
            <li>Umíš říct, že Apache obsluhuje web a MySQL/MariaDB ukládá data.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>Apache běží.</li>
            <li>MySQL běží.</li>
            <li>localhost odpovídá.</li>
            <li>Trainee ví, proč budou pro tento projekt potřeba oba moduly.</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>krátký popis, jak jsi spustil/a XAMPP</li>
            <li>screenshot XAMPP Control Panelu nebo lokální stránky</li>
            <li>poznámka, pokud jsi musel/a řešit port nebo jiný problém</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>spuštěný je jen Apache, ale MySQL neběží</li>
            <li>spuštěný je jen MySQL, ale web přes localhost nefunguje</li>
            <li>port 80 používá jiná aplikace</li>
            <li>trainee otevře soubor z disku místo localhost</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a> <a href="/xampp-php-database-practice-lab/pages/troubleshooting.php">Troubleshooting</a></p>
    </article>

    <article class="content-section" id="exercise-02">
        <p class="section-label">Cvičení 2</p>
        <h2>Ověř, že PHP běží přes localhost</h2>

        <h3>Cíl</h3>
        <p>Otevřít projekt přes localhost a pochopit, proč PHP stránka potřebuje server.</p>

        <h3>Proč to děláme</h3>
        <p>Když otevřeš PHP soubor dvojklikem, browser ho neumí správně zpracovat. PHP musí spustit server, v tomto projektu Apache z XAMPP.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>rozdíl mezi file:// a http://localhost/</li>
            <li>proč PHP běží na serveru</li>
            <li>jak otevřít kořen projektu v htdocs</li>
            <li>jak poznat, že stránka prošla přes Apache</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>index.php</li>
            <li>includes/header.php</li>
            <li>includes/footer.php</li>
            <li>pages/setup-xampp.php</li>
            <li>README.md</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Zkontroluj, že projekt je ve složce C:\xampp\htdocs\xampp-php-database-practice-lab.</li>
            <li>Spusť Apache v XAMPP.</li>
            <li>Otevři http://localhost/xampp-php-database-practice-lab/.</li>
            <li>Klikni v navigaci na Teorie, Instalace XAMPP a Cvičení.</li>
            <li>Všimni si, že URL začíná na http://localhost, ne na file://.</li>
            <li>Zkus vlastními slovy vysvětlit, proč PHP potřebuje Apache.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Homepage se otevře přes localhost.</li>
            <li>Navigace funguje.</li>
            <li>V browseru nevidíš PHP zdrojový kód.</li>
            <li>CSS se načítá a stránka není úplně bez stylů.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>projekt běží na lokální URL</li>
            <li>hlavní stránky se otevírají</li>
            <li>trainee chápe rozdíl mezi otevřením souboru a requestem přes server</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>screenshot homepage s viditelnou localhost URL</li>
            <li>krátké vysvětlení, proč PHP neotevíráme dvojklikem</li>
            <li>poznámka, kde je projekt v htdocs</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>projekt je v Documents nebo Downloads, ale ne v htdocs</li>
            <li>URL obsahuje překlep v názvu složky</li>
            <li>Apache není spuštěný</li>
            <li>browser zobrazuje PHP kód místo hotové stránky</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/index.php">Úvodní stránka</a> <a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a> <a href="/xampp-php-database-practice-lab/pages/theory.php">Teorie</a></p>
    </article>

    <article class="content-section" id="exercise-03">
        <p class="section-label">Cvičení 3</p>
        <h2>Vytvoř databázi v phpMyAdmin</h2>

        <h3>Cíl</h3>
        <p>Importovat databázi practice_form_db a tabulku inquiries pomocí souboru database/schema.sql.</p>

        <h3>Proč to děláme</h3>
        <p>Formulářová data se nemají ztratit po obnovení stránky. Databáze je místo, kam se později uloží každá cvičná poptávka.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>jak otevřít phpMyAdmin</li>
            <li>co je databáze a tabulka</li>
            <li>co znamená sloupec a řádek</li>
            <li>jak importovat SQL soubor</li>
            <li>proč používáme utf8mb4 pro češtinu</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>database/schema.sql</li>
            <li>docs/DATABASE.md</li>
            <li>pages/database.php</li>
            <li>docs/SETUP-XAMPP.md</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Spusť Apache a MySQL v XAMPP.</li>
            <li>Otevři http://localhost/phpmyadmin/.</li>
            <li>Najdi záložku Import.</li>
            <li>Vyber soubor database/schema.sql z projektu.</li>
            <li>Spusť import.</li>
            <li>V levém menu najdi databázi practice_form_db.</li>
            <li>Otevři tabulku inquiries a projdi její sloupce.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>V phpMyAdmin existuje databáze practice_form_db.</li>
            <li>Uvnitř existuje tabulka inquiries.</li>
            <li>Tabulka má sloupce id, name, email, phone, service, message, consent a created_at.</li>
            <li>Diakritika v názvech stránek projektu se zobrazuje správně.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>database/schema.sql byl importován</li>
            <li>practice_form_db existuje</li>
            <li>inquiries existuje</li>
            <li>trainee umí vysvětlit aspoň id, email, message a created_at</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>screenshot databáze nebo tabulky v phpMyAdmin</li>
            <li>krátké vysvětlení, co je řádek a co je sloupec</li>
            <li>odpověď, proč je created_at užitečné</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>import byl spuštěný nad špatným souborem</li>
            <li>MySQL neběží</li>
            <li>trainee vytvoří jiný název databáze</li>
            <li>tabulka inquiries chybí</li>
            <li>import skončí chybou, ale trainee ji nepřečte</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a> <a href="/xampp-php-database-practice-lab/pages/sql-cheatsheet.php">SQL tahák</a> <a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a></p>
    </article>

    <article class="content-section" id="exercise-04">
        <p class="section-label">Cvičení 4</p>
        <h2>Připrav HTML formulář s metodou POST</h2>

        <h3>Cíl</h3>
        <p>Zkontrolovat HTML formulář, jeho metodu POST, action submit.php a správné názvy polí.</p>

        <h3>Proč to děláme</h3>
        <p>PHP v submit.php najde hodnoty podle name atributů. Pokud má formulář špatnou metodu nebo špatné názvy polí, server nedostane data tak, jak očekává.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co znamená method="POST"</li>
            <li>co znamená action="submit.php"</li>
            <li>proč input potřebuje name atribut</li>
            <li>jak souvisí HTML formulář a $_POST v PHP</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>practice-form.php</li>
            <li>submit.php</li>
            <li>pages/php-form-flow.php</li>
            <li>docs/PHP-FORM-FLOW.md</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Otevři practice-form.php.</li>
            <li>Najdi tag form.</li>
            <li>Zkontroluj, že formulář používá method="POST".</li>
            <li>Zkontroluj, že action míří na submit.php.</li>
            <li>Zkontroluj pole name, email, phone, service, message a consent.</li>
            <li>Otevři formulář přes localhost a odešli testovací hodnoty.</li>
            <li>Podívej se, že se otevře submit.php se starter zprávou.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Formulář se otevře na lokální URL.</li>
            <li>Po kliknutí na Odeslat se načte submit.php.</li>
            <li>submit.php pozná POST request a zobrazí placeholder zprávu.</li>
            <li>Povinná pole jsou ve formuláři označená.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>formulář používá POST</li>
            <li>formulář posílá na submit.php</li>
            <li>name atributy odpovídají budoucím klíčům v $_POST</li>
            <li>trainee ví, proč phone může být nepovinný</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>screenshot formuláře</li>
            <li>seznam polí, která formulář odesílá</li>
            <li>vysvětlení, proč je name atribut důležitý</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>formulář má method GET</li>
            <li>action míří na špatný soubor</li>
            <li>input má id, ale chybí mu name</li>
            <li>checkbox consent se neřeší, když není zaškrtnutý</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a> <a href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a></p>
    </article>

    <article class="content-section" id="exercise-05">
        <p class="section-label">Cvičení 5</p>
        <h2>Načti data z formuláře v PHP</h2>

        <h3>Cíl</h3>
        <p>V submit.php načíst hodnoty z $_POST a připravit je pro validaci.</p>

        <h3>Proč to děláme</h3>
        <p>PHP musí nejdřív bezpečně získat data z requestu. Teprve potom může rozhodnout, jestli jsou data platná a jestli se smí uložit.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co je superglobální pole $_POST</li>
            <li>jak číst hodnoty podle name atributů</li>
            <li>proč používat trim</li>
            <li>proč checkbox nemusí být v $_POST, když není zaškrtnutý</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>submit.php</li>
            <li>practice-form.php</li>
            <li>docs/PHP-FORM-FLOW.md</li>
            <li>pages/php-form-flow.php</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Otevři submit.php.</li>
            <li>Nejdřív ověř, že request method je POST.</li>
            <li>Načti name, email, phone, service a message z $_POST.</li>
            <li>Použij trim pro textové hodnoty.</li>
            <li>Consent načti opatrně, protože nezaškrtnutý checkbox nemusí přijít vůbec.</li>
            <li>Dočasně si můžeš vypsat bezpečný debug, ale před PR ho ukliď nebo vysvětli.</li>
            <li>Ještě nepřidávej INSERT do databáze.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Odešli formulář s vyplněnými hodnotami.</li>
            <li>Zkontroluj, že submit.php rozpozná POST request.</li>
            <li>Ověř, že názvy v $_POST odpovídají name atributům z formuláře.</li>
            <li>Zkus odeslat formulář bez consent a všimni si, jak se checkbox chová.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>submit.php čte hodnoty z $_POST</li>
            <li>textové hodnoty se ořezávají přes trim</li>
            <li>kód nepadá, když consent chybí</li>
            <li>zatím se nic neukládá do databáze</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>popis, jaká pole submit.php čte</li>
            <li>vysvětlení, proč používáš trim</li>
            <li>poznámka, jak řešíš nezaškrtnutý consent</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>překlep v klíči $_POST</li>
            <li>použití id místo name</li>
            <li>kód očekává consent vždy, i když checkbox není zaškrtnutý</li>
            <li>trainee začne ukládat do databáze před validací</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a> <a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a></p>
    </article>

    <article class="content-section" id="exercise-06">
        <p class="section-label">Cvičení 6</p>
        <h2>Přidej PHP validaci formuláře</h2>

        <h3>Cíl</h3>
        <p>Doplnit serverovou validaci povinných polí, e-mailu a consent checkboxu.</p>

        <h3>Proč to děláme</h3>
        <p>HTML required a JavaScript jsou užitečné pro pohodlí, ale uživatel je může obejít. Serverová validace v PHP rozhoduje, jestli se data opravdu smějí uložit.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>jak vytvořit pole chyb</li>
            <li>jak kontrolovat povinná pole</li>
            <li>jak použít filter_var pro e-mail</li>
            <li>proč validujeme consent na serveru</li>
            <li>proč chyby vypisujeme bezpečně</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>submit.php</li>
            <li>practice-form.php</li>
            <li>docs/THEORY.md</li>
            <li>pages/theory.php</li>
            <li>pages/theory-check.php</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>V submit.php vytvoř pole pro chyby.</li>
            <li>Zkontroluj, že name není prázdné.</li>
            <li>Zkontroluj, že email není prázdný a má správný formát přes filter_var.</li>
            <li>Zkontroluj, že service není prázdné.</li>
            <li>Zkontroluj, že message není prázdná.</li>
            <li>Zkontroluj, že consent je zaškrtnutý.</li>
            <li>Pokud existují chyby, zobraz je uživateli bezpečně pomocí htmlspecialchars.</li>
            <li>Pokud chyby existují, nepokračuj k databázi.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Odešli prázdný formulář.</li>
            <li>Odešli formulář se špatným e-mailem.</li>
            <li>Odešli formulář bez consent checkboxu.</li>
            <li>Odešli validní formulář a ověř, že projde k další části kódu.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>povinná pole se validují na serveru</li>
            <li>e-mail se validuje přes PHP</li>
            <li>consent se validuje přes PHP</li>
            <li>neplatná data se neukládají</li>
            <li>chybové výpisy jsou bezpečné pro HTML</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>popis validačních pravidel</li>
            <li>screenshot nebo popis testu s neplatnými daty</li>
            <li>odpověď, proč nestačí HTML required</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>validace je jen v JavaScriptu</li>
            <li>filter_var se nepoužije pro e-mail</li>
            <li>chybový výpis nepoužívá htmlspecialchars</li>
            <li>kód ukládá data i při chybách</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/theory.php">Teorie</a> <a href="/xampp-php-database-practice-lab/pages/theory-check.php">Kontrolní otázky</a> <a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a></p>
    </article>

    <article class="content-section" id="exercise-07">
        <p class="section-label">Cvičení 7</p>
        <h2>Připoj PHP k databázi přes PDO</h2>

        <h3>Cíl</h3>
        <p>Vytvořit lokální config/db.php a použít PDO pro připojení k databázi practice_form_db.</p>

        <h3>Proč to děláme</h3>
        <p>PHP potřebuje bezpečný a opakovatelný způsob připojení k databázi. PDO je běžné PHP rozhraní pro databázovou práci.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co je PDO</li>
            <li>co je DSN</li>
            <li>proč config/db.php není v Gitu</li>
            <li>jak číst chybu připojení</li>
            <li>proč připojení spouštíme až po validaci</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>config/db.example.php</li>
            <li>config/db.php</li>
            <li>submit.php</li>
            <li>.gitignore</li>
            <li>docs/SETUP-XAMPP.md</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Zkopíruj config/db.example.php jako config/db.php.</li>
            <li>V config/db.php zkontroluj host, database, user a password.</li>
            <li>Pro základní XAMPP bývá user root a password prázdný řetězec.</li>
            <li>Ověř, že MySQL běží.</li>
            <li>V submit.php načti config/db.php až po úspěšné validaci.</li>
            <li>Ověř, že proměnná s PDO připojením je dostupná pro další krok.</li>
            <li>Zkontroluj, že config/db.php není ve výstupu git status.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Spusť formulář přes localhost.</li>
            <li>Odešli validní data.</li>
            <li>Pokud je připojení špatně, přečti chybovou hlášku a oprav config.</li>
            <li>Spusť git status a ověř, že config/db.php není připravený ke commitu.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>config/db.php existuje lokálně</li>
            <li>PDO se připojí k practice_form_db</li>
            <li>config/db.php není commitnutý</li>
            <li>trainee ví, co znamená host, database, user a password</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>popis, že config/db.php byl vytvořen lokálně</li>
            <li>žádné reálné heslo v PR</li>
            <li>potvrzení, že config/db.php není v Gitu</li>
            <li>krátké vysvětlení, co je PDO</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>config/db.php je omylem commitnutý</li>
            <li>databáze se jmenuje jinak než practice_form_db</li>
            <li>MySQL neběží</li>
            <li>heslo neodpovídá lokálnímu XAMPP</li>
            <li>připojení se spouští i při neplatném formuláři</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a> <a href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a> <a href="/xampp-php-database-practice-lab/pages/troubleshooting.php">Troubleshooting</a></p>
    </article>

    <article class="content-section" id="exercise-08">
        <p class="section-label">Cvičení 8</p>
        <h2>Ulož poptávku do databáze</h2>

        <h3>Cíl</h3>
        <p>Po úspěšné validaci uložit poptávku do tabulky inquiries pomocí prepared statement a ověřit záznam v phpMyAdmin.</p>

        <h3>Proč to děláme</h3>
        <p>Toto je závěrečný flow celého projektu. Data projdou z browseru do PHP, PHP je zvaliduje, připojí se přes PDO a bezpečně je uloží do databáze.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>jak připravit INSERT</li>
            <li>co je prepared statement</li>
            <li>proč neskládáme SQL z dat uživatele</li>
            <li>jak ověřit uložený řádek v phpMyAdmin</li>
            <li>jak po úspěchu přesměrovat na thank-you.php</li>
        </ul>

        <h3>Soubory k úpravě nebo kontrole</h3>
        <ul>
            <li>submit.php</li>
            <li>thank-you.php</li>
            <li>config/db.php</li>
            <li>database/schema.sql</li>
            <li>docs/SQL-CHEATSHEET.md</li>
            <li>pages/sql-cheatsheet.php</li>
        </ul>

        <h3>Kroky</h3>
        <ol>
            <li>Nejdřív ověř, že cvičení 1 až 7 fungují.</li>
            <li>V submit.php pokračuj jen tehdy, když validace nemá chyby.</li>
            <li>Připrav SQL INSERT pro sloupce name, email, phone, service, message a consent.</li>
            <li>Použij prepared statement.</li>
            <li>Předej do dotazu hodnoty z validovaného formuláře.</li>
            <li>Po úspěšném uložení přesměruj uživatele na thank-you.php.</li>
            <li>Otevři phpMyAdmin a najdi nový řádek v tabulce inquiries.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Odešli validní formulář.</li>
            <li>Zkontroluj, že se otevře thank-you.php.</li>
            <li>Otevři phpMyAdmin a tabulku inquiries.</li>
            <li>Ověř, že nový řádek obsahuje správné hodnoty.</li>
            <li>Zkus nevalidní formulář a ověř, že se neuloží.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>validní formulář vytvoří nový řádek</li>
            <li>nevalidní formulář se neuloží</li>
            <li>používá se prepared statement</li>
            <li>po úspěchu se zobrazí thank-you.php</li>
            <li>záznam je vidět v phpMyAdmin</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>screenshot lokálního formuláře</li>
            <li>screenshot phpMyAdmin se záznamem</li>
            <li>popis testu validního i nevalidního formuláře</li>
            <li>odpověď, proč nepoužíváme ručně složené SQL</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>SQL se skládá přímo z hodnot uživatele</li>
            <li>chybí execute</li>
            <li>názvy sloupců nesedí s tabulkou</li>
            <li>redirect proběhne před uložením</li>
            <li>trainee nekontroluje záznam v phpMyAdmin</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a> <a href="/xampp-php-database-practice-lab/pages/sql-cheatsheet.php">SQL tahák</a> <a href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a> <a href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a></p>
    </article>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
