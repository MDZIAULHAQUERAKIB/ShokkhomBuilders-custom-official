<?php
/* @var \Tangibledesign\Framework\Search\Field\LocationSearchField $mhSearchField */
global $mhSearchField, $mhMapSearchPortalTarget;
$mhExternalActiveExpression = $args['external_active'] ?? 'false';
$mhExternalLabelExpression = $args['external_label'] ?? "''";
$mhExternalOverrideLabelExpression = $args['external_override_label'] ?? "''";
$mhClearExternalExpression = $args['clear_external'] ?? '';
$mhClearExternalForCommitExpression = $args['clear_external_for_commit'] ?? '';
$mhSelectDropdownClass = 'myhome-select__dropdown';
$mhAutocompleteDropdownClass = 'myhome-autocomplete-input__dropdown myhome-search-map-v2-rail__location-dropdown';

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
        v-bind:filters="props.filters"
        v-bind:dependencies="props.dependencies"
        field-selector=".mh-location-<?php echo esc_attr($mhSearchField->getId()); ?>"
        custom-label="<?php echo esc_attr(tdf_string('selected_area_on_the_map')); ?>"
        v-bind:ask-for-location="<?php echo esc_attr($mhSearchField->askForLocation() ? 'true' : 'false'); ?>"
        active-text-class="myhome-autocomplete-input__option--highlight-text"
        v-bind:current-location="<?php echo esc_attr($mhSearchField->showMyLocationButton() ? 'true' : 'false'); ?>"
        current-location-label="<?php echo esc_attr(tdf_string('my_location')); ?>"
        v-bind:recent-locations-enabled="true"
        v-bind:recent-locations-visible-with-keyword="true"
        recent-locations-label="<?php echo esc_attr(tdf_string('recent_searches')); ?>"
        recent-locations-clear-label="<?php echo esc_attr(tdf_string('clear_all')); ?>"
        portal-target="<?php echo esc_attr($mhMapSearchPortalTarget); ?>"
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
            class="myhome-field-v2 myhome-search-form-field myhome-location-field"
            slot-scope="locationField"
            v-if="locationField.isVisible"
            v-bind="locationField.rootAttrs"
    >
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
                             width="20px" height="25px" viewBox="0 0 24 30" style="enable-background:new 0 0 50 50;"
                             xml:space="preserve">
                        <rect x="0" y="13" width="4" height="5" class="myhome-fill-primary-1" fill="#333">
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
                            v-bind:filters="props.filters"
                            v-bind:dependencies="props.dependencies"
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
                                    class="myhome-search-map-v2-endcap myhome-search-map-v2-clear myhome-search-map-v2-clear--radius"
                                    v-on:click.prevent="locationField.clear"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10"
                                     fill="none">
                                    <path d="M1 1L9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 1L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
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

                                    <div class="myhome-select__arrow myhome-search-map-v2-endcap myhome-search-map-v2-endcap--arrow">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                             viewBox="0 0 7 5" fill="none">
                                            <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                  fill="#2A3946"/>
                                        </svg>
                                    </div>

                                    <div v-if="select.open" v-cloak class="<?php echo esc_attr($mhSelectDropdownClass); ?>">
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
                        class="myhome-search-map-v2-endcap myhome-search-map-v2-clear myhome-search-map-v2-clear--autocomplete"
                        v-on:click.stop.prevent="locationField.clearSelection"
                    <?php if ($mhSearchField->showRadiusControl()) : ?>
                        v-if="locationField.showClear || (locationField.keyword.length > 0 && locationField.value === '')"
                    <?php else : ?>
                        v-if="locationField.showClear || locationField.keyword.length > 0"
                    <?php endif; ?>
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10"
                         fill="none">
                        <path d="M1 1L9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 1L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <portal v-if="locationField.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                    <div
                            v-cloak
                            class="<?php echo esc_attr($mhAutocompleteDropdownClass); ?>"
                            v-on:mousedown.prevent
                            v-on:click.stop
                            v-bind:style="locationField.dropdownStyle"
                            v-bind="locationField.dropdownAttrs"
                    >
                        <div
                                class="myhome-autocomplete-input__option"
                                v-for="(option, index) in locationField.options"
                                v-bind:key="option.id"
                                v-on:click.prevent="locationField.setOption(option)"
                                v-bind:class="{
                                    'myhome-autocomplete-input__option--highlight': index === locationField.optionIndex,
                                    'myhome-autocomplete-input__option--heading': option.type === 'heading',
                                    'myhome-autocomplete-input__option--current-location': option.type === 'currentLocation',
                                    'myhome-autocomplete-input__option--recent-location': option.type === 'recentLocation',
                                }"
                        >
                            <span
                                    v-if="option.type === 'heading'"
                                    class="myhome-search-map-v2-rail__location-recent-heading"
                            >
                                <span
                                        class="myhome-search-map-v2-rail__location-recent-heading-label"
                                        v-html="option.formatted"
                                ></span>
                                <button
                                        type="button"
                                        class="myhome-search-map-v2-rail__location-recent-clear"
                                        v-on:mousedown.prevent.stop
                                        v-on:click.prevent.stop="locationField.clearRecentLocations()"
                                >
                                    {{ locationField.recentLocationsClearLabel }}
                                </button>
                            </span>
                            <span
                                    v-else-if="option.type === 'currentLocation'"
                                    class="myhome-search-map-v2-rail__location-option-with-icon"
                            >
                                <svg
                                        class="myhome-search-map-v2-rail__location-option-icon"
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                        focusable="false"
                                >
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span
                                        class="myhome-search-map-v2-rail__location-option-label"
                                        v-html="option.formatted"
                                ></span>
                            </span>
                            <span
                                    v-else-if="option.type === 'recentLocation'"
                                    class="myhome-search-map-v2-rail__location-recent-option"
                            >
                                <span
                                        class="myhome-search-map-v2-rail__location-option-with-icon"
                                >
                                    <svg
                                            class="myhome-search-map-v2-rail__location-option-icon"
                                            width="16"
                                            height="16"
                                            viewBox="0 0 16 16"
                                            fill="none"
                                            aria-hidden="true"
                                            focusable="false"
                                    >
                                        <circle cx="8" cy="8" r="6.4" stroke="currentColor" stroke-width="1.4"></circle>
                                        <path d="M8 4.2V8l2.4 1.6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span
                                            class="myhome-search-map-v2-rail__location-option-label"
                                            v-html="option.formatted"
                                    ></span>
                                </span>
                                <button
                                        type="button"
                                        class="myhome-search-map-v2-rail__location-recent-remove"
                                        aria-label="<?php echo esc_attr(tdf_string('remove_recent_search')); ?>"
                                        v-on:mousedown.prevent.stop
                                        v-on:click.prevent.stop="locationField.removeRecentLocationOption(option)"
                                >
                                    <svg
                                            class="myhome-search-map-v2-rail__location-recent-remove-icon"
                                            width="13"
                                            height="13"
                                            viewBox="0 0 16 16"
                                            fill="none"
                                            aria-hidden="true"
                                            focusable="false"
                                    >
                                        <path d="M4 4l8 8M12 4l-8 8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                            </span>
                            <span v-else v-html="option.formatted"></span>
                        </div>
                    </div>
                </portal>
            </template>
        </div>
    </div>
</mh-location-search-field>
