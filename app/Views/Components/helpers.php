<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function inputValue(string $key): string
{
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

function filters(array $keys): array
{
    $result = [];
    foreach ($keys as $key) {
        $value = inputValue($key);
        if ($value !== '') {
            $result[$key] = $value;
        }
    }
    return $result;
}

function linkTo(string $route, array $params = []): string
{
    return 'index.php?' . http_build_query(['route' => $route] + $params, '', '&', PHP_QUERY_RFC3986);
}

function sexLabel($value): string
{
    return match ((string) $value) {
        '1' => 'Férfi', '2' => 'Női', '3' => 'Uniszex', default => '–'
    };
}

function certificateLabel($value): string
{
    return match (true) {
        $value === true || $value === 1 || $value === 'true' || $value === '1' => 'Igen',
        $value === false || $value === 0 || $value === 'false' || $value === '0' => 'Nem',
        default => '–'
    };
}

function render(string $view, array $data = []): string
{
    extract($data);
    ob_start();
    require __DIR__ . '/../' . $view . '.php';
    $content = ob_get_clean();
    ob_start();
    require __DIR__ . '/../Layout/LayoutView.php';
    return ob_get_clean();
}

function selected(string $key, $value): string
{
    return inputValue($key) === (string) $value ? 'selected' : '';
}

function checked(string $key): string
{
    return inputValue($key) === 'true' ? 'checked' : '';
}
