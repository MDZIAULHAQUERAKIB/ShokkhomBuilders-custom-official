<?php

namespace Tangibledesign\Framework\Providers;

use Tangibledesign\Framework\Models\Field\Field;
use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Models\Term\CustomTerm;
use Tangibledesign\Framework\Models\Field\TaxonomyField;

class SaveFieldDependenciesServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        add_action(tdf_prefix().'/fields/updated', [$this, 'save']);
    }

    public function save(Field $field): void
    {
        if (!$field instanceof TaxonomyField || !$field->fieldDependency()) {
            return;
        }

        $fieldDependencies = $_POST[CustomTerm::FIELD_DEPENDENCIES] ?? [];
        if (!is_array($fieldDependencies)) {
            $fieldDependencies = [];
        }

        foreach ($field->getMainTerms() as $term) {
            /* @var CustomTerm $term */
            $dependencies = $this->normalizeDependencies($fieldDependencies[$term->getKey()] ?? []);
            if (empty($dependencies)) {
                $term->setFieldDependencies();

                continue;
            }

            $term->setFieldDependencies($dependencies);
        }
    }

    private function normalizeDependencies($dependencies): array
    {
        if (!is_array($dependencies)) {
            return [];
        }

        $dependencies = array_map(static function ($dependency) {
            return (int)$dependency;
        }, wp_unslash($dependencies));

        return array_values(array_filter($dependencies, static function ($dependency) {
            return !empty($dependency);
        }));
    }

}
