<?php
declare(strict_types=1);
namespace App\Models;
require_once __DIR__ . '/../Core/db.php';
final class Report
{
    public function events(): array { return \db()->query('SELECT * FROM events ORDER BY event_date DESC')->fetchAll(); }
    public function event(int $id): ?array { $q=\db()->prepare('SELECT * FROM events WHERE id=?');$q->execute([$id]);return $q->fetch()?:null; }
    private function rows(string $sql,int $id): array { $q=\db()->prepare($sql);$q->execute([$id]);return $q->fetchAll(); }
    public function summary(int $id): array { return $this->rows('SELECT p.name,SUM(s.quantity) quantity,SUM(s.quantity*s.unit_price_cents) total FROM sales s JOIN products p ON p.id=s.product_id WHERE s.event_id=? GROUP BY p.id ORDER BY quantity DESC',$id); }
    public function hours(int $id): array { return $this->rows("SELECT strftime('%H',sold_at) hour,SUM(quantity) quantity FROM sales WHERE event_id=? GROUP BY hour ORDER BY hour",$id); }
    public function purchases(int $id): array { return $this->rows('SELECT si.name,si.unit,SUM(sp.quantity) quantity FROM stock_purchases sp JOIN stock_items si ON si.id=sp.stock_item_id WHERE sp.event_id=? GROUP BY si.id ORDER BY si.name',$id); }
    public function spent(int $id): array { return $this->rows('SELECT si.name,si.unit,SUM(s.quantity*pi.quantity) quantity FROM sales s JOIN product_ingredients pi ON pi.product_id=s.product_id JOIN stock_items si ON si.id=pi.stock_item_id WHERE s.event_id=? GROUP BY si.id ORDER BY si.name',$id); }
}
