<?php
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><title>Export des ventes</title><style>body{font:14px Arial;padding:25px}table{border-collapse:collapse;width:100%}th,td{border:1px solid #aaa;padding:7px;text-align:left}@media print{button{display:none}}</style></head><body><?php
if($format!=='excel'):
?>
<button onclick="window.print()">Imprimer / enregistrer en PDF</button><?php
endif;
?>
<h1>Export des ventes</h1><table><tr><th>Événement</th><th>Date</th><th>Heure</th><th>Produit</th><th>Quantité</th><th>Prix</th><th>Total</th></tr><?php
foreach($rows as $r):
?>
<tr><td><?=e($r['event_name'])
?>
</td><td><?=e($r['event_date'])
?>
</td><td><?=e($r['sold_at'])
?>
</td><td><?=e($r['product_name'])
?>
</td><td><?=$r['quantity']
?>
</td><td><?=money((int)$r['unit_price_cents'])
?>
</td><td><?=money((int)$r['total'])
?>
</td></tr><?php
endforeach;
?>
</table></body></html>
