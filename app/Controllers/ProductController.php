<?php
declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Product.php';

final class ProductController
{
    public function index(): void
    {
        \init_database(); 
        $user = \require_login(); 
        $model = new \App\Models\Product(); 
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();
            try {
                $action = $_POST['action'] ?? 'create';
                if ($action === 'create') {
                    $price = (int) round((float) str_replace(',', '.', (string) $_POST['price']) * 100);
                    $id = $model->create(trim((string) $_POST['name']), trim((string) $_POST['category']), $price);
                    if (!empty($_FILES['image']['name'])) $model->saveImage($id, $_FILES['image']);
                } elseif ($action === 'image') {
                    $model->saveImage((int) $_POST['product_id'], $_FILES['image']);
                } elseif ($action === 'toggle') {
                    $model->setActive((int) $_POST['product_id'], (int) $_POST['active'] !== 1);
                }
                \redirect('products.php');
            } catch (\Throwable $exception) { $error = $exception->getMessage(); }
        }
        \App\Core\View::render('pages/products', ['user'=>$user, 'error'=>$error, 'products'=>$model->all()]);
    }
}
