<?php
require_once __DIR__.'/../../Core/config.php';
session_destroy();
header('Location: login.php');
exit;

