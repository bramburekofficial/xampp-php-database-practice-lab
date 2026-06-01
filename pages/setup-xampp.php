<?php
$pageTitle = 'Instalace XAMPP | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Instalace XAMPP</p>
        <h1>Spuštění projektu přes localhost</h1>
        <ol>
            <li>Otevři XAMPP Control Panel.</li>
            <li>Spusť Apache.</li>
            <li>Spusť MySQL.</li>
            <li>Umísti projekt do C:\xampp\htdocs\xampp-php-database-practice-lab.</li>
            <li>Otevři http://localhost/xampp-php-database-practice-lab/.</li>
            <li>Otevři phpMyAdmin na http://localhost/phpmyadmin/.</li>
            <li>Importuj database/schema.sql.</li>
            <li>Zkontroluj databázi practice_form_db a tabulku inquiries.</li>
            <li>Zkopíruj config/db.example.php na config/db.php.</li>
        </ol>
        <h2>Výchozí XAMPP údaje</h2>
        <table>
            <tr><th>Hodnota</th><th>Typický obsah</th></tr>
            <tr><td>host</td><td>localhost</td></tr>
            <tr><td>database</td><td>practice_form_db</td></tr>
            <tr><td>user</td><td>root</td></tr>
            <tr><td>password</td><td>prázdný řetězec</td></tr>
        </table>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
