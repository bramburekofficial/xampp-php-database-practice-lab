<?php
$pageTitle = 'Poptávkový formulář | XAMPP PHP Database Practice Lab';
require __DIR__ . '/includes/header.php';
?>
<main class="container content-page">
    <section class="content-section">
        <p class="section-label">Starter formulář</p>
        <h1>Poptávkový formulář</h1>
        <p>
            Toto je jednoduchý formulář pro procvičení PHP a databáze. Firma i služba jsou fiktivní.
            Neodesílej reálná osobní data. Hlavní úkol je doplnit serverovou validaci a uložení do DB.
        </p>
    </section>

    <section class="service-strip">
        <h2>Fiktivní služba: jednoduchý web pro malý podnik</h2>
        <p>
            Představ si, že zákazník poptává web, úpravu existující stránky nebo konzultaci.
            Trainee si na tomto formuláři procvičí celý flow browser → PHP → databáze.
        </p>
    </section>

    <!-- TODO: Trainee může upravit jednoduchý vzhled formuláře. Hlavní práce je ale v PHP a databázi. -->
    <form class="practice-form" method="POST" action="submit.php" novalidate>
        <div class="form-row">
            <label for="name">Jméno a příjmení *</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-row">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-row">
            <label for="phone">Telefon</label>
            <input type="tel" id="phone" name="phone">
        </div>

        <div class="form-row">
            <label for="service">Typ služby *</label>
            <select id="service" name="service" required>
                <option value="">Vyber službu</option>
                <option value="Nový jednoduchý web">Nový jednoduchý web</option>
                <option value="Úprava existujícího webu">Úprava existujícího webu</option>
                <option value="Konzultace">Konzultace</option>
            </select>
        </div>

        <div class="form-row">
            <label for="message">Zpráva *</label>
            <textarea id="message" name="message" rows="6" required></textarea>
        </div>

        <div class="checkbox-row">
            <input type="checkbox" id="consent" name="consent" value="1" required>
            <label for="consent">Souhlasím se zpracováním této cvičné poptávky. *</label>
        </div>

        <button class="button primary" type="submit">Odeslat poptávku</button>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
