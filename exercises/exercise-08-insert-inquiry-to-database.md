# Cvičení 8: Ulož poptávku do databáze

## Cíl

Po úspěšné validaci uložit poptávku do tabulky inquiries pomocí prepared statement a ověřit záznam v phpMyAdmin.

## Proč to děláme

Toto je závěrečný flow celého projektu. Data projdou z browseru do PHP, PHP je zvaliduje, připojí se přes PDO a bezpečně je uloží do databáze.

## Co se naučíš

- jak připravit INSERT
- co je prepared statement
- proč neskládáme SQL z dat uživatele
- jak ověřit uložený řádek v phpMyAdmin
- jak po úspěchu přesměrovat na thank-you.php

## Soubory, kterých se to týká

- submit.php
- thank-you.php
- config/db.php
- database/schema.sql
- docs/SQL-CHEATSHEET.md
- pages/sql-cheatsheet.php

## Kroky krok za krokem

1. Nejdřív ověř, že cvičení 1 až 7 fungují.
2. V submit.php pokračuj jen tehdy, když validace nemá chyby.
3. Připrav SQL INSERT pro sloupce name, email, phone, service, message a consent.
4. Použij prepared statement.
5. Předej do dotazu hodnoty z validovaného formuláře.
6. Po úspěšném uložení přesměruj uživatele na thank-you.php.
7. Otevři phpMyAdmin a najdi nový řádek v tabulce inquiries.

## Jak to otestovat

- Odešli validní formulář.
- Zkontroluj, že se otevře thank-you.php.
- Otevři phpMyAdmin a tabulku inquiries.
- Ověř, že nový řádek obsahuje správné hodnoty.
- Zkus nevalidní formulář a ověř, že se neuloží.

## Kritéria hotovo

- validní formulář vytvoří nový řádek
- nevalidní formulář se neuloží
- používá se prepared statement
- po úspěchu se zobrazí thank-you.php
- záznam je vidět v phpMyAdmin

## Co má být v pull requestu

- screenshot lokálního formuláře
- screenshot phpMyAdmin se záznamem
- popis testu validního i nevalidního formuláře
- odpověď, proč nepoužíváme ručně složené SQL

## Časté chyby

- SQL se skládá přímo z hodnot uživatele
- chybí execute
- názvy sloupců nesedí s tabulkou
- redirect proběhne před uložením
- trainee nekontroluje záznam v phpMyAdmin

## Jak to mentor ověří

- odešle validní formulář
- zkontroluje thank-you stránku
- otevře phpMyAdmin a ověří nový řádek
- zkontroluje, že SQL používá prepared statement
- nechá trainee vysvětlit browser → PHP → DB flow

## Užitečné odkazy

- [Poptávkový formulář](../practice-form.php)
- [SQL tahák](../pages/sql-cheatsheet.php)
- [Databáze](../pages/database.php)
- [Flow formuláře](../pages/php-form-flow.php)
