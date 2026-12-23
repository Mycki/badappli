<?php
declare(strict_types=1);
namespace App\Controllers;
require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Purchase.php';
final class PurchaseController
{
    public function index(): void {
        \init_database(); $user=\require_login(); $model=new \App\Models\Purchase();
        if($_SERVER['REQUEST_METHOD']==='POST'){\verify_csrf();$model->create((int)$_POST['event_id'],(int)$_POST['stock_item_id'],max(.001,(float)$_POST['quantity']),trim((string)$_POST['note']));\redirect('purchases.php');}
        \App\Core\View::render('pages/purchases',['user'=>$user,'events'=>$model->events(),'items'=>$model->items()]);
    }
}
