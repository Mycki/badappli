<?php
require_once __DIR__.'/../../Core/layout.php';
page_start('Événements',$user);
?>
<p class="card notice">Cliquez sur le nom d’un événement pour ouvrir directement la caisse tablette.</p><div class="split"><section class="card"><h2>Créer un événement</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())
?>
"><label>Nom<input name="name" required placeholder="Tournoi du club"></label><label>Date<input type="date" name="event_date" required value="<?=date('Y-m-d')
?>
"></label><label>Participants prévus<input type="number" min="0" name="participants_count" value="0"></label><label>Notes<textarea name="notes" rows="3"></textarea></label><button>Créer l’événement</button></form></section><section class="card"><h2>Événements</h2><?php
if(!$events):
?>
<p class="muted">Aucun événement créé.</p><?php
else:
?>
<div class="table-wrap"><table><thead><tr><th>Nom</th><th>Date</th><th>Participants</th><th>Accès caisse</th></tr></thead><tbody><?php
foreach($events as $ev):
?>
<tr><td><a class="event-link" href="event.php?id=<?=$ev['id']
?>
"><?=e($ev['name'])
?>
</a></td><td><?=e(date('d/m/Y',strtotime($ev['event_date'])))
?>
</td><td><?=e((string)$ev['participants_count'])
?>
</td><td><a class="button-link small-button" href="event.php?id=<?=$ev['id']
?>
">Ouvrir la caisse →</a></td></tr><?php
endforeach;
?>
</tbody></table></div><?php
endif;
?>
</section></div><?php
page_end();

