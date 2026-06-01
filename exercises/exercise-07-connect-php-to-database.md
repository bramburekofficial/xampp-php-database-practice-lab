# Cvičení 7: Připoj PHP k databázi přes PDO

## Cíl

Vytvořit lokální config/db.php a použít PDO pro připojení k databázi practice_form_db.

## Proč to děláme

PHP potřebuje bezpečný a opakovatelný způsob připojení k databázi. PDO je běžné PHP rozhraní pro databázovou práci.

## Co se naučíš

- co je PDO
- co je DSN
- proč config/db.php není v Gitu
- jak číst chybu připojení
- proč připojení spouštíme až po validaci

## Soubory, kterých se to týká

- config/db.example.php
- config/db.php
- submit.php
- .gitignore
- docs/SETUP-XAMPP.md

## Kroky krok za krokem

1. Zkopíruj config/db.example.php jako config/db.php.
2. V config/db.php zkontroluj host, database, user a password.
3. Pro základní XAMPP bývá user root a password prázdný řetězec.
4. Ověř, že MySQL běží.
5. V submit.php načti config/db.php až po úspěšné validaci.
6. Ověř, že proměnná s PDO připojením je dostupná pro další krok.
7. Zkontroluj, že config/db.php není ve výstupu git status.

## Jak to otestovat

- Spusť formulář přes localhost.
- Odešli validní data.
- Pokud je připojení špatně, přečti chybovou hlášku a oprav config.
- Spusť git status a ověř, že config/db.php není připravený ke commitu.

## Kritéria hotovo

- config/db.php existuje lokálně
- PDO se připojí k practice_form_db
- config/db.php není commitnutý
- trainee ví, co znamená host, database, user a password

## Co má být v pull requestu

- popis, že config/db.php byl vytvořen lokálně
- žádné reálné heslo v PR
- potvrzení, že config/db.php není v Gitu
- krátké vysvětlení, co je PDO

## Časté chyby

- config/db.php je omylem commitnutý
- databáze se jmenuje jinak než practice_form_db
- MySQL neběží
- heslo neodpovídá lokálnímu XAMPP
- připojení se spouští i při neplatném formuláři

## Jak to mentor ověří

- zkontroluje .gitignore
- zkontroluje git status
- zeptá se na PDO a DSN
- ověří, že připojení navazuje až po validaci

## Užitečné odkazy

- [Instalace XAMPP](../pages/setup-xampp.php)
- [Databáze](../pages/database.php)
- [Troubleshooting](../pages/troubleshooting.php)
