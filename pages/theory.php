<?php
$pageTitle = 'Teorie | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Teorie</p>
        <h1>Základní pojmy pro PHP a databázi</h1>
        <p>Tahle stránka shrnuje pojmy, které budeš používat při práci s formulářem.</p>
        <h2>XAMPP, Apache a PHP</h2>
        <p>XAMPP je lokální balíček pro vývoj. Apache je webový server. PHP je serverový jazyk, který zpracuje request a může komunikovat s databází.</p>
        <h2>MySQL/MariaDB a phpMyAdmin</h2>
        <p>MySQL/MariaDB ukládá data. phpMyAdmin je webový nástroj, kde databázi vytvoříš, importuješ schema.sql a zkontroluješ tabulku inquiries.</p>
        <h2>localhost</h2>
        <p>localhost znamená tento počítač. Projekt otevírej přes http://localhost/xampp-php-database-practice-lab/.</p>
        <h2>Statická a dynamická stránka</h2>
        <p>Statická stránka vrací hotové HTML. Dynamická stránka se zpracuje na serveru, například přes PHP.</p>
        <h2>HTML formulář, GET a POST</h2>
        <p>Formulář sbírá data. GET se hodí pro čtení. POST se hodí pro odeslání formuláře. Tento projekt používá POST request.</p>
        <h2>Request, response a $_POST</h2>
        <p>Request je požadavek z browseru, response je odpověď serveru. PHP čte data z POST formuláře v poli $_POST.</p>
        <h2>Validace</h2>
        <p>Validace kontroluje povinná pole, e-mail a souhlas. HTML required nestačí, serverová PHP validace je povinná.</p>
        <h2>Databáze, tabulka, sloupec a řádek</h2>
        <p>Databáze obsahuje tabulky. Tabulka má sloupce. Jeden uložený formulář je jeden řádek.</p>
        <h2>Primary key, SQL a INSERT</h2>
        <p>Primary key je hlavní identifikátor řádku. SQL je jazyk databáze. INSERT vloží nový řádek do tabulky.</p>
        <h2>PDO a prepared statement</h2>
        <p>PDO je PHP rozhraní pro databázi. Prepared statement oddělí SQL od dat uživatele a chrání před SQL injection.</p>
        <h2>htmlspecialchars</h2>
        <p>Když vypisuješ uživatelská data do HTML, použij htmlspecialchars, aby se text nezměnil na spustitelné HTML nebo JavaScript.</p>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
