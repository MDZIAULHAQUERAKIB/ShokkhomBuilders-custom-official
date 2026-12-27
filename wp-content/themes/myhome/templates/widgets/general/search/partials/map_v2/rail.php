<?php

use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2TemplateContext;

/* @var SearchMapV2TemplateContext $mhContext */
global $mhMapSearchPortalTarget;
$mhContext = $args['context'];
$mhRenderField = $args['render_field'];
$mhHasMoreFilters = $mhContext->hasMoreFilters();
$mhHasDrawerFields = $mhContext->hasNonLocationTopBarItems() || $mhHasMoreFilters;
?>
<div class="myhome-search-map-v2-rail" data-mh-search-map-v2-sticky-rail="true">
    <div class="myhome-search-map-v2-rail__inner">
        <div class="myhome-search-map-v2-rail__scroller">
            <?php if (!empty($mhContext->getTopBarItems())) : ?>
                <div class="myhome-search-map-v2-rail__group myhome-search-map-v2-rail__group--top">
                    <?php foreach ($mhContext->getTopBarItems() as $mhSectionItem) : ?>
                        <?php
                        $mhShouldRenderAtStart = $mhContext->shouldRenderTopBarItem($mhSectionItem);
                        $mhRailFieldConfig = $mhContext->getRailFieldConfig($mhSectionItem);
                        $mhFallbackData = $mhShouldRenderAtStart
                            ? $mhContext->getRailFieldFallbackData($mhSectionItem)
                            : null;
                        $mhClusterClasses = ['myhome-search-map-v2-rail__cluster'];
                        if ($mhContext->isLocationField($mhSectionItem)) {
                            $mhClusterClasses[] = 'myhome-search-map-v2-rail__cluster--location';
                        } else {
                            $mhClusterClasses[] = 'myhome-search-map-v2-rail__cluster--desktop-only';
                        }

                        $mhRepeaterFieldId = $mhSectionItem->getField()->getRepeaterFieldId();
                        $mhClusterClass = implode(' ', $mhClusterClasses);
                        if ($mhRepeaterFieldId !== '') {
                            $mhClusterClass .= ' elementor-repeater-item-' . sanitize_html_class($mhRepeaterFieldId);
                        }
                        if (!$mhShouldRenderAtStart) {
                            $mhClusterClass .= ' myhome-search-map-v2-rail__cluster--deferred';
                        }
                        ?>
                        <div class="<?php echo esc_attr($mhClusterClass); ?>">
                            <?php if ($mhShouldRenderAtStart && is_array($mhFallbackData)) : ?>
                                <div
                                    class="myhome-search-map-v2-rail__field-fallback myhome-search-map-v2-rail__field-fallback--<?php echo esc_attr($mhFallbackData['variant']); ?>"
                                    aria-hidden="true"
                                >
                                    <span class="myhome-search-map-v2-rail__field-fallback-label">
                                        <?php echo esc_html($mhFallbackData['label']); ?>
                                    </span>

                                    <span class="myhome-search-map-v2-rail__field-fallback-indicator"></span>
                                </div>
                            <?php endif; ?>

                            <div class="myhome-search-map-v2-rail__field-live">
                                <?php $mhRenderField($mhSectionItem, $mhRailFieldConfig['layout'], $mhRailFieldConfig['args']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($mhHasDrawerFields) : ?>
                <div class="myhome-search-map-v2-rail__mobile-filters-trigger">
                    <button
                        type="button"
                        class="myhome-button myhome-search-map-v2-rail__filters-button"
                        v-bind:class="{
                            'myhome-search-map-v2-rail__filters-button--active': props.hasActiveMobileFilters
                        }"
                        v-on:click="$refs.filtersDrawer && $refs.filtersDrawer.openDrawer()"
                    >
                        <span class="myhome-search-map-v2-rail__filters-button-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"/>
                                <line x1="4" y1="10" x2="4" y2="3"/>
                                <line x1="12" y1="21" x2="12" y2="12"/>
                                <line x1="12" y1="8" x2="12" y2="3"/>
                                <line x1="20" y1="21" x2="20" y2="16"/>
                                <line x1="20" y1="12" x2="20" y2="3"/>
                                <line x1="1" y1="14" x2="7" y2="14"/>
                                <line x1="9" y1="8" x2="15" y2="8"/>
                                <line x1="17" y1="16" x2="23" y2="16"/>
                            </svg>
                        </span>

                        <span class="myhome-search-map-v2-rail__filters-button-label">
                            <?php echo esc_html(tdf_string('filters')); ?>
                        </span>

                        <span
                            v-if="props.activeMobileFiltersCount > 0"
                            v-cloak
                            class="myhome-search-map-v2-rail__filters-button-badge"
                        >
                            {{ props.activeMobileFiltersCount }}
                        </span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="myhome-search-map-v2-rail__actions">
                <?php if ($mhHasMoreFilters) : ?>
                    <mh-map-search-more-filters-dropdown
                        portal-target="<?php echo esc_attr($mhMapSearchPortalTarget); ?>"
                        v-bind:has-active-filters="props.hasActiveMoreFilters"
                        done-label="<?php echo esc_attr(tdf_string('done')); ?>"
                    >
                        <div slot-scope="mfDropdown" class="myhome-search-map-v2-rail__more-filters" v-bind="mfDropdown.rootAttrs">
                            <button
                                type="button"
                                class="myhome-button myhome-search-map-v2-rail__more-filters-button"
                                v-bind:class="{
                                    'myhome-search-map-v2-rail__more-filters-button--active': props.hasActiveMoreFilters,
                                    'myhome-search-map-v2-rail__more-filters-button--open': mfDropdown.open
                                }"
                                v-bind:aria-expanded="mfDropdown.open ? 'true' : 'false'"
                                aria-haspopup="dialog"
                                v-bind="mfDropdown.triggerAttrs"
                                v-on:click="mfDropdown.toggleDropdown"
                            >
                                <span class="myhome-search-map-v2-rail__more-filters-label">
                                    <?php echo esc_html(tdf_string('more')); ?>
                                </span>

                                <span class="myhome-search-map-v2-rail__more-filters-controls">
                                    <span
                                        v-if="props.hasActiveMoreFilters"
                                        class="myhome-search-map-v2-rail__more-filters-clear myhome-search-map-v2-endcap myhome-search-map-v2-clear"
                                        v-on:click.stop.prevent="props.clearActiveMoreFilters"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                            <path d="M1 1L9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M9 1L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>

                                    <span v-else class="myhome-search-map-v2-rail__more-filters-arrow myhome-search-map-v2-endcap myhome-search-map-v2-endcap--arrow" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5" viewBox="0 0 7 5" fill="none">
                                            <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                            </button>

                            <portal v-if="mfDropdown.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                                <div
                                    v-cloak
                                    class="myhome-more-filters-dropdown"
                                    v-bind:class="{
                                        'myhome-more-filters-dropdown--top': mfDropdown.dropdownPlacement === 'top',
                                        'myhome-more-filters-dropdown--bottom': mfDropdown.dropdownPlacement === 'bottom'
                                    }"
                                    v-bind:style="mfDropdown.dropdownStyle"
                                    role="dialog"
                                    aria-label="<?php echo esc_attr(tdf_string('more_filters')); ?>"
                                    v-bind="mfDropdown.dropdownAttrs"
                                >
                                    <div class="myhome-more-filters-dropdown__body">
                                        <?php foreach ($mhContext->getMoreFilterItems() as $mhSectionItem) : ?>
                                            <?php $mhMoreFilterConfig = $mhContext->getMoreFiltersFieldConfig($mhSectionItem); ?>
                                            <?php $mhRenderField($mhSectionItem, $mhMoreFilterConfig['layout'], $mhMoreFilterConfig['args']); ?>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="myhome-more-filters-dropdown__footer">
                                        <div class="myhome-search-map-v2-footer-actions">
                                            <button
                                                type="button"
                                                class="myhome-button myhome-button--regular myhome-button--height-45 myhome-button-border-radius-selector myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--reset"
                                                v-on:click.stop.prevent="props.clearActiveMoreFilters"
                                            >
                                                <?php echo esc_html(tdf_string('clear')); ?>
                                            </button>

                                            <button
                                                type="button"
                                                class="myhome-button myhome-button--primary-1 myhome-button--height-45 myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--confirm"
                                                v-on:click.stop.prevent="mfDropdown.closeDropdown"
                                            >
                                                <?php echo esc_html(tdf_string('done')); ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </portal>
                        </div>
                    </mh-map-search-more-filters-dropdown>
                <?php endif; ?>

                <mh-search-map-layout-dropdown
                    v-bind:value="props.layoutMode"
                    v-bind:options="<?php echo htmlspecialchars(json_encode($mhContext->getLayoutOptions())); ?>"
                    dialog-label="<?php echo esc_attr(tdf_string('layout')); ?>"
                    v-on:input="props.setLayoutMode"
                >
                    <div slot-scope="layoutSelector" class="myhome-search-map-layout" v-bind="layoutSelector.rootAttrs">
                        <button
                            type="button"
                            class="myhome-button myhome-search-map-layout__trigger"
                            v-bind:class="{'myhome-search-map-layout__trigger--open': layoutSelector.open}"
                            v-bind:aria-expanded="layoutSelector.open ? 'true' : 'false'"
                            aria-haspopup="dialog"
                            v-bind="layoutSelector.triggerAttrs"
                            v-on:click="layoutSelector.toggleDropdown"
                        >
                            <span class="myhome-search-map-layout__trigger-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="3" y1="9" x2="21" y2="9"/>
                                    <line x1="9" y1="21" x2="9" y2="9"/>
                                </svg>
                            </span>

                            <span class="myhome-search-map-layout__trigger-label">
                                <?php echo esc_html(tdf_string('layout')); ?>
                            </span>
                        </button>

                        <portal v-if="layoutSelector.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                            <div
                                v-cloak
                                class="myhome-search-map-layout__dropdown"
                                v-bind:class="{
                                    'myhome-search-map-layout__dropdown--top': layoutSelector.dropdownPlacement === 'top',
                                    'myhome-search-map-layout__dropdown--bottom': layoutSelector.dropdownPlacement === 'bottom'
                                }"
                                v-bind:style="layoutSelector.dropdownStyle"
                                role="dialog"
                                v-bind:aria-label="layoutSelector.dialogLabel"
                                v-bind="layoutSelector.dropdownAttrs"
                            >
                                <button
                                    v-for="option in layoutSelector.options"
                                    v-bind:key="option.value"
                                    type="button"
                                    class="myhome-search-map-layout__option"
                                    v-bind:class="{'myhome-search-map-layout__option--active': option.value === layoutSelector.value}"
                                    v-on:click="layoutSelector.selectOption(option.value)"
                                >
                                    <span class="myhome-search-map-layout__option-icon" aria-hidden="true">
                                        <svg v-if="option.value === 'grid'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="7" height="7"/>
                                            <rect x="14" y="3" width="7" height="7"/>
                                            <rect x="14" y="14" width="7" height="7"/>
                                            <rect x="3" y="14" width="7" height="7"/>
                                        </svg>

                                        <svg v-else-if="option.value === 'map'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/>
                                            <line x1="8" y1="2" x2="8" y2="18"/>
                                            <line x1="16" y1="6" x2="16" y2="22"/>
                                        </svg>

                                        <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7m0-18H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7m0-18v18"/>
                                        </svg>
                                    </span>

                                    <span class="myhome-search-map-layout__option-label">
                                        {{ option.label }}
                                    </span>
                                </button>
                            </div>
                        </portal>
                    </div>
                </mh-search-map-layout-dropdown>
            </div>
        </div>
    </div>

    <?php if ($mhHasDrawerFields) : ?>
        <mh-map-search-filters-drawer ref="filtersDrawer">
            <template slot-scope="filtersDrawer">
                <portal to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                    <div>
                        <div
                            class="myhome-search-map-v2-filters-drawer"
                            v-bind:class="{'myhome-search-map-v2-filters-drawer--open': filtersDrawer.isOpen}"
                            role="dialog"
                            aria-modal="true"
                            v-bind:aria-label="'<?php echo esc_js(tdf_string('filters')); ?>'"
                        >
                            <div class="myhome-search-map-v2-filters-drawer__header">
                                <button
                                    type="button"
                                    class="myhome-search-map-v2-filters-drawer__close"
                                    v-on:click="filtersDrawer.close()"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                        <path d="M1 1L13 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13 1L1 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                <span class="myhome-search-map-v2-filters-drawer__title">
                                    <?php echo esc_html(tdf_string('filters')); ?>
                                </span>

                                <button
                                    type="button"
                                    class="myhome-search-map-v2-filters-drawer__reset"
                                    v-bind:class="{'myhome-search-map-v2-filters-drawer__reset--hidden': !props.hasActiveMobileFilters}"
                                    v-on:click.stop.prevent="props.clearMobileFilters"
                                >
                                    <?php echo esc_html(tdf_string('reset')); ?>
                                </button>
                            </div>

                            <div class="myhome-search-map-v2-filters-drawer__body">
                                <?php foreach ($mhContext->getNonLocationTopBarItems() as $mhSectionItem) : ?>
                                    <?php $mhDrawerFieldConfig = $mhContext->getMoreFiltersFieldConfig($mhSectionItem); ?>
                                    <?php $mhRenderField($mhSectionItem, $mhDrawerFieldConfig['layout'], $mhDrawerFieldConfig['args']); ?>
                                <?php endforeach; ?>

                                <?php foreach ($mhContext->getMoreFilterItems() as $mhSectionItem) : ?>
                                    <?php $mhDrawerFieldConfig = $mhContext->getMoreFiltersFieldConfig($mhSectionItem); ?>
                                    <?php $mhRenderField($mhSectionItem, $mhDrawerFieldConfig['layout'], $mhDrawerFieldConfig['args']); ?>
                                <?php endforeach; ?>
                            </div>

                            <div class="myhome-search-map-v2-filters-drawer__footer">
                                <button
                                    type="button"
                                    class="myhome-button myhome-button--primary-1 myhome-search-map-v2-filters-drawer__submit"
                                    v-bind:class="{ 'myhome-button--loading': props.inProgress }"
                                    v-on:click.stop.prevent="filtersDrawer.close()"
                                >
                                    <span>
                                        {{ '<?php echo esc_js(tdf_string('show_x_properties')); ?>'.replace('%s', props.count) }}
                                    </span>

                                    <svg
                                        width="40"
                                        height="10"
                                        viewBox="0 0 120 30"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="#fff"
                                        class="myhome-button__loading"
                                    >
                                        <circle cx="15" cy="15" r="15">
                                            <animate attributeName="r" from="15" to="15" begin="0s"
                                                     dur="0.8s" values="15;9;15"
                                                     calcMode="linear" repeatCount="indefinite"/>
                                            <animate attributeName="fill-opacity" from="1" to="1"
                                                     begin="0s" dur="0.8s"
                                                     values="1;.5;1"
                                                     calcMode="linear" repeatCount="indefinite"/>
                                        </circle>

                                        <circle cx="60" cy="15" r="9" fill-opacity="0.3">
                                            <animate attributeName="r" from="9" to="9" begin="0s"
                                                     dur="0.8s" values="9;15;9"
                                                     calcMode="linear" repeatCount="indefinite"/>
                                            <animate attributeName="fill-opacity" from="0.5" to="0.5"
                                                     begin="0s" dur="0.8s"
                                                     values=".5;1;.5" calcMode="linear"
                                                     repeatCount="indefinite"/>
                                        </circle>

                                        <circle cx="105" cy="15" r="15">
                                            <animate attributeName="r" from="15" to="15" begin="0s"
                                                     dur="0.8s" values="15;9;15"
                                                     calcMode="linear" repeatCount="indefinite"/>
                                            <animate attributeName="fill-opacity" from="1" to="1"
                                                     begin="0s" dur="0.8s"
                                                     values="1;.5;1"
                                                     calcMode="linear" repeatCount="indefinite"/>
                                        </circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div
                            v-if="filtersDrawer.isOpen"
                            class="myhome-search-map-v2-filters-drawer__backdrop"
                            v-on:click="filtersDrawer.close()"
                        ></div>
                    </div>
                </portal>
            </template>
        </mh-map-search-filters-drawer>
    <?php endif; ?>
</div>
