<?php

declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Services/StockService.php';

final class Sale
{
    private \App\Services\StockService $stock;

    public function __construct()
    {
        $this->stock = new \App\Services\StockService();
    }

    public function events(): array
    {
        return \db()->query("SELECT * FROM events WHERE status='open' ORDER BY event_date DESC")->fetchAll();
    }

    public function products(): array
    {
        return \db()->query('SELECT * FROM products WHERE active=1 ORDER BY name')->fetchAll();
    }

    public function recent(): array
    {
        return \db()->query('SELECT s.*, e.name event_name, p.name product_name FROM sales s JOIN events e ON e.id=s.event_id JOIN products p ON p.id=s.product_id ORDER BY s.sold_at DESC LIMIT 30')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = \db()->prepare('SELECT * FROM sales WHERE id=?');
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public function save(?int $id, int $event, int $product, int $quantity, int $price, string $at, string $note): void
    {
        $database = \db();
        $database->beginTransaction();

        try {
            if ($id) {
                $old = $this->find($id);
                if (!$old) {
                    throw new \RuntimeException('Vente introuvable.');
                }

                $this->stock->changeForProduct((int) $old['product_id'], (int) $old['quantity'], 1);
                $this->stock->changeForProduct($product, $quantity, -1);

                $database->prepare('UPDATE sales SET event_id=?, product_id=?, quantity=?, unit_price_cents=?, sold_at=?, note=? WHERE id=?')
                    ->execute([$event, $product, $quantity, $price, $at, $note, $id]);
            } else {
                $this->stock->changeForProduct($product, $quantity, -1);
                $database->prepare('INSERT INTO sales(event_id, product_id, quantity, unit_price_cents, sold_at, note) VALUES (?, ?, ?, ?, ?, ?)')
                    ->execute([$event, $product, $quantity, $price, $at, $note]);
            }

            $database->commit();
        } catch (\Throwable $e) {
            if ($database->inTransaction()) {
                $database->rollBack();
            }

            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $database = \db();
        $database->beginTransaction();

        try {
            $sale = $this->find($id);
            if ($sale) {
                $this->stock->changeForProduct((int) $sale['product_id'], (int) $sale['quantity'], 1);
                $database->prepare('DELETE FROM sales WHERE id=?')->execute([$id]);
            }

            $database->commit();
        } catch (\Throwable $e) {
            if ($database->inTransaction()) {
                $database->rollBack();
            }

            throw $e;
        }
    }
}
