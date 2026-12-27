<?php

namespace Tangibledesign\Framework\Search\V2;

use JsonSerializable;
use Tangibledesign\Framework\Search\SearchField;

class SearchFieldSectionItem implements JsonSerializable
{
    private SearchField $field;
    private string $section;

    public function __construct(SearchField $field, string $section)
    {
        $this->field = $field;
        $this->section = $section;
    }

    public function getField(): SearchField
    {
        return $this->field;
    }

    public function getSection(): string
    {
        return $this->section;
    }

    public function jsonSerialize(): array
    {
        return [
            'section' => $this->getSection(),
            'field' => $this->getField()->jsonSerialize(),
        ];
    }
}
