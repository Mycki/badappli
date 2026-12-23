<?php
declare(strict_types=1);

namespace App\Services;

require_once __DIR__ . '/../Core/db.php';

final class StockService
{
    /**
     * Ajuste le stock consommé par une vente.
     * $direction = -1 pour consommer, 1 pour restaurer.
     */
    public function changeForProduct(int $productId, int $saleQuantity, int $direction): void
    {
        if ($saleQuantity <= 0 || !in_array($direction, [-1, 1], true)) {
            throw new \InvalidArgumentException('Paramètres de mouvement de stock invalides.');
        }

        $query = \db()->prepare('SELECT stock_item_id, quantity FROM product_ingredients WHERE product_id=?');
        $query->execute([$productId]);

        foreach ($query->fetchAll() as $ingredient) {
            $delta = (float) $ingredient['quantity'] * $saleQuantity * $direction;
            $stockId = (int) $ingredient['stock_item_id'];

            if ($direction < 0) {
                $check = \db()->prepare('SELECT quantity FROM stock_items WHERE id=?');
                $check->execute([$stockId]);
                if ((float) $check->fetchColumn() + $delta < -0.00001) {
                    throw new \RuntimeException('Stock insuffisant pour cette vente.');
                }
            }

            \db()->prepare('UPDATE stock_items SET quantity=quantity+? WHERE id=?')
                ->execute([$delta, $stockId]);
        }
    }
}
