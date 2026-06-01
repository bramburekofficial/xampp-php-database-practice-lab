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

        <h3>Název</h3>
        <p>Spusť XAMPP, Apache a MySQL</p>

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

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>README.md</li>
            <li>docs/SETUP-XAMPP.md</li>
            <li>pages/setup-xampp.php</li>
            <li>v tomto cvičení většinou neupravuješ kód</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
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

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>zeptá se, co dělá Apache</li>
            <li>zeptá se, co dělá MySQL/MariaDB</li>
            <li>nechá trainee otevřít localhost</li>
            <li>zkontroluje, že trainee umí najít XAMPP log nebo Troubleshooting</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a> <a href="/xampp-php-database-practice-lab/pages/troubleshooting.php">Troubleshooting</a></p>
    </article>

    <article class="content-section" id="exercise-02">
        <p class="section-label">Cvičení 2</p>
        <h2>Ověř, že PHP běží přes localhost</h2>

        <h3>Název</h3>
        <p>Ověř, že PHP běží přes localhost</p>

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

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>index.php</li>
            <li>includes/header.php</li>
            <li>includes/footer.php</li>
            <li>pages/setup-xampp.php</li>
            <li>README.md</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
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

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>zkontroluje URL v adresním řádku</li>
            <li>nechá trainee otevřít dvě různé stránky z navigace</li>
            <li>zeptá se, co znamená localhost</li>
            <li>zeptá se, proč PHP musí běžet přes server</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/index.php">Úvodní stránka</a> <a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a> <a href="/xampp-php-database-practice-lab/pages/theory.php">Teorie</a></p>
    </article>

    <article class="content-section" id="exercise-03">
        <p class="section-label">Cvičení 3</p>
        <h2>Vytvoř databázi v phpMyAdmin</h2>

        <h3>Název</h3>
        <p>Vytvoř databázi v phpMyAdmin</p>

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

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>database/schema.sql</li>
            <li>docs/DATABASE.md</li>
            <li>pages/database.php</li>
            <li>docs/SETUP-XAMPP.md</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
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

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>otevře phpMyAdmin a zkontroluje databázi</li>
            <li>zeptá se na význam tabulky inquiries</li>
            <li>nechá trainee ukázat sloupce</li>
            <li>ověří, že trainee ví, kde bude hledat uložené formuláře</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a> <a href="/xampp-php-database-practice-lab/pages/sql-cheatsheet.php">SQL tahák</a> <a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a></p>
    </article>

    <article class="content-section" id="exercise-04">
        <p class="section-label">Cvičení 4</p>
        <h2>Připrav HTML formulář s metodou POST</h2>

        <h3>Název</h3>
        <p>Připrav HTML formulář s metodou POST</p>

        <h3>Cíl</h3>
        <p>Zkontrolovat HTML formulář, jeho metodu POST, action submit.php a správné názvy polí.</p>

        <h3>Proč to děláme</h3>
        <p>PHP v submit.php najde hodnoty podle name atributů. Pokud má formulář špatnou metodu nebo špatné názvy polí, server nedostane data tak, jak očekává.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co znamená method=&quot;POST&quot;</li>
            <li>co znamená action=&quot;submit.php&quot;</li>
            <li>proč input potřebuje name atribut</li>
            <li>jak souvisí HTML formulář a $_POST v PHP</li>
        </ul>

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>practice-form.php</li>
            <li>submit.php</li>
            <li>pages/php-form-flow.php</li>
            <li>docs/PHP-FORM-FLOW.md</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
        <ol>
            <li>Otevři practice-form.php.</li>
            <li>Najdi tag form.</li>
            <li>Zkontroluj, že formulář používá method=&quot;POST&quot;.</li>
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

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>zkontroluje HTML formuláře</li>
            <li>nechá trainee ukázat method, action a name</li>
            <li>odešle formulář a sleduje submit.php</li>
            <li>zeptá se, co bude v $_POST</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a> <a href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a></p>
    </article>

    <article class="content-section" id="exercise-05">
        <p class="section-label">Cvičení 5</p>
        <h2>Načti data z formuláře v PHP</h2>

        <h3>Název</h3>
        <p>Načti data z formuláře v PHP</p>

        <h3>Cíl</h3>
        <p>V submit.php načíst hodnoty z $_POST a připravit je pro validaci.</p>

        <h3>Proč to děláme</h3>
        <p>PHP musí nejdřív bezpečně získat data z requestu. Teprve potom může rozhodnout, jestli jsou data platná a jestli se smí uložit.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co je superglobální pole $_POST</li>
            <li>jak se input name atribut mapuje na klíč v $_POST</li>
            <li>jaký je rozdíl mezi chybějícím polem a prázdnou hodnotou</li>
            <li>proč nezaškrtnutý checkbox nemusí být v $_POST vůbec</li>
            <li>jak si lokálně bezpečně zobrazit POST data při učení</li>
        </ul>

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>submit.php</li>
            <li>practice-form.php</li>
            <li>docs/PHP-FORM-FLOW.md</li>
            <li>pages/php-form-flow.php</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
        <ol>
            <li>Otevři practice-form.php a podívej se na name atributy jednotlivých polí.</li>
            <li>Otevři submit.php a nejdřív ověř, že request method je POST.</li>
            <li>Načti name, email, phone, service a message z $_POST podle stejných názvů.</li>
            <li>Použij trim pro textové hodnoty, aby mezery na začátku a konci nedělaly zmatek.</li>
            <li>Consent načti opatrně, protože nezaškrtnutý checkbox nemusí přijít v $_POST vůbec.</li>
            <li>Rozlišuj chybějící pole a prázdnou hodnotu: chybějící pole není v poli $_POST, prázdná hodnota je typicky prázdný string.</li>
            <li>Pro lokální učení si můžeš dočasně vypsat POST data, ale výpis před PR odstraň nebo jasně označ jako debug.</li>
            <li>var_dump je užitečný jen lokálně při učení. Nenechávej ho jako finální uživatelský výstup.</li>
            <li>Ještě nepřidávej INSERT do databáze.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Odešli formulář s vyplněnými hodnotami.</li>
            <li>Zkontroluj, že submit.php rozpozná POST request.</li>
            <li>Ověř, že názvy v $_POST odpovídají name atributům z formuláře.</li>
            <li>Zkus odeslat formulář bez consent a všimni si, že checkbox se může chovat jinak než textové pole.</li>
            <li>Zkus zadat hodnotu s mezerami na začátku nebo konci a ověř, že ji trim připraví pro validaci.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>submit.php čte hodnoty z $_POST</li>
            <li>textové hodnoty se ořezávají přes trim</li>
            <li>kód nepadá, když consent chybí</li>
            <li>trainee umí vysvětlit rozdíl mezi chybějícím polem a prázdnou hodnotou</li>
            <li>zatím se nic neukládá do databáze</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>popis, jaká pole submit.php čte</li>
            <li>vysvětlení, proč používáš trim</li>
            <li>poznámka, jak řešíš nezaškrtnutý consent</li>
            <li>potvrzení, že v PR nezůstal nechtěný var_dump výpis</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>překlep v klíči $_POST</li>
            <li>použití id místo name</li>
            <li>kód očekává consent vždy, i když checkbox není zaškrtnutý</li>
            <li>trainee zamění prázdnou hodnotu za chybějící pole</li>
            <li>var_dump zůstane ve finální verzi stránky</li>
            <li>trainee začne ukládat do databáze před validací</li>
        </ul>

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>porovná name atributy ve formuláři s klíči v $_POST</li>
            <li>zeptá se, proč trim pomáhá</li>
            <li>zkusí odeslat formulář bez consent</li>
            <li>zeptá se na rozdíl mezi chybějícím polem a prázdným stringem</li>
            <li>ověří, že ještě není hotový finální INSERT bez validace</li>
        </ul>

        <h3>Nápověda a pseudokód</h3>
        <ul>
            <li>Pseudokód: pokud request není POST, vrať uživatele na formulář.</li>
            <li>Pseudokód: hodnotu čti z $_POST podle stejného názvu, jaký má pole ve formuláři.</li>
            <li>Pseudokód: consent ber jako true jen tehdy, když dorazí očekávaná hodnota.</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a> <a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a></p>
    </article>

    <article class="content-section" id="exercise-06">
        <p class="section-label">Cvičení 6</p>
        <h2>Přidej PHP validaci formuláře</h2>

        <h3>Název</h3>
        <p>Přidej PHP validaci formuláře</p>

        <h3>Cíl</h3>
        <p>Doplnit serverovou validaci povinných polí, e-mailu a consent checkboxu.</p>

        <h3>Proč to děláme</h3>
        <p>HTML required a JavaScript jsou užitečné pro pohodlí, ale uživatel je může obejít. Serverová validace v PHP rozhoduje, jestli se data opravdu smějí uložit.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>jak vytvořit pole chyb</li>
            <li>jak používat trim před kontrolou prázdných hodnot</li>
            <li>jak kontrolovat required fields, tedy povinná pole</li>
            <li>jak použít empty checks pro jednoduchou kontrolu prázdna</li>
            <li>jak použít filter_var pro e-mail</li>
            <li>proč validujeme consent checkbox na serveru</li>
            <li>proč chyby vypisujeme bezpečně pomocí htmlspecialchars</li>
        </ul>

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>submit.php</li>
            <li>practice-form.php</li>
            <li>docs/THEORY.md</li>
            <li>pages/theory.php</li>
            <li>pages/theory-check.php</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
        <ol>
            <li>V submit.php vytvoř pole pro chyby, například errors.</li>
            <li>Před validací ořízni textové hodnoty pomocí trim.</li>
            <li>Zkontroluj povinná pole: name, email, service, message a consent.</li>
            <li>Pro každé povinné textové pole udělej empty check, tedy kontrolu, jestli po trim nezůstalo prázdné.</li>
            <li>E-mail zkontroluj pomocí filter_var a pravidla pro validaci e-mailu.</li>
            <li>Consent checkbox zkontroluj zvlášť, protože nezaškrtnutý checkbox nemusí v $_POST existovat.</li>
            <li>Každou chybu přidej do pole chyb jako krátkou českou zprávu.</li>
            <li>Pokud existují chyby, zobraz je uživateli bezpečně pomocí htmlspecialchars.</li>
            <li>Pokud chyby existují, nepokračuj k PDO ani INSERT části.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Odešli prázdný formulář.</li>
            <li>Odešli formulář se špatným e-mailem.</li>
            <li>Odešli formulář bez consent checkboxu.</li>
            <li>Odešli formulář, kde je povinné pole vyplněné jen mezerami.</li>
            <li>Odešli validní formulář a ověř, že projde k další části kódu.</li>
            <li>Ověř, že nevalidní formulář nevytvoří žádný záznam v databázi.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>povinná pole se validují na serveru</li>
            <li>trim se používá před kontrolou prázdných textů</li>
            <li>e-mail se validuje přes filter_var</li>
            <li>consent se validuje přes PHP</li>
            <li>chyby se sbírají do pole</li>
            <li>chybové výpisy jsou bezpečné pro HTML</li>
            <li>neplatná data se neukládají do DB</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>popis validačních pravidel</li>
            <li>screenshot nebo popis testu s neplatnými daty</li>
            <li>odpověď, proč nestačí HTML required</li>
            <li>potvrzení, že invalidní formulář nevkládá řádek do DB</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>validace je jen v JavaScriptu</li>
            <li>filter_var se nepoužije pro e-mail</li>
            <li>trim chybí a mezery projdou jako hodnota</li>
            <li>consent checkbox se nevaliduje</li>
            <li>chyby se nesbírají do pole, ale kód se hned rozpadne na mnoho if bloků</li>
            <li>chybový výpis nepoužívá htmlspecialchars</li>
            <li>kód ukládá data i při chybách</li>
        </ul>

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>otestuje prázdný formulář</li>
            <li>otestuje špatný e-mail</li>
            <li>otestuje nezaškrtnutý consent</li>
            <li>otestuje povinné pole vyplněné pouze mezerami</li>
            <li>zkontroluje, že validace běží před databází</li>
            <li>zkontroluje, že nevalidní formulář nevytvoří DB řádek</li>
        </ul>

        <h3>Nápověda a pseudokód</h3>
        <ul>
            <li>Pseudokód: vytvoř pole errors.</li>
            <li>Pseudokód: pro každé povinné pole ověř, jestli po trim není prázdné.</li>
            <li>Pseudokód: když errors není prázdné, vypiš chyby a nepokračuj k databázi.</li>
            <li>Pseudokód: při výpisu chyb použij htmlspecialchars.</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/theory.php">Teorie</a> <a href="/xampp-php-database-practice-lab/pages/theory-check.php">Kontrolní otázky</a> <a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a></p>
    </article>

    <article class="content-section" id="exercise-07">
        <p class="section-label">Cvičení 7</p>
        <h2>Připoj PHP k databázi přes PDO</h2>

        <h3>Název</h3>
        <p>Připoj PHP k databázi přes PDO</p>

        <h3>Cíl</h3>
        <p>Vytvořit lokální config/db.php a použít PDO pro připojení k databázi practice_form_db.</p>

        <h3>Proč to děláme</h3>
        <p>PHP potřebuje bezpečný a opakovatelný způsob připojení k databázi. PDO je běžné PHP rozhraní pro databázovou práci.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>co je PDO a proč ho používáme pro databázi</li>
            <li>co znamená DSN, tedy připojovací řetězec s informací o hostu, databázi a charsetu</li>
            <li>co znamená host, database, user a password</li>
            <li>proč config/db.php ignoruje Git</li>
            <li>jak poznat connection error</li>
            <li>jak otestovat připojení bez vkládání dat</li>
            <li>proč do repozitáře nepatří hesla ani produkční credentials</li>
        </ul>

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>config/db.example.php</li>
            <li>config/db.php</li>
            <li>submit.php</li>
            <li>.gitignore</li>
            <li>docs/SETUP-XAMPP.md</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
        <ol>
            <li>Zkopíruj config/db.example.php jako config/db.php.</li>
            <li>V config/db.php zkontroluj host. V XAMPP je to obvykle localhost.</li>
            <li>Zkontroluj database. Pro tento projekt musí být practice_form_db.</li>
            <li>Zkontroluj user. V základním XAMPP to často bývá root.</li>
            <li>Zkontroluj password. V základním XAMPP často bývá prázdný řetězec.</li>
            <li>Podívej se na DSN. Je to text, který říká PDO, kam a jak se má připojit.</li>
            <li>Ověř, že MySQL běží a databáze practice_form_db existuje.</li>
            <li>V submit.php načti config/db.php až po úspěšné validaci.</li>
            <li>Připojení otestuj jen tím, že se skript dostane za require config/db.php bez chyby. Ještě nemusíš vkládat data.</li>
            <li>Zkontroluj, že config/db.php není ve výstupu git status.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Spusť formulář přes localhost.</li>
            <li>Odešli validní data tak, aby se kód dostal k připojení.</li>
            <li>Pokud je připojení špatně, přečti chybovou hlášku a oprav config.</li>
            <li>Zkus záměrně špatný název databáze jen lokálně a sleduj, jak vypadá connection error. Potom ho vrať zpět.</li>
            <li>Spusť git status a ověř, že config/db.php není připravený ke commitu.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>config/db.php existuje lokálně</li>
            <li>PDO se připojí k practice_form_db</li>
            <li>trainee umí jednoduše vysvětlit DSN</li>
            <li>trainee ví, co znamená host, database, user a password</li>
            <li>config/db.php není commitnutý</li>
            <li>připojení jde otestovat i bez INSERT dotazu</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>popis, že config/db.php byl vytvořen lokálně</li>
            <li>žádné reálné heslo v PR</li>
            <li>potvrzení, že config/db.php není v Gitu</li>
            <li>krátké vysvětlení, co je PDO</li>
            <li>krátké vysvětlení, co je DSN</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>config/db.php je omylem commitnutý</li>
            <li>databáze se jmenuje jinak než practice_form_db</li>
            <li>MySQL neběží</li>
            <li>heslo neodpovídá lokálnímu XAMPP</li>
            <li>trainee použije produkční credentials místo lokálního XAMPP</li>
            <li>připojení se spouští i při neplatném formuláři</li>
            <li>connection error se ignoruje a trainee hned řeší INSERT</li>
        </ul>

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>zkontroluje .gitignore</li>
            <li>zkontroluje git status</li>
            <li>zeptá se na PDO a DSN</li>
            <li>zeptá se na význam host, database, user a password</li>
            <li>ověří, že připojení navazuje až po validaci</li>
            <li>ověří, že trainee nepoužívá reálné nebo produkční heslo</li>
        </ul>

        <h3>Nápověda a pseudokód</h3>
        <ul>
            <li>Pseudokód: až po validaci načti config/db.php.</li>
            <li>Pseudokód: když připojení selže, zobraz začátečnicky srozumitelnou zprávu a zkontroluj XAMPP.</li>
            <li>Pseudokód: připojení testuj dřív, než začneš řešit INSERT.</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Instalace XAMPP</a> <a href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a> <a href="/xampp-php-database-practice-lab/pages/troubleshooting.php">Troubleshooting</a></p>
    </article>

    <article class="content-section" id="exercise-08">
        <p class="section-label">Cvičení 8</p>
        <h2>Ulož poptávku do databáze</h2>

        <h3>Název</h3>
        <p>Ulož poptávku do databáze</p>

        <h3>Cíl</h3>
        <p>Po úspěšné validaci uložit poptávku do tabulky inquiries pomocí prepared statement a ověřit záznam v phpMyAdmin.</p>

        <h3>Proč to děláme</h3>
        <p>Toto je závěrečný flow celého projektu. Data projdou z browseru do PHP, PHP je zvaliduje, připojí se přes PDO a bezpečně je uloží do databáze.</p>

        <h3>Co se naučíš</h3>
        <ul>
            <li>že INSERT se spouští až po úspěšné validaci</li>
            <li>že se používá tabulka inquiries</li>
            <li>které sloupce se vkládají: name, email, phone, service, message, consent</li>
            <li>proč je prepared statement povinný</li>
            <li>co dělá execute: spustí připravený dotaz s předanými hodnotami</li>
            <li>jak otestovat úspěšný insert</li>
            <li>jak otestovat, že nevalidní formulář nevytvoří řádek</li>
            <li>jak zkontrolovat nový row v phpMyAdmin</li>
        </ul>

        <h3>Soubory, kterých se to týká</h3>
        <ul>
            <li>submit.php</li>
            <li>thank-you.php</li>
            <li>config/db.php</li>
            <li>database/schema.sql</li>
            <li>docs/SQL-CHEATSHEET.md</li>
            <li>pages/sql-cheatsheet.php</li>
        </ul>

        <h3>Kroky krok za krokem</h3>
        <ol>
            <li>Nejdřív ověř, že cvičení 1 až 7 fungují.</li>
            <li>V submit.php pokračuj k databázi jen tehdy, když pole chyb z validace je prázdné.</li>
            <li>Načti config/db.php, aby byl dostupný PDO objekt.</li>
            <li>Připrav INSERT pro tabulku inquiries.</li>
            <li>Vkládej sloupce name, email, phone, service, message a consent.</li>
            <li>Použij prepared statement. SQL dotaz neskládej pomocí spojování stringů s hodnotami od uživatele.</li>
            <li>Předej do dotazu hodnoty z validovaného formuláře.</li>
            <li>Použij execute k provedení připraveného dotazu s těmito hodnotami.</li>
            <li>Po úspěšném uložení přesměruj uživatele na thank-you.php.</li>
            <li>Otevři phpMyAdmin a najdi nový řádek v tabulce inquiries.</li>
        </ol>

        <h3>Jak to otestovat</h3>
        <ul>
            <li>Odešli validní formulář.</li>
            <li>Zkontroluj, že se otevře thank-you.php.</li>
            <li>Otevři phpMyAdmin, databázi practice_form_db a tabulku inquiries.</li>
            <li>Ověř, že nový řádek obsahuje správné hodnoty ve sloupcích name, email, phone, service, message a consent.</li>
            <li>Odešli nevalidní formulář, například bez e-mailu nebo bez consent.</li>
            <li>Znovu zkontroluj phpMyAdmin a ověř, že nevalidní formulář nevytvořil nový řádek.</li>
        </ul>

        <h3>Kritéria hotovo</h3>
        <ul>
            <li>validní formulář vytvoří nový řádek v inquiries</li>
            <li>nevalidní formulář se neuloží</li>
            <li>INSERT běží až po validaci</li>
            <li>používá se prepared statement</li>
            <li>execute se opravdu zavolá až s validovanými daty</li>
            <li>po úspěchu se zobrazí thank-you.php</li>
            <li>záznam je vidět v phpMyAdmin</li>
            <li>config/db.php není commitnutý</li>
        </ul>

        <h3>Co má být v pull requestu</h3>
        <ul>
            <li>screenshot lokálního formuláře</li>
            <li>screenshot phpMyAdmin se záznamem v tabulce inquiries</li>
            <li>popis testu validního formuláře</li>
            <li>popis testu nevalidního formuláře, který nesmí vytvořit row</li>
            <li>odpověď, proč nepoužíváme ručně složené SQL</li>
            <li>potvrzení, že config/db.php není v commitu</li>
        </ul>

        <h3>Časté chyby</h3>
        <ul>
            <li>SQL typo v názvu tabulky nebo příkazu</li>
            <li>wrong column name, například jiné jméno sloupce než ve schema.sql</li>
            <li>forgot execute, tedy dotaz je připravený, ale nikdy se nespustí</li>
            <li>forgot require config/db.php, takže není dostupné PDO připojení</li>
            <li>trying to insert before validation, tedy vkládání běží i pro špatná data</li>
            <li>using string concatenation instead of prepared statement</li>
            <li>config/db.php committed by mistake</li>
            <li>redirect proběhne před uložením</li>
            <li>trainee nekontroluje záznam v phpMyAdmin</li>
        </ul>

        <h3>Jak to mentor ověří</h3>
        <ul>
            <li>odešle validní formulář</li>
            <li>zkontroluje thank-you stránku</li>
            <li>otevře phpMyAdmin a ověří nový řádek v inquiries</li>
            <li>odešle nevalidní formulář a ověří, že nový row nepřibyl</li>
            <li>zkontroluje, že SQL používá prepared statement</li>
            <li>zeptá se, co dělá execute</li>
            <li>zkontroluje, že config/db.php není v Gitu</li>
            <li>nechá trainee vysvětlit browser → PHP → DB flow</li>
        </ul>

        <h3>Nápověda a pseudokód</h3>
        <ul>
            <li>Pseudokód: pokud errors není prázdné, zobraz chyby a skonči.</li>
            <li>Pseudokód: require config/db.php proveď až po úspěšné validaci.</li>
            <li>Pseudokód: připrav INSERT s placeholdery, ne s hodnotami nalepenými do SQL stringu.</li>
            <li>Pseudokód: execute dostane hodnoty z validovaného formuláře.</li>
            <li>Pseudokód: po úspěchu použij redirect na thank-you.php.</li>
        </ul>

        <h3>Užitečné odkazy</h3>
        <p class="inline-links"><a href="/xampp-php-database-practice-lab/practice-form.php">Poptávkový formulář</a> <a href="/xampp-php-database-practice-lab/pages/sql-cheatsheet.php">SQL tahák</a> <a href="/xampp-php-database-practice-lab/pages/database.php">Databáze</a> <a href="/xampp-php-database-practice-lab/pages/php-form-flow.php">Flow formuláře</a></p>
    </article>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
