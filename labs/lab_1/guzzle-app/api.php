<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

const API_BASE = 'https://dummyjson.com';

function getHttpClient(): Client
{
    static $client = null;
    if ($client === null) {
        $client = new Client([
            'base_uri' => API_BASE . '/',
            'timeout' => 15,
            'headers' => ['Accept' => 'application/json'],
        ]);
    }
    return $client;
}

function fetchJson(string $path): ?array
{
    try {
        $response = getHttpClient()->get($path);
        $data = json_decode((string) $response->getBody(), true);
        return is_array($data) ? $data : null;
    } catch (GuzzleException) {
        return null;
    }
}

function getProducts(): array
{
    $data = fetchJson('products?limit=30');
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
    return fetchJson('products/' . $id);
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
