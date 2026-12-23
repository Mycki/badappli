<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$tests = [
    'produit actif/inactif' => static function (): void {
        $model = new App\Models\Product();
        $id = $model->create('Eau test', 'Boissons', 100);
        TestCase::assertSame(1, (int) db()->query('SELECT active FROM products WHERE id=' . $id)->fetchColumn(), 'Le produit doit être actif à la création');
        $model->setActive($id, false);
        TestCase::assertSame(0, (int) db()->query('SELECT active FROM products WHERE id=' . $id)->fetchColumn(), 'Le produit doit pouvoir être désactivé');
    },
    'recette au centième' => static function (): void {
        $product = (new App\Models\Product())->create('Sauce test', 'Cuisine', 50);
        db()->exec("INSERT INTO stock_items(name,unit,quantity,min_quantity) VALUES ('Sauce','litre',10,1)");
        $stock = (int) db()->lastInsertId();
        (new App\Models\Recipe())->save($product, $stock, 0.01);
        TestCase::assertSame(0.01, (float) db()->query('SELECT quantity FROM product_ingredients')->fetchColumn(), 'La recette doit conserver 0,01');
    },
    'vente et décrément du stock' => static function (): void {
        $product = (new App\Models\Product())->create('Croque test', 'Cuisine', 250);
        db()->exec("INSERT INTO stock_items(name,unit,quantity,min_quantity) VALUES ('Pain test','unité',5,1)");
        $stock = (int) db()->lastInsertId();
        (new App\Models\Recipe())->save($product, $stock, 2.5);
        db()->exec("INSERT INTO events(name,event_date) VALUES ('Tournoi test','2026-11-17')");
        $event = (int) db()->lastInsertId();
        (new App\Models\Sale())->save(null, $event, $product, 1, 250, '2026-11-17 10:00:00', '');
        TestCase::assertSame(2.5, (float) db()->query('SELECT quantity FROM stock_items WHERE id=' . $stock)->fetchColumn(), 'Le stock doit diminuer selon la recette');
    },
];

$passed = 0;
foreach ($tests as $name => $test) {
    try { $test(); echo "OK  $name\n"; $passed++; }
    catch (Throwable $exception) { echo "FAIL $name: {$exception->getMessage()}\n"; exit(1); }
}
echo "\n{$passed}/" . count($tests) . " tests réussis, " . TestCase::$assertions . " assertions.\n";
