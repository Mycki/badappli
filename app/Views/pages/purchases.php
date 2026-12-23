<?php
require_once __DIR__.'/../../Core/layout.php';
page_start('Achats de stock',$user);
?>
<section class="card narrow"><h2>Enregistrer un achat</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())
?>
"><label>Événement<select name="event_id"><?php
foreach($events as $ev):
?>
<option value="<?=$ev['id']
?>
"><?=e($ev['name'])
?>
</option><?php
endforeach;
?>
</select></label><label>Article<select name="stock_item_id"><?php
foreach($items as $i):
?>
<option value="<?=$i['id']
?>
"><?=e($i['name'])
?>
 (<?=e($i['unit'])
?>
)</option><?php
endforeach;
?>
</select></label><label>Quantité achetée<input type="number" step="0.01" min="0.01" name="quantity" required></label><label>Note<input name="note" placeholder="Fournisseur, prix…"></label><button>Ajouter l’achat</button></form></section><?php
page_end();

