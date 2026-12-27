<?php

namespace Tangibledesign\Framework\Maps;

interface PlaceProviderInterface
{
    public function getId(): string;

    public function getLabel(): string;

    public function getVendor(): string;

    public function toArray(): array;
}
