<?php
/* @var \Tangibledesign\Framework\Search\Field\LocationSearchField $mhSearchField */
global $mhSearchField;
$mhFiltersExpression = $args['filters'] ?? 'props.filters';
$mhDependenciesExpression = $args['dependencies'] ?? 'props.dependencies';
$mhEventChannelExpression = $args['event_channel'] ?? 'props.eventChannel';
$mhExternalActiveExpression = $args['external_active'] ?? 'false';
$mhExternalLabelExpression = $args['external_label'] ?? "''";
$mhExternalOverrideLabelExpression = $args['external_override_label'] ?? "''";
$mhClearExternalExpression = $args['clear_external'] ?? '';
$mhClearExternalForCommitExpression = $args['clear_external_for_commit'] ?? '';
$mhUseFixedDropdown = !empty($args['use_fixed_dropdown']);
$mhSelectDropdownClass = 'myhome-select__dropdown';
$mhAutocompleteDropdownClass = 'myhome-autocomplete-input__dropdown';

$autocompleteClass = 'myhome-autocomplete-input';
if ($mhSearchField->hasIcon()) {
    $autocompleteClass .= ' myhome-autocomplete-input--with-icon';
}

if ($mhSearchField->showRadiusControl()) {
    $autocompleteClass .= ' myhome-autocomplete-input--with-additional-select';
}
?>
<mh-location-search-field
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
        v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
        field-selector=".mh-location-<?php echo esc_attr($mhSearchField->getId()); ?>"
        custom-label="<?php echo esc_attr(tdf_string('selected_area_on_the_map')); ?>"
        v-bind:ask-for-location="<?php echo esc_attr($mhSearchField->askForLocation() ? 'true' : 'false'); ?>"
        active-text-class="myhome-autocomplete-input__option--highlight-text"
        v-bind:current-location="<?php echo esc_attr($mhSearchField->showMyLocationButton() ? 'true' : 'false'); ?>"
        current-location-label="<?php echo esc_attr(tdf_string('my_location')); ?>"
        v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
        v-bind:external-active="<?php echo esc_attr($mhExternalActiveExpression); ?>"
        v-bind:external-label="<?php echo esc_attr($mhExternalLabelExpression); ?>"
        v-bind:external-override-label="<?php echo esc_attr($mhExternalOverrideLabelExpression); ?>"
    <?php if ($mhClearExternalExpression !== '') : ?>
        v-on:clear-external="<?php echo esc_attr($mhClearExternalExpression); ?>"
    <?php endif; ?>
    <?php if ($mhClearExternalForCommitExpression !== '') : ?>
        v-on:clear-external-for-commit="<?php echo esc_attr($mhClearExternalForCommitExpression); ?>"
    <?php endif; ?>
>
    <div
            class="myhome-search-panel myhome-search-form-field"
            slot-scope="locationField"
            v-if="locationField.isVisible"
    >
        <div class="myhome-search-panel__top">
            <div class="myhome-search-panel__label">
                <?php echo esc_html($mhSearchField->getName()); ?>
            </div>

            <div
                    class="myhome-search-panel__circle"
                    v-bind:class="{'myhome-search-panel__circle--active': locationField.isActive}"
            ></div>
        </div>

        <div class="myhome-search-panel__content">
            <div class="myhome-search-panel__fields">
                <div
                        v-on:click.prevent="locationField.focusInput"
                        class="<?php echo esc_attr($autocompleteClass); ?>"
                        v-bind:class="{
                            'myhome-autocomplete-input--active': locationField.keyword.length > 0 || locationField.open || locationField.isActive,
                            'myhome-autocomplete-input--open': locationField.open,
                        }"
                >
                    <?php if ($mhSearchField->hasIcon()) :
                        $mhIcon = $mhSearchField->getIcon(); ?>
                        <div class="myhome-autocomplete-input__icon myhome-icon">
                            <?php if (isset($mhIcon['library']) && $mhIcon['library'] === 'svg' && !empty($mhIcon['value']['url'])) : ?>
                                <?php echo tdf_load_icon($mhIcon['value']['url']); ?>
                            <?php else : ?>
                                <i class="<?php echo esc_attr($mhIcon['value']); ?>"></i>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="myhome-autocomplete-input__input-wrapper">
                        <template>
                            <div
                                    v-if="locationField.loading"
                                    class="myhome-autocomplete-input__loading"
                            >
                                <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                     xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                     width="20px" height="25px" viewBox="0 0 24 30"
                                     style="enable-background:new 0 0 50 50;"
                                     xml:space="preserve">
                                        <rect x="0" y="13" width="4" height="5" class="myhome-fill-primary-1"
                                              fill="#333">
                                            <animate attributeName="height" attributeType="XML"
                                                     values="5;21;5"
                                                     begin="0s" dur="0.8s" repeatCount="indefinite"/>
                                            <animate attributeName="y" attributeType="XML"
                                                     values="13; 5; 13"
                                                     begin="0s" dur="0.8s" repeatCount="indefinite"/>
                                        </rect>
                                    <rect x="10" y="13" width="4" height="5" class="myhome-fill-primary-1" fill="#333">
                                        <animate attributeName="height" attributeType="XML"
                                                 values="5;21;5"
                                                 begin="0.15s" dur="0.8s" repeatCount="indefinite"/>
                                        <animate attributeName="y" attributeType="XML"
                                                 values="13; 5; 13"
                                                 begin="0.15s" dur="0.8s" repeatCount="indefinite"/>
                                    </rect>
                                    <rect x="20" y="13" width="4" height="5" class="myhome-fill-primary-1" fill="#333">
                                        <animate attributeName="height" attributeType="XML"
                                                 values="5;21;5"
                                                 begin="0.3s" dur="0.8s" repeatCount="indefinite"/>
                                        <animate attributeName="y" attributeType="XML"
                                                 values="13; 5; 13"
                                                 begin="0.3s" dur="0.8s" repeatCount="indefinite"/>
                                    </rect>
                                        </svg>
                            </div>

                            <div
                                    v-show="locationField.showPlaceholder"
                                    class="myhome-autocomplete-input__placeholder"
                                    v-html="locationField.placeholder"
                            >
                            </div>
                        </template>

                        <input
                                v-on:click.stop
                                v-on:keyup.stop.prevent
                                v-on:input="locationField.setKeyword($event.target.value)"
                                v-bind:value="locationField.keyword"
                                type="text"
                                placeholder="<?php echo esc_attr($mhSearchField->getPlaceholder()); ?>"
                                v-on:focusin="locationField.focusin"
                                v-on:focusout="locationField.focusout"
                                v-on:keyup.up.stop="locationField.decreaseOptionIndex"
                                v-on:keyup.down.stop="locationField.increaseOptionIndex"
                                v-on:keyup.enter="locationField.setOptionByIndex"
                                v-on:keydown.down.stop.prevent
                                v-on:keydown.up.stop.prevent
                        >
                    </div>

                    <?php
                    if ($mhSearchField->showRadiusControl()) :
                        $mhRadiusOptions = $mhSearchField->getRadiusOptions();
                        $mhRadiusInitial = $mhSearchField->getDefaultRadiusOption();
                        ?>
                        <template>
                            <mh-radius-search-field
                                    v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                    v-bind:filters="<?php echo esc_attr($mhFiltersExpression); ?>"
                                    v-bind:dependencies="<?php echo esc_attr($mhDependenciesExpression); ?>"
                                    v-bind:event-channel="<?php echo esc_attr($mhEventChannelExpression); ?>"
                                <?php if (!empty($mhRadiusInitial)) : ?>
                                    v-bind:initial-radius="<?php echo htmlspecialchars(json_encode($mhRadiusInitial)); ?>"
                                <?php endif; ?>
                                <?php if (!empty($mhRadiusOptions)) : ?>
                                    v-bind:options="<?php echo htmlspecialchars(json_encode($mhRadiusOptions)); ?>"
                                <?php endif; ?>
                            >
                                <div
                                        v-on:click.stop
                                        slot-scope="radiusField"
                                        v-if="radiusField.isVisible && !radiusField.isDisabled"
                                        class="myhome-autocomplete-input__additional-select myhome-radius-field"
                                >
                                    <div
                                            class="myhome-radius-field__clear"
                                            v-on:click.prevent="locationField.clear"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                             fill="none">
                                            <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                  fill="#F09965"/>
                                        </svg>
                                    </div>

                                    <div class="myhome-radius-field__separator"></div>

                                    <mh-select
                                            v-bind:options="radiusField.options"
                                            v-bind:value="radiusField.value"
                                            v-on:input="radiusField.setValue"
                                            active-text-class="myhome-select__active-text"
                                            highlight-option-class="myhome-select__option--highlight"
                                            v-bind:disabled="radiusField.isDisabled"
                                            v-bind:is-selected="radiusField.isSelected"
                                            order-type="static"
                                            <?php if ($mhUseFixedDropdown) : ?>
                                                v-bind:use-fixed-positioning="true"
                                            <?php endif; ?>
                                    >
                                        <div
                                                slot-scope="select"
                                                v-on:focusin="select.focusIn"
                                                v-on:focusout="select.focusOut"
                                                v-on:keyup.esc="select.onClose"
                                                v-on:keyup.up="select.decreaseOptionIndex"
                                                v-on:keyup.down="select.increaseOptionIndex"
                                                v-on:keyup.enter="select.setOptionByIndex"
                                                tabindex="0"
                                                class="myhome-select myhome-select--raw"
                                                v-bind:class="{
                                                    'myhome-select--open': select.open,
                                                }"
                                                v-on:click="select.onOpen"
                                        >
                                            <div v-if="!radiusField.value" class="myhome-select__placeholder">
                                                <?php echo esc_html($mhSearchField->getRadiusPlaceholder()); ?>
                                            </div>

                                            <div v-if="radiusField.value" class="myhome-select__placeholder">
                                                {{ radiusField.value.label }}
                                            </div>

                                            <div class="myhome-select__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                                     viewBox="0 0 7 5" fill="none">
                                                    <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                          fill="#2A3946"/>
                                                </svg>
                                            </div>

                                            <div v-if="select.open"
                                                 v-cloak
                                                 class="<?php echo esc_attr($mhSelectDropdownClass); ?>"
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
                                        </div>
                                    </mh-select>
                                </div>
                            </mh-radius-search-field>
                        </template>
                    <?php endif; ?>

                    <template>
                        <div
                                class="myhome-autocomplete-input__clear"
                                v-on:click.stop.prevent="locationField.clearSelection"
                            <?php if ($mhSearchField->showRadiusControl()) : ?>
                                v-if="locationField.showClear || (locationField.keyword.length > 0 && locationField.value === '')"
                            <?php else : ?>
                                v-if="locationField.showClear || locationField.keyword.length > 0"
                            <?php endif; ?>
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                 fill="none">
                                <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                      fill="#F09965"/>
                            </svg>
                        </div>

                        <div v-if="locationField.open" v-cloak class="<?php echo esc_attr($mhAutocompleteDropdownClass); ?>">
                            <div
                                    class="myhome-autocomplete-input__option"
                                    v-for="(option, index) in locationField.options"
                                    v-bind:key="option.id"
                                    v-on:click.prevent="locationField.setOption(option)"
                                    v-bind:class="{'myhome-autocomplete-input__option--highlight': index === locationField.optionIndex}"
                            >
                                <span v-html="option.formatted"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</mh-location-search-field>
