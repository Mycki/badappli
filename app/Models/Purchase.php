<?php
declare(strict_types=1);
namespace App\Models;
require_once __DIR__ . '/../Core/db.php';
final class Purchase
{
    public function events(): array { return \db()->query('SELECT * FROM events ORDER BY event_date DESC')->fetchAll(); }
    public function items(): array { return \db()->query('SELECT * FROM stock_items ORDER BY name')->fetchAll(); }
    public function create(int $event, int $item, float $quantity, string $note): void {
        $database=\db(); $database->beginTransaction();
        try { $database->prepare('INSERT INTO stock_purchases(event_id,stock_item_id,quantity,note)VALUES(?,?,?,?)')->execute([$event,$item,$quantity,$note]); $database->prepare('UPDATE stock_items SET quantity=quantity+? WHERE id=?')->execute([$quantity,$item]); $database->commit(); }
        catch(\Throwable $e){ if($database->inTransaction())$database->rollBack(); throw $e; }
    }
}
