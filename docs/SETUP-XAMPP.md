# Instalace a spuštění přes XAMPP

## Spuštění XAMPP Control Panel

1. Otevři XAMPP Control Panel.
2. Klikni na Start u Apache.
3. Klikni na Start u MySQL.
4. Pokud něco nejde spustit, otevři docs/TROUBLESHOOTING.md.

## Kam vložit projekt

Projekt musí být v htdocs:

~~~text
C:\xampp\htdocs\xampp-php-database-practice-lab
~~~

## Jak otevřít projekt

Otevři:

~~~text
http://localhost/xampp-php-database-practice-lab/
~~~

## Jak otevřít phpMyAdmin

Otevři:

~~~text
http://localhost/phpmyadmin/
~~~

## Import database/schema.sql

1. V phpMyAdmin klikni na Import.
2. Vyber soubor database/schema.sql.
3. Spusť import.
4. Ověř, že existuje databáze practice_form_db.
5. Ověř, že existuje tabulka inquiries.

## Připojení k databázi

Zkopíruj:

~~~text
config/db.example.php
~~~

jako:

~~~text
config/db.php
~~~

Výchozí hodnoty v XAMPP bývají:

- host: localhost
- database: practice_form_db
- user: root
- password: prázdný řetězec

Soubor config/db.php nepatří do Gitu.
