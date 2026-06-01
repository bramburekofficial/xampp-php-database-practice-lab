<?php
$pageTitle = 'Troubleshooting | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">
    <section class="content-section">
        <p class="section-label">Troubleshooting</p>
        <h1>Nejčastější problémy při lokálním spuštění</h1>
        <p>
            Když něco nefunguje, jdi podle konkrétního problému. Nejdřív ověř první věc,
            potom teprve měň kód nebo konfiguraci.
        </p>
    </section>

    <section class="content-section">
        <h2>Apache nejde spustit</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> V XAMPP Control Panelu Apache nezůstane zelený, hned se vypne nebo vypíše chybu v logu.</li>
            <li><strong>Pravděpodobná příčina:</strong> Port 80 nebo 443 používá jiná aplikace, například IIS nebo jiný lokální server.</li>
            <li><strong>Jak to opravit:</strong> Zavři konfliktní aplikaci, restartuj XAMPP, případně změň port Apache v konfiguraci.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkontroluj XAMPP log u Apache a jestli port 80 už nepoužívá jiný proces.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>MySQL nejde spustit</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> MySQL v XAMPP nejde zapnout, zůstane červený nebo se okamžitě vypne.</li>
            <li><strong>Pravděpodobná příčina:</strong> Port 3306 používá jiná databáze, nebo je problém s lokálním stavem MySQL/MariaDB.</li>
            <li><strong>Jak to opravit:</strong> Restartuj XAMPP, zkontroluj procesy a přečti MySQL log.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív ověř, jestli neběží jiný MySQL/MariaDB server.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Port 80 je obsazený</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Apache hlásí chybu s portem nebo localhost neodpovídá přes běžnou adresu.</li>
            <li><strong>Pravděpodobná příčina:</strong> Jiná aplikace už poslouchá na portu 80.</li>
            <li><strong>Jak to opravit:</strong> Vypni konflikt nebo nastav Apache na jiný port a potom používej správnou URL.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkontroluj, jestli neběží IIS, Skype nebo jiný web server.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Stránka ukazuje 404</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Browser ukazuje Not Found nebo stránku nelze najít.</li>
            <li><strong>Pravděpodobná příčina:</strong> Projekt není ve správné složce htdocs, nebo je v URL překlep.</li>
            <li><strong>Jak to opravit:</strong> Zkontroluj cestu C:\xampp\htdocs\xampp-php-database-practice-lab a otevři správnou URL.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív porovnej název složky s URL v browseru.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Vidím PHP kód místo stránky</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> V browseru se zobrazuje text se značkami &lt;?php místo hotové stránky.</li>
            <li><strong>Pravděpodobná příčina:</strong> Soubor otevíráš přímo z disku přes file://, ne přes Apache.</li>
            <li><strong>Jak to opravit:</strong> Otevři projekt přes http://localhost/xampp-php-database-practice-lab/.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív se podívej, jestli URL začíná http://localhost.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Formulář nic nedělá</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Klikneš na Odeslat a nevidíš očekávanou změnu nebo se otevře špatná stránka.</li>
            <li><strong>Pravděpodobná příčina:</strong> Formulář má špatné action, chybí submit button nebo JavaScript blokuje odeslání.</li>
            <li><strong>Jak to opravit:</strong> Zkontroluj method=&quot;POST&quot;, action=&quot;submit.php&quot; a názvy polí.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív otevři practice-form.php a najdi tag form.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>submit.php se neotevře správně</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Po odeslání formuláře je 404, prázdná stránka nebo chyba PHP.</li>
            <li><strong>Pravděpodobná příčina:</strong> submit.php chybí, je ve špatné složce nebo obsahuje syntaktickou chybu.</li>
            <li><strong>Jak to opravit:</strong> Zkontroluj, že submit.php je v kořeni projektu, a spusť php -l submit.php.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív ověř existenci souboru submit.php a jeho PHP syntax.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Database connection failed</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> PHP vypíše chybu připojení k databázi nebo se nedostane za config/db.php.</li>
            <li><strong>Pravděpodobná příčina:</strong> MySQL neběží, databáze neexistuje, nebo jsou v config/db.php špatné údaje.</li>
            <li><strong>Jak to opravit:</strong> Spusť MySQL, importuj schema.sql a zkontroluj host, database, user a password.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív otevři phpMyAdmin a ověř practice_form_db.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Access denied for user root</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Databáze odmítne přihlášení uživatele root.</li>
            <li><strong>Pravděpodobná příčina:</strong> Heslo v config/db.php neodpovídá lokálnímu XAMPP nastavení.</li>
            <li><strong>Jak to opravit:</strong> Uprav lokální password v config/db.php. V základním XAMPP bývá často prázdný řetězec.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív ověř, jaké přihlašovací údaje fungují v phpMyAdmin.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Tabulka inquiries neexistuje</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> SQL nebo PHP hlásí, že table inquiries neexistuje.</li>
            <li><strong>Pravděpodobná příčina:</strong> Neproběhl import database/schema.sql nebo import skončil chybou.</li>
            <li><strong>Jak to opravit:</strong> Importuj database/schema.sql znovu a zkontroluj výsledek v phpMyAdmin.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív otevři practice_form_db a podívej se, jestli tabulka inquiries existuje.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Data se neukládají</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Formulář odešleš, ale v phpMyAdmin nepřibude nový row.</li>
            <li><strong>Pravděpodobná příčina:</strong> Chybí execute, je špatný název column, validace zastavila kód, nebo INSERT běží nad špatnou databází.</li>
            <li><strong>Jak to opravit:</strong> Projdi postup: validace, require config/db.php, prepared statement, execute, kontrola phpMyAdmin.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív otestuj validní formulář a potom zkontroluj tabulku inquiries.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Diakritika se zobrazuje špatně</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> České znaky vypadají rozbitě nebo se ukládají nesprávně.</li>
            <li><strong>Pravděpodobná příčina:</strong> Chybí UTF-8 v HTML, utf8mb4 v databázi nebo charset v PDO DSN.</li>
            <li><strong>Jak to opravit:</strong> Používej meta charset=&quot;utf-8&quot;, utf8mb4 v schema.sql a charset=utf8mb4 v PDO.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkontroluj meta charset a schema.sql.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>CSS se nenačítá</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Stránka je bez stylů nebo vypadá jako čisté HTML.</li>
            <li><strong>Pravděpodobná příčina:</strong> Cesta k assets/css/style.css je špatná nebo projekt běží z jiné URL.</li>
            <li><strong>Jak to opravit:</strong> Otevři DevTools, zkontroluj Network a oprav cestu nebo umístění projektu.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív otevři přímo /assets/css/style.css přes localhost.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Změny v CSS nevidím</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Upravil/a jsi CSS, ale browser ukazuje starý vzhled.</li>
            <li><strong>Pravděpodobná příčina:</strong> Browser drží starou verzi v cache.</li>
            <li><strong>Jak to opravit:</strong> Obnov stránku přes Ctrl+F5 nebo vyčisti cache.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkus hard refresh.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Projekt není ve složce htdocs</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> localhost projekt nenajde nebo ukazuje 404.</li>
            <li><strong>Pravděpodobná příčina:</strong> Projekt zůstal v Documents, Downloads nebo v jiné složce mimo htdocs.</li>
            <li><strong>Jak to opravit:</strong> Zkopíruj nebo přesuň projekt do C:\xampp\htdocs\xampp-php-database-practice-lab.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkontroluj skutečnou cestu projektu.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Zapomněl/a jsem spustit Apache nebo MySQL</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> localhost nefunguje nebo databáze odmítá připojení.</li>
            <li><strong>Pravděpodobná příčina:</strong> Jeden z XAMPP modulů neběží.</li>
            <li><strong>Jak to opravit:</strong> Spusť Apache pro web a MySQL pro databázi.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív otevři XAMPP Control Panel.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>config/db.php chybí</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> PHP nemůže načíst config/db.php.</li>
            <li><strong>Pravděpodobná příčina:</strong> Existuje jen config/db.example.php, ale lokální kopie nebyla vytvořená.</li>
            <li><strong>Jak to opravit:</strong> Zkopíruj config/db.example.php na config/db.php a uprav lokální hodnoty.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkontroluj složku config.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>Import schema.sql neproběhl správně</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> Databáze nebo tabulka chybí, i když jsi import zkoušel/a.</li>
            <li><strong>Pravděpodobná příčina:</strong> Byl vybraný špatný soubor, import se zastavil chybou nebo nebyl spuštěný celý SQL soubor.</li>
            <li><strong>Jak to opravit:</strong> Import zopakuj, přečti hlášku v phpMyAdmin a ověř practice_form_db i inquiries.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív zkontroluj výsledek importu v phpMyAdmin levém menu.</li>
        </ul>
    </section>

    <section class="content-section">
        <h2>config/db.php je omylem v Gitu</h2>
        <ul>
            <li><strong>Jak poznám problém:</strong> git status ukazuje config/db.php nebo se soubor objeví v PR.</li>
            <li><strong>Pravděpodobná příčina:</strong> Soubor nebyl ignorovaný nebo byl přidán ručně.</li>
            <li><strong>Jak to opravit:</strong> Odeber config/db.php ze stage a nech ho v .gitignore. Neposílej lokální hesla do repozitáře.</li>
            <li><strong>Co zkontrolovat jako první:</strong> Nejdřív spusť git status a zkontroluj .gitignore.</li>
        </ul>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
