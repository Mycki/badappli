<?php
declare(strict_types=1);
namespace App\Models;
require_once __DIR__ . '/../Core/db.php';
final class Auth
{
    public function findByEmail(string $email): ?array { $q=\db()->prepare('SELECT * FROM users WHERE email=?'); $q->execute([$email]); return $q->fetch() ?: null; }
    public function create(string $email,string $password): void { \db()->prepare('INSERT INTO users(email,password_hash)VALUES(?,?)')->execute([$email,password_hash($password,PASSWORD_DEFAULT)]); }
}
