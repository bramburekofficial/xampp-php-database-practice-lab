# Teorie

Tento dokument vysvětluje základní pojmy, které budeš potřebovat pro práci s PHP formulářem a databází.

## Co je XAMPP

XAMPP je lokální balíček pro vývoj. Obsahuje Apache, PHP, MySQL/MariaDB a phpMyAdmin. Díky němu můžeš spouštět PHP projekt na svém počítači.

## Co je Apache

Apache je webový server. Přijme request z browseru a podle souboru spustí PHP nebo vrátí HTML, CSS, JavaScript a obrázky.

## Co je PHP

PHP je serverový jazyk. Běží na serveru, ne v browseru. Umí číst data z formuláře, validovat je, pracovat se soubory a komunikovat s databází.

## Co je MySQL/MariaDB

MySQL a MariaDB jsou databázové systémy. Ukládají data do databází, tabulek, řádků a sloupců.

## Co je phpMyAdmin

phpMyAdmin je webový nástroj pro správu databáze. V XAMPP ho otevřeš na http://localhost/phpmyadmin/.

## Co je localhost

localhost znamená tento počítač. URL http://localhost/... otevírá projekt přes lokální server.

## Statická a dynamická stránka

Statická stránka je soubor HTML, který se skoro nemění. Dynamická stránka se skládá nebo zpracovává na serveru, například pomocí PHP.

## HTML formulář

HTML formulář sbírá data od uživatele. Důležité atributy jsou method a action. V tomto projektu používáme method="POST" a action="submit.php".

## GET a POST

GET se hodí pro čtení dat a parametry jsou často vidět v URL. POST se hodí pro odesílání formuláře, protože data jsou v těle requestu.

## Request a response

Request je požadavek z browseru na server. Response je odpověď serveru zpět do browseru.

## $_POST

$_POST je superglobální pole v PHP. Obsahuje hodnoty z formuláře odeslaného metodou POST.

## Validace formuláře

Validace znamená kontrolu dat. Kontrolujeme povinná pole, formát e-mailu, délku zprávy a souhlas checkbox.

## Databáze, tabulka, sloupec a řádek

Databáze je prostor pro data. Tabulka je konkrétní sada dat. Sloupec popisuje typ hodnoty, například email. Řádek je jeden konkrétní záznam.

## Primary key

Primary key je hlavní identifikátor řádku. V tabulce inquiries je to id.

## SQL a INSERT

SQL je jazyk pro práci s databází. INSERT vloží nový řádek do tabulky.

## PDO

PDO je PHP rozhraní pro práci s databází. V tomto projektu ho používáme pro připojení k MySQL/MariaDB.

## Prepared statement

Prepared statement je připravený SQL dotaz. Pomáhá oddělit SQL od dat uživatele.

## Proč neskládáme SQL dotaz přímo z dat od uživatele

Protože by uživatel mohl poslat nebezpečný text a změnit význam SQL dotazu. Tomu se říká SQL injection. Používej prepared statement.

## Proč používáme htmlspecialchars

Když vypisuješ data do HTML, použij htmlspecialchars. Pomáhá zabránit tomu, aby se uživatelský text spustil jako HTML nebo JavaScript.
