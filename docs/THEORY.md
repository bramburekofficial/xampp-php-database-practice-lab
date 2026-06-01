# Teorie

Tento dokument vysvětluje základní pojmy, které budeš potřebovat pro práci s PHP formulářem a databází. Je psaný prakticky: vždy si představ, kde se pojem objeví v tomto projektu.

## Co je XAMPP

XAMPP je lokální balíček pro vývoj. Obsahuje Apache, PHP, MySQL/MariaDB a phpMyAdmin. Pro trainee je to jednoduchý způsob, jak si na vlastním počítači vyzkoušet server a databázi bez produkčního hostingu.

Příklad: spustíš Apache a potom otevřeš http://localhost/xampp-php-database-practice-lab/.

## Co je Apache

Apache je webový server. Přijme request z browseru a rozhodne, jestli má vrátit statický soubor, nebo spustit PHP. Bez Apache by se PHP soubor při dvojkliku nespustil jako serverový kód.

Příklad: browser požádá o submit.php a Apache předá soubor PHP modulu.

## Co je PHP

PHP je serverový jazyk. Běží na serveru, ne v browseru. V tomto projektu PHP čte $_POST, kontroluje data, připojuje se k databázi a později uloží poptávku.

Příklad: PHP může zkontrolovat, jestli e-mail není prázdný.

## Co je MySQL/MariaDB

MySQL a MariaDB jsou databázové systémy. Ukládají data do databází, tabulek, sloupců a řádků. V XAMPP se často setkáš s MariaDB, ale pro začátečnické SQL v tomto projektu se chová velmi podobně jako MySQL.

Příklad: tabulka inquiries bude obsahovat jeden row pro jednu odeslanou poptávku.

## Co je phpMyAdmin

phpMyAdmin je webový nástroj pro správu databáze. Otevřeš ho v browseru a můžeš v něm importovat schema.sql, prohlížet tabulky a kontrolovat uložená data.

Příklad: po cvičení 8 otevřeš tabulku inquiries a zkontroluješ nový row.

## Co je localhost

localhost znamená tento počítač. Když otevřeš http://localhost/..., posíláš request na lokální server, ne na veřejný internet. Proto můžeš bezpečně trénovat bez deploymentu.

Příklad: http://localhost/xampp-php-database-practice-lab/ otevře tento learning portal.

## Statická a dynamická stránka

Statická stránka je hotový HTML/CSS/JS soubor. Dynamická stránka se skládá nebo zpracuje na serveru, třeba v PHP. submit.php je dynamická stránka, protože reaguje na odeslaný formulář.

Příklad: CSS soubor je statický, submit.php je dynamický.

## HTML formulář

HTML formulář sbírá data od uživatele. V tomto projektu má method="POST" a action="submit.php". Důležité jsou name atributy, protože z nich vzniknou klíče v $_POST.

Příklad: input name="name" se v PHP čte přes $_POST["name"].

## GET a POST

GET se hodí hlavně pro čtení a parametry jsou často vidět v URL. POST se hodí pro odesílání formuláře, protože data jsou v těle requestu. Pro poptávkový formulář používáme POST.

Příklad: vyhledávání může být GET, odeslání poptávky má být POST.

## Request a response

Request je požadavek z browseru na server. Response je odpověď serveru zpět do browseru. Když klikneš na Odeslat, browser pošle request a PHP vrátí response.

Příklad: response může být stránka s chybami nebo přesměrování na thank-you.php.

## $_POST

$_POST je superglobální pole v PHP s daty z POST formuláře. Superglobální znamená, že je dostupné v PHP bez toho, abys ho sám/sama vytvářel/a. Hodnoty čti podle name atributů.

Příklad: $_POST["email"] obsahuje e-mail z formuláře, pokud pole dorazilo.

## Validace formuláře

Validace je kontrola dat. Kontrolujeme povinná pole, formát e-mailu a consent checkbox. Validace musí běžet na serveru, protože HTML required nebo JavaScript může uživatel obejít.

Příklad: pokud e-mail neobsahuje platný formát, data se neuloží.

## Databáze, table, row a column

Database je prostor pro data. Table je konkrétní tabulka. Column je sloupec, například email. Row je jeden uložený záznam, například jedna poptávka.

Příklad: inquiries je table a sloupec message obsahuje zprávu uživatele.

## Primary key

Primary key je hlavní identifikátor row. V tabulce inquiries je to id. Databáze ho automaticky zvyšuje pomocí AUTO_INCREMENT, takže trainee ho nevyplňuje ručně.

Příklad: první poptávka může mít id 1, další id 2.

## SQL a INSERT

SQL je jazyk pro práci s databází. INSERT vloží nový row do table. V tomto projektu se INSERT učíme až po čtení $_POST, validaci a PDO připojení.

Příklad: INSERT vloží name, email, phone, service, message a consent do inquiries.

## PDO

PDO je PHP rozhraní pro práci s databází. Pomáhá vytvořit připojení a připravit SQL dotazy. Údaje pro připojení jsou v config/db.php, který je lokální a nepatří do Gitu.

Příklad: PDO se připojí k practice_form_db na localhostu.

## Prepared statement

Prepared statement je připravený SQL dotaz. Nejdřív připravíš tvar dotazu s placeholdery a potom předáš hodnoty. Tím se vyhneš ručnímu skládání SQL z textu od uživatele.

Příklad: místo lepení e-mailu do SQL předáš e-mail jako hodnotu do execute.

## Proč neskládáme SQL z dat uživatele

Uživatel může poslat text, který by změnil význam SQL dotazu. Tomu se říká SQL injection. Proto používáme prepared statement a hodnoty předáváme odděleně.

Příklad: text z pole message nesmí změnit SQL příkaz.

## htmlspecialchars

htmlspecialchars použij při výpisu uživatelských dat do HTML. Pomáhá zabránit tomu, aby se text od uživatele spustil jako HTML nebo JavaScript. Je to důležité hlavně u chyb a pozdějších výpisů.

Příklad: když vypíšeš chybovou zprávu nebo hodnotu zpět do formuláře, ošetři ji pro HTML.
