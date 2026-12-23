<?php
require_once __DIR__ . '/../../Core/layout.php';

page_start($event['name'], $user);

if ($saleError):
    ?>
    <div class="sale-flash sale-error"><?= e($saleError) ?></div>
    <?php
endif;
?>

<?php if ($saleSuccess): ?>
    <div class="sale-flash sale-success">✓ <?= e($saleSuccess) ?></div>
<?php endif; ?>

<?php if ($lowProducts): ?>
    <div class="error stock-event-alert">⚠ Stock faible : <?= e(implode(', ', array_column($lowProducts, 'name'))) ?></div>
<?php endif; ?>

<div class="event-toolbar">
    <a href="events.php">← Événements</a>
    <span class="event-total">
        <b><?= $sold ?></b>
        <small>articles vendus</small>
    </span>
    <a class="button-link" href="sales.php">Historique</a>
</div>

<?php foreach ($productsByCategory as $category => $categoryProducts): ?>
<section class="product-category"><h2><?= e($category) ?></h2><div class="quick-grid">
    <?php foreach ($categoryProducts as $p): ?>
        <form method="post" class="quick-sale">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <button type="submit" aria-label="Vendre <?= e($p['name']) ?>">
                <div class="product-image">
                    <img src="assets/products/<?= (int) $p['id'] ?>.jpg" alt="" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                    <span><?= e(strtoupper(substr($p['name'], 0, 1))) ?></span>
                </div>
                <strong><?= e($p['name']) ?></strong>
                <small><?= money((int) $p['price_cents']) ?></small>
            </button>
        </form>
    <?php endforeach; ?>
</div></section>
<?php endforeach; ?>

<style>
    .sale-flash {
        position: fixed;
        z-index: 50;
        top: 82px;
        left: 50%;
        transform: translateX(-50%);
        padding: 15px 24px;
        border-radius: 8px;
        font-weight: 900;
        box-shadow: 0 8px 22px #0003;
        animation: flash-in 0.2s ease-out, flash-out 0.4s ease-in 3.2s forwards;
    }

    .sale-success {
        background: #176b3a;
        color: #fff;
    }

    .sale-error {
        background: #b42318;
        color: #fff;
    }

    @keyframes flash-in {
        from {
            opacity: 0;
            transform: translate(-50%, -12px);
        }

        to {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }

    @keyframes flash-out {
        to {
            opacity: 0;
            transform: translate(-50%, -12px);
            visibility: hidden;
        }
    }

    .stock-event-alert {
        margin-bottom: 18px;
        padding: 14px;
        border-radius: 12px;
        font-weight: 800;
    }

    .event-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .event-total {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #0b0b0b;
        color: #ffd400;
        border-radius: 8px;
        padding: 8px 14px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .event-total b {
        font-size: 28px;
        line-height: 1;
    }

    .event-total small {
        font-size: 11px;
        color: #fff;
    }

    .button-link {
        background: var(--accent);
        color: #fff;
        border-radius: 9px;
        padding: 10px 14px;
        text-decoration: none;
    }

    .product-category { margin-bottom: 26px; }
    .product-category h2 { border-left: 5px solid var(--accent); padding-left: 12px; margin: 0 0 12px; }
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(145px, 1fr));
        gap: 16px;
    }

    .quick-sale {
        margin: 0;
    }

    .quick-sale button {
        width: 100%;
        min-height: 205px;
        padding: 10px;
        background: #fff;
        color: var(--ink);
        border: 2px solid var(--line);
        box-shadow: 0 5px 15px #193c2410;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
        text-align: left;
    }

    .quick-sale button:active {
        transform: scale(0.97);
        border-color: var(--accent);
    }

    .quick-sale strong {
        font-size: 17px;
    }

    .quick-sale small {
        color: var(--accent);
        font-size: 16px;
        font-weight: 700;
    }

    .product-image {
        height: auto !important;
        aspect-ratio: 8 / 5;
        border-radius: 10px;
        overflow: hidden;
        background: linear-gradient(135deg, #d9efe1, #8fc6a5);
        display: grid;
        place-items: center;
        color: #17623f;
        font-size: 44px;
        font-weight: 800;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-image span {
        display: none;
        place-items: center;
        width: 100%;
        height: 100%;
    }

    @media (max-width: 600px) {
        .container {
            padding: 18px 10px;
        }

        .quick-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .quick-sale button {
            min-height: 185px;
        }

        .event-toolbar {
            font-size: 13px;
        }
    }
</style>

<script>
    setTimeout(function () {
        var f = document.querySelector('.sale-flash');
        if (f) f.remove();
    }, 3800);
</script>

<?php
page_end();
