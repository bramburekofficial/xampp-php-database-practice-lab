<?php
$pageTitle = 'Flow formuláře | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">
    <section class="content-section">
        <p class="section-label">Flow formuláře</p>
        <h1>Co se stane po kliknutí na Odeslat</h1>
        <p>
            Tady je celý začátečnický flow od browseru až po kontrolu v phpMyAdmin.
            Každý krok má vlastní roli. Nemíchej browser, PHP a databázi dohromady.
        </p>
    </section>

    <section class="content-section">
        <h2>1. Browser</h2>
        <p>Browser je aplikace, ve které uživatel otevře stránku. V našem projektu otevře lokální adresu přes localhost. Browser sám databázi nezná a PHP kód nespouští, jen posílá request a zobrazuje response.</p>
    </section>

    <section class="content-section">
        <h2>2. HTML form</h2>
        <p>HTML form je formulář v souboru practice-form.php. Má pole jako name, email, service a message. Každé pole potřebuje name atribut, protože podle něj potom PHP najde hodnotu v $_POST.</p>
    </section>

    <section class="content-section">
        <h2>3. POST request</h2>
        <p>POST request je odeslání dat z formuláře na server. Data nejsou hlavní částí URL, ale jsou v těle requestu. V tomto projektu formulář posílá data na submit.php.</p>
    </section>

    <section class="content-section">
        <h2>4. Apache/XAMPP</h2>
        <p>Apache je lokální webový server spuštěný přes XAMPP. Přijme request z browseru a pozná, že soubor submit.php má zpracovat PHP. Proto projekt otevíráme přes localhost, ne dvojklikem z disku.</p>
    </section>

    <section class="content-section">
        <h2>5. PHP submit.php</h2>
        <p>submit.php je serverový soubor, který se spustí po odeslání formuláře. Starter verze obsahuje TODO a pseudokód. Trainee do něj postupně doplní čtení dat, validaci, připojení a uložení.</p>
    </section>

    <section class="content-section">
        <h2>6. $_POST</h2>
        <p>$_POST je PHP pole s daty z POST formuláře. Klíče v $_POST odpovídají name atributům z HTML formuláře. Například input name=&quot;email&quot; se čte jako $_POST[&quot;email&quot;].</p>
    </section>

    <section class="content-section">
        <h2>7. Validation</h2>
        <p>Validation znamená kontrolu dat na serveru. Kontrolujeme povinná pole, e-mail a consent checkbox. Pokud data nejsou platná, nesmí se pokračovat k databázi.</p>
    </section>

    <section class="content-section">
        <h2>8. PDO</h2>
        <p>PDO je PHP způsob, jak se připojit k databázi. Údaje pro lokální připojení jsou v config/db.php, který se necommituje. Připojení má smysl až po úspěšné validaci.</p>
    </section>

    <section class="content-section">
        <h2>9. Prepared statement</h2>
        <p>Prepared statement je připravený SQL dotaz s placeholdery. Pomáhá oddělit SQL příkaz od hodnot od uživatele. Díky tomu neskládáme SQL dotaz ručně pomocí spojování stringů.</p>
    </section>

    <section class="content-section">
        <h2>10. INSERT</h2>
        <p>INSERT je SQL příkaz, který vloží nový row do table. V tomto projektu se vkládá do tabulky inquiries. Sloupce jsou name, email, phone, service, message a consent.</p>
    </section>

    <section class="content-section">
        <h2>11. MySQL/MariaDB</h2>
        <p>MySQL/MariaDB je databázový server spuštěný v XAMPP. Ukládá data do databáze practice_form_db. Pokud MySQL neběží nebo databáze není importovaná, uložení nebude fungovat.</p>
    </section>

    <section class="content-section">
        <h2>12. phpMyAdmin</h2>
        <p>phpMyAdmin je webový nástroj pro kontrolu databáze. Po úspěšném uložení v něm otevřeš practice_form_db a tabulku inquiries. Tam musí být vidět nový row z formuláře.</p>
    </section>

    <section class="content-section">
        <h2>13. Thank-you page</h2>
        <p>Thank-you page je stránka thank-you.php. Uživatel se na ni dostane až po úspěšném uložení. Pokud formulář není validní, uživatel by měl místo toho vidět chyby a data se nemají vložit.</p>
    </section>

    <section class="content-section">
        <h2>Vizuální flow</h2>
        <pre><code>Browser
↓
HTML form
↓
POST request
↓
Apache/XAMPP
↓
PHP submit.php
↓
$_POST
↓
validation
↓
PDO
↓
prepared statement
↓
INSERT
↓
MySQL/MariaDB
↓
phpMyAdmin
↓
thank-you page</code></pre>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
