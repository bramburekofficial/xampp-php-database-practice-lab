<?php
$pageTitle = 'Cvičení | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Cvičení</p>
        <h1>Osm kroků k uložení formuláře do databáze</h1>
        <ol>
            <li>Spusť XAMPP, Apache a MySQL.</li>
            <li>Ověř, že PHP běží přes localhost.</li>
            <li>Vytvoř databázi v phpMyAdmin.</li>
            <li>Připrav HTML formulář s metodou POST.</li>
            <li>Načti data z formuláře v PHP.</li>
            <li>Přidej PHP validaci formuláře.</li>
            <li>Připoj PHP k databázi přes PDO.</li>
            <li>Ulož poptávku do databáze.</li>
        </ol>
        <p>Každé cvičení má cíl, kroky, kritéria hotovo, obsah pull requestu, časté chyby a mentor ověření ve složce exercises/.</p>
        <h2>Co má být v pull requestu</h2>
        <ul>
            <li>Popis, co jsi vytvořil/a.</li>
            <li>Jak jsi spustil/a projekt přes XAMPP.</li>
            <li>Jak jsi vytvořil/a databázi.</li>
            <li>Jak jsi testoval/a formulář.</li>
            <li>Screenshot webu a phpMyAdmin.</li>
            <li>Odpovědi na kontrolní otázky.</li>
        </ul>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
