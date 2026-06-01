# Flow formuláře

Toto je hlavní flow, které má trainee umět vysvětlit vlastními slovy. Neuč se ho jako básničku. Důležité je pochopit, kdo má jakou roli: browser posílá request, PHP data zpracuje, databáze je uloží a phpMyAdmin pomůže výsledek ověřit.

## 1. Browser

Browser je aplikace, ve které uživatel otevře stránku. V našem projektu otevře lokální adresu přes localhost. Browser sám databázi nezná a PHP kód nespouští, jen posílá request a zobrazuje response.

## 2. HTML form

HTML form je formulář v souboru practice-form.php. Má pole jako name, email, service a message. Každé pole potřebuje name atribut, protože podle něj potom PHP najde hodnotu v $_POST.

## 3. POST request

POST request je odeslání dat z formuláře na server. Data nejsou hlavní částí URL, ale jsou v těle requestu. V tomto projektu formulář posílá data na submit.php.

## 4. Apache/XAMPP

Apache je lokální webový server spuštěný přes XAMPP. Přijme request z browseru a pozná, že soubor submit.php má zpracovat PHP. Proto projekt otevíráme přes localhost, ne dvojklikem z disku.

## 5. PHP submit.php

submit.php je serverový soubor, který se spustí po odeslání formuláře. Starter verze obsahuje TODO a pseudokód. Trainee do něj postupně doplní čtení dat, validaci, připojení a uložení.

## 6. $_POST

$_POST je PHP pole s daty z POST formuláře. Klíče v $_POST odpovídají name atributům z HTML formuláře. Například input name="email" se čte jako $_POST["email"].

## 7. Validation

Validation znamená kontrolu dat na serveru. Kontrolujeme povinná pole, e-mail a consent checkbox. Pokud data nejsou platná, nesmí se pokračovat k databázi.

## 8. PDO

PDO je PHP způsob, jak se připojit k databázi. Údaje pro lokální připojení jsou v config/db.php, který se necommituje. Připojení má smysl až po úspěšné validaci.

## 9. Prepared statement

Prepared statement je připravený SQL dotaz s placeholdery. Pomáhá oddělit SQL příkaz od hodnot od uživatele. Díky tomu neskládáme SQL dotaz ručně pomocí spojování stringů.

## 10. INSERT

INSERT je SQL příkaz, který vloží nový row do table. V tomto projektu se vkládá do tabulky inquiries. Sloupce jsou name, email, phone, service, message a consent.

## 11. MySQL/MariaDB

MySQL/MariaDB je databázový server spuštěný v XAMPP. Ukládá data do databáze practice_form_db. Pokud MySQL neběží nebo databáze není importovaná, uložení nebude fungovat.

## 12. phpMyAdmin

phpMyAdmin je webový nástroj pro kontrolu databáze. Po úspěšném uložení v něm otevřeš practice_form_db a tabulku inquiries. Tam musí být vidět nový row z formuláře.

## 13. Thank-you page

Thank-you page je stránka thank-you.php. Uživatel se na ni dostane až po úspěšném uložení. Pokud formulář není validní, uživatel by měl místo toho vidět chyby a data se nemají vložit.

## Vizuální flow

~~~text
Browser
↓
HTML form
↓
POST request
↓
Apache/XAMPP
↓
PHP submit.php
↓
$_POST
↓
validation
↓
PDO
↓
prepared statement
↓
INSERT
↓
MySQL/MariaDB
↓
phpMyAdmin
↓
thank-you page
~~~

## Důležité pravidlo

Nejdřív data přečti, potom je zvaliduj, teprve potom se připojuj k databázi a vkládej. Nevalidní formulář nesmí vytvořit nový row v tabulce inquiries.
