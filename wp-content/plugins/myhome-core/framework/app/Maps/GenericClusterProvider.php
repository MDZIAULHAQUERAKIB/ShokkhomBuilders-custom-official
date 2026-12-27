<?php

namespace Tangibledesign\Framework\Maps;

class GenericClusterProvider implements ClusterProviderInterface
{
    private string $id;
    private string $label;
    private string $vendor;

    public function __construct(string $id, string $label, string $vendor)
    {
        $this->id = $id;
        $this->label = $label;
        $this->vendor = $vendor;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getVendor(): string
    {
        return $this->vendor;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'label' => $this->getLabel(),
            'vendor' => $this->getVendor(),
        ];
    }
}
