<?php
$pageTitle = 'Teorie | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">
    <section class="content-section">
        <p class="section-label">Teorie</p>
        <h1>Základní pojmy pro PHP a databázi</h1>
        <p>
            Tahle stránka vysvětluje pojmy prakticky. U každého pojmu si zkus říct,
            kde ho uvidíš v tomto projektu.
        </p>
    </section>

    <section class="content-section">
        <h2>Co je XAMPP</h2>
        <p>XAMPP je lokální balíček pro vývoj. Obsahuje Apache, PHP, MySQL/MariaDB a phpMyAdmin. Pro trainee je to jednoduchý způsob, jak si na vlastním počítači vyzkoušet server a databázi bez produkčního hostingu.</p>
        <p><strong>Příklad:</strong> spustíš Apache a potom otevřeš http://localhost/xampp-php-database-practice-lab/.</p>
    </section>

    <section class="content-section">
        <h2>Co je Apache</h2>
        <p>Apache je webový server. Přijme request z browseru a rozhodne, jestli má vrátit statický soubor, nebo spustit PHP. Bez Apache by se PHP soubor při dvojkliku nespustil jako serverový kód.</p>
        <p><strong>Příklad:</strong> browser požádá o submit.php a Apache předá soubor PHP modulu.</p>
    </section>

    <section class="content-section">
        <h2>Co je PHP</h2>
        <p>PHP je serverový jazyk. Běží na serveru, ne v browseru. V tomto projektu PHP čte $_POST, kontroluje data, připojuje se k databázi a později uloží poptávku.</p>
        <p><strong>Příklad:</strong> PHP může zkontrolovat, jestli e-mail není prázdný.</p>
    </section>

    <section class="content-section">
        <h2>Co je MySQL/MariaDB</h2>
        <p>MySQL a MariaDB jsou databázové systémy. Ukládají data do databází, tabulek, sloupců a řádků. V XAMPP se často setkáš s MariaDB, ale pro začátečnické SQL v tomto projektu se chová velmi podobně jako MySQL.</p>
        <p><strong>Příklad:</strong> tabulka inquiries bude obsahovat jeden row pro jednu odeslanou poptávku.</p>
    </section>

    <section class="content-section">
        <h2>Co je phpMyAdmin</h2>
        <p>phpMyAdmin je webový nástroj pro správu databáze. Otevřeš ho v browseru a můžeš v něm importovat schema.sql, prohlížet tabulky a kontrolovat uložená data.</p>
        <p><strong>Příklad:</strong> po cvičení 8 otevřeš tabulku inquiries a zkontroluješ nový row.</p>
    </section>

    <section class="content-section">
        <h2>Co je localhost</h2>
        <p>localhost znamená tento počítač. Když otevřeš http://localhost/..., posíláš request na lokální server, ne na veřejný internet. Proto můžeš bezpečně trénovat bez deploymentu.</p>
        <p><strong>Příklad:</strong> http://localhost/xampp-php-database-practice-lab/ otevře tento learning portal.</p>
    </section>

    <section class="content-section">
        <h2>Statická a dynamická stránka</h2>
        <p>Statická stránka je hotový HTML/CSS/JS soubor. Dynamická stránka se skládá nebo zpracuje na serveru, třeba v PHP. submit.php je dynamická stránka, protože reaguje na odeslaný formulář.</p>
        <p><strong>Příklad:</strong> CSS soubor je statický, submit.php je dynamický.</p>
    </section>

    <section class="content-section">
        <h2>HTML formulář</h2>
        <p>HTML formulář sbírá data od uživatele. V tomto projektu má method=&quot;POST&quot; a action=&quot;submit.php&quot;. Důležité jsou name atributy, protože z nich vzniknou klíče v $_POST.</p>
        <p><strong>Příklad:</strong> input name=&quot;name&quot; se v PHP čte přes $_POST[&quot;name&quot;].</p>
    </section>

    <section class="content-section">
        <h2>GET a POST</h2>
        <p>GET se hodí hlavně pro čtení a parametry jsou často vidět v URL. POST se hodí pro odesílání formuláře, protože data jsou v těle requestu. Pro poptávkový formulář používáme POST.</p>
        <p><strong>Příklad:</strong> vyhledávání může být GET, odeslání poptávky má být POST.</p>
    </section>

    <section class="content-section">
        <h2>Request a response</h2>
        <p>Request je požadavek z browseru na server. Response je odpověď serveru zpět do browseru. Když klikneš na Odeslat, browser pošle request a PHP vrátí response.</p>
        <p><strong>Příklad:</strong> response může být stránka s chybami nebo přesměrování na thank-you.php.</p>
    </section>

    <section class="content-section">
        <h2>$_POST</h2>
        <p>$_POST je superglobální pole v PHP s daty z POST formuláře. Superglobální znamená, že je dostupné v PHP bez toho, abys ho sám/sama vytvářel/a. Hodnoty čti podle name atributů.</p>
        <p><strong>Příklad:</strong> $_POST[&quot;email&quot;] obsahuje e-mail z formuláře, pokud pole dorazilo.</p>
    </section>

    <section class="content-section">
        <h2>Validace formuláře</h2>
        <p>Validace je kontrola dat. Kontrolujeme povinná pole, formát e-mailu a consent checkbox. Validace musí běžet na serveru, protože HTML required nebo JavaScript může uživatel obejít.</p>
        <p><strong>Příklad:</strong> pokud e-mail neobsahuje platný formát, data se neuloží.</p>
    </section>

    <section class="content-section">
        <h2>Databáze, table, row a column</h2>
        <p>Database je prostor pro data. Table je konkrétní tabulka. Column je sloupec, například email. Row je jeden uložený záznam, například jedna poptávka.</p>
        <p><strong>Příklad:</strong> inquiries je table a sloupec message obsahuje zprávu uživatele.</p>
    </section>

    <section class="content-section">
        <h2>Primary key</h2>
        <p>Primary key je hlavní identifikátor row. V tabulce inquiries je to id. Databáze ho automaticky zvyšuje pomocí AUTO_INCREMENT, takže trainee ho nevyplňuje ručně.</p>
        <p><strong>Příklad:</strong> první poptávka může mít id 1, další id 2.</p>
    </section>

    <section class="content-section">
        <h2>SQL a INSERT</h2>
        <p>SQL je jazyk pro práci s databází. INSERT vloží nový row do table. V tomto projektu se INSERT učíme až po čtení $_POST, validaci a PDO připojení.</p>
        <p><strong>Příklad:</strong> INSERT vloží name, email, phone, service, message a consent do inquiries.</p>
    </section>

    <section class="content-section">
        <h2>PDO</h2>
        <p>PDO je PHP rozhraní pro práci s databází. Pomáhá vytvořit připojení a připravit SQL dotazy. Údaje pro připojení jsou v config/db.php, který je lokální a nepatří do Gitu.</p>
        <p><strong>Příklad:</strong> PDO se připojí k practice_form_db na localhostu.</p>
    </section>

    <section class="content-section">
        <h2>Prepared statement</h2>
        <p>Prepared statement je připravený SQL dotaz. Nejdřív připravíš tvar dotazu s placeholdery a potom předáš hodnoty. Tím se vyhneš ručnímu skládání SQL z textu od uživatele.</p>
        <p><strong>Příklad:</strong> místo lepení e-mailu do SQL předáš e-mail jako hodnotu do execute.</p>
    </section>

    <section class="content-section">
        <h2>Proč neskládáme SQL z dat uživatele</h2>
        <p>Uživatel může poslat text, který by změnil význam SQL dotazu. Tomu se říká SQL injection. Proto používáme prepared statement a hodnoty předáváme odděleně.</p>
        <p><strong>Příklad:</strong> text z pole message nesmí změnit SQL příkaz.</p>
    </section>

    <section class="content-section">
        <h2>htmlspecialchars</h2>
        <p>htmlspecialchars použij při výpisu uživatelských dat do HTML. Pomáhá zabránit tomu, aby se text od uživatele spustil jako HTML nebo JavaScript. Je to důležité hlavně u chyb a pozdějších výpisů.</p>
        <p><strong>Příklad:</strong> když vypíšeš chybovou zprávu nebo hodnotu zpět do formuláře, ošetři ji pro HTML.</p>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
