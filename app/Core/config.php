<?php
declare(strict_types=1);

const APP_NAME = 'Buvette Association';

define('PROJECT_ROOT', dirname(__DIR__, 2));
define('DB_PATH', getenv('BUVETTE_DB_PATH') ?: PROJECT_ROOT . '/data/buvette.sqlite');
define('PRODUCT_ASSET_PATH', PROJECT_ROOT . '/public/assets/products');

const COMFYUI_URL = 'http://127.0.0.1:8188';

const COMFYUI_CHECKPOINT = 'sd_xl_base_1.0.safetensors';

if (!is_dir(PROJECT_ROOT . '/data/sessions')) mkdir(PROJECT_ROOT . '/data/sessions', 0750, true);

session_save_path(PROJECT_ROOT . '/data/sessions');

if (session_status() !== PHP_SESSION_ACTIVE) session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']);

date_default_timezone_set('Europe/Paris');

