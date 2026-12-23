<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../Core/db.php';

final class Recipe
{
    public function products(): array
    {
        return \db()->query('SELECT * FROM products WHERE active=1 ORDER BY name')->fetchAll();
    }

    public function stockItems(): array
    {
        return \db()->query('SELECT * FROM stock_items ORDER BY name')->fetchAll();
    }

    public function all(): array
    {
        return \db()->query(
            'SELECT pi.product_id, pi.stock_item_id, p.name product_name, s.name stock_name, pi.quantity, s.unit
             FROM product_ingredients pi
             JOIN products p ON p.id = pi.product_id
             JOIN stock_items s ON s.id = pi.stock_item_id
             ORDER BY p.name, s.name'
        )->fetchAll();
    }

    public function find(int $product, int $stock): ?array
    {
        $query = \db()->prepare(
            'SELECT pi.*, p.name product_name, s.name stock_name
             FROM product_ingredients pi
             JOIN products p ON p.id = pi.product_id
             JOIN stock_items s ON s.id = pi.stock_item_id
             WHERE pi.product_id = ? AND pi.stock_item_id = ?'
        );

        $query->execute([$product, $stock]);

        return $query->fetch() ?: null;
    }

    public function save(int $product, int $stock, float $quantity): void
    {
        $rounded = round($quantity, 2);

        if ($rounded <= 0 || abs($quantity - $rounded) > 0.000001) {
            throw new \RuntimeException('La quantité doit être positive et respecter un pas de 0,01.');
        }

        \db()->prepare(
            'INSERT OR REPLACE INTO product_ingredients(product_id, stock_item_id, quantity)
             VALUES (?, ?, ?)'
        )->execute([$product, $stock, $rounded]);
    }

    public function delete(int $product, int $stock): void
    {
        \db()->prepare('DELETE FROM product_ingredients WHERE product_id = ? AND stock_item_id = ?')
            ->execute([$product, $stock]);
    }
}
