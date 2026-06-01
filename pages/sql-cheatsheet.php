<?php
$pageTitle = 'SQL tahák | XAMPP PHP Database Practice Lab';
require __DIR__ . '/../includes/header.php';
?>
<main class="container content-page">

    <section class="content-section">
        <p class="section-label">SQL tahák</p>
        <h1>Začátečnické SQL příklady</h1>
        <h2>CREATE DATABASE</h2>
        <pre><code>CREATE DATABASE IF NOT EXISTS practice_form_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;</code></pre>
        <h2>USE</h2>
        <pre><code>USE practice_form_db;</code></pre>
        <h2>CREATE TABLE</h2>
        <pre><code>CREATE TABLE IF NOT EXISTS inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NULL,
  service VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);</code></pre>
        <h2>INSERT</h2>
        <pre><code>INSERT INTO inquiries (name, email, phone, service, message, consent)
VALUES ('Jana Nováková', 'jana@example.test', '', 'Konzultace', 'Cvičná zpráva', 1);</code></pre>
        <p>V PHP použij prepared statement, ne ruční skládání SQL z dat od uživatele.</p>
        <h2>SELECT</h2>
        <pre><code>SELECT * FROM inquiries;</code></pre>
        <h2>ORDER BY</h2>
        <pre><code>SELECT * FROM inquiries ORDER BY created_at DESC;</code></pre>
        <h2>WHERE</h2>
        <pre><code>SELECT * FROM inquiries WHERE service = 'Konzultace';</code></pre>
        <h2>DELETE</h2>
        <pre><code>DELETE FROM inquiries WHERE id = 1;</code></pre>
    </section>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
