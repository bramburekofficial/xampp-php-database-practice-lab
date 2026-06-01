# Cvičení 2: Ověř, že PHP běží přes localhost

## Cíl

Otevřít projekt přes localhost a pochopit, proč PHP stránka potřebuje server.

## Proč to děláme

Když otevřeš PHP soubor dvojklikem, browser ho neumí správně zpracovat. PHP musí spustit server, v tomto projektu Apache z XAMPP.

## Co se naučíš

- rozdíl mezi file:// a http://localhost/
- proč PHP běží na serveru
- jak otevřít kořen projektu v htdocs
- jak poznat, že stránka prošla přes Apache

## Soubory, kterých se to týká

- index.php
- includes/header.php
- includes/footer.php
- pages/setup-xampp.php
- README.md

## Kroky krok za krokem

1. Zkontroluj, že projekt je ve složce C:\xampp\htdocs\xampp-php-database-practice-lab.
2. Spusť Apache v XAMPP.
3. Otevři http://localhost/xampp-php-database-practice-lab/.
4. Klikni v navigaci na Teorie, Instalace XAMPP a Cvičení.
5. Všimni si, že URL začíná na http://localhost, ne na file://.
6. Zkus vlastními slovy vysvětlit, proč PHP potřebuje Apache.

## Jak to otestovat

- Homepage se otevře přes localhost.
- Navigace funguje.
- V browseru nevidíš PHP zdrojový kód.
- CSS se načítá a stránka není úplně bez stylů.

## Kritéria hotovo

- projekt běží na lokální URL
- hlavní stránky se otevírají
- trainee chápe rozdíl mezi otevřením souboru a requestem přes server

## Co má být v pull requestu

- screenshot homepage s viditelnou localhost URL
- krátké vysvětlení, proč PHP neotevíráme dvojklikem
- poznámka, kde je projekt v htdocs

## Časté chyby

- projekt je v Documents nebo Downloads, ale ne v htdocs
- URL obsahuje překlep v názvu složky
- Apache není spuštěný
- browser zobrazuje PHP kód místo hotové stránky

## Jak to mentor ověří

- zkontroluje URL v adresním řádku
- nechá trainee otevřít dvě různé stránky z navigace
- zeptá se, co znamená localhost
- zeptá se, proč PHP musí běžet přes server

## Užitečné odkazy

- [Úvodní stránka](../index.php)
- [Instalace XAMPP](../pages/setup-xampp.php)
- [Teorie](../pages/theory.php)
