# SQL tahák

Používej tyto příklady jako orientaci. Nejprve se snaž pochopit, co dotaz dělá.

## CREATE DATABASE

~~~sql
CREATE DATABASE IF NOT EXISTS practice_form_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
~~~

## USE

~~~sql
USE practice_form_db;
~~~

## CREATE TABLE

~~~sql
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

## INSERT

~~~sql
INSERT INTO inquiries (name, email, phone, service, message, consent)
VALUES ('Jana Nováková', 'jana@example.test', '', 'Konzultace', 'Cvičná zpráva', 1);
~~~

V PHP tento dotaz neskládej ručně z textu od uživatele. Použij prepared statement.

## SELECT

~~~sql
SELECT * FROM inquiries;
~~~

## SELECT s ORDER BY

~~~sql
SELECT * FROM inquiries
ORDER BY created_at DESC;
~~~

## SELECT s WHERE

~~~sql
SELECT * FROM inquiries
WHERE service = 'Konzultace';
~~~

## DELETE

~~~sql
DELETE FROM inquiries
WHERE id = 1;
~~~

DELETE maž data. V tréninku ho používej opatrně.
