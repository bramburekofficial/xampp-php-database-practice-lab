# Cvičení 8: Ulož poptávku do databáze

## Cíl

Po úspěšné validaci uložit poptávku do tabulky inquiries pomocí prepared statement a ověřit záznam v phpMyAdmin.

## Proč to děláme

Toto je závěrečný flow celého projektu. Data projdou z browseru do PHP, PHP je zvaliduje, připojí se přes PDO a bezpečně je uloží do databáze.

## Co se naučíš

- že INSERT se spouští až po úspěšné validaci
- že se používá tabulka inquiries
- které sloupce se vkládají: name, email, phone, service, message, consent
- proč je prepared statement povinný
- co dělá execute: spustí připravený dotaz s předanými hodnotami
- jak otestovat úspěšný insert
- jak otestovat, že nevalidní formulář nevytvoří řádek
- jak zkontrolovat nový row v phpMyAdmin

## Soubory, kterých se to týká

- submit.php
- thank-you.php
- config/db.php
- database/schema.sql
- docs/SQL-CHEATSHEET.md
- pages/sql-cheatsheet.php

## Kroky krok za krokem

1. Nejdřív ověř, že cvičení 1 až 7 fungují.
2. V submit.php pokračuj k databázi jen tehdy, když pole chyb z validace je prázdné.
3. Načti config/db.php, aby byl dostupný PDO objekt.
4. Připrav INSERT pro tabulku inquiries.
5. Vkládej sloupce name, email, phone, service, message a consent.
6. Použij prepared statement. SQL dotaz neskládej pomocí spojování stringů s hodnotami od uživatele.
7. Předej do dotazu hodnoty z validovaného formuláře.
8. Použij execute k provedení připraveného dotazu s těmito hodnotami.
9. Po úspěšném uložení přesměruj uživatele na thank-you.php.
10. Otevři phpMyAdmin a najdi nový řádek v tabulce inquiries.

## Jak to otestovat

- Odešli validní formulář.
- Zkontroluj, že se otevře thank-you.php.
- Otevři phpMyAdmin, databázi practice_form_db a tabulku inquiries.
- Ověř, že nový řádek obsahuje správné hodnoty ve sloupcích name, email, phone, service, message a consent.
- Odešli nevalidní formulář, například bez e-mailu nebo bez consent.
- Znovu zkontroluj phpMyAdmin a ověř, že nevalidní formulář nevytvořil nový řádek.

## Kritéria hotovo

- validní formulář vytvoří nový řádek v inquiries
- nevalidní formulář se neuloží
- INSERT běží až po validaci
- používá se prepared statement
- execute se opravdu zavolá až s validovanými daty
- po úspěchu se zobrazí thank-you.php
- záznam je vidět v phpMyAdmin
- config/db.php není commitnutý

## Co má být v pull requestu

- screenshot lokálního formuláře
- screenshot phpMyAdmin se záznamem v tabulce inquiries
- popis testu validního formuláře
- popis testu nevalidního formuláře, který nesmí vytvořit row
- odpověď, proč nepoužíváme ručně složené SQL
- potvrzení, že config/db.php není v commitu

## Časté chyby

- SQL typo v názvu tabulky nebo příkazu
- wrong column name, například jiné jméno sloupce než ve schema.sql
- forgot execute, tedy dotaz je připravený, ale nikdy se nespustí
- forgot require config/db.php, takže není dostupné PDO připojení
- trying to insert before validation, tedy vkládání běží i pro špatná data
- using string concatenation instead of prepared statement
- config/db.php committed by mistake
- redirect proběhne před uložením
- trainee nekontroluje záznam v phpMyAdmin

## Jak to mentor ověří

- odešle validní formulář
- zkontroluje thank-you stránku
- otevře phpMyAdmin a ověří nový řádek v inquiries
- odešle nevalidní formulář a ověří, že nový row nepřibyl
- zkontroluje, že SQL používá prepared statement
- zeptá se, co dělá execute
- zkontroluje, že config/db.php není v Gitu
- nechá trainee vysvětlit browser → PHP → DB flow

## Nápověda a pseudokód

- Pseudokód: pokud errors není prázdné, zobraz chyby a skonči.
- Pseudokód: require config/db.php proveď až po úspěšné validaci.
- Pseudokód: připrav INSERT s placeholdery, ne s hodnotami nalepenými do SQL stringu.
- Pseudokód: execute dostane hodnoty z validovaného formuláře.
- Pseudokód: po úspěchu použij redirect na thank-you.php.

## Užitečné odkazy

- [Poptávkový formulář](../practice-form.php)
- [SQL tahák](../pages/sql-cheatsheet.php)
- [Databáze](../pages/database.php)
- [Flow formuláře](../pages/php-form-flow.php)
