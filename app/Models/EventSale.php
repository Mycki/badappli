<?php
declare(strict_types=1);
namespace App\Models;
require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Services/StockService.php';
final class EventSale
{
    public function event(int $id): ?array { $q=\db()->prepare('SELECT * FROM events WHERE id=?');$q->execute([$id]);return $q->fetch()?:null; }
    public function products(): array { return \db()->query('SELECT * FROM products WHERE active=1 ORDER BY category,name')->fetchAll(); }
    public function lowProducts(): array { return \db()->query("SELECT DISTINCT p.name FROM products p JOIN product_ingredients pi ON pi.product_id=p.id JOIN stock_items si ON si.id=pi.stock_item_id WHERE p.active=1 AND si.quantity<=si.min_quantity ORDER BY p.name")->fetchAll(); }
    public function sold(int $id): int { $q=\db()->prepare('SELECT COALESCE(SUM(quantity),0) FROM sales WHERE event_id=?');$q->execute([$id]);return (int)$q->fetchColumn(); }
    public function sell(int $event,int $product): void { $q=\db()->prepare('SELECT price_cents FROM products WHERE id=? AND active=1');$q->execute([$product]);$price=(int)$q->fetchColumn();$database=\db();$database->beginTransaction();try{(new \App\Services\StockService())->changeForProduct($product,1,-1);$database->prepare('INSERT INTO sales(event_id,product_id,quantity,unit_price_cents,sold_at)VALUES(?,?,1,?,?)')->execute([$event,$product,$price,date('Y-m-d H:i:s')]);$database->commit();}catch(\Throwable $e){if($database->inTransaction())$database->rollBack();throw $e;}}
}
