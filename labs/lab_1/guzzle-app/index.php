<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/api.php';

$products = getProducts();
$appName = 'GuzzleHttp';
$badgeVariant = 'guzzle';
$detailPage = 'product.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog — <?= e($appName) ?></title>
    <?php require __DIR__ . '/../shared/tailwind.php'; ?>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <?php require __DIR__ . '/../shared/header.php'; ?>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-white">Products for Sale</h2>
        <p class="mt-1 text-slate-400">
            Data from <code class="rounded bg-slate-800 px-1.5 py-0.5 text-sm text-violet-300">https://dummyjson.com/products</code> via Guzzle HTTP
        </p>

        <?php if (empty($products)): ?>
            <div class="mt-6 rounded-xl border border-red-500/50 bg-red-500/10 px-4 py-3 text-red-200">
                Could not load products. Run <code class="text-red-100">composer install</code> in <code class="text-red-100">guzzle-app</code> and ensure internet access.
            </div>
        <?php else: ?>
            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <?php foreach ($products as $product): ?>
                    <?php
                    $id = (int) ($product['id'] ?? 0);
                    $title = (string) ($product['title'] ?? 'Untitled');
                    $description = (string) ($product['description'] ?? '');
                    $price = (float) ($product['price'] ?? 0);
                    $rating = (float) ($product['rating'] ?? 0);
                    $thumbnail = (string) ($product['thumbnail'] ?? '');
                    $link = $detailPage . '?id=' . $id;
                    ?>
                    <article class="group flex flex-col overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg transition hover:-translate-y-1 hover:border-violet-500 hover:shadow-violet-500/10">
                        <a href="<?= e($link) ?>" class="block aspect-square bg-white p-4">
                            <img
                                src="<?= e($thumbnail) ?>"
                                alt="<?= e($title) ?>"
                                loading="lazy"
                                class="h-full w-full object-contain transition group-hover:scale-105"
                            >
                        </a>
                        <div class="flex flex-1 flex-col gap-2 p-4">
                            <h3 class="line-clamp-2 text-base font-semibold">
                                <a href="<?= e($link) ?>" class="text-white transition hover:text-violet-400"><?= e($title) ?></a>
                            </h3>
                            <p class="line-clamp-2 text-sm text-slate-400"><?= e($description) ?></p>
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <span class="text-lg font-bold text-emerald-400">$<?= number_format($price, 2) ?></span>
                                <span class="text-sm font-medium text-amber-400">★ <?= number_format($rating, 1) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
