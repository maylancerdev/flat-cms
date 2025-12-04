<?php

namespace App\Content;

class Entry
{
    private string $title;
    private array $metadata;
    private string $content;
    private string $slug;

    public function __construct(string $title, array $metadata, string $content, string $slug)
    {
        $this->title = $title;
        $this->metadata = $metadata;
        $this->content = $content;
        $this->slug = $slug;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getMeta(string $key, $default = null)
    {
        return $this->metadata[$key] ?? $default;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'metadata' => $this->metadata,
            'content' => $this->content,
            'slug' => $this->slug,
        ];
    }
}
