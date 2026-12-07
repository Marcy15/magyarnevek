<?php

namespace App\Controllers;

use App\Http\ApiRequest;

class StatsController
{
    public function index(): string
    {
        $params = filters(['name', 'year', 'compare', 'sex', 'limit']);
        $params['limit'] = max(1, min(20, (int) ($params['limit'] ?? 20)));
        $rows = [];
        $error = '';
        $submitted = inputValue('submitted') === '1' || count($params) > 1;
        if ($submitted) {
            try {
                $response = (new ApiRequest())->get('/stats', $params);
                $rows = $response['data'] ?? [];
            } catch (\RuntimeException $exception) {
                $error = $exception->getMessage();
            }
        }
        $route = 'stats';
        $title = 'Névstatisztika';
        return render('Stats/IndexView', compact('params', 'rows', 'error', 'submitted', 'route', 'title'));
    }
}
