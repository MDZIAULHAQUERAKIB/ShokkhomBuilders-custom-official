<?php

namespace Tangibledesign\Framework\Search\V2;

use JsonSerializable;

class SearchFieldSection implements JsonSerializable
{
    private string $key;
    private string $label;

    /**
     * @var SearchFieldSectionItem[]
     */
    private array $items;

    /**
     * @param SearchFieldSectionItem[] $items
     */
    public function __construct(string $key, string $label, array $items = [])
    {
        $this->key = $key;
        $this->label = $label;
        $this->items = array_values(array_filter($items, static function ($item) {
            return $item instanceof SearchFieldSectionItem;
        }));
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @return SearchFieldSectionItem[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function jsonSerialize(): array
    {
        return [
            'key' => $this->getKey(),
            'label' => $this->getLabel(),
            'items' => array_map(static function (SearchFieldSectionItem $item) {
                return $item->jsonSerialize();
            }, $this->getItems()),
        ];
    }
}
