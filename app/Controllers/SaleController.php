<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Sale.php';

final class SaleController
{
    public function index(): void
    {
        \init_database();
        $user = \require_login();
        $model = new \App\Models\Sale();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();

            try {
                $soldAt = $_POST['sold_at'] ?? null;
                $at = $soldAt !== null && strtotime((string) $soldAt) !== false
                    ? date('Y-m-d H:i:s', strtotime((string) $soldAt))
                    : date('Y-m-d H:i:s');

                $model->save(
                    (int) ($_POST['sale_id'] ?? 0) ?: null,
                    (int) ($_POST['event_id'] ?? 0),
                    (int) ($_POST['product_id'] ?? 0),
                    max(1, (int) ($_POST['quantity'] ?? 1)),
                    (int) round((float) str_replace(',', '.', (string) ($_POST['unit_price'] ?? 0)) * 100),
                    $at,
                    trim((string) ($_POST['note'] ?? ''))
                );

                \redirect('sales.php');
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        if (isset($_GET['delete'])) {
            try {
                $model->delete((int) $_GET['delete']);
            } catch (\Throwable $e) {
                // ignore delete errors and redirect to the list
            }

            \redirect('sales.php');
        }

        \App\Core\View::render('pages/sales', [
            'user' => $user,
            'error' => $error,
            'events' => $model->events(),
            'products' => $model->products(),
            'edit' => $model->find((int) ($_GET['edit'] ?? 0)),
            'recent' => $model->recent(),
        ]);
    }
}
