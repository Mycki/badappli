<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../Core/db.php';

final class Dashboard
{
    public function counts(): array
    {
        $database = \db();

        return [
            'products' => (int) $database->query('SELECT COUNT(*) FROM products WHERE active=1')->fetchColumn(),
            'events' => (int) $database->query("SELECT COUNT(*) FROM events WHERE status='open'")->fetchColumn(),
            'sales' => (int) $database->query("SELECT COALESCE(SUM(quantity),0) FROM sales WHERE sold_at>=date('now','localtime')")->fetchColumn(),
        ];
    }
}
