<?php

use Tangibledesign\Framework\Search\Field\GroupedSearchField;
use Tangibledesign\Framework\Search\SearchField;

/* @var GroupedSearchField $mhSearchField */
global $mhSearchField, $mhMapSearchPortalTarget;

$mhGroupField = $mhSearchField;
$mhRenderGroupChild = static function (SearchField $mhChildField) use (&$mhSearchField) {
    $mhSearchField = $mhChildField;

    get_template_part(
        'templates/widgets/general/search/partials/fields/vertical/' . $mhSearchField->getType(),
        null,
        [
            'show_label' => true,
            'filters' => 'groupField.filters',
            'dependencies' => 'groupField.dependencies',
            'event_channel' => 'groupField.eventChannel',
            'use_fixed_dropdown' => true,
        ]
    );
};
?>
<mh-search-map-group-dropdown
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhGroupField)); ?>"
        v-bind:children="<?php echo htmlspecialchars(json_encode($mhGroupField->getSupportedChildren())); ?>"
        v-bind:filters="props.filters"
        v-bind:dependencies="props.dependencies"
        done-label="<?php echo esc_attr(tdf_string('done')); ?>"
>
    <div
            slot-scope="groupField"
            v-if="groupField.isVisible"
            class="myhome-map-range myhome-search-form-field myhome-search-form-field--group"
            v-bind:class="{
                'myhome-map-range--open': groupField.open
            }"
            v-bind="groupField.rootAttrs"
    >
        <button
                type="button"
                class="myhome-button myhome-map-range__trigger"
                v-bind:class="{
                    'myhome-map-range__trigger--active': groupField.hasCommittedSelection,
                    'myhome-map-range__trigger--open': groupField.open,
                }"
                v-bind:aria-expanded="groupField.open ? 'true' : 'false'"
                aria-haspopup="dialog"
                v-on:click.stop.prevent="groupField.toggleDropdown"
                v-bind="groupField.triggerAttrs"
        >
            <?php if ($mhGroupField->hasIcon()) :
                $mhIcon = $mhGroupField->getIcon();
                ?>
                <span class="myhome-map-group__icon myhome-icon" aria-hidden="true">
                    <?php if (isset($mhIcon['library']) && $mhIcon['library'] === 'svg' && !empty($mhIcon['value']['url'])) : ?>
                        <?php echo tdf_load_icon($mhIcon['value']['url']); ?>
                    <?php else : ?>
                        <i class="<?php echo esc_attr($mhIcon['value']); ?>"></i>
                    <?php endif; ?>
                </span>
            <?php endif; ?>

            <span class="myhome-map-range__label">{{ groupField.triggerLabel }}</span>

            <span class="myhome-map-range__controls">
                <span
                        v-if="groupField.hasCommittedSelection"
                        class="myhome-map-range__clear myhome-search-map-v2-endcap myhome-search-map-v2-clear"
                        v-on:click.stop.prevent="groupField.clearSelection"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                        <path d="M1 1L9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 1L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>

                <span v-else class="myhome-map-range__arrow myhome-search-map-v2-endcap myhome-search-map-v2-endcap--arrow" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5" viewBox="0 0 7 5" fill="none">
                        <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z" fill="currentColor"/>
                    </svg>
                </span>
            </span>
        </button>

        <portal v-if="groupField.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
            <div
                    v-cloak
                    class="myhome-map-range__dropdown myhome-map-range__dropdown--group"
                    v-bind:class="[
                        'myhome-map-range__dropdown--' + groupField.dropdownPlacement,
                        {
                            'myhome-map-range__dropdown--beds-baths': groupField.isBedsBathsPreset,
                        }
                    ]"
                    v-on:click.stop
                    v-bind:style="groupField.dropdownStyle"
                    v-bind="groupField.dropdownAttrs"
            >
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

                <div class="myhome-map-range__footer">
                    <div class="myhome-map-range__footer-actions myhome-search-map-v2-footer-actions">
                        <button
                                type="button"
                                class="myhome-button myhome-button--regular myhome-button--height-45 myhome-button-border-radius-selector myhome-map-range__footer-button myhome-map-range__footer-button--ghost myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--reset"
                                v-on:click.stop.prevent="groupField.clearSelection"
                        >
                            <?php echo esc_html(tdf_string('clear')); ?>
                        </button>

                        <button
                                type="button"
                                class="myhome-button myhome-button--primary-1 myhome-button--height-45 myhome-map-range__footer-button myhome-map-range__footer-button--primary myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--confirm"
                                v-on:click.stop.prevent="groupField.closeDropdown"
                        >
                            {{ groupField.doneLabel }}
                        </button>
                    </div>
                </div>
            </div>
        </portal>
    </div>
</mh-search-map-group-dropdown>
