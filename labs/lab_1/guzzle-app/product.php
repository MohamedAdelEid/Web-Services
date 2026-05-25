<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/api.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = getProductById($id);
$appName = 'GuzzleHttp';
$badgeVariant = 'guzzle';
$listPage = 'index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product ? e((string) $product['title']) : 'Product' ?> — <?= e($appName) ?></title>
    <?php require __DIR__ . '/../shared/tailwind.php'; ?>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <?php require __DIR__ . '/../shared/header.php'; ?>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="<?= e($listPage) ?>" class="mb-6 inline-flex items-center gap-1 font-medium text-violet-400 transition hover:text-violet-300">
            ← Back to products
        </a>

        <?php if ($product === null): ?>
            <div class="rounded-xl border border-red-500/50 bg-red-500/10 px-4 py-3 text-red-200">
                Product not found or could not be loaded from the API.
            </div>
        <?php else: ?>
            <?php
            $title = (string) ($product['title'] ?? '');
            $description = (string) ($product['description'] ?? '');
            $price = (float) ($product['price'] ?? 0);
            $discount = (float) ($product['discountPercentage'] ?? 0);
            $rating = (float) ($product['rating'] ?? 0);
            $stock = (int) ($product['stock'] ?? 0);
            $brand = (string) ($product['brand'] ?? '—');
            $category = (string) ($product['category'] ?? '—');
            $thumbnail = (string) ($product['thumbnail'] ?? '');
            $stockClass = $stock > 10 ? 'text-emerald-400' : 'text-red-400';
            ?>
            <div class="grid gap-8 rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-xl lg:grid-cols-2 lg:p-8">
                <div class="flex items-center justify-center rounded-xl bg-white p-8">
                    <img src="<?= e($thumbnail) ?>" alt="<?= e($title) ?>" class="max-h-80 w-full object-contain">
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white"><?= e($title) ?></h1>
                    <p class="mt-2 text-slate-400">
                        <span class="font-medium text-slate-300">Brand:</span> <?= e($brand) ?>
                        <span class="mx-2">|</span>
                        <span class="font-medium text-slate-300">Category:</span> <?= e($category) ?>
                    </p>
                    <p class="mt-4 leading-relaxed text-slate-300"><?= e($description) ?></p>
                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="rounded-lg border border-slate-700 bg-slate-950 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Price</p>
                            <p class="mt-1 text-xl font-bold text-emerald-400">$<?= number_format($price, 2) ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-700 bg-slate-950 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Discount</p>
                            <p class="mt-1 text-xl font-bold text-amber-400"><?= number_format($discount, 1) ?>%</p>
                        </div>
                        <div class="rounded-lg border border-slate-700 bg-slate-950 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rating</p>
                            <p class="mt-1 text-xl font-bold text-amber-400">★ <?= number_format($rating, 1) ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-700 bg-slate-950 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stock</p>
                            <p class="mt-1 text-xl font-bold <?= $stockClass ?>"><?= $stock ?> units</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
