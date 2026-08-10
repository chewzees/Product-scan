<?php
declare(strict_types=1);

function history_path(): string
{
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    return $dir . '/history.json';
}

function load_history(): array
{
    $path = history_path();
    if (!is_file($path)) {
        return [];
    }
    $raw = file_get_contents($path);
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

function save_history_item(array $item): void
{
    $history = load_history();
    array_unshift($history, $item);
    $history = array_slice($history, 0, 50);
    file_put_contents(history_path(), json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function lookup_barcode(string $barcode): array
{
    $barcode = preg_replace('/\D+/', '', $barcode) ?? '';
    if ($barcode === '') {
        return ['ok' => false, 'error' => 'Enter a valid barcode number.'];
    }

    $url = 'https://world.openfoodfacts.org/api/v2/product/' . rawurlencode($barcode) . '.json';
    $json = false;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_USERAGENT => 'ProductScan/1.0 (local demo)',
        ]);
        $json = curl_exec($ch);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'timeout' => 8,
                'header' => "User-Agent: ProductScan/1.0 (local demo)\r\n",
            ],
        ]);
        $json = @file_get_contents($url, false, $context);
    }

    if ($json === false) {
        return fallback_product($barcode, 'Could not reach product database. Showing local stub.');
    }

    $data = json_decode($json, true);
    if (!is_array($data) || ($data['status'] ?? 0) !== 1) {
        return fallback_product($barcode, 'Product not found in Open Food Facts. Showing local stub.');
    }

    $p = $data['product'] ?? [];
    $product = [
        'barcode' => $barcode,
        'name' => $p['product_name'] ?: ($p['generic_name'] ?: 'Unknown product'),
        'brand' => $p['brands'] ?? '—',
        'quantity' => $p['quantity'] ?? '—',
        'categories' => $p['categories'] ?? '—',
        'image' => $p['image_front_small_url'] ?? ($p['image_url'] ?? ''),
        'source' => 'Open Food Facts',
    ];

    save_history_item([
        'barcode' => $product['barcode'],
        'name' => $product['name'],
        'scanned_at' => date('Y-m-d H:i:s'),
    ]);

    return ['ok' => true, 'product' => $product];
}

function fallback_product(string $barcode, string $note): array
{
    $catalog = [
        '8901030065402' => ['name' => 'Sample Tea Blend', 'brand' => 'Local Demo', 'quantity' => '250 g'],
        '3017620422003' => ['name' => 'Nutella', 'brand' => 'Ferrero', 'quantity' => '400 g'],
        '5449000000996' => ['name' => 'Coca-Cola', 'brand' => 'Coca-Cola', 'quantity' => '330 ml'],
    ];

    $hit = $catalog[$barcode] ?? [
        'name' => 'Unknown Product #' . substr($barcode, -4),
        'brand' => 'Unlisted',
        'quantity' => '—',
    ];

    $product = [
        'barcode' => $barcode,
        'name' => $hit['name'],
        'brand' => $hit['brand'],
        'quantity' => $hit['quantity'],
        'categories' => 'Demo catalog',
        'image' => '',
        'source' => 'Local fallback',
        'note' => $note,
    ];

    save_history_item([
        'barcode' => $product['barcode'],
        'name' => $product['name'],
        'scanned_at' => date('Y-m-d H:i:s'),
    ]);

    return ['ok' => true, 'product' => $product];
}
