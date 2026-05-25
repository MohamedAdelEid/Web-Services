<?php

declare(strict_types=1);

$badgeClass = ($badgeVariant ?? 'curl') === 'guzzle'
    ? 'bg-violet-600'
    : 'bg-emerald-600';
?>
<header class="border-b border-slate-700 bg-gradient-to-r from-slate-800 to-slate-950">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-5 sm:px-6 lg:px-8">
        <h1 class="text-xl font-bold text-white sm:text-2xl">Product Catalog Dashboard</h1>
        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white <?= $badgeClass ?>">
            <?= e($appName ?? '') ?> Client
        </span>
    </div>
</header>
