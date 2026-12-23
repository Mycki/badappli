<?php
require_once __DIR__.'/../../Core/layout.php';
page_start('Saisir les ventes',$user);
if($error):
?>
<p class="error"><?=e($error)
?>
</p><?php
endif;
?>
<div class="split"><section class="card"><h2><?=$edit?'Modifier':'Nouvelle'
?>
 vente</h2><?php
if(!$events||!$products):
?>
<p class="muted">Créez au moins un événement ouvert et un produit avant de saisir une vente.</p><?php
else:
?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())
?>
"><input type="hidden" name="sale_id" value="<?=e((string)($edit['id']??''))
?>
"><label>Événement<select name="event_id"><?php
foreach($events as $ev):
?>
<option value="<?=$ev['id']
?>
" <?=((int)($edit['event_id']??0)===$ev['id'])?'selected':''
?>
><?=e($ev['name'])
?>
</option><?php
endforeach;
?>
</select></label><label>Produit<select name="product_id"><?php
foreach($products as $p):
?>
<option value="<?=$p['id']
?>
" <?=((int)($edit['product_id']??0)===$p['id'])?'selected':''
?>
><?=e($p['name'])
?>
</option><?php
endforeach;
?>
</select></label><div class="form-row"><label>Quantité<input type="number" min="1" name="quantity" value="<?=e((string)($edit['quantity']??1))
?>
" required></label><label>Prix appliqué (€)<input type="number" step="0.01" min="0" name="unit_price" value="<?=number_format((($edit['unit_price_cents']??($products[0]['price_cents']??0))/100),2,'.','')
?>
" required></label></div><label>Heure<input type="datetime-local" name="sold_at" value="<?=date('Y-m-d\TH:i',strtotime($edit['sold_at']??'now'))
?>
" required></label><label>Note facultative<input name="note" value="<?=e($edit['note']??'')
?>
"></label><button><?=$edit?'Enregistrer les modifications':'Enregistrer la vente'
?>
</button> <?php
if($edit):
?>
<a href="sales.php">Annuler</a><?php
endif;
?>
</form><?php
endif;
?>
</section><section class="card"><h2>Dernières ventes</h2><?php
if(!$recent):
?>
<p class="muted">Aucune vente enregistrée.</p><?php
else:
?>
<div class="table-wrap"><table><thead><tr><th>Heure</th><th>Événement</th><th>Produit</th><th>Qté</th><th>Actions</th></tr></thead><tbody><?php
foreach($recent as $s):
?>
<tr><td><?=e(date('d/m H:i',strtotime($s['sold_at'])))
?>
</td><td><?=e($s['event_name'])
?>
</td><td><?=e($s['product_name'])
?>
</td><td><?=$s['quantity']
?>
</td><td><a href="sales.php?edit=<?=$s['id']
?>
">Modifier</a> · <a href="sales.php?delete=<?=$s['id']
?>
" onclick="return confirm('Supprimer cette vente ?')">Supprimer</a></td></tr><?php
endforeach;
?>
</tbody></table></div><?php
endif;
?>
</section></div><?php
page_end();

