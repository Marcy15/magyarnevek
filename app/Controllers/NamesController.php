<?php

namespace App\Controllers;

use App\Http\ApiRequest;

class NamesController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index(): string
    {
        $params = filters(['firstLetter', 'sex', 'certificate', 'group', 'search', 'searchIn', 'limit']);
        return $this->listPage('names', $params);
    }

    public function search(): string
    {
        $params = filters(['q', 'sex', 'certificate', 'group', 'nameStart', 'nameEnd', 'descContains', 'vhLow', 'vhMixed', 'vhHigh', 'containVowels', 'containVowelsOnly', 'containConsonants', 'containConsonantsOnly', 'syllableMin', 'syllableMax', 'namedayFrom', 'namedayTo', 'limit']);
        return $this->listPage('search', $params);
    }

    private function listPage(string $route, array $params): string
    {
        $hasFilter = count(array_diff_key($params, ['limit' => true])) > 0;
        $params['limit'] = max(1, min(20, (int) ($params['limit'] ?? 20)));
        $page = max(1, (int) inputValue('page'));
        $key = hash('sha256', $route . json_encode($params));
        $tokens = $_SESSION['tokens'][$key] ?? [1 => ''];
        if (!isset($tokens[$page])) {
            $page = 1;
        }
        $rows = [];
        $next = false;
        $error = '';
        $submitted = $route === 'names' || $hasFilter;
        if ($submitted) {
            $query = $params + ['fields' => '*'];
            if ($page > 1) {
                $query['pageToken'] = $tokens[$page];
            }
            try {
                $response = $this->api->get('/' . $route, $query);
                $rows = $response['data'] ?? [];
                $next = !empty($response['nextPageToken']);
                if ($next) {
                    $tokens[$page + 1] = $response['nextPageToken'];
                } else {
                    unset($tokens[$page + 1]);
                }
                $_SESSION['tokens'][$key] = $tokens;
            } catch (\RuntimeException $exception) {
                $error = $exception->getMessage();
            }
        } elseif (inputValue('submitted') === '1') {
            $error = 'Adj meg legalább egy keresési feltételt.';
        }
        $title = $route === 'names' ? 'Keresztnevek' : 'Részletes keresés';
        return render('Names/IndexView', compact('route', 'params', 'page', 'rows', 'next', 'error', 'submitted', 'title'));
    }

    public function show(): string
    {
        $name = inputValue('name');
        $title = $name !== '' ? $name : 'Név keresése';
        $route = 'names';
        $data = [];
        $days = [];
        $forms = [];
        $error = '';
        $daysError = '';
        $formsError = '';
        if ($name === '') {
            $error = 'Adj meg egy nevet.';
        } else {
            try {
                $data = $this->api->get('/names/' . rawurlencode($name), ['fields' => '*']);
            } catch (\RuntimeException $exception) {
                $error = $exception->getMessage();
            }
            if (!$error) {
                $name = $data['name'] ?? $name;
                $title = $name;
                try {
                    $days = $this->api->get('/namedays/' . rawurlencode($name));
                } catch (\RuntimeException $exception) {
                    $daysError = $exception->getMessage();
                }
                try {
                    $forms = $this->api->get('/name-forms/' . rawurlencode($name));
                } catch (\RuntimeException $exception) {
                    $formsError = $exception->getMessage();
                }
            }
        }
        $backRoute = inputValue('from') === 'search' ? 'search' : (inputValue('from') === 'stats' ? 'stats' : 'names');
        $backParams = filters(['firstLetter', 'sex', 'certificate', 'group', 'search', 'searchIn', 'limit', 'q', 'nameStart', 'nameEnd', 'descContains', 'vhLow', 'vhMixed', 'vhHigh', 'containVowels', 'containVowelsOnly', 'containConsonants', 'containConsonantsOnly', 'syllableMin', 'syllableMax', 'namedayFrom', 'namedayTo', 'page', 'year', 'compare', 'statsName']);
        if ($backRoute === 'stats') {
            $backParams['submitted'] = 1;
        }
        if (isset($backParams['statsName'])) {
            $backParams['name'] = $backParams['statsName'];
            unset($backParams['statsName']);
        }
        return render('Names/ShowView', compact('name', 'title', 'route', 'data', 'days', 'forms', 'error', 'daysError', 'formsError', 'backRoute', 'backParams'));
    }
}
