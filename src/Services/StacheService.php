<?php

namespace App\Services;

use Spatie\YamlFrontMatter\YamlFrontMatter;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class StacheService
{
    private string $contentPath;
    private string $cachePath;

    public function __construct(string $contentPath, string $cachePath)
    {
        $this->contentPath = $contentPath;
        $this->cachePath = $cachePath;
    }

    public function rebuild(): void
    {
        $index = [];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($this->contentPath));

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'md') {
                $object = YamlFrontMatter::parse(file_get_contents($file->getPathname()));
                
                // Calculate slug relative to content path
                $relativePath = substr($file->getPathname(), strlen($this->contentPath));
                $slug = '/' . ltrim(str_replace('.md', '', $relativePath), '/');
                
                // Normalize slug (remove index if it exists, e.g. /blog/index -> /blog)
                if (basename($slug) === 'index') {
                    $slug = dirname($slug);
                    if ($slug === '.') {
                        $slug = '/';
                    }
                }

                $index[$slug] = [
                    'path' => $file->getPathname(),
                    'title' => $object->matter('title') ?? 'Untitled',
                    'metadata' => $object->matter(),
                ];
            }
        }

        // Atomic write
        $tmpPath = $this->cachePath . '.tmp';
        file_put_contents($tmpPath, '<?php return ' . var_export($index, true) . ';');
        rename($tmpPath, $this->cachePath);
    }

    public function load(): array
    {
        if (file_exists($this->cachePath)) {
            return require $this->cachePath;
        }
        
        // Self-healing: rebuild if missing
        $this->rebuild();
        return require $this->cachePath;
    }
}
