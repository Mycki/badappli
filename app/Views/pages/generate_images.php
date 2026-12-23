<?php
declare(strict_types=1);

require_once __DIR__.'/../../Core/db.php';
init_database();
require_once __DIR__.'/../../Core/auth.php';
require_login();
set_time_limit(360);

function comfy_json(string $method,string $url,?string $body=null):array {
    $ch=curl_init(COMFYUI_URL.$url);
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_TIMEOUT=>20,CURLOPT_HTTPHEADER=>['Content-Type: application/json']]);
    if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);
    $raw=curl_exec($ch);
    $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
    $err=curl_error($ch);
    curl_close($ch);
    if($raw===false||$code<200||$code>=300)throw new RuntimeException('ComfyUI indisponible (HTTP '.$code.'). '.$err);
    $data=json_decode($raw,true);
    if(!is_array($data))throw new RuntimeException('Réponse ComfyUI invalide.');
    return $data;
}

function comfy_binary(string $url):string {
    $ch=curl_init(COMFYUI_URL.$url);
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>30]);
    $raw=curl_exec($ch);
    $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
    curl_close($ch);
    if($raw===false||$code<200||$code>=300)throw new RuntimeException('Image non récupérable.');
    return $raw;
}

function generate_product_image(string $name,string $category,string $ingredients):string {
    $subject=$name.($category?', category '.$category:'').($ingredients?', containing '.$ingredients:'');
    $positive='highly recognizable realistic professional product photo of '.$subject.', exact food appearance, single centered item, isolated on a clean light background, natural colors, soft studio lighting, sharp focus, horizontal 8:5 composition, detailed texture, no packaging, no text';
    $negative='wrong food, different dish, unrelated object, text, logo, watermark, people, hands, plate hiding the item, blurry, distorted, duplicate, cropped, dark background';
    $w=['1'=>['class_type'=>'CheckpointLoaderSimple','inputs'=>['ckpt_name'=>COMFYUI_CHECKPOINT]],'2'=>['class_type'=>'CLIPTextEncode','inputs'=>['text'=>$positive,'clip'=>['1',1]]],'3'=>['class_type'=>'CLIPTextEncode','inputs'=>['text'=>$negative,'clip'=>['1',1]]],'4'=>['class_type'=>'EmptyLatentImage','inputs'=>['width'=>768,'height'=>480,'batch_size'=>1]],'5'=>['class_type'=>'KSampler','inputs'=>['seed'=>random_int(1,PHP_INT_MAX),'steps'=>60,'cfg'=>7.5,'sampler_name'=>'dpmpp_2m','scheduler'=>'karras','denoise'=>1,'model'=>['1',0],'positive'=>['2',0],'negative'=>['3',0],'latent_image'=>['4',0]]],'6'=>['class_type'=>'VAEDecode','inputs'=>['samples'=>['5',0],'vae'=>['1',2]]],'7'=>['class_type'=>'SaveImage','inputs'=>['filename_prefix'=>'buvette_product','images'=>['6',0]]]];
    $q=comfy_json('POST','/prompt',json_encode(['prompt'=>$w]));
    $id=$q['prompt_id']??'';
    if(!$id)throw new RuntimeException('ComfyUI a refusé la génération.');
    for($i=0;
    $i<600;
    $i++) {
        usleep(500000);
        $h=comfy_json('GET','/history/'.rawurlencode($id));
        if(isset($h[$id]['status']['status_str'])&&$h[$id]['status']['status_str']==='error')throw new RuntimeException('Erreur dans le workflow ComfyUI.');
        foreach(($h[$id]['outputs']??[]) as $o)foreach(($o['images']??[]) as $im)return comfy_binary('/view?filename='.rawurlencode($im['filename']).'&subfolder='.rawurlencode($im['subfolder']??'').'&type='.rawurlencode($im['type']??'output'));
    }
    throw new RuntimeException('Délai dépassé après 5 minutes.');
}

$products=array_values(array_filter(db()->query("SELECT p.*,COALESCE(GROUP_CONCAT(si.name, ', '),'') ingredients FROM products p LEFT JOIN product_ingredients pi ON pi.product_id=p.id LEFT JOIN stock_items si ON si.id=pi.stock_item_id WHERE p.active=1 GROUP BY p.id ORDER BY p.name")->fetchAll(),fn($p)=>!is_file(PRODUCT_ASSET_PATH.'/'.$p['id'].'.jpg')));
$results=[];
if($_SERVER['REQUEST_METHOD']==='POST') {
    foreach($products as $p) {
        try {
            $dir=PRODUCT_ASSET_PATH;
            if(!is_dir($dir))mkdir($dir,0750,true);
            file_put_contents($dir.'/'.$p['id'].'.jpg',generate_product_image($p['name'],(string)$p['category'],(string)$p['ingredients']));
            $results[]=['name'=>$p['name'],'ok'=>true,'message'=>'Image native 768×480 générée.'];
        }
        catch(Throwable $e) {
            $results[]=['name'=>$p['name'],'ok'=>false,'message'=>$e->getMessage()];
            break;
        }
    }
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Images produits</title><link rel="stylesheet" href="assets/style.css"><style>.generator{max-width:720px;margin:40px auto}.result{padding:12px;border-radius:9px;margin:8px 0}.ok{background:#eaf8ed}.ko{background:#fff0ed}.button{background:#f1c400;color:#111;padding:12px 16px;border-radius:9px;font-weight:800;border:0;font-size:15px}</style></head><body><main class="generator card"><h1>Générer les images manquantes</h1><p>Format natif : 768×480 px, 60 étapes, délai maximal 5 minutes.</p><p><strong><?=count($products)
?>
</strong> produit(s) sans image.</p><?php
foreach($results as $r):
?>
<div class="result <?=$r['ok']?'ok':'ko'
?>
"><?=e($r['name'])
?>
 — <?=e($r['message'])
?>
</div><?php
endforeach;
?>
<form method="post"><button class="button" type="submit" <?=count($products)?'':'disabled'
?>
>Lancer la génération haute qualité</button></form><p><a href="products.php">Retour aux produits</a></p></main></body></html>
