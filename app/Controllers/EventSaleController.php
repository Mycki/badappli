<?php
declare(strict_types=1);
namespace App\Controllers;
require_once __DIR__ . '/../Core/auth.php'; require_once __DIR__ . '/../Core/View.php'; require_once __DIR__ . '/../Models/EventSale.php';
final class EventSaleController
{
 public function index(): void { \init_database();$user=\require_login();$id=(int)($_GET['id']??0);$model=new \App\Models\EventSale();$event=$model->event($id);if(!$event){http_response_code(404);exit('Événement introuvable.');}if($_SERVER['REQUEST_METHOD']==='POST'){\verify_csrf();try{$model->sell($id,(int)$_POST['product_id']);$_SESSION['sale_success']='Vente ajoutée';}catch(\Throwable $e){$_SESSION['sale_error']=$e->getMessage();}\redirect('event.php?id='.$id);}$error=$_SESSION['sale_error']??null;$success=$_SESSION['sale_success']??null;unset($_SESSION['sale_error'],$_SESSION['sale_success']);$productsByCategory=[];foreach($model->products() as $product){$category=trim((string)($product['category']??''))?:'Autres';$productsByCategory[$category][]=$product;}\App\Core\View::render('pages/event',['user'=>$user,'event'=>$event,'eventId'=>$id,'productsByCategory'=>$productsByCategory,'lowProducts'=>$model->lowProducts(),'sold'=>$model->sold($id),'saleError'=>$error,'saleSuccess'=>$success]); }
}
