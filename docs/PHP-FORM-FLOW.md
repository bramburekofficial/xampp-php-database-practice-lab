# Flow formuláře

Toto je hlavní flow, které má trainee umět vysvětlit vlastními slovy.

1. Uživatel otevře stránku přes localhost.
2. Uživatel vyplní HTML formulář.
3. Klikne na tlačítko Odeslat.
4. Browser pošle POST request na submit.php.
5. Apache v XAMPP request přijme.
6. PHP spustí soubor submit.php.
7. PHP přečte data z $_POST.
8. PHP zkontroluje povinná pole.
9. PHP zkontroluje e-mail.
10. PHP zkontroluje souhlas.
11. PHP se připojí k databázi přes PDO.
12. PHP použije prepared statement.
13. PHP uloží data do tabulky inquiries.
14. Uživatel je přesměrován na thank-you.php.
15. Mentor nebo trainee ověří záznam v phpMyAdmin.

## Vizuální flow

Browser
↓
HTML formulář
↓
POST request
↓
Apache/XAMPP
↓
PHP submit.php
↓
Validace
↓
PDO
↓
MySQL/MariaDB
↓
Tabulka inquiries
↓
Thank-you page

## Důležité pravidlo

Browser posílá data. PHP je zpracuje na serveru. Databáze je uloží. Tyto role nemíchej dohromady.
