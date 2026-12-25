<?php

use Tangibledesign\Framework\Search\Field\GroupedSearchField;
use Tangibledesign\Framework\Search\SearchField;

/* @var GroupedSearchField $mhSearchField */
global $mhSearchField;

$mhGroupField = $mhSearchField;
$mhFiltersExpression = $args['filters'] ?? 'props.filters';
$mhDependenciesExpression = $args['dependencies'] ?? 'props.dependencies';
$mhEventChannelExpression = $args['event_channel'] ?? 'props.eventChannel';
$mhRenderGroupChild = static function (SearchField $mhChildField) use (&$mhSearchField, $mhFiltersExpression, $mhDependenciesExpression, $mhEventChannelExpression) {
    $mhSearchField = $mhChildField;

    get_template_part(
        'templates/widgets/general/search/partials/fields/vertical/' . $mhSearchField->getType(),
        null,
        [
            'show_label' => true,
            'filters' => $mhFiltersExpression,
            'dependencies' => $mhDependenciesExpression,
            'event_channel' => $mhEventChannelExpression,
            'use_fixed_dropdown' => true,
        ]
    );
};
?>
<mh-search-map-group-dropdown
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhGroupField)); ?>"
        v-bind:children="<?php echo htmlspecialchars(json_encode($mhGroupField->getSupportedChildren())); ?>"
        v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
        v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
        done-label="<?php echo esc_attr(tdf_string('done')); ?>"
>
    <div
            slot-scope="groupField"
            v-if="groupField.isVisible"
            class="myhome-search-panel myhome-search-form-field myhome-search-form-field--group myhome-map-group myhome-map-group--inline"
            v-bind:class="{'myhome-map-group--beds-baths': groupField.isBedsBathsPreset}"
    >
        <div class="myhome-search-panel__content">
            <div class="myhome-map-group__body">
                <?php foreach ($mhGroupField->getSupportedChildren() as $mhChildField) : ?>
                    <div
                            v-if="groupField.isChildVisible(<?php echo esc_attr($mhChildField->getId()); ?>)"
                            class="myhome-map-group__section"
                    >
                        <?php $mhRenderGroupChild($mhChildField); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</mh-search-map-group-dropdown>
