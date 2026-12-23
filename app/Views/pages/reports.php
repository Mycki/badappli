<?php
require_once __DIR__.'/../../Core/layout.php';
page_start('Rapports',$user);
?>
<section class="card"><form method="get" class="inline-form"><label>Événement<select name="event_id" onchange="this.form.submit()"><?php
foreach($events as $ev):
?>
<option value="<?=$ev['id']
?>
" <?=$eventId===$ev['id']?'selected':''
?>
><?=e($ev['name'])
?>
</option><?php
endforeach;
?>
</select></label></form><?php
if($eventId):
?>
<p><a href="export.php?event_id=<?=$eventId
?>
&format=csv">CSV</a> · <a href="export.php?event_id=<?=$eventId
?>
&format=excel">Excel</a> · <a href="export.php?event_id=<?=$eventId
?>
&format=print" target="_blank">Imprimer / PDF</a></p><?php
endif;
?>
</section><section class="grid stats"><article class="card stat"><span>Participants</span><strong><?=$participants
?>
</strong></article><article class="card stat"><span>Articles vendus</span><strong><?=$totalQty
?>
</strong><small><?=($participants?number_format($totalQty/$participants,2,',',' '):'—')
?>
 par participant</small></article><article class="card stat"><span>Total indicatif</span><strong><?=money((int)$totalCents)
?>
</strong></article></section><div class="split"><section class="card"><h2>Stock acheté</h2><div class="table-wrap"><table><thead><tr><th>Article</th><th>Quantité</th></tr></thead><tbody><?php
foreach($purchases as $r):
?>
<tr><td><?=e($r['name'])
?>
</td><td><?=e((string)$r['quantity'])
?>
 <?=e($r['unit'])
?>
</td></tr><?php
endforeach;
?>
</tbody></table></div><h2>Stock dépensé</h2><div class="table-wrap"><table><thead><tr><th>Article</th><th>Quantité</th></tr></thead><tbody><?php
foreach($spent as $r):
?>
<tr><td><?=e($r['name'])
?>
</td><td><?=e((string)$r['quantity'])
?>
 <?=e($r['unit'])
?>
</td></tr><?php
endforeach;
?>
</tbody></table></div></section><section class="card"><h2>Optimisation</h2><?php
foreach($suggestions as $s):
?>
<p class="notice"><?=e($s)
?>
</p><?php
endforeach;
?>
<h2>Affluence par heure</h2><?php
foreach($hours as $h):
?>
<div class="bar-row"><span><?=$h['hour']
?>
h</span><div class="bar" style="width:<?=min(100,(int)$h['quantity']*5)
?>
%"></div><b><?=$h['quantity']
?>
</b></div><?php
endforeach;
?>
</section></div><?php
page_end();

