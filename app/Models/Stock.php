<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../Core/db.php';

final class Stock
{
    public function all(): array
    {
        return \db()->query('SELECT * FROM stock_items ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = \db()->prepare('SELECT * FROM stock_items WHERE id=?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function create(string $name, string $unit, float $quantity, float $minimum): void
    {
        \db()->prepare('INSERT INTO stock_items(name,unit,quantity,min_quantity)VALUES(?,?,?,?)')
            ->execute([$name, $unit, $quantity, $minimum]);
    }

    public function update(int $id, string $name, string $unit, float $quantity, float $minimum): void
    {
        \db()->prepare('UPDATE stock_items SET name=?,unit=?,quantity=?,min_quantity=? WHERE id=?')
            ->execute([$name, $unit, $quantity, $minimum, $id]);
    }

    public function delete(int $id): void
    {
        $query = \db()->prepare('SELECT (SELECT COUNT(*) FROM product_ingredients WHERE stock_item_id=?) + (SELECT COUNT(*) FROM stock_purchases WHERE stock_item_id=?)');
        $query->execute([$id, $id]);
        if ((int) $query->fetchColumn() > 0) {
            throw new \RuntimeException('Article utilisé dans une recette ou un achat.');
        }
        \db()->prepare('DELETE FROM stock_items WHERE id=?')->execute([$id]);
    }
}
