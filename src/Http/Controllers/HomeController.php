<?php

namespace App\Http\Controllers;

use App\Services\StacheService;

class HomeController
{
    private StacheService $stache;

    public function __construct(StacheService $stache)
    {
        $this->stache = $stache;
    }

    public function index()
    {
        $entries = $this->stache->load();

        // Sort by date desc
        uasort($entries, function ($a, $b) {
            $dateA = $a['metadata']['date'] ?? 0;
            $dateB = $b['metadata']['date'] ?? 0;
            return $dateB <=> $dateA;
        });

        // Render view
        extract(['entries' => $entries]);
        
        ob_start();
        require __DIR__ . '/../../../views/index.php';
        $content = ob_get_clean();

        // Pass a dummy entry for the layout title
        $entry = new \App\Content\Entry('Home', [], '', '');
        
        require __DIR__ . '/../../../views/layout.php';
    }
}
