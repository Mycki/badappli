<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../Core/db.php';

final class Event
{
    public function all(): array
    {
        return \db()->query('SELECT * FROM events ORDER BY event_date DESC,id DESC')->fetchAll();
    }

    public function create(string $name, string $date, int $participants, string $notes): void
    {
        \db()->prepare('INSERT INTO events(name,event_date,participants_count,notes)VALUES(?,?,?,?)')
            ->execute([$name, $date, $participants, $notes]);
    }
}
