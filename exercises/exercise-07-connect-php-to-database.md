# Cvičení 7: Připoj PHP k databázi přes PDO

## Cíl

Vytvořit lokální config/db.php a použít PDO pro připojení k databázi practice_form_db.

## Proč to děláme

PHP potřebuje bezpečný a opakovatelný způsob připojení k databázi. PDO je běžné PHP rozhraní pro databázovou práci.

## Co se naučíš

- co je PDO a proč ho používáme pro databázi
- co znamená DSN, tedy připojovací řetězec s informací o hostu, databázi a charsetu
- co znamená host, database, user a password
- proč config/db.php ignoruje Git
- jak poznat connection error
- jak otestovat připojení bez vkládání dat
- proč do repozitáře nepatří hesla ani produkční credentials

## Soubory, kterých se to týká

- config/db.example.php
- config/db.php
- submit.php
- .gitignore
- docs/SETUP-XAMPP.md

## Kroky krok za krokem

1. Zkopíruj config/db.example.php jako config/db.php.
2. V config/db.php zkontroluj host. V XAMPP je to obvykle localhost.
3. Zkontroluj database. Pro tento projekt musí být practice_form_db.
4. Zkontroluj user. V základním XAMPP to často bývá root.
5. Zkontroluj password. V základním XAMPP často bývá prázdný řetězec.
6. Podívej se na DSN. Je to text, který říká PDO, kam a jak se má připojit.
7. Ověř, že MySQL běží a databáze practice_form_db existuje.
8. V submit.php načti config/db.php až po úspěšné validaci.
9. Připojení otestuj jen tím, že se skript dostane za require config/db.php bez chyby. Ještě nemusíš vkládat data.
10. Zkontroluj, že config/db.php není ve výstupu git status.

## Jak to otestovat

- Spusť formulář přes localhost.
- Odešli validní data tak, aby se kód dostal k připojení.
- Pokud je připojení špatně, přečti chybovou hlášku a oprav config.
- Zkus záměrně špatný název databáze jen lokálně a sleduj, jak vypadá connection error. Potom ho vrať zpět.
- Spusť git status a ověř, že config/db.php není připravený ke commitu.

## Kritéria hotovo

- config/db.php existuje lokálně
- PDO se připojí k practice_form_db
- trainee umí jednoduše vysvětlit DSN
- trainee ví, co znamená host, database, user a password
- config/db.php není commitnutý
- připojení jde otestovat i bez INSERT dotazu

## Co má být v pull requestu

- popis, že config/db.php byl vytvořen lokálně
- žádné reálné heslo v PR
- potvrzení, že config/db.php není v Gitu
- krátké vysvětlení, co je PDO
- krátké vysvětlení, co je DSN

## Časté chyby

- config/db.php je omylem commitnutý
- databáze se jmenuje jinak než practice_form_db
- MySQL neběží
- heslo neodpovídá lokálnímu XAMPP
- trainee použije produkční credentials místo lokálního XAMPP
- připojení se spouští i při neplatném formuláři
- connection error se ignoruje a trainee hned řeší INSERT

## Jak to mentor ověří

- zkontroluje .gitignore
- zkontroluje git status
- zeptá se na PDO a DSN
- zeptá se na význam host, database, user a password
- ověří, že připojení navazuje až po validaci
- ověří, že trainee nepoužívá reálné nebo produkční heslo

## Nápověda a pseudokód

- Pseudokód: až po validaci načti config/db.php.
- Pseudokód: když připojení selže, zobraz začátečnicky srozumitelnou zprávu a zkontroluj XAMPP.
- Pseudokód: připojení testuj dřív, než začneš řešit INSERT.

## Užitečné odkazy

- [Instalace XAMPP](../pages/setup-xampp.php)
- [Databáze](../pages/database.php)
- [Troubleshooting](../pages/troubleshooting.php)
