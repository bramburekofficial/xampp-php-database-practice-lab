# Cvičení 3: Vytvoř databázi v phpMyAdmin

## Cíl

Importovat databázi practice_form_db a tabulku inquiries pomocí souboru database/schema.sql.

## Proč to děláme

Formulářová data se nemají ztratit po obnovení stránky. Databáze je místo, kam se později uloží každá cvičná poptávka.

## Co se naučíš

- jak otevřít phpMyAdmin
- co je databáze a tabulka
- co znamená sloupec a řádek
- jak importovat SQL soubor
- proč používáme utf8mb4 pro češtinu

## Soubory, kterých se to týká

- database/schema.sql
- docs/DATABASE.md
- pages/database.php
- docs/SETUP-XAMPP.md

## Kroky krok za krokem

1. Spusť Apache a MySQL v XAMPP.
2. Otevři http://localhost/phpmyadmin/.
3. Najdi záložku Import.
4. Vyber soubor database/schema.sql z projektu.
5. Spusť import.
6. V levém menu najdi databázi practice_form_db.
7. Otevři tabulku inquiries a projdi její sloupce.

## Jak to otestovat

- V phpMyAdmin existuje databáze practice_form_db.
- Uvnitř existuje tabulka inquiries.
- Tabulka má sloupce id, name, email, phone, service, message, consent a created_at.
- Diakritika v názvech stránek projektu se zobrazuje správně.

## Kritéria hotovo

- database/schema.sql byl importován
- practice_form_db existuje
- inquiries existuje
- trainee umí vysvětlit aspoň id, email, message a created_at

## Co má být v pull requestu

- screenshot databáze nebo tabulky v phpMyAdmin
- krátké vysvětlení, co je řádek a co je sloupec
- odpověď, proč je created_at užitečné

## Časté chyby

- import byl spuštěný nad špatným souborem
- MySQL neběží
- trainee vytvoří jiný název databáze
- tabulka inquiries chybí
- import skončí chybou, ale trainee ji nepřečte

## Jak to mentor ověří

- otevře phpMyAdmin a zkontroluje databázi
- zeptá se na význam tabulky inquiries
- nechá trainee ukázat sloupce
- ověří, že trainee ví, kde bude hledat uložené formuláře

## Užitečné odkazy

- [Databáze](../pages/database.php)
- [SQL tahák](../pages/sql-cheatsheet.php)
- [Instalace XAMPP](../pages/setup-xampp.php)
