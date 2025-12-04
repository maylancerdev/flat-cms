<?php

namespace App\Content;

use League\CommonMark\CommonMarkConverter;
use Spatie\YamlFrontMatter\YamlFrontMatter;
use Exception;

class FileDriver
{
    private CommonMarkConverter $converter;

    public function __construct()
    {
        $this->converter = new CommonMarkConverter();
    }

    public function get(string $path, string $slug): Entry
    {
        if (!file_exists($path)) {
            throw new Exception("File not found: {$path}");
        }

        $object = YamlFrontMatter::parse(file_get_contents($path));
        
        $htmlContent = $this->converter->convert($object->body());

        return new Entry(
            $object->matter('title') ?? 'Untitled',
            $object->matter(),
            $htmlContent,
            $slug
        );
    }
}
