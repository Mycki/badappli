<?php
declare(strict_types=1);
namespace App\Controllers;
require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Auth.php';
final class AuthController
{
    public function login(): void { \init_database(); $error=null; $model=new \App\Models\Auth(); if($_SERVER['REQUEST_METHOD']==='POST'){ $u=$model->findByEmail(trim((string)$_POST['email'])); if($u&&password_verify((string)$_POST['password'],$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];\redirect('dashboard.php');} $error='Identifiants incorrects.';} \App\Core\View::render('pages/login',['error'=>$error]); }
    public function setup(): void { \init_database(); $message=null; if($_SERVER['REQUEST_METHOD']==='POST'){ $email=trim((string)$_POST['email']);$password=(string)$_POST['password']; if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10)$message='Utilisez un email valide et un mot de passe de 10 caractères minimum.'; else try{(new \App\Models\Auth())->create($email,$password);\redirect('login.php');}catch(\PDOException $e){$message='Ce compte existe déjà.';}} \App\Core\View::render('pages/setup',['message'=>$message]); }
}
