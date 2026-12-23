<?php
require_once __DIR__.'/../../Core/layout.php';
page_start('Tableau de bord',$user);
?>
<section class="grid stats"><article class="card stat"><span>Produits actifs</span><strong><?=$products
?>
</strong><a href="products.php">Gérer les produits →</a></article><article class="card stat"><span>Événements ouverts</span><strong><?=$events
?>
</strong><a href="events.php">Gérer les événements →</a></article><article class="card stat"><span>Articles vendus aujourd’hui</span><strong><?=$sales
?>
</strong><a href="sales.php">Saisir une vente →</a></article></section><section class="card intro"><h2>Bienvenue dans votre espace buvette</h2><p>Créez vos produits et un événement, puis enregistrez les ventes au fil de la journée. Les rapports permettront ensuite d’identifier les produits consommés et les périodes d’affluence.</p></section><?php
page_end();

