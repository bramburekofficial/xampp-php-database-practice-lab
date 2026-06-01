# Cvičení 1: Spusť XAMPP, Apache a MySQL

## Cíl

Spustit lokální vývojové prostředí, aby PHP stránky a databáze mohly běžet na tvém počítači.

## Proč to děláme

Bez Apache se PHP soubor nezpracuje jako serverová stránka. Bez MySQL/MariaDB se formulář nemá kam uložit. Toto cvičení je základ pro všechno další.

## Co se naučíš

- co je XAMPP Control Panel
- k čemu slouží Apache
- k čemu slouží MySQL/MariaDB
- jak poznat, že lokální server běží

## Soubory, kterých se to týká

- v tomto cvičení většinou neupravuješ soubory
- README.md
- docs/SETUP-XAMPP.md
- pages/setup-xampp.php

## Kroky krok za krokem

1. Otevři XAMPP Control Panel.
2. Najdi řádek Apache a klikni na Start.
3. Najdi řádek MySQL a klikni na Start.
4. Počkej, až se oba moduly označí jako běžící.
5. Otevři browser a zkus http://localhost/.
6. Pokud se něco nespustí, otevři Troubleshooting a najdi problém s Apache, MySQL nebo portem.

## Jak to otestovat

- V XAMPP Control Panelu vidíš, že Apache běží.
- V XAMPP Control Panelu vidíš, že MySQL běží.
- URL http://localhost/ se otevře v browseru.
- Umíš říct, že Apache obsluhuje web a MySQL/MariaDB ukládá data.

## Kritéria hotovo

- Apache běží.
- MySQL běží.
- localhost odpovídá.
- Trainee ví, proč budou pro tento projekt potřeba oba moduly.

## Co má být v pull requestu

- krátký popis, jak jsi spustil/a XAMPP
- screenshot XAMPP Control Panelu nebo lokální stránky
- poznámka, pokud jsi musel/a řešit port nebo jiný problém

## Časté chyby

- spuštěný je jen Apache, ale MySQL neběží
- spuštěný je jen MySQL, ale web přes localhost nefunguje
- port 80 používá jiná aplikace
- trainee otevře soubor z disku místo localhost

## Jak to mentor ověří

- zeptá se, co dělá Apache
- zeptá se, co dělá MySQL/MariaDB
- nechá trainee otevřít localhost
- zkontroluje, že trainee umí najít XAMPP log nebo Troubleshooting

## Užitečné odkazy

- [Instalace XAMPP](../pages/setup-xampp.php)
- [Troubleshooting](../pages/troubleshooting.php)
