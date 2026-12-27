<?php

use Tangibledesign\Framework\Search\Field\TaxonomySearchField;

/* @var TaxonomySearchField $mhSearchField */
global $mhSearchField;
$mhFiltersExpression = $args['filters'] ?? 'props.filters';
$mhDependenciesExpression = $args['dependencies'] ?? 'props.dependencies';
$mhTermCountExpression = $args['term_count'] ?? 'props.termCount';
$mhEventChannelExpression = $args['event_channel'] ?? 'props.eventChannel';
$mhSelectDropdownClass = 'myhome-select__dropdown';

if ($mhSearchField->isMultilevel()) {
    get_template_part('templates/widgets/general/search/partials/fields/vertical/multilevel_taxonomy', null, $args);
    return;
}

$disableLazyLoadTerms = $mhSearchField->disableLazyLoadTerms();
$mhUseFixedDropdown = !empty($args['use_fixed_dropdown']);
$mhForceListControls = !empty($args['force_list_controls']);
$mhRenderAsRadio = $mhSearchField->isRadioControl() || ($mhForceListControls && $mhSearchField->isSelectControl());
$mhRenderAsCheckbox = $mhSearchField->isCheckboxControl() || ($mhForceListControls && $mhSearchField->getControl() === TaxonomySearchField::CONTROL_SELECT_MULTIPLE);
?>
<mh-taxonomy-search-field
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
        v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
        v-bind:term-count="<?php echo esc_attr($mhTermCountExpression); ?>"
        v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
        order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
        all-label="<?php echo esc_attr($mhSearchField->getAllLabel()); ?>"
        v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
    <?php if ($disableLazyLoadTerms) : ?>
        v-bind:initial-terms="<?php echo htmlspecialchars(json_encode($mhSearchField->getTerms())); ?>"
        v-bind:disable-fetch-terms="true"
    <?php else : ?>
        fetch-terms-request-url="<?php echo esc_url(admin_url('admin-post.php?action=' . tdf_prefix() . '/search/terms/fetch')); ?>"
    <?php endif; ?>
    <?php if (!empty($mhSearchField->getOptionsLimit())) : ?>
        v-bind:options-limit="<?php echo esc_attr($mhSearchField->getOptionsLimit()); ?>"
    <?php endif; ?>
>
    <div
            slot-scope="taxonomyField"
        <?php if ($mhRenderAsRadio || $mhRenderAsCheckbox) : ?>
            v-if="taxonomyField.isVisible && !taxonomyField.isDisabled"
        <?php else : ?>
            v-if="taxonomyField.isVisible"
        <?php endif; ?>
            class="myhome-search-form-field myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?> elementor-repeater-item-<?php echo esc_attr($mhSearchField->getRepeaterFieldId()); ?>"
    >
        <div class="myhome-search-sidebar__children">
            <?php if ($mhRenderAsRadio) : ?>
                <div
                    <?php if ($mhSearchField->limitHeight()) : ?>
                        class="myhome-search-panel myhome-search-panel--limit-height"
                    <?php else : ?>
                        class="myhome-search-panel"
                    <?php endif; ?>
                    <?php if ($mhSearchField->isMultilevel()) : ?>
                        v-bind:class="{'myhome-search-panel--more': taxonomyField.showMoreOptionsButton && !taxonomyField.selectedTerms.length}"
                    <?php else : ?>
                        v-bind:class="{'myhome-search-panel--more': taxonomyField.showMoreOptionsButton}"
                    <?php endif; ?>
                >
                    <div class="myhome-search-panel__top">
                        <div class="myhome-search-panel__label">
                            <?php echo esc_html($mhSearchField->getName()); ?>
                        </div>

                        <div
                                class="myhome-search-panel__circle"
                                v-bind:class="{'myhome-search-panel__circle--active': taxonomyField.selectedTerms.length}"
                        ></div>
                    </div>

                    <?php if ($mhSearchField->isMultilevel()) : ?>
                        <template>
                            <div
                                    class="myhome-search-panel__content"
                                    v-if="taxonomyField.selectedTerms.length"
                            >
                                <div class="myhome-search-panel__terms">
                                    <div
                                            class="myhome-search-panel__term-item"
                                            v-for="selectedTerm in taxonomyField.multilevelTermList"
                                            v-bind:key="'selected-' + selectedTerm.id"
                                            v-on:click="taxonomyField.removeTerm(selectedTerm.id)"
                                    >
                                        <div class="myhome-search-panel__term-item-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="5" height="7"
                                                 viewBox="0 0 5 7" fill="none">
                                                <path d="M1.77261 3.5L4.39151 5.87477C4.67526 6.13207 4.67526 6.54972 4.39151 6.80702C4.10776 7.06433 3.64717 7.06433 3.36341 6.80702L0.200993 3.9394C-0.0669975 3.6964 -0.0669975 3.30298 0.200993 3.0606L3.36341 0.192977C3.64717 -0.0643257 4.10776 -0.0643257 4.39151 0.192977C4.67526 0.45028 4.67526 0.86793 4.39151 1.12523L1.77261 3.5Z"
                                                      fill="#537CD9"/>
                                            </svg>
                                        </div>

                                        <span v-html="selectedTerm.name + ' (' + selectedTerm.count + ')'"></span>
                                    </div>
                                </div>

                                <div
                                        v-if="taxonomyField.lastSelectedTerm"
                                        class="myhome-search-panel__label myhome-search-panel__label--smaller"
                                >
                                    <span v-html="taxonomyField.lastSelectedTerm.name + ' ('+ taxonomyField.lastSelectedTerm.count +')'"></span>
                                </div>
                            </div>
                        </template>
                    <?php endif; ?>

                    <div
                            class="myhome-search-panel__content"
                        <?php if ($mhSearchField->isMultilevel()) : ?>
                            v-if="!taxonomyField.selectedTerms.length"
                        <?php endif; ?>
                    >
                        <?php if ($mhSearchField->searchable()) : ?>
                            <div class="myhome-search-panel__keyword">
                                <div class="myhome-input">
                                    <input
                                            v-on:input="taxonomyField.setKeyword($event.target.value)"
                                            v-bind:value="taxonomyField.keyword"
                                            type="text"
                                            placeholder="<?php echo esc_attr(tdf_string('search')); ?>"
                                    >

                                    <div
                                            v-if="taxonomyField.keyword !== ''"
                                            class="myhome-input__clear"
                                            v-on:click="taxonomyField.setKeyword('')"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                             fill="none">
                                            <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                  fill="#F09965"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <template>
                            <div class="myhome-search-panel__list">
                                <div
                                        class="myhome-search-panel__item"
                                        v-bind:class="{'myhome-search-panel__item--active': !taxonomyField.selectedTerms.length}"
                                        v-on:click="taxonomyField.clear"
                                >
                                    <div class="myhome-search-panel__item-wrapper">
                                        <div class="myhome-search-panel__item-inner">
                                            <div class="myhome-search-panel__option-button-wrapper">
                                                <div
                                                        class="myhome-radio"
                                                        v-bind:class="{'myhome-radio--active': !taxonomyField.selectedTerms.length}"
                                                ></div>
                                            </div>

                                            <div class="myhome-search-panel__item-label">
                                                <?php echo esc_html(tdf_string('any')); ?>

                                                <?php if ($mhSearchField->showTermCount()) : ?>
                                                    <span>({{ taxonomyField.anyCount }})</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div
                                        v-for="option in taxonomyField.limitedOrderedOptions"
                                        class="myhome-search-panel__item"
                                        v-bind:class="{
                                            'myhome-search-panel__item--disabled': option.count === 0,
                                            'myhome-search-panel__item--active': option.active,
                                        }"
                                        v-on:click="taxonomyField.setTerm(option.id)"
                                >
                                    <div class="myhome-search-panel__item-wrapper">
                                        <div class="myhome-search-panel__item-inner">
                                            <div class="myhome-search-panel__option-button-wrapper">
                                                <div
                                                        class="myhome-radio"
                                                        v-bind:class="{'myhome-radio--active': option.active}"
                                                ></div>
                                            </div>

                                            <?php if ($mhSearchField->showTermCount()) : ?>
                                                <div class="myhome-search-panel__item-label"
                                                     v-html="option.name + ' <span>('+ option.count +')</span>'"></div>
                                            <?php else : ?>
                                                <div class="myhome-search-panel__item-label"
                                                     v-html="option.name"></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <template>
                        <div
                                class="myhome-search-panel__more"
                            <?php if ($mhSearchField->isMultilevel()) : ?>
                                v-if="!taxonomyField.selectedTerms.length && taxonomyField.showMoreOptionsButton"
                            <?php else : ?>
                                v-if="taxonomyField.showMoreOptionsButton"
                            <?php endif; ?>
                                v-on:click="taxonomyField.onShowAllOptions"
                        >
                            <?php echo esc_html(tdf_string('show_more')); ?>

                            ({{ taxonomyField.currentOptions.length
                            - <?php echo esc_html($mhSearchField->getOptionsLimit()); ?> }})

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/>
                            </svg>
                        </div>
                    </template>
                </div>

                <?php if ($mhSearchField->showChildren()) : ?>
                    <template>
                        <mh-taxonomy-search-field
                                v-for="term in taxonomyField.activeParentTerms"
                                v-bind:field="taxonomyField.field"
                                v-bind:initial-terms="taxonomyField.terms"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:term-count="<?php echo esc_attr($mhTermCountExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                v-bind:parent="term.id"
                                v-bind:key="'field-' + term.id"
                                v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                                order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                            <?php if (!empty($mhSearchField->getOptionsLimit())) : ?>
                                v-bind:options-limit="<?php echo esc_attr($mhSearchField->getOptionsLimit()); ?>"
                            <?php endif; ?>
                        >
                            <div
                                    slot-scope="taxonomyFieldProps"
                                <?php if ($mhSearchField->limitHeight()) : ?>
                                    class="myhome-search-panel myhome-search-panel--limit-height myhome-search-form-field"
                                <?php else : ?>
                                    class="myhome-search-panel myhome-search-form-field"
                                <?php endif; ?>
                                    v-bind:class="{'myhome-search-panel--more': taxonomyFieldProps.showMoreOptionsButton}"
                                <?php if ($mhSearchField->isMultilevel()) : ?>
                                    v-show="!taxonomyFieldProps.currentSelectedTermIds.length"
                                <?php endif; ?>
                            >
                                <div class="myhome-search-panel__content myhome-search-panel__content--padding-top-0">
                                    <?php if ($mhSearchField->searchable()) : ?>
                                        <div class="myhome-search-panel__keyword">
                                            <div class="myhome-input">
                                                <input
                                                        v-on:input="taxonomyFieldProps.setKeyword($event.target.value)"
                                                        v-bind:value="taxonomyFieldProps.keyword"
                                                        type="text"
                                                        placeholder="<?php echo esc_attr(tdf_string('search')); ?>"
                                                >

                                                <div
                                                        v-if="taxonomyFieldProps.keyword !== ''"
                                                        class="myhome-input__clear"
                                                        v-on:click="taxonomyFieldProps.setKeyword('')"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6"
                                                         viewBox="0 0 6 6"
                                                         fill="none">
                                                        <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                              fill="#F09965"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="myhome-search-panel__list">
                                        <div
                                                class="myhome-search-panel__item"
                                                v-bind:class="{'myhome-search-panel__item--active': !taxonomyFieldProps.selectedTerms.length}"
                                                v-on:click="taxonomyFieldProps.clear"
                                        >
                                            <div class="myhome-search-panel__item-wrapper">
                                                <div class="myhome-search-panel__item-inner">
                                                    <div class="myhome-search-panel__option-button-wrapper">
                                                        <div
                                                                class="myhome-radio"
                                                                v-bind:class="{'myhome-radio--active': !taxonomyFieldProps.selectedTerms.length}"
                                                        ></div>
                                                    </div>

                                                    <div class="myhome-search-panel__item-label">
                                                        <?php echo esc_html(tdf_string('any')); ?>

                                                        <?php if ($mhSearchField->showTermCount()) : ?>
                                                            <span>({{ taxonomyFieldProps.anyCount }})</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                                v-for="option in taxonomyFieldProps.limitedOrderedOptions"
                                                v-on:click="taxonomyFieldProps.addTerm(option.id)"
                                                class="myhome-search-panel__item"
                                                v-bind:class="{
                                                    'myhome-search-panel__item--disabled': option.count === 0,
                                                    'myhome-search-panel__item--active': option.active,
                                                }"
                                        >
                                            <div class="myhome-search-panel__item-wrapper">
                                                <div class="myhome-search-panel__item-inner">
                                                    <div class="myhome-search-panel__option-button-wrapper">
                                                        <div
                                                                class="myhome-radio"
                                                                v-bind:class="{'myhome-radio--active': option.active}"
                                                        ></div>
                                                    </div>

                                                    <?php if ($mhSearchField->showTermCount()) : ?>
                                                        <div class="myhome-search-panel__item-label"
                                                             v-html="option.name + ' <span>('+ option.count +')</span>'"></div>
                                                    <?php else : ?>
                                                        <div class="myhome-search-panel__item-label"
                                                             v-html="option.name"></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <template>
                                    <div
                                            class="myhome-search-panel__more"
                                            v-if="taxonomyFieldProps.showMoreOptionsButton"
                                            v-on:click="taxonomyFieldProps.onShowAllOptions"
                                    >
                                        <?php echo esc_html(tdf_string('show_more')); ?>

                                        ({{ taxonomyFieldProps.currentOptions.length
                                        - <?php echo esc_html($mhSearchField->getOptionsLimit()); ?> }})

                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/>
                                        </svg>
                                    </div>
                                </template>
                            </div>
                        </mh-taxonomy-search-field>
                    </template>
                <?php endif; ?>
            <?php elseif ($mhRenderAsCheckbox) : ?>
                <div
                    <?php if ($mhSearchField->limitHeight()) : ?>
                        class="myhome-search-panel myhome-search-panel--limit-height"
                    <?php else : ?>
                        class="myhome-search-panel"
                    <?php endif; ?>
                        v-bind:class="{'myhome-search-panel--more': taxonomyField.showMoreOptionsButton}"
                >
                    <div class="myhome-search-panel__top">
                        <div class="myhome-search-panel__label">
                            <?php echo esc_html($mhSearchField->getName()); ?>
                        </div>

                        <div
                                class="myhome-search-panel__circle"
                                v-bind:class="{'myhome-search-panel__circle--active': taxonomyField.selectedTerms.length}"
                        ></div>
                    </div>

                    <div class="myhome-search-panel__content">
                        <?php if ($mhSearchField->searchable()) : ?>
                            <div class="myhome-search-panel__keyword">
                                <div class="myhome-input">
                                    <input
                                            v-on:input="taxonomyField.setKeyword($event.target.value)"
                                            v-bind:value="taxonomyField.keyword"
                                            type="text"
                                            placeholder="<?php echo esc_attr(tdf_string('search')); ?>"
                                    >

                                    <div
                                            v-if="taxonomyField.keyword !== ''"
                                            class="myhome-input__clear"
                                            v-on:click="taxonomyField.setKeyword('')"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                             fill="none">
                                            <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                  fill="#F09965"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <template>
                            <div class="myhome-search-panel__list">
                                <div
                                        v-for="option in taxonomyField.limitedOrderedOptions"
                                        class="myhome-search-panel__item"
                                        v-bind:class="{
                                            'myhome-search-panel__item--disabled': option.count === 0,
                                            'myhome-search-panel__item--active': option.active,
                                        }"
                                        v-on:click="taxonomyField.addTerm(option.id)"
                                >
                                    <div class="myhome-search-panel__item-wrapper">
                                        <div class="myhome-search-panel__item-inner">
                                            <div class="myhome-search-panel__option-button-wrapper">
                                                <div
                                                        class="myhome-checkbox myhome-checkbox--size-6"
                                                        v-bind:class="{'myhome-checkbox--checked': option.active}"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8"
                                                         viewBox="0 0 10 10" fill="none">
                                                        <path d="M9.76184 0.728889L8.8648 0.0970432C8.6166 -0.0771195 8.27655 -0.0102893 8.11043 0.244879L3.71321 6.96431L1.69244 4.87031C1.48138 4.65159 1.13741 4.65159 0.926348 4.87031L0.1583 5.66619C-0.0527667 5.88491 -0.0527667 6.24133 0.1583 6.46207L3.26567 9.68205C3.43961 9.86229 3.71321 10 3.95946 10C4.2057 10 4.4539 9.84001 4.61415 9.59902L9.90646 1.50857C10.0745 1.2534 10.01 0.903051 9.76184 0.728889Z"
                                                              fill="#FDFDFE"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <?php if ($mhSearchField->showTermCount()) : ?>
                                                <div class="myhome-search-panel__item-label"
                                                     v-html="option.name + '<span> ('+ option.count +')</span>'"></div>
                                            <?php else : ?>
                                                <div class="myhome-search-panel__item-label"
                                                     v-html="option.name"></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <template>
                        <div
                                class="myhome-search-panel__more"
                                v-if="taxonomyField.showMoreOptionsButton"
                                v-on:click="taxonomyField.onShowAllOptions"
                        >
                            <?php echo esc_html(tdf_string('show_more')); ?>

                            ({{ taxonomyField.currentOptions.length
                            - <?php echo esc_html($mhSearchField->getOptionsLimit()); ?> }})

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/>
                            </svg>
                        </div>
                    </template>
                </div>
            <?php elseif ($mhSearchField->isSelectControl()) : ?>
                <div class="myhome-search-panel">
                    <div class="myhome-search-panel__top">
                        <div class="myhome-search-panel__label">
                            <?php echo esc_html($mhSearchField->getName()); ?>
                        </div>

                        <div
                                class="myhome-search-panel__circle"
                                v-bind:class="{'myhome-search-panel__circle--active': taxonomyField.selectedTerms.length}"
                        ></div>
                    </div>

                    <div class="myhome-search-panel__content">
                        <mh-select
                                v-bind:options="taxonomyField.options"
                                v-on:input="taxonomyField.addTerm"
                                v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                active-text-class="myhome-select__option--highlight-text"
                                highlight-option-class="myhome-select__option--highlight"
                                order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                v-bind:disabled="taxonomyField.isDisabled"
                                v-bind:is-selected="taxonomyField.isSelected"
                                <?php if ($mhUseFixedDropdown) : ?>
                                    v-bind:use-fixed-positioning="true"
                                <?php endif; ?>
                        >
                            <div
                                    slot-scope="select"
                                    v-on:click.stop.prevent="select.onOpen"
                                    v-on:focusin="select.focusIn"
                                    v-on:focusout="select.focusOut"
                                    v-on:keyup.esc="select.onClose"
                                    v-on:keyup.up="select.decreaseOptionIndex"
                                    v-on:keyup.down="select.increaseOptionIndex"
                                    v-on:keyup.enter="select.setOptionByIndex"
                                    tabindex="0"
                                <?php if ($mhSearchField->hasIcon()) : ?>
                                    class="myhome-select myhome-select--with-icon"
                                <?php else : ?>
                                    class="myhome-select"
                                <?php endif; ?>
                                    v-bind:class="{
                                        'myhome-select--active': taxonomyField.selectedTerms.length || select.open,
                                        'myhome-select--open': select.open,
                                        'myhome-select--disabled': taxonomyField.isDisabled,
                                    }"
                            >
                                <?php if ($mhSearchField->hasIcon()) :
                                    $mhIcon = $mhSearchField->getIcon();
                                    ?>
                                    <div class="myhome-select__icon myhome-icon">
                                        <?php if (isset($mhIcon['library']) && $mhIcon['library'] === 'svg' && !empty($mhIcon['value']['url'])) : ?>
                                            <?php echo tdf_load_icon($mhIcon['value']['url']); ?>
                                        <?php else : ?>
                                            <i class="<?php echo esc_attr($mhIcon['value']); ?>"></i>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div
                                        v-if="!taxonomyField.currentSelectedTermIds.length"
                                        class="myhome-select__placeholder"
                                >
                                    <?php echo esc_html($mhSearchField->getPlaceholder()); ?>
                                </div>

                                <div class="myhome-select__arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                         viewBox="0 0 7 5" fill="none">
                                        <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                              fill="#2A3946"/>
                                    </svg>
                                </div>

                                <template>
                                    <div
                                            v-if="taxonomyField.currentSelectedTermIds.length"
                                            class="myhome-select__placeholder"
                                    >
                                        <div
                                                v-if="taxonomyField.currentSelectedTermIds.length === 1"
                                                v-for="term in taxonomyField.selectedTerms"
                                                v-html="term.name"
                                        ></div>
                                    </div>

                                    <div
                                            v-if="taxonomyField.currentSelectedTermIds.length === 1"
                                            class="myhome-select__clear"
                                            v-on:click.stop.prevent="taxonomyField.clear(); select.onClose()"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                             fill="none">
                                            <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                  fill="#F09965"/>
                                        </svg>
                                    </div>

                                        <div
                                            v-if="select.open"
                                            v-cloak
                                            class="<?php echo esc_attr($mhSelectDropdownClass); ?>"
                                            <?php if ($mhUseFixedDropdown) : ?>
                                                v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                                v-bind:style="select.dropdownStyle"
                                            <?php endif; ?>
                                            v-on:click.stop.prevent
                                    >
                                        <?php if ($mhSearchField->searchable()) : ?>
                                            <div class="myhome-select__searchable">
                                                <div class="myhome-input">
                                                    <input
                                                            type="text"
                                                            v-on:input="select.setKeyword($event.target.value)"
                                                            v-bind:value="select.keyword"
                                                            placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                            v-on:keydown.up.prevent.stop
                                                            v-on:keydown.down.prevent.stop
                                                    >
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div v-if="!select.options.length" class="myhome-select__no-options">
                                            <span v-if="!taxonomyField.loadingTerms">
                                                <?php echo esc_html(tdf_string('no_options')); ?>
                                            </span>

                                            <span v-if="taxonomyField.loadingTerms">
                                                <?php echo esc_html(tdf_string('loading_options')); ?>
                                            </span>
                                        </div>

                                        <div
                                                v-for="(option, index) in select.options"
                                                v-bind:key="'option_' + option.id"
                                                v-on:click.stop.prevent="select.setOption(option)"
                                                class="myhome-select__option"
                                                v-bind:class="{
                                                    'myhome-select__option--active': option.selected,
                                                    'myhome-select__option--highlight': index === select.optionIndex,
                                                    'myhome-select__option--disabled': option.disabled && !option.selected,
                                                }"
                                        >
                                            <div class="myhome-select__value" v-html="option.label"></div>

                                            <?php if ($mhSearchField->showTermCount()) : ?>
                                                <div class="myhome-select__count-wrapper">
                                                    <div class="myhome-select__count">
                                                        {{ option.count }}
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </mh-select>
                    </div>
                </div>

                <?php if ($mhSearchField->showChildren()) : ?>
                    <template>
                        <mh-taxonomy-search-field
                                v-for="term in taxonomyField.activeParentTerms"
                                v-bind:field="taxonomyField.field"
                                v-bind:initial-terms="taxonomyField.terms"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:term-count="<?php echo esc_attr($mhTermCountExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                v-bind:parent="term.id"
                                v-bind:key="'field_' + term.id"
                                v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                        >
                            <div
                                    slot-scope="taxonomyFieldProps"
                                    class="myhome-search-panel myhome-search-form-field"
                            >
                                <div class="myhome-search-panel__top">
                                    <div class="myhome-search-panel__label">
                                        {{ term.searchFormPlaceholder }}
                                    </div>

                                    <div
                                            class="myhome-search-panel__circle"
                                            v-bind:class="{'myhome-search-panel__circle--active': taxonomyFieldProps.currentSelectedTermIds.length}"
                                    ></div>
                                </div>

                                <div class="myhome-search-panel__content">
                                    <mh-select
                                            v-bind:options="taxonomyFieldProps.options"
                                            v-on:input="taxonomyFieldProps.addTerm"
                                            v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                            active-text-class="myhome-select__active-text"
                                            highlight-option-class="myhome-select__option--highlight"
                                            order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                            v-bind:disabled="taxonomyFieldProps.isDisabled"
                                            v-bind:is-selected="taxonomyFieldProps.isSelected"
                                            <?php if ($mhUseFixedDropdown) : ?>
                                                v-bind:use-fixed-positioning="true"
                                            <?php endif; ?>
                                    >
                                        <div
                                                slot-scope="select"
                                                v-on:click="select.onOpen"
                                                v-on:focusin="select.focusIn"
                                                v-on:focusout="select.focusOut"
                                                v-on:keyup.esc="select.onClose"
                                                v-on:keyup.up="select.decreaseOptionIndex"
                                                v-on:keyup.down="select.increaseOptionIndex"
                                                v-on:keyup.enter="select.setOptionByIndex"
                                                tabindex="0"
                                                class="myhome-select"
                                                v-bind:class="{
                                                    'myhome-select--active': taxonomyFieldProps.currentSelectedTermIds.length || select.open,
                                                    'myhome-select--open': select.open,
                                                    'myhome-select--disabled': taxonomyFieldProps.isDisabled,
                                                }"
                                        >
                                            <div
                                                    v-if="!taxonomyFieldProps.currentSelectedTermIds.length"
                                                    class="myhome-select__placeholder"
                                            >
                                                {{ term.searchFormPlaceholder }}
                                            </div>

                                            <div class="myhome-select__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                                     viewBox="0 0 7 5" fill="none">
                                                    <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                          fill="#2A3946"/>
                                                </svg>
                                            </div>

                                            <div
                                                    v-if="taxonomyFieldProps.currentSelectedTermIds.length"
                                                    class="myhome-select__placeholder"
                                            >
                                                <div
                                                        v-if="taxonomyFieldProps.currentSelectedTermIds.length === 1"
                                                        v-for="term in taxonomyFieldProps.selectedTerms"
                                                        v-html="term.name"
                                                ></div>

                                                <div v-if="taxonomyFieldProps.currentSelectedTermIds.length > 1">
                                                    {{ taxonomyField.selectedTerms.length
                                                    }} <?php echo esc_html(tdf_string('selected')); ?>
                                                </div>
                                            </div>

                                            <div
                                                    v-if="taxonomyFieldProps.currentSelectedTermIds.length > 0"
                                                    class="myhome-select__clear"
                                                    v-on:click.stop.prevent="taxonomyFieldProps.clear(); select.onClose()"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6"
                                                     viewBox="0 0 6 6"
                                                     fill="none">
                                                    <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                          fill="#F09965"/>
                                                </svg>
                                            </div>

                                                <div
                                                    v-if="select.open"
                                                    v-cloak
                                                    class="<?php echo esc_attr($mhSelectDropdownClass); ?>"
                                                    <?php if ($mhUseFixedDropdown) : ?>
                                                        v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                                        v-bind:style="select.dropdownStyle"
                                                    <?php endif; ?>
                                                    v-on:click.stop.prevent
                                            >
                                                <?php if ($mhSearchField->searchable()) : ?>
                                                    <div class="myhome-select__searchable">
                                                        <div class="myhome-input">
                                                            <input
                                                                    type="text"
                                                                    v-on:input="select.setKeyword($event.target.value)"
                                                                    v-bind:value="select.keyword"
                                                                    placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                                    v-on:keydown.up.prevent.stop
                                                                    v-on:keydown.down.prevent.stop
                                                            >
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <div v-if="!select.options.length"
                                                     class="myhome-select__no-options">
                                                    <span v-if="!taxonomyField.loadingTerms">
                                                        <?php echo esc_html(tdf_string('no_options')); ?>
                                                    </span>

                                                    <span v-if="taxonomyField.loadingTerms">
                                                        <?php echo esc_html(tdf_string('loading_options')); ?>
                                                    </span>
                                                </div>

                                                <div
                                                        v-for="(option, index) in select.options"
                                                        v-bind:key="'option_' + option.id"
                                                        v-on:click.stop.prevent="select.setOption(option)"
                                                        class="myhome-select__option"
                                                        v-bind:class="{
                                                            'myhome-select__option--active': option.selected,
                                                            'myhome-select__option--highlight': index === select.optionIndex,
                                                            'myhome-select__option--disabled': option.disabled && !option.selected,
                                                        }"
                                                >
                                                    <div class="myhome-select__value" v-html="option.label"></div>

                                                    <?php if ($mhSearchField->showTermCount()) : ?>
                                                        <div class="myhome-select__count-wrapper">
                                                            <div class="myhome-select__count">
                                                                {{ option.count }}
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </mh-select>
                                </div>
                            </div>
                        </mh-taxonomy-search-field>
                    </template>
                <?php endif; ?>
            <?php elseif ($mhSearchField->isSelectMultipleControl()) : ?>
                <div class="myhome-search-panel">
                    <div class="myhome-search-panel__top">
                        <div class="myhome-search-panel__label">
                            <?php echo esc_html($mhSearchField->getName()); ?>
                        </div>

                        <div
                                class="myhome-search-panel__circle"
                                v-bind:class="{'myhome-search-panel__circle--active': taxonomyField.selectedTerms.length}"
                        ></div>
                    </div>

                    <div class="myhome-search-panel__content">
                        <mh-select
                                v-bind:options="taxonomyField.options"
                                v-bind:multiple="true"
                                v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                active-text-class="myhome-select__active-text"
                                highlight-option-class="myhome-select__option--highlight"
                                v-on:input="taxonomyField.addTerm"
                                order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                v-bind:disabled="taxonomyField.isDisabled"
                                v-bind:is-selected="taxonomyField.isSelected"
                                <?php if ($mhUseFixedDropdown) : ?>
                                    v-bind:use-fixed-positioning="true"
                                <?php endif; ?>
                        >
                            <div
                                    slot-scope="select"
                                    v-on:click.stop.prevent="select.onOpen"
                                    v-on:focusin="select.focusIn"
                                    v-on:focusout="select.focusOut"
                                    v-on:keyup.esc="select.onClose"
                                    v-on:keyup.up="select.decreaseOptionIndex"
                                    v-on:keyup.down="select.increaseOptionIndex"
                                    v-on:keyup.enter="select.setOptionByIndex"
                                    tabindex="0"
                                <?php if ($mhSearchField->hasIcon()) : ?>
                                    class="myhome-select myhome-select--with-icon"
                                <?php else : ?>
                                    class="myhome-select"
                                <?php endif; ?>
                                    v-bind:class="{
                                        'myhome-select--active': taxonomyField.currentSelectedTermIds.length || select.open,
                                        'myhome-select--open': select.open,
                                        'myhome-select--disabled': taxonomyField.isDisabled,
                                    }"
                            >
                                <?php if ($mhSearchField->hasIcon()) :
                                    $mhIcon = $mhSearchField->getIcon();
                                    ?>
                                    <div class="myhome-select__icon myhome-icon">
                                        <?php if (isset($mhIcon['library']) && $mhIcon['library'] === 'svg' && !empty($mhIcon['value']['url'])) : ?>
                                            <?php echo tdf_load_icon($mhIcon['value']['url']); ?>
                                        <?php else : ?>
                                            <i class="<?php echo esc_attr($mhIcon['value']); ?>"></i>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div
                                        v-if="!taxonomyField.selectedTerms.length"
                                        class="myhome-select__placeholder"
                                >
                                    <?php echo esc_html($mhSearchField->getPlaceholder()) ?>
                                </div>

                                <div class="myhome-select__arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                         viewBox="0 0 7 5" fill="none">
                                        <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                              fill="#2A3946"/>
                                    </svg>
                                </div>

                                <template>
                                    <div
                                            v-if="taxonomyField.selectedTerms.length"
                                            class="myhome-select__placeholder"
                                    >
                                        <div
                                                v-if="taxonomyField.selectedTerms.length === 1"
                                                v-for="term in taxonomyField.selectedTerms"
                                                v-html="term.name"
                                        ></div>

                                        <div
                                                v-if="taxonomyField.selectedTerms.length > 1"
                                                v-html="taxonomyField.selectedTerms.length + ' <?php echo esc_attr(tdf_string('selected')); ?>'"
                                        ></div>
                                    </div>

                                    <div
                                            v-if="taxonomyField.currentSelectedTermIds.length > 0"
                                            class="myhome-select__clear"
                                            v-on:click.stop.prevent="taxonomyField.clear(); select.onClose()"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                             fill="none">
                                            <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                  fill="#F09965"/>
                                        </svg>
                                    </div>

                                        <div
                                            v-show="select.open"
                                            v-cloak
                                            class="<?php echo esc_attr($mhSelectDropdownClass); ?>"
                                            <?php if ($mhUseFixedDropdown) : ?>
                                                v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                                v-bind:style="select.dropdownStyle"
                                            <?php endif; ?>
                                            v-on:click.stop.prevent
                                    >
                                        <?php if ($mhSearchField->searchable()) : ?>
                                            <div class="myhome-select__searchable">
                                                <div class="myhome-input">
                                                    <input
                                                            type="text"
                                                            v-on:input="select.setKeyword($event.target.value)"
                                                            v-bind:value="select.keyword"
                                                            placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                            v-on:keydown.up.prevent.stop
                                                            v-on:keydown.down.prevent.stop
                                                    >
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div v-if="!select.options.length" class="myhome-select__no-options">
                                            <span v-if="!taxonomyField.loadingTerms">
                                                <?php echo esc_html(tdf_string('no_options')); ?>
                                            </span>

                                            <span v-if="taxonomyField.loadingTerms">
                                                <?php echo esc_html(tdf_string('loading_options')); ?>
                                            </span>
                                        </div>

                                        <div
                                                v-for="(option, index) in select.options"
                                                v-bind:key="option.id"
                                                v-on:click.stop.prevent="select.setOption(option)"
                                                class="myhome-select__option"
                                                v-bind:class="{
                                                    'myhome-select__option--active': option.selected,
                                                    'myhome-select__option--highlight': index === select.optionIndex,
                                                    'myhome-select__option--disabled': option.disabled && !option.selected,
                                                }"
                                        >
                                            <div class="myhome-select__label-with-checkbox">
                                                <div class="myhome-select__checkbox-wrapper">
                                                    <div class="myhome-select__checkbox">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"
                                                             viewBox="0 0 10 10" fill="none">
                                                            <path d="M9.76184 0.728889L8.8648 0.0970432C8.6166 -0.0771195 8.27655 -0.0102893 8.11043 0.244879L3.71321 6.96431L1.69244 4.87031C1.48138 4.65159 1.13741 4.65159 0.926348 4.87031L0.1583 5.66619C-0.0527667 5.88491 -0.0527667 6.24133 0.1583 6.46207L3.26567 9.68205C3.43961 9.86229 3.71321 10 3.95946 10C4.2057 10 4.4539 9.84001 4.61415 9.59902L9.90646 1.50857C10.0745 1.2534 10.01 0.903051 9.76184 0.728889Z"
                                                                  fill="#FDFDFE"/>
                                                        </svg>
                                                    </div>
                                                </div>

                                                <div class="myhome-select__value" v-html="option.label"></div>
                                            </div>

                                            <?php if ($mhSearchField->showTermCount()) : ?>
                                                <div class="myhome-select__count-wrapper">
                                                    <div class="myhome-select__count">
                                                        {{ option.count }}
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </mh-select>
                    </div>
                </div>

                <?php if ($mhSearchField->showChildren()) : ?>
                    <template>
                        <mh-taxonomy-search-field
                                v-for="term in taxonomyField.activeParentTerms"
                                v-bind:field="taxonomyField.field"
                                v-bind:initial-terms="taxonomyField.terms"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:term-count="<?php echo esc_attr($mhTermCountExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                v-bind:parent="term.id"
                                v-bind:key="term.id"
                                v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                        >
                            <div slot-scope="taxonomyFieldProps" class="myhome-search-panel myhome-search-form-field">
                                <div class="myhome-search-panel__top">
                                    <div class="myhome-search-panel__label">
                                        {{ term.searchFormPlaceholder }}
                                    </div>

                                    <div
                                            class="myhome-search-panel__circle"
                                            v-bind:class="{'myhome-search-panel__circle--active': taxonomyFieldProps.currentSelectedTermIds.length}"
                                    ></div>
                                </div>

                                <div class="myhome-search-panel__content">
                                    <mh-select
                                            v-bind:options="taxonomyFieldProps.options"
                                            v-bind:multiple="true"
                                            v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                            active-text-class="myhome-select__active-text"
                                            highlight-option-class="myhome-select__option--highlight"
                                            v-on:input="taxonomyFieldProps.addTerm"
                                            order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                            v-bind:disabled="taxonomyFieldProps.isDisabled"
                                            v-bind:is-selected="taxonomyFieldProps.isSelected"
                                            <?php if ($mhUseFixedDropdown) : ?>
                                                v-bind:use-fixed-positioning="true"
                                            <?php endif; ?>
                                    >
                                        <div
                                                slot-scope="select"
                                                v-on:click="select.onOpen"
                                                v-on:focusin="select.focusIn"
                                                v-on:focusout="select.focusOut"
                                                v-on:keyup.esc="select.onClose"
                                                v-on:keyup.up="select.decreaseOptionIndex"
                                                v-on:keyup.down="select.increaseOptionIndex"
                                                v-on:keyup.enter="select.setOptionByIndex"
                                                tabindex="0"
                                                class="myhome-select"
                                                v-bind:class="{
                                                    'myhome-select--active': taxonomyFieldProps.currentSelectedTermIds.length || select.open,
                                                    'myhome-select--open': select.open,
                                                    'myhome-select--disabled': taxonomyFieldProps.isDisabled,
                                                }"
                                        >
                                            <div
                                                    v-if="!taxonomyFieldProps.selectedTerms.length"
                                                    class="myhome-select__placeholder"
                                            >
                                                {{ term.searchFormPlaceholder }}
                                            </div>

                                            <div class="myhome-select__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                                     viewBox="0 0 7 5" fill="none">
                                                    <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                          fill="#2A3946"/>
                                                </svg>
                                            </div>

                                            <div
                                                    v-if="taxonomyFieldProps.selectedTerms.length"
                                                    class="myhome-select__placeholder"
                                            >
                                                <div
                                                        v-if="taxonomyFieldProps.selectedTerms.length === 1"
                                                        v-for="term in taxonomyFieldProps.selectedTerms"
                                                        v-html="term.name"
                                                ></div>

                                                <div
                                                        v-if="taxonomyFieldProps.selectedTerms.length > 1"
                                                        v-html="taxonomyFieldProps.selectedTerms.length + ' <?php echo esc_attr(tdf_string('selected')); ?>'"
                                                ></div>
                                            </div>

                                            <div
                                                    v-if="taxonomyFieldProps.selectedTerms.length > 0"
                                                    class="myhome-select__clear"
                                                    v-on:click.stop.prevent="taxonomyFieldProps.clear(); select.onClose()"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6"
                                                     viewBox="0 0 6 6"
                                                     fill="none">
                                                    <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                          fill="#F09965"/>
                                                </svg>
                                            </div>

                                                <div
                                                    v-if="select.open"
                                                    v-cloak
                                                    class="<?php echo esc_attr($mhSelectDropdownClass); ?>"
                                                    <?php if ($mhUseFixedDropdown) : ?>
                                                        v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                                        v-bind:style="select.dropdownStyle"
                                                    <?php endif; ?>
                                                    v-on:click.stop.prevent
                                            >
                                                <?php if ($mhSearchField->searchable()) : ?>
                                                    <div class="myhome-select__searchable">
                                                        <div class="myhome-input">
                                                            <input
                                                                    type="text"
                                                                    v-on:input="select.setKeyword($event.target.value)"
                                                                    v-bind:value="select.keyword"
                                                                    placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                                    v-on:keydown.up.prevent.stop
                                                                    v-on:keydown.down.prevent.stop
                                                            >
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <div
                                                        v-if="!select.options.length"
                                                        class="myhome-select__no-options"
                                                >
                                                    <span v-if="!taxonomyField.loadingTerms">
                                                        <?php echo esc_html(tdf_string('no_options')); ?>
                                                    </span>

                                                    <span v-if="taxonomyField.loadingTerms">
                                                        <?php echo esc_html(tdf_string('loading_options')); ?>
                                                    </span>
                                                </div>

                                                <div
                                                        v-for="(option, index) in select.options"
                                                        v-bind:key="option.id"
                                                        v-on:click.stop.prevent="select.setOption(option)"
                                                        class="myhome-select__option"
                                                        v-bind:class="{
                                                            'myhome-select__option--active': option.selected,
                                                            'myhome-select__option--highlight': index === select.optionIndex,
                                                            'myhome-select__option--disabled': option.disabled && !option.selected,
                                                        }"
                                                >
                                                    <div class="myhome-select__label-with-checkbox">
                                                        <div class="myhome-select__checkbox-wrapper">
                                                            <div class="myhome-select__checkbox">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="10"
                                                                     height="10"
                                                                     viewBox="0 0 10 10" fill="none">
                                                                    <path d="M9.76184 0.728889L8.8648 0.0970432C8.6166 -0.0771195 8.27655 -0.0102893 8.11043 0.244879L3.71321 6.96431L1.69244 4.87031C1.48138 4.65159 1.13741 4.65159 0.926348 4.87031L0.1583 5.66619C-0.0527667 5.88491 -0.0527667 6.24133 0.1583 6.46207L3.26567 9.68205C3.43961 9.86229 3.71321 10 3.95946 10C4.2057 10 4.4539 9.84001 4.61415 9.59902L9.90646 1.50857C10.0745 1.2534 10.01 0.903051 9.76184 0.728889Z"
                                                                          fill="#FDFDFE"/>
                                                                </svg>
                                                            </div>
                                                        </div>

                                                        <div class="myhome-select__value"
                                                             v-html="option.label"></div>
                                                    </div>

                                                    <?php if ($mhSearchField->showTermCount()) : ?>
                                                        <div class="myhome-select__count-wrapper">
                                                            <div class="myhome-select__count">
                                                                {{ option.count }}
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </mh-select>
                                </div>
                            </div>
                        </mh-taxonomy-search-field>
                    </template>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</mh-taxonomy-search-field>
