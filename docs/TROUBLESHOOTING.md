# Troubleshooting

Když něco nefunguje, nehádej náhodně. Vezmi jeden problém, ověř první věc a postupuj dál. U každého problému najdeš čtyři části: jak ho poznáš, pravděpodobnou příčinu, opravu a první kontrolu.

## Apache nejde spustit

- Jak poznám problém: V XAMPP Control Panelu Apache nezůstane zelený, hned se vypne nebo vypíše chybu v logu.
- Pravděpodobná příčina: Port 80 nebo 443 používá jiná aplikace, například IIS nebo jiný lokální server.
- Jak to opravit: Zavři konfliktní aplikaci, restartuj XAMPP, případně změň port Apache v konfiguraci.
- Co zkontrolovat jako první: Nejdřív zkontroluj XAMPP log u Apache a jestli port 80 už nepoužívá jiný proces.

## MySQL nejde spustit

- Jak poznám problém: MySQL v XAMPP nejde zapnout, zůstane červený nebo se okamžitě vypne.
- Pravděpodobná příčina: Port 3306 používá jiná databáze, nebo je problém s lokálním stavem MySQL/MariaDB.
- Jak to opravit: Restartuj XAMPP, zkontroluj procesy a přečti MySQL log.
- Co zkontrolovat jako první: Nejdřív ověř, jestli neběží jiný MySQL/MariaDB server.

## Port 80 je obsazený

- Jak poznám problém: Apache hlásí chybu s portem nebo localhost neodpovídá přes běžnou adresu.
- Pravděpodobná příčina: Jiná aplikace už poslouchá na portu 80.
- Jak to opravit: Vypni konflikt nebo nastav Apache na jiný port a potom používej správnou URL.
- Co zkontrolovat jako první: Nejdřív zkontroluj, jestli neběží IIS, Skype nebo jiný web server.

## Stránka ukazuje 404

- Jak poznám problém: Browser ukazuje Not Found nebo stránku nelze najít.
- Pravděpodobná příčina: Projekt není ve správné složce htdocs, nebo je v URL překlep.
- Jak to opravit: Zkontroluj cestu C:\xampp\htdocs\xampp-php-database-practice-lab a otevři správnou URL.
- Co zkontrolovat jako první: Nejdřív porovnej název složky s URL v browseru.

## Vidím PHP kód místo stránky

- Jak poznám problém: V browseru se zobrazuje text se značkami <?php místo hotové stránky.
- Pravděpodobná příčina: Soubor otevíráš přímo z disku přes file://, ne přes Apache.
- Jak to opravit: Otevři projekt přes http://localhost/xampp-php-database-practice-lab/.
- Co zkontrolovat jako první: Nejdřív se podívej, jestli URL začíná http://localhost.

## Formulář nic nedělá

- Jak poznám problém: Klikneš na Odeslat a nevidíš očekávanou změnu nebo se otevře špatná stránka.
- Pravděpodobná příčina: Formulář má špatné action, chybí submit button nebo JavaScript blokuje odeslání.
- Jak to opravit: Zkontroluj method="POST", action="submit.php" a názvy polí.
- Co zkontrolovat jako první: Nejdřív otevři practice-form.php a najdi tag form.

## submit.php se neotevře správně

- Jak poznám problém: Po odeslání formuláře je 404, prázdná stránka nebo chyba PHP.
- Pravděpodobná příčina: submit.php chybí, je ve špatné složce nebo obsahuje syntaktickou chybu.
- Jak to opravit: Zkontroluj, že submit.php je v kořeni projektu, a spusť php -l submit.php.
- Co zkontrolovat jako první: Nejdřív ověř existenci souboru submit.php a jeho PHP syntax.

## Database connection failed

- Jak poznám problém: PHP vypíše chybu připojení k databázi nebo se nedostane za config/db.php.
- Pravděpodobná příčina: MySQL neběží, databáze neexistuje, nebo jsou v config/db.php špatné údaje.
- Jak to opravit: Spusť MySQL, importuj schema.sql a zkontroluj host, database, user a password.
- Co zkontrolovat jako první: Nejdřív otevři phpMyAdmin a ověř practice_form_db.

## Access denied for user root

- Jak poznám problém: Databáze odmítne přihlášení uživatele root.
- Pravděpodobná příčina: Heslo v config/db.php neodpovídá lokálnímu XAMPP nastavení.
- Jak to opravit: Uprav lokální password v config/db.php. V základním XAMPP bývá často prázdný řetězec.
- Co zkontrolovat jako první: Nejdřív ověř, jaké přihlašovací údaje fungují v phpMyAdmin.

## Tabulka inquiries neexistuje

- Jak poznám problém: SQL nebo PHP hlásí, že table inquiries neexistuje.
- Pravděpodobná příčina: Neproběhl import database/schema.sql nebo import skončil chybou.
- Jak to opravit: Importuj database/schema.sql znovu a zkontroluj výsledek v phpMyAdmin.
- Co zkontrolovat jako první: Nejdřív otevři practice_form_db a podívej se, jestli tabulka inquiries existuje.

## Data se neukládají

- Jak poznám problém: Formulář odešleš, ale v phpMyAdmin nepřibude nový row.
- Pravděpodobná příčina: Chybí execute, je špatný název column, validace zastavila kód, nebo INSERT běží nad špatnou databází.
- Jak to opravit: Projdi postup: validace, require config/db.php, prepared statement, execute, kontrola phpMyAdmin.
- Co zkontrolovat jako první: Nejdřív otestuj validní formulář a potom zkontroluj tabulku inquiries.

## Diakritika se zobrazuje špatně

- Jak poznám problém: České znaky vypadají rozbitě nebo se ukládají nesprávně.
- Pravděpodobná příčina: Chybí UTF-8 v HTML, utf8mb4 v databázi nebo charset v PDO DSN.
- Jak to opravit: Používej meta charset="utf-8", utf8mb4 v schema.sql a charset=utf8mb4 v PDO.
- Co zkontrolovat jako první: Nejdřív zkontroluj meta charset a schema.sql.

## CSS se nenačítá

- Jak poznám problém: Stránka je bez stylů nebo vypadá jako čisté HTML.
- Pravděpodobná příčina: Cesta k assets/css/style.css je špatná nebo projekt běží z jiné URL.
- Jak to opravit: Otevři DevTools, zkontroluj Network a oprav cestu nebo umístění projektu.
- Co zkontrolovat jako první: Nejdřív otevři přímo /assets/css/style.css přes localhost.

## Změny v CSS nevidím

- Jak poznám problém: Upravil/a jsi CSS, ale browser ukazuje starý vzhled.
- Pravděpodobná příčina: Browser drží starou verzi v cache.
- Jak to opravit: Obnov stránku přes Ctrl+F5 nebo vyčisti cache.
- Co zkontrolovat jako první: Nejdřív zkus hard refresh.

## Projekt není ve složce htdocs

- Jak poznám problém: localhost projekt nenajde nebo ukazuje 404.
- Pravděpodobná příčina: Projekt zůstal v Documents, Downloads nebo v jiné složce mimo htdocs.
- Jak to opravit: Zkopíruj nebo přesuň projekt do C:\xampp\htdocs\xampp-php-database-practice-lab.
- Co zkontrolovat jako první: Nejdřív zkontroluj skutečnou cestu projektu.

## Zapomněl/a jsem spustit Apache nebo MySQL

- Jak poznám problém: localhost nefunguje nebo databáze odmítá připojení.
- Pravděpodobná příčina: Jeden z XAMPP modulů neběží.
- Jak to opravit: Spusť Apache pro web a MySQL pro databázi.
- Co zkontrolovat jako první: Nejdřív otevři XAMPP Control Panel.

## config/db.php chybí

- Jak poznám problém: PHP nemůže načíst config/db.php.
- Pravděpodobná příčina: Existuje jen config/db.example.php, ale lokální kopie nebyla vytvořená.
- Jak to opravit: Zkopíruj config/db.example.php na config/db.php a uprav lokální hodnoty.
- Co zkontrolovat jako první: Nejdřív zkontroluj složku config.

## Import schema.sql neproběhl správně

- Jak poznám problém: Databáze nebo tabulka chybí, i když jsi import zkoušel/a.
- Pravděpodobná příčina: Byl vybraný špatný soubor, import se zastavil chybou nebo nebyl spuštěný celý SQL soubor.
- Jak to opravit: Import zopakuj, přečti hlášku v phpMyAdmin a ověř practice_form_db i inquiries.
- Co zkontrolovat jako první: Nejdřív zkontroluj výsledek importu v phpMyAdmin levém menu.

## config/db.php je omylem v Gitu

- Jak poznám problém: git status ukazuje config/db.php nebo se soubor objeví v PR.
- Pravděpodobná příčina: Soubor nebyl ignorovaný nebo byl přidán ručně.
- Jak to opravit: Odeber config/db.php ze stage a nech ho v .gitignore. Neposílej lokální hesla do repozitáře.
- Co zkontrolovat jako první: Nejdřív spusť git status a zkontroluj .gitignore.
