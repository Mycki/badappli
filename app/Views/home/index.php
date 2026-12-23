<?php
declare(strict_types=1);
require_once __DIR__ . '/../../Core/db.php';
$products = (int) db()->query('SELECT COUNT(*) FROM products WHERE active = 1')->fetchColumn();
$events = (int) db()->query("SELECT COUNT(*) FROM events WHERE status = 'open'")->fetchColumn();
$sales = (int) db()->query("SELECT COALESCE(SUM(quantity), 0) FROM sales WHERE sold_at >= date('now','localtime')")->fetchColumn();
?><!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord · <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="stylesheet" href="/assets/club.css">
</head>
<body>
    <header class="topbar">
        <a class="logo" href="/">🏸 <span>BADMINTON TRÈBES-CARCASSONNE</span></a>
        <nav>
            <a href="/">Accueil</a>
            <a href="/products.php">Produits</a>
            <a href="/recipes.php">Recettes</a>
            <a href="/stock.php">Stock</a>
            <a href="/events.php">Événements</a>
            <a href="/reports.php">Rapports</a>
        </nav>
    </header>
    <main class="container">
        <div class="page-head">
            <div>
                <p class="eyebrow">Buvette club</p>
                <h1>Tableau de bord</h1>
            </div>
            <span class="user-pill"><?= e($user['email']) ?></span>
        </div>
        <section class="grid stats">
            <article class="card stat"><span>Produits actifs</span><strong><?= $products ?></strong></article>
            <article class="card stat"><span>Événements ouverts</span><strong><?= $events ?></strong></article>
            <article class="card stat"><span>Articles vendus aujourd’hui</span><strong><?= $sales ?></strong></article>
        </section>
    </main>
</body>
</html>
