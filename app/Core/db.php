<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    if (!is_dir(dirname(DB_PATH))) mkdir(dirname(DB_PATH),0750,true);
    $pdo=new PDO('sqlite:'.DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

function init_database(): void {
    db()->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT,email TEXT NOT NULL UNIQUE,password_hash TEXT NOT NULL,role TEXT NOT NULL DEFAULT 'admin',created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS events (id INTEGER PRIMARY KEY AUTOINCREMENT,name TEXT NOT NULL,event_date TEXT NOT NULL,notes TEXT,status TEXT NOT NULL DEFAULT 'open',created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS products (id INTEGER PRIMARY KEY AUTOINCREMENT,name TEXT NOT NULL,category TEXT,price_cents INTEGER NOT NULL DEFAULT 0,active INTEGER NOT NULL DEFAULT 1,created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS stock_items (id INTEGER PRIMARY KEY AUTOINCREMENT,name TEXT NOT NULL,unit TEXT NOT NULL DEFAULT 'unité',quantity REAL NOT NULL DEFAULT 0,min_quantity REAL NOT NULL DEFAULT 0,created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS stock_purchases (id INTEGER PRIMARY KEY AUTOINCREMENT,event_id INTEGER NOT NULL REFERENCES events(id) ON DELETE CASCADE,stock_item_id INTEGER NOT NULL REFERENCES stock_items(id),quantity REAL NOT NULL CHECK(quantity>0),purchased_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,note TEXT);
CREATE TABLE IF NOT EXISTS product_ingredients (product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,stock_item_id INTEGER NOT NULL REFERENCES stock_items(id) ON DELETE CASCADE,quantity REAL NOT NULL CHECK(quantity>0),PRIMARY KEY(product_id,stock_item_id));
CREATE TABLE IF NOT EXISTS event_product_prices (event_id INTEGER NOT NULL REFERENCES events(id) ON DELETE CASCADE,product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,price_cents INTEGER NOT NULL,PRIMARY KEY(event_id,product_id));
CREATE TABLE IF NOT EXISTS sales (id INTEGER PRIMARY KEY AUTOINCREMENT,event_id INTEGER NOT NULL REFERENCES events(id) ON DELETE CASCADE,product_id INTEGER NOT NULL REFERENCES products(id),quantity INTEGER NOT NULL CHECK(quantity>0),unit_price_cents INTEGER NOT NULL DEFAULT 0,sold_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,note TEXT);
CREATE INDEX IF NOT EXISTS idx_sales_event_time ON sales(event_id,sold_at);
CREATE INDEX IF NOT EXISTS idx_sales_product ON sales(product_id);
SQL);
}

function ensure_schema(): void {

    $columns = db()->query('PRAGMA table_info(events)')->fetchAll();

    $names = array_column($columns, 'name');

    if (!in_array('participants_count', $names, true)) db()->exec('ALTER TABLE events ADD COLUMN participants_count INTEGER NOT NULL DEFAULT 0');
}

function e(?string $value): string {
    return htmlspecialchars($value??'',ENT_QUOTES,'UTF-8');
}

function csrf_token(): string {
    return $_SESSION['csrf']??=bin2hex(random_bytes(24));
}

function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) {
        http_response_code(419);
        exit('Jeton de sécurité invalide.');
    }
}

function redirect(string $path): never {
    header('Location: '.$path);
    exit;
}

function money(int $cents): string {
    return number_format($cents/100,2,',',' ').' €';
}

