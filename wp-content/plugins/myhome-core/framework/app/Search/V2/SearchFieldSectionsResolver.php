<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Search\SearchField;

class SearchFieldSectionsResolver
{
    /**
     * @param array<array{key:string,label:string,items?:array}> $definitions
     * @param callable(array): SearchField|false $fieldResolver
     * @return SearchFieldSection[]
     */
    public function resolve(array $definitions, callable $fieldResolver): array
    {
        $sections = [];

        foreach ($definitions as $definition) {
            $key = (string) ($definition['key'] ?? '');
            if ($key === '') {
                continue;
            }

            $items = [];
            foreach (($definition['items'] ?? []) as $itemData) {
                if (!is_array($itemData)) {
                    continue;
                }

                $field = $fieldResolver($itemData);
                if (!$field instanceof SearchField) {
                    continue;
                }

                $items[] = new SearchFieldSectionItem($field, $key);
            }

            $section = new SearchFieldSection(
                $key,
                (string) ($definition['label'] ?? $key),
                $items
            );

            if (!$section->isEmpty()) {
                $sections[] = $section;
            }
        }

        return $sections;
    }
}
