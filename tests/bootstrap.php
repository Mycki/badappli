<?php
declare(strict_types=1);

$testDatabase = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'badappli-tests-' . getmypid() . '.sqlite';
if (is_file($testDatabase)) unlink($testDatabase);
putenv('BUVETTE_DB_PATH=' . $testDatabase);
putenv('BUVETTE_SESSION_PATH=' . sys_get_temp_dir());

require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Models/Product.php';
require_once __DIR__ . '/../app/Models/Recipe.php';
require_once __DIR__ . '/../app/Models/Sale.php';
require_once __DIR__ . '/../app/Services/StockService.php';
require_once __DIR__ . '/../tests/TestCase.php';

init_database();
ensure_schema();

register_shutdown_function(static function () use ($testDatabase): void {
    // Windows peut conserver le fichier SQLite ouvert jusqu'à la fin du processus.
    // Le nettoyage est tenté sans polluer la sortie des tests si le verrou persiste.
    if (is_file($testDatabase)) @unlink($testDatabase);
});
