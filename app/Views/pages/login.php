<?php
declare(strict_types=1);

?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Connexion · <?=e(APP_NAME)
?>
</title><link rel="stylesheet" href="assets/style.css"></head><body class="center"><main class="card narrow"><div class="brand">🍻</div><h1><?=e(APP_NAME)
?>
</h1><p class="muted">Gestion simple des journées de buvette</p><?php
if($error):
?>
<p class="error"><?=e($error)
?>
</p><?php
endif;
?>
<form method="post"><label>Email<input type="email" name="email" required autofocus></label><label>Mot de passe<input type="password" name="password" required></label><button>Se connecter</button></form><p class="muted small">Première installation ? <a href="setup.php">Créer le compte administrateur</a></p></main></body></html>
