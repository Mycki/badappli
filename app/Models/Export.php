<?php
declare(strict_types=1);
namespace App\Models;
require_once __DIR__ . '/../Core/db.php';
final class Export
{
    public function sales(int $eventId): array { $q=\db()->prepare('SELECT e.name event_name,e.event_date,s.sold_at,p.name product_name,s.quantity,s.unit_price_cents,s.quantity*s.unit_price_cents total,s.note FROM sales s JOIN events e ON e.id=s.event_id JOIN products p ON p.id=s.product_id WHERE s.event_id=? ORDER BY s.sold_at');$q->execute([$eventId]);return $q->fetchAll(); }
}
