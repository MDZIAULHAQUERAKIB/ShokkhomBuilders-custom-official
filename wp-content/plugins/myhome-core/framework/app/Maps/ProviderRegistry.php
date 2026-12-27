<?php

namespace Tangibledesign\Framework\Maps;

class ProviderRegistry
{
    /**
     * @var ProviderDefinition[]
     */
    private array $definitions = [];

    public function __construct(array $definitions)
    {
        foreach ($definitions as $definition) {
            if (!$definition instanceof ProviderDefinition) {
                continue;
            }

            $this->definitions[$definition->getMode()] = $definition;
        }
    }

    public function all(): array
    {
        return $this->definitions;
    }

    public function has(string $mode): bool
    {
        return isset($this->definitions[$mode]);
    }

    public function get(string $mode): ?ProviderDefinition
    {
        return $this->definitions[$mode] ?? null;
    }

    public function toArray(): array
    {
        return array_map(static function (ProviderDefinition $definition) {
            return $definition->toArray();
        }, $this->definitions);
    }
}
