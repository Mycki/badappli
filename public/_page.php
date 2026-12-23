<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Controllers/PageController.php';

function page(string $name): void
{
    (new App\Controllers\PageController())->render($name);
}
