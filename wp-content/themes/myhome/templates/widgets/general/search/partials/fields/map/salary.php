<?php

use Tangibledesign\Framework\Search\Field\SalarySearchField;

/* @var SalarySearchField $mhSearchField */
global $mhSearchField, $mhMapSearchPortalTarget, $mhSelectedDependencyTerms;

$isHiddenAtStart = isset($mhSelectedDependencyTerms)
    ? !$mhSearchField->displayAtStart($mhSelectedDependencyTerms)
    : $mhSearchField->checkDependency();

$mhRangeTitle = sprintf(tdf_string('search_field_range'), $mhSearchField->getName());
$mhTextInputRangePlaceholderFrom = tdf_string('no_min');
$mhTextInputRangePlaceholderTo = tdf_string('no_max');
$mhSelectRangePlaceholderFrom = $mhSearchField->hasCustomPlaceholderFrom()
    ? $mhSearchField->getPlaceholderFrom()
    : $mhTextInputRangePlaceholderFrom;
$mhSelectRangePlaceholderTo = $mhSearchField->hasCustomPlaceholderTo()
    ? $mhSearchField->getPlaceholderTo()
    : $mhTextInputRangePlaceholderTo;
?>
<?php if ($mhSearchField->isSelectControl()) : ?>
    <?php if ($isHiddenAtStart) : ?>
        <template>
    <?php endif; ?>
    <mh-price-search-field
        <?php if ($mhSearchField->getCompareType() === SalarySearchField::COMPARE_TYPE_GREATER) : ?>
            field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>_from"
        <?php else : ?>
            field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>_to"
        <?php endif; ?>
            v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            v-bind:filters="props.filters"
            v-bind:dependencies="props.dependencies"
            compare-type="<?php echo esc_attr($mhSearchField->getCompareType()); ?>"
            v-bind:options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectOptions())); ?>"
    >
        <div
            slot-scope="salaryField"
            v-if="salaryField.isVisible"
            class="myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>"
        >
            <mh-map-search-range-dropdown
                mode="single-select"
                portal-target="<?php echo esc_attr($mhMapSearchPortalTarget); ?>"
                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                placeholder="<?php echo esc_attr($mhSearchField->getName()); ?>"
                title="<?php echo esc_attr($mhRangeTitle); ?>"
                done-label="<?php echo esc_attr(tdf_string('done')); ?>"
                v-bind:value="salaryField.value"
                v-bind:options="salaryField.options"
                v-on:apply="salaryField.setValue($event.value)"
                v-on:clear="salaryField.clear()"
            >
                <div
                    slot-scope="mapRange"
                    class="myhome-map-range myhome-search-form-field"
                    v-bind:class="[
                        'myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>',
                        {
                            'myhome-map-range--open': mapRange.open,
                            'myhome-map-range--disabled': mapRange.disabled,
                        }
                    ]"
                    v-bind="mapRange.rootAttrs"
                >
                    <button
                        type="button"
                        class="myhome-button myhome-map-range__trigger"
                        v-bind:class="{
                            'myhome-map-range__trigger--active': mapRange.hasCommittedSelection,
                            'myhome-map-range__trigger--open': mapRange.open,
                        }"
                        v-bind:disabled="mapRange.disabled"
                        v-bind:aria-expanded="mapRange.open ? 'true' : 'false'"
                        aria-haspopup="dialog"
                        v-on:click.stop.prevent="mapRange.toggleDropdown"
                        v-bind="mapRange.triggerAttrs"
                    >
                        <span class="myhome-map-range__label" v-html="mapRange.triggerLabel"></span>

                        <span class="myhome-map-range__controls">
                            <span
                                v-if="mapRange.hasCommittedSelection"
                                class="myhome-map-range__clear myhome-search-map-v2-endcap myhome-search-map-v2-clear"
                                v-on:click.stop.prevent="mapRange.clearSelection"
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

                    <portal v-if="mapRange.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                        <div
                            v-cloak
                            class="myhome-map-range__dropdown myhome-map-range__dropdown--single"
                            v-bind:class="'myhome-map-range__dropdown--' + mapRange.dropdownPlacement"
                            v-on:click.stop
                            v-bind:style="mapRange.dropdownStyle"
                            v-bind="mapRange.dropdownAttrs"
                        >
                            <div class="myhome-map-range__body myhome-map-range__body--single">
                                <div class="myhome-map-range__options">
                                    <button
                                        v-for="option in mapRange.normalizedOptions"
                                        v-bind:key="'value-' + option.value"
                                        type="button"
                                        class="myhome-map-range__option"
                                        v-bind:class="{
                                            'myhome-map-range__option--selected': mapRange.isDraftSelected(option),
                                            'myhome-select__option--active': mapRange.isDraftSelected(option),
                                            'myhome-map-range__option--disabled': option.disabled && !mapRange.isDraftSelected(option),
                                        }"
                                        v-bind:disabled="option.disabled && !mapRange.isDraftSelected(option)"
                                        v-on:click.stop.prevent="mapRange.selectDraftOption(option)"
                                    >
                                        <span class="myhome-map-range__option-main">
                                            <span class="myhome-map-range__radio-wrapper">
                                                <span
                                                    class="myhome-radio"
                                                    v-bind:class="{
                                                        'myhome-radio--active': mapRange.isDraftSelected(option),
                                                    }"
                                                ></span>
                                            </span>

                                            <span class="myhome-map-range__option-label" v-html="option.label"></span>
                                        </span>
                                    </button>

                                    <div v-if="!mapRange.normalizedOptions.length" class="myhome-map-range__empty">
                                        <?php echo esc_html($mhSearchField->getName()); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="myhome-map-range__footer">
                                <div class="myhome-map-range__footer-actions myhome-search-map-v2-footer-actions">
                                    <button
                                        type="button"
                                        class="myhome-button myhome-button--regular myhome-button--height-45 myhome-button-border-radius-selector myhome-map-range__footer-button myhome-map-range__footer-button--ghost myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--reset"
                                        v-on:click.stop.prevent="mapRange.clearSelection"
                                    >
                                        <?php echo esc_html(tdf_string('clear')); ?>
                                    </button>

                                    <button
                                        type="button"
                                        class="myhome-button myhome-button--primary-1 myhome-button--height-45 myhome-map-range__footer-button myhome-map-range__footer-button--primary myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--confirm"
                                        v-on:click.stop.prevent="mapRange.closeDropdown"
                                    >
                                        {{ mapRange.doneLabel }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </portal>
                </div>
            </mh-map-search-range-dropdown>
        </div>
    </mh-price-search-field>
    <?php if ($isHiddenAtStart) : ?>
        </template>
    <?php endif; ?>
<?php elseif ($mhSearchField->isTextInputRangeControl()) : ?>
    <?php if ($isHiddenAtStart) : ?>
        <template>
    <?php endif; ?>
    <mh-price-search-field
            v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            v-bind:filters="props.filters"
            v-bind:dependencies="props.dependencies"
    >
        <div slot-scope="mainSalaryField" v-if="mainSalaryField.isVisible">
            <mh-price-search-field
                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                v-bind:filters="props.filters"
                v-bind:dependencies="props.dependencies"
                compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_GREATER); ?>"
            >
                <template slot-scope="salaryFromField">
                    <mh-price-search-field
                        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                        v-bind:filters="props.filters"
                        v-bind:dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_LESS); ?>"
                    >
                        <div slot-scope="salaryToField" v-if="salaryFromField.isVisible && salaryToField.isVisible">
                            <mh-map-search-range-dropdown
                                mode="text-range"
                                portal-target="<?php echo esc_attr($mhMapSearchPortalTarget); ?>"
                                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                placeholder="<?php echo esc_attr($mhSearchField->getName()); ?>"
                                title="<?php echo esc_attr($mhRangeTitle); ?>"
                                done-label="<?php echo esc_attr(tdf_string('done')); ?>"
                                minimum-label="<?php echo esc_attr(tdf_string('minimum')); ?>"
                                maximum-label="<?php echo esc_attr(tdf_string('maximum')); ?>"
                                from-placeholder="<?php echo esc_attr($mhTextInputRangePlaceholderFrom); ?>"
                                to-placeholder="<?php echo esc_attr($mhTextInputRangePlaceholderTo); ?>"
                                v-bind:from-value="salaryFromField.value"
                                v-bind:to-value="salaryToField.value"
                                v-on:apply="salaryFromField.setValue($event.from); salaryToField.setValue($event.to)"
                                v-on:clear="salaryFromField.clear(); salaryToField.clear()"
                            >
                                <div
                                    slot-scope="mapRange"
                                    class="myhome-map-range myhome-search-form-field"
                                    v-bind:class="[
                                        'myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>',
                                        {
                                            'myhome-map-range--open': mapRange.open,
                                        }
                                    ]"
                                    v-bind="mapRange.rootAttrs"
                                >
                                    <button
                                        type="button"
                                        class="myhome-button myhome-map-range__trigger"
                                        v-bind:class="{
                                            'myhome-map-range__trigger--active': mapRange.hasCommittedSelection,
                                            'myhome-map-range__trigger--open': mapRange.open,
                                        }"
                                        v-bind:aria-expanded="mapRange.open ? 'true' : 'false'"
                                        aria-haspopup="dialog"
                                        v-on:click.stop.prevent="mapRange.toggleDropdown"
                                        v-bind="mapRange.triggerAttrs"
                                    >
                                        <span class="myhome-map-range__label" v-html="mapRange.triggerLabel"></span>

                                        <span class="myhome-map-range__controls">
                                            <span
                                                v-if="mapRange.hasCommittedSelection"
                                                class="myhome-map-range__clear myhome-search-map-v2-endcap myhome-search-map-v2-clear"
                                                v-on:click.stop.prevent="mapRange.clearSelection"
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

                                    <portal v-if="mapRange.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                                        <div
                                            v-cloak
                                            class="myhome-map-range__dropdown"
                                            v-bind:class="'myhome-map-range__dropdown--' + mapRange.dropdownPlacement"
                                            v-on:click.stop
                                            v-bind:style="mapRange.dropdownStyle"
                                            v-bind="mapRange.dropdownAttrs"
                                        >
                                            <div class="myhome-map-range__body">
                                                <div class="myhome-map-range__field">
                                                    <div class="myhome-map-range__field-label">{{ mapRange.minimumLabel }}</div>

                                                    <div class="myhome-map-range__control">
                                                        <input
                                                            v-bind:value="mapRange.draftFromValue"
                                                            type="text"
                                                            v-bind:placeholder="mapRange.fromPlaceholder"
                                                            class="myhome-map-range__input"
                                                            v-bind:class="{
                                                                'myhome-map-range__input--active': mapRange.draftFromValue !== ''
                                                            }"
                                                            v-on:input="mapRange.setDraftFromValue($event.target.value)"
                                                            v-on:keydown.esc.stop.prevent="mapRange.closeDropdown"
                                                        >
                                                    </div>
                                                </div>

                                                <div class="myhome-map-range__field">
                                                    <div class="myhome-map-range__field-label">{{ mapRange.maximumLabel }}</div>

                                                    <div class="myhome-map-range__control">
                                                        <input
                                                            v-bind:value="mapRange.draftToValue"
                                                            type="text"
                                                            v-bind:placeholder="mapRange.toPlaceholder"
                                                            class="myhome-map-range__input"
                                                            v-bind:class="{
                                                                'myhome-map-range__input--active': mapRange.draftToValue !== ''
                                                            }"
                                                            v-on:input="mapRange.setDraftToValue($event.target.value)"
                                                            v-on:keydown.esc.stop.prevent="mapRange.closeDropdown"
                                                        >
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="myhome-map-range__footer">
                                                <div class="myhome-map-range__footer-actions myhome-search-map-v2-footer-actions">
                                                    <button
                                                        type="button"
                                                        class="myhome-button myhome-button--regular myhome-button--height-45 myhome-button-border-radius-selector myhome-map-range__footer-button myhome-map-range__footer-button--ghost myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--reset"
                                                        v-on:click.stop.prevent="mapRange.clearSelection"
                                                    >
                                                        <?php echo esc_html(tdf_string('clear')); ?>
                                                    </button>

                                                    <button
                                                        type="button"
                                                        class="myhome-button myhome-button--primary-1 myhome-button--height-45 myhome-map-range__footer-button myhome-map-range__footer-button--primary myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--confirm"
                                                        v-on:click.stop.prevent="mapRange.closeDropdown"
                                                    >
                                                        {{ mapRange.doneLabel }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </portal>
                                </div>
                            </mh-map-search-range-dropdown>
                        </div>
                    </mh-price-search-field>
                </template>
            </mh-price-search-field>
        </div>
    </mh-price-search-field>
    <?php if ($isHiddenAtStart) : ?>
        </template>
    <?php endif; ?>
<?php elseif ($mhSearchField->isSelectRangeControl()) : ?>
    <?php if ($isHiddenAtStart) : ?>
        <template>
    <?php endif; ?>
    <mh-price-search-field
            v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            v-bind:filters="props.filters"
            v-bind:dependencies="props.dependencies"
    >
        <div slot-scope="mainSalaryField" v-if="mainSalaryField.isVisible">
            <mh-price-search-field
                field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                v-bind:filters="props.filters"
                v-bind:dependencies="props.dependencies"
                compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_GREATER); ?>"
                v-bind:options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectFromOptions())); ?>"
            >
                <template slot-scope="salaryFromField">
                    <mh-price-search-field
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        v-bind:filters="props.filters"
                        v-bind:dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_LESS); ?>"
                        v-bind:options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectToOptions())); ?>"
                    >
                        <div slot-scope="salaryToField" v-if="salaryFromField.isVisible && salaryToField.isVisible">
                            <mh-map-search-range-dropdown
                                mode="select-range"
                                portal-target="<?php echo esc_attr($mhMapSearchPortalTarget); ?>"
                                v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                                placeholder="<?php echo esc_attr($mhSearchField->getName()); ?>"
                                title="<?php echo esc_attr($mhRangeTitle); ?>"
                                done-label="<?php echo esc_attr(tdf_string('done')); ?>"
                                minimum-label="<?php echo esc_attr(tdf_string('minimum')); ?>"
                                maximum-label="<?php echo esc_attr(tdf_string('maximum')); ?>"
                                from-placeholder="<?php echo esc_attr($mhSelectRangePlaceholderFrom); ?>"
                                to-placeholder="<?php echo esc_attr($mhSelectRangePlaceholderTo); ?>"
                                v-bind:from-value="salaryFromField.value"
                                v-bind:to-value="salaryToField.value"
                                v-bind:from-options="salaryFromField.options"
                                v-bind:to-options="salaryToField.options"
                                v-on:apply="salaryFromField.setValue($event.from); salaryToField.setValue($event.to)"
                                v-on:clear="salaryFromField.clear(); salaryToField.clear()"
                            >
                                <div
                                    slot-scope="mapRange"
                                    class="myhome-map-range myhome-search-form-field"
                                    v-bind:class="[
                                        'myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>',
                                        {
                                            'myhome-map-range--open': mapRange.open,
                                        }
                                    ]"
                                    v-bind="mapRange.rootAttrs"
                                >
                                    <button
                                        type="button"
                                        class="myhome-button myhome-map-range__trigger"
                                        v-bind:class="{
                                            'myhome-map-range__trigger--active': mapRange.hasCommittedSelection,
                                            'myhome-map-range__trigger--open': mapRange.open,
                                        }"
                                        v-bind:aria-expanded="mapRange.open ? 'true' : 'false'"
                                        aria-haspopup="dialog"
                                        v-on:click.stop.prevent="mapRange.toggleDropdown"
                                        v-bind="mapRange.triggerAttrs"
                                    >
                                        <span class="myhome-map-range__label" v-html="mapRange.triggerLabel"></span>

                                        <span class="myhome-map-range__controls">
                                            <span
                                                v-if="mapRange.hasCommittedSelection"
                                                class="myhome-map-range__clear myhome-search-map-v2-endcap myhome-search-map-v2-clear"
                                                v-on:click.stop.prevent="mapRange.clearSelection"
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

                                    <portal v-if="mapRange.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                                        <div
                                            v-cloak
                                            class="myhome-map-range__dropdown"
                                            v-bind:class="'myhome-map-range__dropdown--' + mapRange.dropdownPlacement"
                                            v-on:click.stop
                                            v-bind:style="mapRange.dropdownStyle"
                                            v-bind="mapRange.dropdownAttrs"
                                        >
                                            <div class="myhome-map-range__body">
                                                <div class="myhome-map-range__field">
                                                    <div class="myhome-map-range__field-label">{{ mapRange.minimumLabel }}</div>

                                                    <div class="myhome-map-range__control">
                                                        <select
                                                            v-bind:value="mapRange.draftFromValue"
                                                            class="myhome-map-range__select"
                                                            v-bind:class="{
                                                                'myhome-map-range__select--active': mapRange.draftFromValue !== ''
                                                            }"
                                                            v-on:change="mapRange.setDraftFromValue($event.target.value)"
                                                            v-on:keydown.esc.stop.prevent="mapRange.closeDropdown"
                                                        >
                                                            <option value=""><?php echo esc_html($mhSelectRangePlaceholderFrom); ?></option>

                                                            <option
                                                                v-for="option in mapRange.normalizedFromOptions"
                                                                v-bind:key="'from-' + option.value"
                                                                v-bind:value="option.value"
                                                                v-bind:disabled="option.disabled"
                                                                v-html="option.label"
                                                            ></option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="myhome-map-range__field">
                                                    <div class="myhome-map-range__field-label">{{ mapRange.maximumLabel }}</div>

                                                    <div class="myhome-map-range__control">
                                                        <select
                                                            v-bind:value="mapRange.draftToValue"
                                                            class="myhome-map-range__select"
                                                            v-bind:class="{
                                                                'myhome-map-range__select--active': mapRange.draftToValue !== ''
                                                            }"
                                                            v-on:change="mapRange.setDraftToValue($event.target.value)"
                                                            v-on:keydown.esc.stop.prevent="mapRange.closeDropdown"
                                                        >
                                                            <option value=""><?php echo esc_html($mhSelectRangePlaceholderTo); ?></option>

                                                            <option
                                                                v-for="option in mapRange.normalizedToOptions"
                                                                v-bind:key="'to-' + option.value"
                                                                v-bind:value="option.value"
                                                                v-bind:disabled="option.disabled"
                                                                v-html="option.label"
                                                            ></option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="myhome-map-range__footer">
                                                <div class="myhome-map-range__footer-actions myhome-search-map-v2-footer-actions">
                                                    <button
                                                        type="button"
                                                        class="myhome-button myhome-button--regular myhome-button--height-45 myhome-button-border-radius-selector myhome-map-range__footer-button myhome-map-range__footer-button--ghost myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--reset"
                                                        v-on:click.stop.prevent="mapRange.clearSelection"
                                                    >
                                                        <?php echo esc_html(tdf_string('clear')); ?>
                                                    </button>

                                                    <button
                                                        type="button"
                                                        class="myhome-button myhome-button--primary-1 myhome-button--height-45 myhome-map-range__footer-button myhome-map-range__footer-button--primary myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--confirm"
                                                        v-on:click.stop.prevent="mapRange.closeDropdown"
                                                    >
                                                        {{ mapRange.doneLabel }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </portal>
                                </div>
                            </mh-map-search-range-dropdown>
                        </div>
                    </mh-price-search-field>
                </template>
            </mh-price-search-field>
        </div>
    </mh-price-search-field>
    <?php if ($isHiddenAtStart) : ?>
        </template>
    <?php endif; ?>
<?php endif; ?>
