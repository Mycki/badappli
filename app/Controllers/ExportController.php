<?php
declare(strict_types=1);
namespace App\Controllers;
require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Export.php';
final class ExportController
{
 public function index(): void { \init_database();\require_login();$rows=(new \App\Models\Export())->sales((int)($_GET['event_id']??0));$format=$_GET['format']??'csv';if($format==='csv'){header('Content-Type:text/csv; charset=utf-8');header('Content-Disposition:attachment; filename="export-ventes.csv"');$o=fopen('php://output','w');fputcsv($o,['Événement','Date','Heure','Produit','Quantité','Prix unitaire','Total','Note'],';');foreach($rows as $r)fputcsv($o,[$r['event_name'],$r['event_date'],$r['sold_at'],$r['product_name'],$r['quantity'],number_format($r['unit_price_cents']/100,2,',',''),number_format($r['total']/100,2,',',''),$r['note']],';');exit;}if($format==='excel'){header('Content-Type:application/vnd.ms-excel; charset=utf-8');header('Content-Disposition:attachment; filename="export-ventes.xls"');}\App\Core\View::render('pages/export',['rows'=>$rows,'format'=>$format]);}
}
