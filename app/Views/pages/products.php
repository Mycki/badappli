<?php
require_once __DIR__ . '/../../Core/layout.php';

page_start('Produits', $user);

if ($error):
    ?>
    <p class="error"><?= e($error) ?></p>
    <?php
endif;
?>

<p class="product-tools">
    <a class="button-link" href="generate_images.php">Générer les images manquantes</a>
</p>

<div class="split">
    <section class="card product-create">
        <span class="section-kicker">Catalogue buvette</span>
        <h2>Ajouter un produit</h2>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">

            <label>
                Nom
                <input name="name" required placeholder="Croque-monsieur">
            </label>

            <label>
                Catégorie
                <input name="category" placeholder="Boissons, nourriture…">
            </label>

            <label>
                Prix (€)
                <input type="number" step="0.01" min="0" name="price" required placeholder="2,50">
            </label>

            <label>
                Image facultative
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
            </label>

            <button>Ajouter au catalogue</button>
        </form>
    </section>

    <section class="card">
        <span class="section-kicker">Produits prêts pour la caisse</span>
        <h2>Catalogue</h2>

        <?php if (!$products): ?>
            <p class="muted">Aucun produit pour le moment.</p>
        <?php else: ?>
            <div class="product-admin-grid">
                <?php foreach ($products as $p): ?>
                    <?php $img = 'assets/products/' . $p['id'] . '.jpg'; ?>
                    <article class="admin-product">
                        <div class="admin-product-image">
                            <?php if (is_file(PRODUCT_ASSET_PATH . '/' . $p['id'] . '.jpg')): ?>
                                <img src="<?= e($img) ?>" alt="">
                            <?php else: ?>
                                <span><?= e(strtoupper(substr($p['name'], 0, 1))) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="admin-product-info">
                            <h3><?= e($p['name']) ?> <span class="product-status <?= (int) $p['active'] === 1 ? 'is-active' : 'is-inactive' ?>"><?= (int) $p['active'] === 1 ? 'Disponible' : 'Désactivé' ?></span></h3>
                            <p>
                                <?= e($p['category'] ?: 'Sans catégorie') ?>
                                · <strong><?= money((int) $p['price_cents']) ?></strong>
                            </p>

                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="image">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
                                <button class="small-button">Remplacer l’image</button>
                            </form>

                            <form method="post" class="product-toggle-form">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="active" value="<?= (int) $p['active'] ?>">
                                <button class="small-button <?= (int) $p['active'] === 1 ? 'button-muted' : 'button-success' ?>">
                                    <?= (int) $p['active'] === 1 ? 'Désactiver la vente' : 'Activer la vente' ?>
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
page_end();
