<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../Core/db.php';

final class Product
{
    public function all(): array
    {
        return \db()->query('SELECT * FROM products ORDER BY active DESC,name')->fetchAll();
    }

    public function create(string $name, string $category, int $priceCents): int
    {
        $query = \db()->prepare('INSERT INTO products(name,category,price_cents)VALUES(?,?,?)');
        $query->execute([$name, $category, $priceCents]);
        return (int) \db()->lastInsertId();
    }

    public function setActive(int $id, bool $active): void
    {
        \db()->prepare('UPDATE products SET active=? WHERE id=?')->execute([$active ? 1 : 0, $id]);
    }

    public function saveImage(int $id, array $file): void
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new \RuntimeException('Image non reçue.');
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) throw new \RuntimeException('Image limitée à 5 Mo.');
        $info = getimagesize($file['tmp_name']);
        if (!$info || !in_array($info['mime'], ['image/jpeg','image/png','image/webp'], true)) throw new \RuntimeException('Formats acceptés : JPG, PNG ou WebP.');
        $source = imagecreatefromstring(file_get_contents($file['tmp_name']));
        if (!$source) throw new \RuntimeException('Image invalide.');
        if (!is_dir(PRODUCT_ASSET_PATH)) mkdir(PRODUCT_ASSET_PATH, 0750, true);
        $size = 400; $output = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($output, 255, 255, 255); imagefill($output, 0, 0, $white);
        $width = imagesx($source); $height = imagesy($source); $scale = min($size / $width, $size / $height);
        $newWidth = (int) ($width * $scale); $newHeight = (int) ($height * $scale);
        imagecopyresampled($output, $source, (int)(($size-$newWidth)/2), (int)(($size-$newHeight)/2), 0, 0, $newWidth, $newHeight, $width, $height);
        imagejpeg($output, PRODUCT_ASSET_PATH . '/' . $id . '.jpg', 88);
        imagedestroy($source); imagedestroy($output);
    }
}
