<?php
$pageTitle = 'Úvod | XAMPP PHP Database Practice Lab';
require __DIR__ . '/includes/header.php';
?>
<main class="container">
    <section class="hero">
        <div class="hero-copy">
            <p class="section-label">Český starter pro juniorní trainees</p>
            <h1>PHP a databáze přes XAMPP, krok za krokem.</h1>
            <p>
                Tento repozitář je praktická laboratoř pro HTML formulář, POST request,
                PHP validaci, PDO připojení a uložení dat do MySQL/MariaDB.
                Design je sekundární. Důležité je pochopit flow browser → PHP → databáze.
            </p>
            <div class="hero-actions">
                <a class="button primary" href="/xampp-php-database-practice-lab/pages/setup-xampp.php">Začít instalací</a>
                <a class="button secondary" href="/xampp-php-database-practice-lab/practice-form.php">Otevřít formulář</a>
            </div>
        </div>
        <div class="flow-panel" aria-label="Hlavní flow projektu">
            <ol>
                <li>Browser</li>
                <li>HTML formulář</li>
                <li>POST request</li>
                <li>PHP submit.php</li>
                <li>Validace</li>
                <li>PDO</li>
                <li>MySQL/MariaDB</li>
                <li>phpMyAdmin kontrola</li>
            </ol>
        </div>
    </section>

    <section class="content-section">
        <h2>Co je hlavní cíl</h2>
        <p>
            Trainee má umět vysvětlit, co se stane po odeslání formuláře.
            Nejde o hotový produkční web. Jde o startovací projekt, kde jsou důležité části v PHP
            záměrně označené jako TODO a trainee je doplní sám nebo sama.
        </p>
    </section>

    <section class="card-grid" aria-label="Výukové části">
        <a class="card" href="/xampp-php-database-practice-lab/pages/theory.php">
            <h2>Teorie</h2>
            <p>Základy XAMPP, Apache, PHP, databáze, PDO a prepared statement.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/setup-xampp.php">
            <h2>Instalace XAMPP</h2>
            <p>Kam projekt vložit, co spustit a jak otevřít localhost i phpMyAdmin.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/php-form-flow.php">
            <h2>Flow formuláře</h2>
            <p>Krok za krokem od kliknutí na Odeslat až po záznam v databázi.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/database.php">
            <h2>Databáze</h2>
            <p>Databáze practice_form_db, tabulka inquiries a význam sloupců.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/sql-cheatsheet.php">
            <h2>SQL tahák</h2>
            <p>Začátečnické příklady CREATE, INSERT, SELECT, WHERE a DELETE.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/exercises.php">
            <h2>Cvičení</h2>
            <p>Osm úkolů v pořadí od spuštění XAMPP po uložení poptávky.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/troubleshooting.php">
            <h2>Troubleshooting</h2>
            <p>Nejčastější lokální problémy a jak je rozpoznat a opravit.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/theory-check.php">
            <h2>Kontrolní otázky</h2>
            <p>Otázky, které trainee vyplní v pull requestu.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/pages/mentor-checklist.php">
            <h2>Mentor checklist</h2>
            <p>Kontrolní seznam pro review funkčnosti a pochopení flow.</p>
        </a>
        <a class="card" href="/xampp-php-database-practice-lab/practice-form.php">
            <h2>Poptávkový formulář</h2>
            <p>Jednoduchý starter formulář s metodou POST a action submit.php.</p>
        </a>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
