<?php

namespace Tangibledesign\Framework\Maps;

class AssetManifest
{
    private string $surface;
    private array $scripts;
    private array $styles;
    private bool $compatibilityOnly;
    private bool $requiresGoogleFallback;
    private array $meta;

    public function __construct(
        string $surface,
        array $scripts = [],
        array $styles = [],
        bool $compatibilityOnly = false,
        bool $requiresGoogleFallback = false,
        array $meta = []
    ) {
        $this->surface = $surface;
        $this->scripts = array_values($scripts);
        $this->styles = array_values($styles);
        $this->compatibilityOnly = $compatibilityOnly;
        $this->requiresGoogleFallback = $requiresGoogleFallback;
        $this->meta = $meta;
    }

    public function getSurface(): string
    {
        return $this->surface;
    }

    public function getScripts(): array
    {
        return $this->scripts;
    }

    public function getStyles(): array
    {
        return $this->styles;
    }

    public function isCompatibilityOnly(): bool
    {
        return $this->compatibilityOnly;
    }

    public function requiresGoogleFallback(): bool
    {
        return $this->requiresGoogleFallback;
    }

    public function getMeta(): array
    {
        return $this->meta;
    }

    public function toArray(): array
    {
        return [
            'surface' => $this->getSurface(),
            'scripts' => $this->getScripts(),
            'styles' => $this->getStyles(),
            'compatibilityOnly' => $this->isCompatibilityOnly(),
            'requiresGoogleFallback' => $this->requiresGoogleFallback(),
            'meta' => $this->getMeta(),
        ];
    }
}
