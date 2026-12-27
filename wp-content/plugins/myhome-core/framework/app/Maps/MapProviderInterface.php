<?php

namespace Tangibledesign\Framework\Maps;

interface MapProviderInterface
{
    public function getId(): string;

    public function getLabel(): string;

    public function getVendor(): string;

    public function toArray(): array;
}
