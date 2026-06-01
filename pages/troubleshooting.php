<?php
$pageTitle = 'Troubleshooting | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Troubleshooting</p>
        <h1>Nejčastější problémy při lokálním spuštění</h1>
        <div class="trouble-list">
            <h2>Apache nejde spustit</h2>
            <p>Jak poznám problém: Apache se hned vypne. Pravděpodobná příčina: port 80 nebo 443 je obsazený. Jak to opravit: zavři konflikt nebo změň port.</p>
            <h2>MySQL nejde spustit</h2>
            <p>Jak poznám problém: MySQL v XAMPP nejde zapnout. Příčina může být port 3306 nebo lokální stav. Zkontroluj log a procesy.</p>
            <h2>Stránka ukazuje 404</h2>
            <p>Projekt pravděpodobně není v C:\xampp\htdocs\xampp-php-database-practice-lab nebo používáš špatnou URL.</p>
            <h2>Vidím PHP kód místo stránky</h2>
            <p>Soubor otevíráš přímo z disku. Otevři projekt přes localhost.</p>
            <h2>Formulář nic nedělá</h2>
            <p>Zkontroluj method="POST", action="submit.php" a submit button.</p>
            <h2>Database connection failed</h2>
            <p>Spusť MySQL, ověř databázi practice_form_db a zkontroluj config/db.php.</p>
            <h2>Access denied for user root</h2>
            <p>Heslo v config/db.php neodpovídá lokálnímu XAMPP. Výchozí heslo často bývá prázdné.</p>
            <h2>Tabulka inquiries neexistuje</h2>
            <p>Importuj database/schema.sql v phpMyAdmin.</p>
            <h2>Data se neukládají</h2>
            <p>Ověř validaci, prepared statement, názvy sloupců a execute.</p>
            <h2>Diakritika se zobrazuje špatně</h2>
            <p>Používej meta charset utf-8, utf8mb4 v databázi a charset=utf8mb4 v PDO.</p>
            <h2>CSS se nenačítá nebo nevidím změny</h2>
            <p>Zkontroluj cestu k CSS v Network panelu a obnov stránku přes Ctrl+F5.</p>
            <h2>config/db.php chybí</h2>
            <p>Zkopíruj config/db.example.php na config/db.php. Tento soubor se necommituje.</p>
        </div>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
