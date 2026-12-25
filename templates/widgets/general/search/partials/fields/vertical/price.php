<?php

use Tangibledesign\Framework\Search\Field\PriceSearchField;

/* @var PriceSearchField $mhSearchField */
global $mhSearchField;
$mhFiltersExpression = $args['filters'] ?? 'props.filters';
$mhDependenciesExpression = $args['dependencies'] ?? 'props.dependencies';
$mhEventChannelExpression = $args['event_channel'] ?? 'props.eventChannel';
$mhUseFixedDropdown = !empty($args['use_fixed_dropdown']);
$mhSelectDropdownClass = 'myhome-select__dropdown';
$mhSelectDropdownAutoWidthClass = $mhSelectDropdownClass . ' myhome-select__dropdown--auto-width';

$isHiddenAtStart = $mhSearchField->checkDependency();

if ($isHiddenAtStart) : ?>
    <template>
<?php endif; ?>
    <mh-price-search-field
            v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
            v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
            v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
        <?php if ($mhSearchField->isSelectControl() || $mhSearchField->isRadioControl()) : ?>
            <?php if ($mhSearchField->getCompareType() === PriceSearchField::COMPARE_TYPE_GREATER) : ?>
                field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>_from"
            <?php else : ?>
                field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>_to"
            <?php endif; ?>
            compare-type="<?php echo esc_attr($mhSearchField->getCompareType()); ?>"
            <?php if ($mhSearchField->isSelectControl()) : ?>
                v-bind:options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectOptions())); ?>"
            <?php endif; ?>
        <?php endif; ?>
    >
        <div
                slot-scope="mainPriceField"
            <?php if ($mhSearchField->isSelectControl() || $mhSearchField->isRadioControl()) : ?>
                v-if="mainPriceField.isVisible"
            <?php else : ?>
                v-show="mainPriceField.isVisible"
            <?php endif; ?>
                class="myhome-search-panel myhome-search-form-field myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>"
        >
            <div class="myhome-search-panel__top">
                <div class="myhome-search-panel__label">
                    <?php echo esc_html($mhSearchField->getName()); ?>
                </div>

                <div
                        class="myhome-search-panel__circle"
                        v-bind:class="{'myhome-search-panel__circle--active': mainPriceField.hasAnyValue}"
                ></div>
            </div>

            <div class="myhome-search-panel__content">
                <?php if ($mhSearchField->isSelectControl()) : ?>
                    <mh-select
                            v-bind:options="mainPriceField.options"
                            v-on:input="mainPriceField.setValue"
                            v-bind:is-selected="mainPriceField.isSelected"
                            active-text-class="myhome-select__option--highlight-text"
                            highlight-option-class="myhome-select__option--highlight"
                            order-type="custom"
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
                                    'myhome-select--active': mainPriceField.value !== '' || select.open,
                                    'myhome-select--open': select.open,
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
                                    v-if="mainPriceField.value === ''"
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
                                        v-if="mainPriceField.value !== ''"
                                        class="myhome-select__placeholder"
                                >
                                    <div v-html="mainPriceField.currentValue.name"></div>
                                </div>

                                <div
                                        v-if="mainPriceField.value !== ''"
                                        class="myhome-select__clear"
                                        v-on:click.stop.prevent="mainPriceField.clear(); select.onClose()"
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
                                        class="<?php echo esc_attr($mhSelectDropdownAutoWidthClass); ?>"
                                        <?php if ($mhUseFixedDropdown) : ?>
                                            v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                            v-bind:style="select.dropdownStyle"
                                        <?php endif; ?>
                                        v-on:click.stop.prevent
                                >
                                    <div v-if="!select.options.length" class="myhome-select__no-options">
                                        <?php echo esc_html(tdf_string('no_options')); ?>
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
                                    </div>
                                </div>
                            </template>
                        </div>
                    </mh-select>
                <?php elseif ($mhSearchField->isTextInputRangeControl()) : ?>
                    <div class="myhome-search-panel__fields">
                        <mh-price-search-field
                                class="myhome-search-form-field"
                                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                compare-type="<?php echo esc_attr(PriceSearchField::COMPARE_TYPE_GREATER); ?>"
                        >
                            <div
                                    class="myhome-search-form-field"
                                    slot-scope="priceField"
                                    v-on:click.prevent="priceField.focusInput"
                            >
                                <div
                                    <?php if ($mhSearchField->hasIcon()) : ?>
                                        class="myhome-input myhome-input--with-icon"
                                    <?php else : ?>
                                        class="myhome-input"
                                    <?php endif; ?>
                                        v-bind:class="{'myhome-input--active': priceField.value !== ''}"
                                >
                                    <?php
                                    if ($mhSearchField->hasIcon()) :
                                        $mhIcon = $mhSearchField->getIcon();
                                        ?>
                                        <div class="myhome-icon myhome-input__icon">
                                            <?php if (isset($mhIcon['library']) && $mhIcon['library'] === 'svg' && !empty($mhIcon['value']['url'])) : ?>
                                                <?php echo tdf_load_icon($mhIcon['value']['url']); ?>
                                            <?php else : ?>
                                                <i class="<?php echo esc_attr($mhIcon['value']); ?>"></i>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <input
                                            v-bind:value="priceField.value"
                                            v-on:input="priceField.setValue($event.target.value)"
                                            type="text"
                                            placeholder="<?php echo esc_attr($mhSearchField->getPlaceholderFrom()); ?>"
                                    >

                                    <template>
                                        <div
                                                v-if="priceField.value !== ''"
                                                class="myhome-input__clear"
                                                v-on:click.stop.prevent="priceField.clear"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6"
                                                 viewBox="0 0 6 6"
                                                 fill="none">
                                                <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                      fill="#F09965"/>
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </mh-price-search-field>

                        <mh-price-search-field
                                class="myhome-search-form-field"
                                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                compare-type="<?php echo esc_attr(PriceSearchField::COMPARE_TYPE_LESS); ?>"
                        >
                            <div
                                    class="myhome-search-form-field"
                                    slot-scope="priceField"
                                    v-on:click.prevent="priceField.focusInput"
                            >
                                <div
                                    <?php if ($mhSearchField->hasIcon()) : ?>
                                        class="myhome-input myhome-input--with-icon"
                                    <?php else : ?>
                                        class="myhome-input"
                                    <?php endif; ?>
                                        v-bind:class="{'myhome-input--active': priceField.value !== ''}"
                                >
                                    <?php
                                    if ($mhSearchField->hasIcon()) :
                                        $mhIcon = $mhSearchField->getIcon();
                                        ?>
                                        <div class="myhome-icon myhome-input__icon">
                                            <?php if (isset($mhIcon['library']) && $mhIcon['library'] === 'svg' && !empty($mhIcon['value']['url'])) : ?>
                                                <?php echo tdf_load_icon($mhIcon['value']['url']); ?>
                                            <?php else : ?>
                                                <i class="<?php echo esc_attr($mhIcon['value']); ?>"></i>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <input
                                            v-bind:value="priceField.value"
                                            v-on:input="priceField.setValue($event.target.value)"
                                            type="text"
                                            placeholder="<?php echo esc_attr($mhSearchField->getPlaceholderTo()); ?>"
                                    >

                                    <template>
                                        <div
                                                v-if="priceField.value !== ''"
                                                class="myhome-input__clear"
                                                v-on:click.stop.prevent="priceField.clear"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6"
                                                 viewBox="0 0 6 6"
                                                 fill="none">
                                                <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                      fill="#F09965"/>
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </mh-price-search-field>
                    </div>
                <?php elseif ($mhSearchField->isSelectRangeControl()) : ?>
                    <div class="myhome-search-panel__fields">
                        <mh-price-search-field
                                class="myhome-search-form-field"
                                field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                compare-type="<?php echo esc_attr(PriceSearchField::COMPARE_TYPE_GREATER); ?>"
                                v-bind:options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectFromOptions())); ?>"
                        >
                            <div
                                    class="myhome-search-form-field"
                                    slot-scope="priceField"
                                    v-if="priceField.isVisible"
                            >
                                <mh-select
                                        v-bind:options="priceField.options"
                                        v-on:input="priceField.setValue"
                                        v-bind:is-selected="priceField.isSelected"
                                        active-text-class="myhome-select__option--highlight-text"
                                        highlight-option-class="myhome-select__option--highlight"
                                        order-type="custom"
                                        <?php if ($mhUseFixedDropdown) : ?>
                                            v-bind:use-fixed-positioning="true"
                                        <?php endif; ?>
                                >
                                    <div
                                            v-on:click="select.onOpen"
                                            slot-scope="select"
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
                                                'myhome-select--active': priceField.value !== '' || select.open,
                                                'myhome-select--open': select.open,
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
                                                v-if="priceField.value === ''"
                                                class="myhome-select__placeholder"
                                        >
                                            <div>
                                                <?php echo esc_html($mhSearchField->getPlaceholderFrom()); ?>
                                            </div>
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
                                                    v-if="priceField.value !== ''"
                                                    class="myhome-select__placeholder"
                                                    v-html="priceField.currentValue.name"
                                            >
                                            </div>

                                            <div
                                                    v-if="priceField.value !== ''"
                                                    class="myhome-select__clear"
                                                    v-on:click.stop.prevent="priceField.clear(); select.onClose()"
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
                                                    class="<?php echo esc_attr($mhSelectDropdownAutoWidthClass); ?>"
                                                    <?php if ($mhUseFixedDropdown) : ?>
                                                        v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                                        v-bind:style="select.dropdownStyle"
                                                    <?php endif; ?>
                                            >
                                                <div
                                                        v-for="(option, index) in select.options"
                                                        v-bind:key="option.id"
                                                        v-on:click="select.setOption(option)"
                                                        class="myhome-select__option"
                                                        v-bind:class="{
                                                            'myhome-select__option--active': option.selected,
                                                            'myhome-select__option--highlight': index === select.optionIndex,
                                                            'myhome-select__option--disabled': option.disabled && !option.selected,
                                                        }"
                                                >
                                                    <div class="myhome-select__value" v-html="option.label"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </mh-select>
                            </div>
                        </mh-price-search-field>

                        <mh-price-search-field
                                class="myhome-search-form-field"
                                field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                compare-type="<?php echo esc_attr(PriceSearchField::COMPARE_TYPE_LESS); ?>"
                                v-bind:options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectToOptions())); ?>"
                        >
                            <div
                                    class="myhome-search-form-field"
                                    slot-scope="priceField"
                                    v-if="priceField.isVisible"
                            >
                                <mh-select
                                        v-bind:options="priceField.options"
                                        v-on:input="priceField.setValue"
                                        v-bind:is-selected="priceField.isSelected"
                                        active-text-class="myhome-select__option--highlight-text"
                                        highlight-option-class="myhome-select__option--highlight"
                                        order-type="custom"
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
                                        <?php if ($mhSearchField->hasIcon()) : ?>
                                            class="myhome-select myhome-select--with-icon"
                                        <?php else : ?>
                                            class="myhome-select"
                                        <?php endif; ?>
                                            v-bind:class="{
                                                'myhome-select--active': priceField.value !== '' || select.open,
                                                'myhome-select--open': select.open,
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
                                                v-if="priceField.value === ''"
                                                class="myhome-select__placeholder"
                                        >
                                            <?php echo esc_html($mhSearchField->getPlaceholderTo()); ?>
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
                                                    v-if="priceField.value !== ''"
                                                    class="myhome-select__placeholder"
                                            >
                                                <div v-html="priceField.currentValue.name"></div>
                                            </div>

                                            <div
                                                    v-if="priceField.value !== ''"
                                                    class="myhome-select__clear"
                                                    v-on:click.stop.prevent="priceField.clear(); select.onClose()"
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
                                                    class="<?php echo esc_attr($mhSelectDropdownAutoWidthClass); ?>"
                                                    <?php if ($mhUseFixedDropdown) : ?>
                                                        v-bind:class="{'myhome-select__dropdown--fixed': select.useFixedPositioning}"
                                                        v-bind:style="select.dropdownStyle"
                                                    <?php endif; ?>
                                            >
                                                <div v-if="!select.options.length"
                                                     class="myhome-select__no-options">
                                                    <?php echo esc_html(tdf_string('no_options')); ?>
                                                </div>

                                                <div
                                                        v-for="(option, index) in select.options"
                                                        v-bind:key="option.id"
                                                        v-on:click="select.setOption(option)"
                                                        class="myhome-select__option"
                                                        v-bind:class="{
                                                            'myhome-select__option--active': option.selected,
                                                            'myhome-select__option--highlight': index === select.optionIndex,
                                                            'myhome-select__option--disabled': option.disabled && !option.selected,
                                                        }"
                                                >
                                                    <div class="myhome-select__value" v-html="option.label"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </mh-select>
                            </div>
                        </mh-price-search-field>
                    </div>
                <?php elseif ($mhSearchField->isRadioControl()) : ?>
                    <div class="myhome-search-panel__list">
                        <div
                                class="myhome-search-panel__item"
                                v-on:click="mainPriceField.setValue('')"
                        >
                            <div class="myhome-search-panel__option-button-wrapper">
                                <div
                                        class="myhome-radio"
                                        v-bind:class="{'myhome-radio--active': !mainPriceField.hasAnyValue}"
                                ></div>
                            </div>

                            <div class="myhome-search-panel__item-label">
                                <?php echo esc_html(tdf_string('any')); ?>
                            </div>
                        </div>

                        <?php foreach ($mhSearchField->getSelectOptions() as $mhOption) : ?>
                            <div
                                    class="myhome-search-panel__item"
                                    v-on:click="mainPriceField.setValue('<?php echo esc_attr($mhOption['value']); ?>')"
                            >
                                <div class="myhome-search-panel__option-button-wrapper">
                                    <div
                                            class="myhome-radio"
                                            v-bind:class="{'myhome-radio--active': mainPriceField.value === '<?php echo esc_attr($mhOption['value']); ?>'}"
                                    ></div>
                                </div>

                                <div class="myhome-search-panel__item-label">
                                    <?php echo esc_html($mhOption['name']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </mh-price-search-field>

<?php if ($isHiddenAtStart) : ?>
    </template>
<?php endif; ?>
