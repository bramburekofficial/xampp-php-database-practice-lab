<?php
// Tento soubor je ukázka připojení k databázi přes PDO.
// Zkopíruj ho jako config/db.php a uprav hodnoty podle svého XAMPP.
// Soubor config/db.php necommituj do Gitu.

$host = 'localhost';
$database = 'practice_form_db';
$user = 'root';
$password = '';

$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $exception) {
    // V produkční aplikaci by se detail chyby nevypisoval uživateli.
    die('Připojení k databázi se nepovedlo. Zkontroluj config/db.php a spuštěný MySQL server.');
}
