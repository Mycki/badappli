<?php
function page_start(string $title,array $user):void {
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)
?>
 · <?=e(APP_NAME)
?>
</title><link rel="stylesheet" href="assets/style.css"><link rel="stylesheet" href="assets/club.css"></head><body><header class="topbar"><a class="logo" href="dashboard.php">🏸 <span>BADMINTON TRÈBES-CARCASSONNE</span></a><nav><a href="dashboard.php">Accueil</a><a href="products.php">Produits</a><a href="recipes.php">Recettes</a><a href="generate_images.php">Images</a><a href="stock.php">Stock</a><a href="events.php">Événements</a><a href="sales.php">Ventes</a><a href="reports.php">Rapports</a><a href="logout.php">Déconnexion</a></nav></header><main class="container"><div class="page-head"><div><p class="eyebrow">Buvette club</p><h1><?=e($title)
?>
</h1></div><span class="user-pill"><?=e($user['email'])
?>
</span></div>
<?php
}

function page_end():void {
?>
</main></body></html>
<?php
}

