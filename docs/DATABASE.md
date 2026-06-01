# Databáze

V projektu používáme databázi practice_form_db a tabulku inquiries.

## Sloupce tabulky inquiries

| Sloupec | Význam |
| --- | --- |
| id | Primary key. Automatické číslo záznamu. |
| name | Jméno z formuláře. |
| email | E-mail z formuláře. |
| phone | Volitelný telefon. |
| service | Vybraná služba. |
| message | Zpráva uživatele. |
| consent | Hodnota 1, pokud uživatel souhlasil. |
| created_at | Datum a čas vytvoření záznamu. |

## Proč id používá AUTO_INCREMENT

Databáze sama přidá další číslo. Nemusíš ho vyplňovat ručně.

## Proč je created_at užitečné

Vidíš, kdy byl záznam uložen. To se hodí pro kontrolu a debug.

## Proč používáme utf8mb4

utf8mb4 správně ukládá českou diakritiku a další znaky.

## Jak zkontrolovat záznamy v phpMyAdmin

1. Otevři http://localhost/phpmyadmin/.
2. Klikni na databázi practice_form_db.
3. Klikni na tabulku inquiries.
4. Otevři záložku Browse.

## SQL schema

~~~sql
CREATE DATABASE IF NOT EXISTS practice_form_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE practice_form_db;

CREATE TABLE IF NOT EXISTS inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NULL,
  service VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
~~~
