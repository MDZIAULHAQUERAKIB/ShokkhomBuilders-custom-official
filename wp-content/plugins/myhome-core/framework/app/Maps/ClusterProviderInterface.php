<?php

namespace Tangibledesign\Framework\Maps;

interface ClusterProviderInterface
{
    public function getId(): string;

    public function getLabel(): string;

    public function getVendor(): string;

    public function toArray(): array;
}
