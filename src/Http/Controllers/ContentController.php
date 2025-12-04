<?php

namespace App\Http\Controllers;

use App\Content\FileDriver;

class ContentController
{
    private FileDriver $fileDriver;

    public function __construct()
    {
        $this->fileDriver = new FileDriver();
    }

    public function show(array $entryData, string $slug)
    {
        // Hydrate the Entry object
        $entry = $this->fileDriver->get($entryData['path'], $slug);

        // Render the view
        // In a real framework, we'd have a View service. Here we'll just include the file.
        // We extract variables so they are available in the view.
        extract(['entry' => $entry]);

        // Simple view rendering
        ob_start();
        require __DIR__ . '/../../../views/post.php';
        $content = ob_get_clean();

        require __DIR__ . '/../../../views/layout.php';
    }
}
