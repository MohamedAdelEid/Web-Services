<?php

declare(strict_types=1);

const API_BASE = 'https://dummyjson.com';

function fetchJson(string $url): ?array
{

    $ch = curl_init($url);
    if ($ch === false) {
        return null;
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return null;
    }

    $data = json_decode($response, true);
    if (!is_array($data)) {
        return null;
    }

    return $data;
}

function getProducts(): array
{
    $data = fetchJson(API_BASE . '/products?limit=30');
    if ($data === null || !isset($data['products']) || !is_array($data['products'])) {
        return [];
    }
    return $data['products'];
}

function getProductById(int $id): ?array
{
    if ($id <= 0) {
        return null;
    }
    return fetchJson(API_BASE . '/products/' . $id);
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
