<?php
if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$pageTitle = $pageTitle ?? 'XAMPP PHP Database Practice Lab';
$pageDescription = $pageDescription ?? 'Český learning portal pro PHP, XAMPP, POST formuláře a databázi.';
$basePath = '/xampp-php-database-practice-lab/';
$currentPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

$navItems = [
    ['label' => 'Úvod', 'href' => 'index.php'],
    ['label' => 'Teorie', 'href' => 'pages/theory.php'],
    ['label' => 'Instalace XAMPP', 'href' => 'pages/setup-xampp.php'],
    ['label' => 'Flow formuláře', 'href' => 'pages/php-form-flow.php'],
    ['label' => 'Databáze', 'href' => 'pages/database.php'],
    ['label' => 'SQL tahák', 'href' => 'pages/sql-cheatsheet.php'],
    ['label' => 'Cvičení', 'href' => 'pages/exercises.php'],
    ['label' => 'Troubleshooting', 'href' => 'pages/troubleshooting.php'],
    ['label' => 'Kontrolní otázky', 'href' => 'pages/theory-check.php'],
    ['label' => 'Mentor checklist', 'href' => 'pages/mentor-checklist.php'],
    ['label' => 'Poptávkový formulář', 'href' => 'practice-form.php'],
];
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Přeskočit na obsah</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e($basePath) ?>index.php" aria-label="Zpět na úvod">
            <span class="brand-mark">PHP</span>
            <span>
                <strong>XAMPP Practice Lab</strong>
                <small>PHP + databáze pro začátečníky</small>
            </span>
        </a>
        <nav class="site-nav" aria-label="Hlavní navigace">
            <?php foreach ($navItems as $item): ?>
                <?php $isActive = str_contains($currentPath, '/' . $item['href']); ?>
                <a class="<?= $isActive ? 'active' : '' ?>" href="<?= e($basePath . $item['href']) ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<div id="main"></div>
