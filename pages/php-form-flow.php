<?php
$pageTitle = 'Flow formuláře | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Flow formuláře</p>
        <h1>Co se stane po kliknutí na Odeslat</h1>
        <ol>
            <li>Uživatel otevře stránku přes localhost.</li>
            <li>Vyplní HTML formulář.</li>
            <li>Klikne na Odeslat.</li>
            <li>Browser pošle POST request na submit.php.</li>
            <li>Apache v XAMPP request přijme.</li>
            <li>PHP spustí submit.php.</li>
            <li>PHP přečte data z $_POST.</li>
            <li>PHP zkontroluje povinná pole.</li>
            <li>PHP zkontroluje e-mail.</li>
            <li>PHP zkontroluje consent checkbox.</li>
            <li>PHP se připojí k databázi přes PDO.</li>
            <li>PHP použije prepared statement.</li>
            <li>PHP uloží data do tabulky inquiries.</li>
            <li>Uživatel je přesměrován na thank-you.php.</li>
            <li>Mentor nebo trainee ověří záznam v phpMyAdmin.</li>
        </ol>
        <pre><code>Browser
↓
HTML formulář
↓
POST request
↓
Apache/XAMPP
↓
PHP submit.php
↓
Validace
↓
PDO
↓
MySQL/MariaDB
↓
Tabulka inquiries
↓
Thank-you page</code></pre>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
