<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function current_user(): ?array {
    if(empty($_SESSION['user_id']))return null;
    $s=db()->prepare('SELECT id,email,role FROM users WHERE id=?');
    $s->execute([$_SESSION['user_id']]);
    return $s->fetch()?:null;
}

function require_login(): array {
    $u=current_user();
    if(!$u)redirect('login.php');
    return $u;
}

