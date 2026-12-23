<?php
declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Dashboard.php';

final class DashboardController
{
    public function index(): void
    {
        \init_database();
        $user = \require_login();
        $counts = (new \App\Models\Dashboard())->counts();
        \App\Core\View::render('pages/dashboard', [
            'user' => $user,
            ...$counts,
        ]);
    }
}
