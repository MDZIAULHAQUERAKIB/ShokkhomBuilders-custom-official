<?php

use Tangibledesign\Framework\Search\Field\TaxonomySearchField;

/* @var TaxonomySearchField $mhSearchField */
global $mhSearchField;

$showLabel = $args['show_label'] ?? false;
$disableLazyLoadTerms = $mhSearchField->disableLazyLoadTerms();
$mhSelectDropdownClass = 'myhome-select__dropdown';
?>
<mh-taxonomy-search-field
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        v-bind:filters="props.filters"
        v-bind:dependencies="props.dependencies"
        v-bind:term-count="props.termCount"
        v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
    <?php if ($disableLazyLoadTerms) : ?>
        v-bind:initial-terms="<?php echo htmlspecialchars(json_encode($mhSearchField->getTerms())); ?>"
        v-bind:disable-fetch-terms="true"
    <?php else : ?>
        fetch-terms-request-url="<?php echo esc_url(admin_url('admin-post.php?action=' . tdf_prefix() . '/search/terms/fetch')); ?>"
    <?php endif; ?>
>
    <div
            slot-scope="taxonomyField"
            v-if="taxonomyField.isVisible"
            class="myhome-field-v2 myhome-search-form-field myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>"
        <?php if ($mhSearchField->showChildren()) : ?>
            v-bind:class="'myhome-field-v2--' + (taxonomyField.activeParentTerms.length + 1)"
        <?php endif; ?>
    >
        <?php if ($showLabel) : ?>
            <div class="myhome-search-field-label">
                <?php echo esc_html($mhSearchField->getName()); ?>
            </div>
        <?php endif; ?>

        <?php if ($mhSearchField->isSelectControl()) : ?>
            <mh-select
                    v-bind:options="taxonomyField.options"
                    v-on:input="taxonomyField.addTerm"
                    v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                    active-text-class="myhome-select__option--highlight-text"
                    highlight-option-class="myhome-select__option--highlight"
                    order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                    v-bind:disabled="taxonomyField.isDisabled"
                    v-bind:is-selected="taxonomyField.isSelected"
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

            <?php if ($mhSearchField->showChildren()) : ?>
                <template>
                    <mh-taxonomy-search-field
                            v-for="term in taxonomyField.activeParentTerms"
                            v-bind:field="taxonomyField.field"
                            v-bind:initial-terms="taxonomyField.terms"
                            v-bind:filters="props.filters"
                            v-bind:dependencies="props.dependencies"
                            v-bind:term-count="props.termCount"
                            v-bind:parent="term.id"
                            v-bind:key="term.id"
                            v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                    >
                        <div slot-scope="taxonomyFieldProps" class="myhome-search-form-field">
                            <mh-select
                                    v-bind:options="taxonomyFieldProps.options"
                                    v-on:input="taxonomyFieldProps.addTerm"
                                    v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                    active-text-class="myhome-select__active-text"
                                    highlight-option-class="myhome-select__option--highlight"
                                    order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                    v-bind:disabled="taxonomyFieldProps.isDisabled"
                                    v-bind:is-selected="taxonomyFieldProps.isSelected"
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
                    </mh-taxonomy-search-field>
                </template>
            <?php endif; ?>
        <?php elseif ($mhSearchField->isSelectMultipleControl()) : ?>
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

            <?php if ($mhSearchField->showChildren()) : ?>
                <template>
                    <mh-taxonomy-search-field
                            v-for="term in taxonomyField.activeParentTerms"
                            v-bind:field="taxonomyField.field"
                            v-bind:initial-terms="taxonomyField.terms"
                            v-bind:filters="props.filters"
                            v-bind:dependencies="props.dependencies"
                            v-bind:term-count="props.termCount"
                            v-bind:parent="term.id"
                            v-bind:key="term.id"
                            v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                    >
                        <div slot-scope="taxonomyFieldProps" class="myhome-search-form-field">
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
                                </div>
                            </mh-select>
                        </div>
                    </mh-taxonomy-search-field>
                </template>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</mh-taxonomy-search-field>
