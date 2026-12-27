<?php

namespace Tangibledesign\Framework\Search\Field;

use Tangibledesign\Framework\Search\SearchField;

class GroupedSearchField extends SearchField
{
    public const TYPE = 'group';

    /**
     * @var SearchField[]
     */
    private array $children;

    /**
     * @param SearchField[] $children
     */
    public function __construct(array $config, array $children)
    {
        $this->config = $config;
        $this->children = array_values(array_filter($children, static function ($child) {
            return $child instanceof SearchField;
        }));
    }

    public function getName(): string
    {
        if (!empty($this->config['group_label'])) {
            return (string) $this->config['group_label'];
        }

        $names = array_map(static function (SearchField $child) {
            return $child->getName();
        }, $this->children);

        return implode(' & ', array_filter($names));
    }

    public function getKey(): string
    {
        if (!empty($this->config['_id'])) {
            return 'group_' . $this->config['_id'];
        }

        $childKeys = array_map(static function (SearchField $child) {
            return $child->getKey();
        }, $this->children);

        return 'group_' . md5(implode('|', $childKeys) . '|' . $this->getName());
    }

    public function getType(): string
    {
        return self::TYPE;
    }

    /**
     * @return SearchField[]
     */
    public function getChildren(): array
    {
        return $this->children;
    }

    /**
     * @return string[]
     */
    public static function getSupportedChildTypes(): array
    {
        return [
            NumberSearchField::TYPE,
            PriceSearchField::TYPE,
            SalarySearchField::TYPE,
        ];
    }

    public static function supportsChild(SearchField $field): bool
    {
        return in_array($field->getType(), self::getSupportedChildTypes(), true);
    }

    /**
     * @return SearchField[]
     */
    public function getSupportedChildren(): array
    {
        return array_values(array_filter($this->children, static function (SearchField $child) {
            return self::supportsChild($child);
        }));
    }

    public function jsonSerialize(): array
    {
        $publicConfig = $this->getPublicConfig();

        return parent::jsonSerialize() + [
            'type' => $this->getType(),
            'name' => $this->getName(),
            'label' => $this->getName(),
            'icon' => $this->getIcon(),
            'config' => $publicConfig,
            'children' => array_map(static function (SearchField $child) {
                return $child->jsonSerialize();
            }, $this->getSupportedChildren()),
        ];
    }

    private function getPublicConfig(): array
    {
        $config = [];

        if (!empty($this->config['preset'])) {
            $config['preset'] = (string) $this->config['preset'];
        }

        if (!empty($this->config['bed_label'])) {
            $config['bedLabel'] = (string) $this->config['bed_label'];
        }

        if (!empty($this->config['bath_label'])) {
            $config['bathLabel'] = (string) $this->config['bath_label'];
        }

        return $config;
    }
}
