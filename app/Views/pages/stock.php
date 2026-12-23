<?php
require_once __DIR__.'/../../Core/layout.php';
page_start('Stock',$user);
?>
<style>.stock-alert-box{background:#fff0ed;border:2px solid #e04b3f;color:#a72d25;border-radius:14px;padding:18px;margin-bottom:20px}.stock-list{border-collapse:separate;border-spacing:0 7px}.stock-list td{border:0}.stock-list tr.stock-ok td{background:#eaf8ed}.stock-list tr.stock-low td{background:#fff0ed}.stock-list tr td:first-child{border-radius:10px 0 0 10px}.stock-list tr td:last-child{border-radius:0 10px 10px 0}.stock-actions{display:flex;gap:8px;align-items:center}.stock-actions form{margin:0}.danger{background:#c43d35!important}.edit-card{border:2px solid var(--accent);background:#fffdf1;margin-bottom:20px}.edit-grid{display:grid;grid-template-columns:1.4fr .8fr .8fr .8fr auto;gap:8px;align-items:end}.edit-grid label{margin:0}.small{font-size:12px;color:var(--muted)}@media(max-width:800px){.edit-grid{grid-template-columns:1fr 1fr}.edit-grid label:first-child{grid-column:span 2}}</style>
<?php
if($error):
?>
<p class="error"><?=e($error)
?>
</p><?php
endif;
?>
<?php
if($message):
?>
<p class="notice"><?=e($message)
?>
</p><?php
endif;
?>
<?php
if($alerts):
?>
<section class="stock-alert-box"><h2>⚠ Alertes stock</h2><ul><?php
foreach($alerts as $i):
?>
<li><strong><?=e($i['name'])
?>
</strong> : <?=e((string)$i['quantity'])
?>
 <?=e($i['unit'])
?>
 disponibles, seuil <?=e((string)$i['min_quantity'])
?>
.</li><?php
endforeach;
?>
</ul></section><?php
else:
?>
<section class="notice">✓ Aucun article sous son seuil.</section><?php
endif;
?>
<?php
if($editing):
?>
<section class="card edit-card"><h2>Modifier : <?=e($editing['name'])
?>
</h2><form method="post" class="edit-grid"><input type="hidden" name="csrf" value="<?=e(csrf_token())
?>
"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=$editing['id']
?>
"><label><span class="small">Nom</span><input name="name" value="<?=e($editing['name'])
?>
" required></label><label><span class="small">Unité</span><input name="unit" value="<?=e($editing['unit'])
?>
" required></label><label><span class="small">Disponible</span><input type="number" step="0.01" min="0" name="quantity" value="<?=e((string)$editing['quantity'])
?>
"></label><label><span class="small">Seuil</span><input type="number" step="0.01" min="0" name="min_quantity" value="<?=e((string)$editing['min_quantity'])
?>
"></label><div><button>Enregistrer</button> <a href="stock.php">Annuler</a></div></form></section><?php
endif;
?>
<div class="split"><section class="card"><h2>Ajouter un article</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())
?>
"><input type="hidden" name="action" value="item"><label>Nom<input name="name" required></label><label>Unité<input name="unit" value="unité" required></label><div class="form-row"><label>Quantité initiale<input type="number" step="0.01" min="0" name="quantity" value="0"></label><label>Seuil<input type="number" step="0.01" min="0" name="min_quantity" value="0"></label></div><button>Ajouter</button></form><p><a class="button-link" href="recipes.php">Gérer les recettes →</a></p></section><section class="card"><h2>Liste du stock</h2><?php
if(!$items):
?>
<p>Aucun article.</p><?php
else:
?>
<div class="table-wrap"><table class="stock-list"><thead><tr><th>Article</th><th>Unité</th><th>Disponible</th><th>Seuil</th><th>Statut</th><th>Actions</th></tr></thead><tbody><?php
foreach($items as $i):$low=(float)$i['quantity']<=(float)$i['min_quantity'];
?>
<tr class="<?=$low?'stock-low':'stock-ok'
?>
"><td><?=e($i['name'])
?>
</td><td><?=e($i['unit'])
?>
</td><td><?=e((string)$i['quantity'])
?>
</td><td><?=e((string)$i['min_quantity'])
?>
</td><td><?=$low?'⚠ À commander':'✓ OK'
?>
</td><td><div class="stock-actions"><a class="button-link small-button" href="stock.php?edit=<?=$i['id']
?>
">Modifier</a><form method="post" onsubmit="return confirm('Supprimer cet article ?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())
?>
"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$i['id']
?>
"><button class="danger">Supprimer</button></form></div></td></tr><?php
endforeach;
?>
</tbody></table></div><?php
endif;
?>
</section></div><?php
page_end();

