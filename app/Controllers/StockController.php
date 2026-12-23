<?php
declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Stock.php';

final class StockController
{
    public function index(): void
    {
        \init_database();
        $user = \require_login();
        $model = new \App\Models\Stock();
        $error = null;
        $message = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();
            try {
                $action = $_POST['action'] ?? '';
                $id = (int) ($_POST['id'] ?? 0);
                if ($action === 'item' || $action === 'update') {
                    $values = [
                        trim((string) ($_POST['name'] ?? '')),
                        trim((string) ($_POST['unit'] ?? '')),
                        max(0, (float) ($_POST['quantity'] ?? 0)),
                        max(0, (float) ($_POST['min_quantity'] ?? 0)),
                    ];
                    $action === 'item' ? $model->create(...$values) : $model->update($id, ...$values);
                } elseif ($action === 'delete') {
                    $model->delete($id);
                }
                $message = 'Modification enregistrée.';
            } catch (\Throwable $exception) {
                $error = $exception->getMessage();
            }
        }

        $items = $model->all();
        $editing = $model->find((int) ($_GET['edit'] ?? 0));
        \App\Core\View::render('pages/stock', [
            'user' => $user,
            'error' => $error,
            'message' => $message,
            'items' => $items,
            'editing' => $editing,
            'alerts' => array_filter($items, static fn (array $item): bool => (float) $item['quantity'] <= (float) $item['min_quantity']),
        ]);
    }
}
