<?php

namespace App\Http;

use App\Services\StacheService;
use App\Http\Controllers\ContentController;

class Router
{
    private StacheService $stache;
    private array $staticRoutes = [];

    public function __construct(StacheService $stache)
    {
        $this->stache = $stache;
    }

    public function register(string $uri, callable $handler): void
    {
        $this->staticRoutes[$uri] = $handler;
    }

    public function dispatch(string $uri): void
    {
        // Strip query string
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // 1. Check Static Routes
        if (isset($this->staticRoutes[$uri])) {
            call_user_func($this->staticRoutes[$uri]);
            return;
        }

        // 2. Check Stache (Wildcard)
        $index = $this->stache->load();
        
        if (isset($index[$uri])) {
            $controller = new ContentController();
            $controller->show($index[$uri], $uri);
            return;
        }

        // 3. 404
        http_response_code(404);
        echo "404 Not Found";
    }
}
