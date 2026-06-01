# Troubleshooting

## Apache nejde spustit

- Jak poznám problém: v XAMPP zůstane Apache červený nebo se hned vypne.
- Pravděpodobná příčina: port 80 nebo 443 používá jiná aplikace.
- Jak to opravit: zavři aplikaci, která port používá, nebo změň port v konfiguraci Apache.

## MySQL nejde spustit

- Jak poznám problém: MySQL v XAMPP nejde zapnout.
- Pravděpodobná příčina: port 3306 používá jiná databáze nebo je poškozený lokální stav.
- Jak to opravit: zkontroluj procesy, restartuj XAMPP a přečti log.

## Port 80 je obsazený

- Jak poznám problém: Apache hlásí chybu s portem.
- Pravděpodobná příčina: IIS, Skype nebo jiný server.
- Jak to opravit: vypni konflikt nebo nastav Apache na jiný port.

## Stránka ukazuje 404

- Jak poznám problém: browser říká Not Found.
- Pravděpodobná příčina: projekt není v C:\xampp\htdocs\xampp-php-database-practice-lab nebo je špatná URL.
- Jak to opravit: zkontroluj složku a otevři http://localhost/xampp-php-database-practice-lab/.

## Vidím PHP kód místo stránky

- Jak poznám problém: v browseru se zobrazuje text PHP souboru.
- Pravděpodobná příčina: soubor otevíráš přímo z disku, ne přes Apache.
- Jak to opravit: používej localhost URL.

## Formulář nic nedělá

- Jak poznám problém: po kliknutí se nic nezmění.
- Pravděpodobná příčina: špatné action, chybí submit button nebo JavaScript blokuje odeslání.
- Jak to opravit: zkontroluj method="POST" a action="submit.php".

## submit.php se neotevře správně

- Jak poznám problém: po odeslání je 404 nebo chyba.
- Pravděpodobná příčina: soubor chybí nebo je ve špatné složce.
- Jak to opravit: submit.php musí být v kořeni projektu.

## Database connection failed

- Jak poznám problém: PHP vypíše chybu připojení.
- Pravděpodobná příčina: MySQL neběží, špatný název databáze nebo špatný config/db.php.
- Jak to opravit: spusť MySQL, ověř practice_form_db a zkontroluj config.

## Access denied for user root

- Jak poznám problém: databáze odmítne přihlášení.
- Pravděpodobná příčina: heslo v config/db.php neodpovídá lokálnímu XAMPP.
- Jak to opravit: nastav správné heslo, v základním XAMPP bývá prázdné.

## Tabulka inquiries neexistuje

- Jak poznám problém: SQL hlásí missing table.
- Pravděpodobná příčina: neproběhl import schema.sql.
- Jak to opravit: importuj database/schema.sql v phpMyAdmin.

## Data se neukládají

- Jak poznám problém: formulář odešle, ale v phpMyAdmin není nový řádek.
- Pravděpodobná příčina: chybí execute, chyba ve jménech sloupců nebo validace zastaví kód.
- Jak to opravit: projdi chyby krok za krokem a ověř prepared statement.

## Diakritika se zobrazuje špatně

- Jak poznám problém: české znaky jsou rozbité.
- Pravděpodobná příčina: chybí utf8mb4 nebo meta charset.
- Jak to opravit: použij charset utf8mb4 v DB i PDO a meta charset="utf-8".

## CSS se nenačítá

- Jak poznám problém: stránka je bez stylů.
- Pravděpodobná příčina: špatná cesta k assets/css/style.css.
- Jak to opravit: otevři DevTools a zkontroluj Network.

## Změny v CSS nevidím

- Jak poznám problém: upravíš CSS, ale browser ukazuje starý vzhled.
- Pravděpodobná příčina: cache browseru.
- Jak to opravit: obnov stránku přes Ctrl+F5.

## Projekt není ve složce htdocs

- Jak poznám problém: localhost projekt nenajde.
- Pravděpodobná příčina: projekt je jen v Downloads nebo Documents.
- Jak to opravit: zkopíruj ho do C:\xampp\htdocs\xampp-php-database-practice-lab.

## Zapomněl/a jsem spustit Apache nebo MySQL

- Jak poznám problém: localhost nebo databáze nefunguje.
- Pravděpodobná příčina: XAMPP moduly neběží.
- Jak to opravit: spusť Apache pro web a MySQL pro databázi.

## config/db.php chybí

- Jak poznám problém: PHP nemůže načíst config/db.php.
- Pravděpodobná příčina: zkopíroval/a jsi pouze example soubor.
- Jak to opravit: zkopíruj config/db.example.php na config/db.php.

## Import schema.sql neproběhl správně

- Jak poznám problém: databáze nebo tabulka chybí.
- Pravděpodobná příčina: byl vybrán špatný soubor nebo import skončil chybou.
- Jak to opravit: import zopakuj a přečti hlášku v phpMyAdmin.
