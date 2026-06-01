# Cvičení

Pracuj v pořadí. Každé cvičení má vlastní soubor ve složce exercises/.

## 1. Spusť XAMPP, Apache a MySQL

Cíl: spustit lokální server a databázi.

Co se naučíš: rozdíl mezi Apache a MySQL, proč PHP potřebuje server.

Kroky: otevři XAMPP Control Panel, spusť Apache, spusť MySQL, otevři localhost.

Kritéria hotovo: Apache a MySQL běží, localhost se otevře.

Co má být v pull requestu: krátký popis spuštění a screenshot.

Jak to mentor ověří: zkontroluje screenshot nebo lokální běh.

## 2. Ověř, že PHP běží přes localhost

Cíl: otevřít projekt přes http://localhost/xampp-php-database-practice-lab/.

Co se naučíš: PHP se nespouští dvojklikem na soubor.

Kritéria hotovo: úvodní stránka a navigace fungují.

## 3. Vytvoř databázi v phpMyAdmin

Cíl: importovat database/schema.sql.

Co se naučíš: databáze, tabulka, sloupce a řádky.

Kritéria hotovo: existuje practice_form_db a inquiries.

## 4. Připrav HTML formulář s metodou POST

Cíl: zkontrolovat method, action a názvy polí.

Co se naučíš: jak browser připraví POST request.

Kritéria hotovo: formulář odesílá na submit.php.

## 5. Načti data z formuláře v PHP

Cíl: pracovat s $_POST.

Co se naučíš: čtení hodnot a použití trim.

Kritéria hotovo: PHP bezpečně přečte hodnoty.

## 6. Přidej PHP validaci formuláře

Cíl: zkontrolovat povinná pole, e-mail a consent.

Co se naučíš: serverová validace je povinná i při HTML required.

Kritéria hotovo: chybná data se neuloží.

## 7. Připoj PHP k databázi přes PDO

Cíl: vytvořit config/db.php a připojit se k DB.

Co se naučíš: DSN, uživatel, heslo, výjimky.

Kritéria hotovo: připojení funguje bez commitu config/db.php.

## 8. Ulož poptávku do databáze

Cíl: použít prepared statement a ověřit záznam v phpMyAdmin.

Co se naučíš: bezpečné uložení dat.

Kritéria hotovo: záznam je v tabulce inquiries.
