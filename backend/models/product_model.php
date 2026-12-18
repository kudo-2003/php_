<?php
require_once __DIR__ . '/../config/database.php';

class product {
    public static function all(): array {
        return readProducts();
    }

    public static function find(int $id): ?array {
        foreach (self::all() as $p) {
            if ((int)$p['id'] === $id) return $p;
        }
        return null;
    }

    public static function create(array $data): array {
        $products = self::all();
        $newId = empty($products) ? 1 : max(array_column($products, 'id')) + 1;
        $p = [
            'id'          => $newId,
            'name'        => $data['name'] ?? '',
            'price'       => (float)($data['price'] ?? 0),
            'quantity'    => (int)($data['quantity'] ?? 0),
            'description' => $data['description'] ?? '',
            'created_at'  => date('Y-m-d H:i:s'),
        ];
        $products[] = $p;
        writeProducts($products);
        return $p;
    }

    public static function update(int $id, array $data): ?array {
        $products = self::all();
        foreach ($products as &$p) {
            if ((int)$p['id'] === $id) {
                $p['name']        = $data['name'] ?? $p['name'];
                $p['price']       = (float)($data['price'] ?? $p['price']);
                $p['quantity']    = (int)($data['quantity'] ?? $p['quantity']);
                $p['description'] = $data['description'] ?? $p['description'];
                $p['updated_at']  = date('Y-m-d H:i:s');
                writeProducts($products);
                return $p;
            }
        }
        return null;
    }

    public static function delete(int $id): bool {
        $products = self::all();
        $filtered = array_values(array_filter($products, fn($p) => (int)$p['id'] !== $id));
        if (count($filtered) === count($products)) return false;
        writeProducts($filtered);
        return true;
    }
}