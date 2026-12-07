<?php

namespace App\Http;

class ApiRequest
{
    private array $config;

    public function __construct()
    {
        $file = __DIR__ . '/../../config/api.php';
        $this->config = require (is_file($file) ? $file : __DIR__ . '/../../config/api.example.php');
    }

    public function get(string $endpoint, array $params = []): array
    {
        if (!$this->config['apiKey']) {
            throw new \RuntimeException('Az API-kulcs nincs beállítva.');
        }

        $url = rtrim($this->config['baseUrl'], '/') . $endpoint;
        if ($params) {
            $url .= '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        }
        $headers = [
            'Accept: application/json',
            'x-client-id: ' . $this->config['clientId'],
            'x-api-key: ' . $this->config['apiKey']
        ];
        if (!empty($this->config['origin'])) {
            $headers[] = 'Origin: ' . $this->config['origin'];
        }
        $context = stream_context_create(['http' => [
            'method' => 'GET',
            'header' => implode("\r\n", $headers),
            'timeout' => 10,
            'ignore_errors' => true,
            'follow_location' => 0
        ]]);
        $json = @file_get_contents($url, false, $context);
        $responseHeaders = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : ($http_response_header ?? []);
        $status = (int) explode(' ', $responseHeaders[0] ?? 'HTTP/1.1 0')[1];
        if ($json === false || $status === 0) {
            throw new \RuntimeException('Az API jelenleg nem érhető el.');
        }
        $data = json_decode($json, true);
        if ($status < 200 || $status >= 300) {
            $message = match ($status) {
                400 => 'Hibás keresési feltétel.',
                401 => 'Hibás API-azonosító vagy kulcs.',
                403 => 'Az API nem engedélyezi a hozzáférést.',
                404 => 'Nem található adat.',
                429 => 'Túl sok kérés. Próbáld újra később.',
                default => 'Hiba történt az API-hívás során.'
            };
            throw new \RuntimeException($message . ' (HTTP ' . $status . ')', $status);
        }
        if (!is_array($data)) {
            throw new \RuntimeException('Az API válasza nem megfelelő.');
        }
        return $data;
    }
}
