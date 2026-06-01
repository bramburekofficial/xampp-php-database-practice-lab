<?php
$pageTitle = 'Databáze | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">Databáze</p>
        <h1>practice_form_db a tabulka inquiries</h1>
        <p>Databáze se jmenuje practice_form_db. Tabulka pro poptávky se jmenuje inquiries.</p>
        <table>
            <tr><th>Sloupec</th><th>Význam</th></tr>
            <tr><td>id</td><td>Primary key s AUTO_INCREMENT.</td></tr>
            <tr><td>name</td><td>Jméno z formuláře.</td></tr>
            <tr><td>email</td><td>E-mail z formuláře.</td></tr>
            <tr><td>phone</td><td>Volitelný telefon.</td></tr>
            <tr><td>service</td><td>Vybraná služba.</td></tr>
            <tr><td>message</td><td>Zpráva uživatele.</td></tr>
            <tr><td>consent</td><td>Souhlas checkbox.</td></tr>
            <tr><td>created_at</td><td>Čas vytvoření záznamu.</td></tr>
        </table>
        <h2>Proč utf8mb4</h2>
        <p>utf8mb4 pomáhá správně ukládat českou diakritiku a další znaky.</p>
        <h2>SQL schema</h2>
        <pre><code>CREATE DATABASE IF NOT EXISTS practice_form_db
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
);</code></pre>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
