<?php
declare(strict_types=1);

?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Installation · <?=e(APP_NAME)
?>
</title><link rel="stylesheet" href="assets/style.css"></head><body class="center"><main class="card narrow"><h1><?=e(APP_NAME)
?>
</h1><p class="muted">Création du premier compte administrateur</p><?php
if($message):
?>
<p class="error"><?=e($message)
?>
</p><?php
endif;
?>
<form method="post"><label>Email<input type="email" name="email" required autofocus></label><label>Mot de passe<input type="password" name="password" minlength="10" required></label><button>Créer le compte</button></form></main></body></html>
