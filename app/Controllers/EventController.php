<?php
declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Event.php';

final class EventController
{
    public function index(): void
    {
        \init_database();
        \ensure_schema();
        $user = \require_login();
        $model = new \App\Models\Event();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();
            $name = trim((string) ($_POST['name'] ?? ''));
            $date = (string) ($_POST['event_date'] ?? '');
            if ($name && $date) {
                $model->create($name, $date, max(0, (int) ($_POST['participants_count'] ?? 0)), trim((string) ($_POST['notes'] ?? '')));
            }
            \redirect('events.php');
        }

        \App\Core\View::render('pages/events', [
            'user' => $user,
            'events' => $model->all(),
        ]);
    }
}
