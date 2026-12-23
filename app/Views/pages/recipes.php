<?php
require_once __DIR__ . '/../../Core/layout.php';

page_start('Recettes', $user);
?>

<style>
    .recipe-actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .recipe-actions form {
        margin: 0;
    }

    .recipe-edit {
        background: #fffdf1;
        border: 2px solid var(--accent);
        margin-bottom: 18px;
    }

    .recipe-edit-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 0.8fr auto;
        gap: 10px;
        align-items: end;
    }

    .recipe-edit-grid label {
        margin: 0;
    }

    .recipe-edit-grid input {
        padding: 8px;
    }

    .recipe-actions button {
        padding: 7px 10px;
        font-size: 12px;
    }

    .danger {
        background: #b42318 !important;
        color: #fff !important;
        border-color: #b42318 !important;
    }

    @media (max-width: 700px) {
        .recipe-edit-grid {
            grid-template-columns: 1fr 1fr;
        }

        .recipe-edit-grid label:first-child {
            grid-column: span 2;
        }
    }
</style>

<p class="notice">Les quantités par vente utilisent un pas de 0,01.</p>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($message): ?>
    <p class="notice"><?= e($message) ?></p>
<?php endif; ?>

<?php if ($editing): ?>
    <section class="card recipe-edit">
        <h2>Modifier la recette</h2>

        <form method="post" class="recipe-edit-grid">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" value="<?= $editing['product_id'] ?>">
            <input type="hidden" name="stock_item_id" value="<?= $editing['stock_item_id'] ?>">

            <label>
                Produit
                <input value="<?= e($editing['product_name'] ?? '') ?>" disabled>
            </label>

            <label>
                Article stock
                <input value="<?= e($editing['stock_name'] ?? '') ?>" disabled>
            </label>

            <label>
                Quantité
                <input type="number" step="0.01" name="recipe_quantity" min="0.01" value="<?= e((string) $editing['quantity']) ?>" required>
            </label>

            <button>Enregistrer</button>
        </form>

        <p><a href="recipes.php">Annuler</a></p>
    </section>
<?php endif; ?>

<div class="split">
    <section class="card">
        <h2>Ajouter une recette</h2>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">

            <label>
                Produit vendu
                <select name="product_id">
                    <?php foreach ($products as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Article de stock
                <select name="stock_item_id">
                    <?php foreach ($items as $i): ?>
                        <option value="<?= $i['id'] ?>"><?= e($i['name']) ?> (<?= e($i['unit']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Quantité par vente
                <input type="number" step="0.01" min="0.01" name="recipe_quantity" required placeholder="0,01">
            </label>

            <button>Enregistrer</button>
        </form>
    </section>

    <section class="card">
        <h2>Recettes enregistrées</h2>

        <?php if (!$recipes): ?>
            <p class="muted">Aucune recette définie.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produit vendu</th>
                            <th>Article stock</th>
                            <th>Quantité par vente</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recipes as $r): ?>
                            <tr>
                                <td><?= e($r['product_name']) ?></td>
                                <td><?= e($r['stock_name']) ?></td>
                                <td><?= e((string) $r['quantity']) ?> <?= e($r['unit']) ?></td>
                                <td>
                                    <div class="recipe-actions">
                                        <a class="button-link small-button" href="recipes.php?product_id=<?= $r['product_id'] ?>&stock_item_id=<?= $r['stock_item_id'] ?>">Modifier</a>
                                        <form method="post" onsubmit="return confirm('Supprimer cette recette ?')">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?= $r['product_id'] ?>">
                                            <input type="hidden" name="stock_item_id" value="<?= $r['stock_item_id'] ?>">
                                            <button class="danger">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
page_end();
