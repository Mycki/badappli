<?php
declare(strict_types=1);

namespace App\Controllers;

final class PageController
{
    public function render(string $page): void
    {
        $allowed = [
            'dashboard', 'event', 'events', 'export', 'generate_images',
            'login', 'logout', 'products', 'purchases', 'recipes',
            'reports', 'sales', 'setup', 'stock',
        ];

        if (!in_array($page, $allowed, true)) {
            http_response_code(404);
            exit('Page introuvable');
        }

        if ($page === 'dashboard') {
            require_once __DIR__ . '/DashboardController.php';
            (new DashboardController())->index();
            return;
        }
        if ($page === 'events') {
            require_once __DIR__ . '/EventController.php';
            (new EventController())->index();
            return;
        }
        if ($page === 'stock') {
            require_once __DIR__ . '/StockController.php';
            (new StockController())->index();
            return;
        }
        if ($page === 'purchases') {
            require_once __DIR__ . '/PurchaseController.php';
            (new PurchaseController())->index();
            return;
        }
        if ($page === 'products') {
            require_once __DIR__ . '/ProductController.php';
            (new ProductController())->index();
            return;
        }
        if ($page === 'recipes') {
            require_once __DIR__ . '/RecipeController.php';
            (new RecipeController())->index();
            return;
        }
        if ($page === 'sales') {
            require_once __DIR__ . '/SaleController.php';
            (new SaleController())->index();
            return;
        }
        if ($page === 'reports') {
            require_once __DIR__ . '/ReportController.php';
            (new ReportController())->index();
            return;
        }
        if ($page === 'event') {
            require_once __DIR__ . '/EventSaleController.php';
            (new EventSaleController())->index();
            return;
        }
        if ($page === 'export') {
            require_once __DIR__ . '/ExportController.php';
            (new ExportController())->index();
            return;
        }
        if ($page === 'login' || $page === 'setup') {
            require_once __DIR__ . '/AuthController.php';
            $controller = new AuthController();
            $page === 'login' ? $controller->login() : $controller->setup();
            return;
        }

        require __DIR__ . '/../Views/pages/' . $page . '.php';
    }
}
