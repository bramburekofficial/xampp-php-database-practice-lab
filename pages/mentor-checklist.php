<?php
$pageTitle = 'Mentor checklist | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Mentor checklist</p>
        <h1>Kontrola pro mentora</h1>
        <ul class="checklist">
            <li>☐ Trainee umí vysvětlit, co je XAMPP.</li>
            <li>☐ Trainee umí spustit Apache a MySQL.</li>
            <li>☐ Projekt běží přes localhost.</li>
            <li>☐ Trainee ví, proč PHP musí běžet přes server.</li>
            <li>☐ Databáze practice_form_db existuje.</li>
            <li>☐ Tabulka inquiries existuje.</li>
            <li>☐ Formulář používá POST.</li>
            <li>☐ PHP načítá data z $_POST.</li>
            <li>☐ PHP kontroluje povinná pole, e-mail a consent.</li>
            <li>☐ PHP se připojuje k databázi přes PDO.</li>
            <li>☐ Data se ukládají přes prepared statement.</li>
            <li>☐ Při výpisu do HTML se používá htmlspecialchars.</li>
            <li>☐ config/db.php není v Gitu.</li>
            <li>☐ Záznam je vidět v phpMyAdmin.</li>
            <li>☐ Web má jednoduchý vlastní design a funguje na mobilu.</li>
            <li>☐ PR obsahuje popis, screenshoty a odpovědi na otázky.</li>
            <li>☐ Trainee umí vysvětlit celý flow: browser → PHP → DB.</li>
        </ul>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
