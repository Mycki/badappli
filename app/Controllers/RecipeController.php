<?php
declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Recipe.php';

final class RecipeController
{
    public function index(): void
    {
        \init_database();
        $user = \require_login();
        $model = new \App\Models\Recipe();
        $error = null;
        $message = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();

            try {
                $product = (int) $_POST['product_id'];
                $stock = (int) $_POST['stock_item_id'];

                if (($_POST['action'] ?? '') === 'delete') {
                    $model->delete($product, $stock);
                    $message = 'Recette supprimée.';
                } else {
                    $model->save(
                        $product,
                        $stock,
                        (float) str_replace(',', '.', (string) $_POST['recipe_quantity'])
                    );
                    $message = 'Recette enregistrée.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        \App\Core\View::render('pages/recipes', [
            'user' => $user,
            'error' => $error,
            'message' => $message,
            'products' => $model->products(),
            'items' => $model->stockItems(),
            'recipes' => $model->all(),
            'editing' => $model->find((int) ($_GET['product_id'] ?? 0), (int) ($_GET['stock_item_id'] ?? 0)),
        ]);
    }
}