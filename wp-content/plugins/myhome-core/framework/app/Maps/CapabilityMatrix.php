<?php

namespace Tangibledesign\Framework\Maps;

class CapabilityMatrix
{
    private array $capabilities;

    public function __construct(array $capabilities)
    {
        $this->capabilities = array_map(static function ($value) {
            return (bool)$value;
        }, $capabilities);
    }

    public function supports(string $capability): bool
    {
        return !empty($this->capabilities[$capability]);
    }

    public function isV2Capable(): bool
    {
        return $this->supports('v2_capable');
    }

    public function requiresAttribution(): bool
    {
        return $this->supports('requires_attribution');
    }

    public function hasGoogleDependency(): bool
    {
        return $this->supports('google_dependency');
    }

    public function supportsGoogleStyling(): bool
    {
        return $this->supports('google_styling');
    }

    public function toArray(): array
    {
        return $this->capabilities;
    }
}
