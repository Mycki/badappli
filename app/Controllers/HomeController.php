<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class HomeController
{
    public function index(): void
    {
        require_once __DIR__ . '/../Core/auth.php';
        $user = require_login();
        View::render('home/index', compact('user'));
    }
}
