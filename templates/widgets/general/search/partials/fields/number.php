<?php

use Tangibledesign\Framework\Search\Field\NumberSearchField;

/* @var NumberSearchField $mhSearchField */
global $mhSearchField, $mhSelectedDependencyTermIds;

if ($mhSearchField->isSelectControl()) :?>
    <mh-select-number-search-field
            field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>"
            :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            :filters="props.filters"
            :dependencies="props.dependencies"
            :options="<?php echo htmlspecialchars(json_encode($mhSearchField->getOptions())); ?>"
            compare-type="<?php echo esc_attr($mhSearchField->getSelectCompareType()); ?>"
    >
        <div
                slot-scope="numberField"
                v-if="numberField.isVisible"
                class="myhome-field"
        >
            <mh-select
                    :options="numberField.options"
                    @input="numberField.setValue"
                    active-text-class="myhome-select__active-text"
                    highlight-option-class="myhome-select__option--highlight"
                    :is-selected="numberField.isSelected"
                    order-type="custom"
            >
                <div
                        slot-scope="select"
                        @focusin="select.focusIn"
                        @focusout="select.focusOut"
                        @keyup.esc="select.onClose"
                        @keyup.up="select.decreaseOptionIndex"
                        @keyup.down="select.increaseOptionIndex"
                        @keyup.enter="select.setOptionByIndex"
                        tabindex="0"
                        class="myhome-select"
                        :class="{
                            'myhome-select__field--active': numberField.value !== '',
                        }"
                >
                    <div
                            v-if="numberField.value === ''"
                            @click="select.onOpen"
                            class="myhome-select__field"
                    >
                        <?php echo esc_html($mhSearchField->getName()); ?>
                    </div>

                    <template>
                        <div
                                v-if="numberField.value !== ''"
                                @click="select.onOpen"
                                class="myhome-select__field"
                        >
                            <div v-html="numberField.currentValue.name"></div>
                        </div>

                        <div v-if="select.open" class="myhome-select__dropdown">
                            <div v-if="!select.options.length" class="myhome-select__no-options">
                                <?php echo esc_html(tdf_string('no_options')); ?>
                            </div>

                            <div class="myhome-select__options">
                                <div
                                        v-for="(option, index) in select.options"
                                        :key="option.id"
                                        @click="select.setOption(option)"
                                        class="myhome-select__option"
                                        :class="{
                                            'myhome-select__option--active': option.selected,
                                            'myhome-select__option--highlight': index === select.optionIndex,
                                            'myhome-select__option--disabled': option.disabled && !option.selected,
                                        }"
                                >
                                    <div class="myhome-select__value" v-html="option.label"></div>
                                </div>
                            </div>
                        </div>

                        <div
                                v-if="numberField.value === ''"
                                @click.prevent="select.onOpen"
                                class="myhome-field__icon myhome-field__icon--arrow"
                        ></div>

                        <div
                                v-if="numberField.value !== ''"
                                @click.prevent="numberField.clear"
                                class="myhome-field__icon myhome-field__icon--clear"
                        ></div>
                    </template>
                </div>
            </mh-select>
        </div>
    </mh-select-number-search-field>
<?php elseif ($mhSearchField->isTextInputRangeControl()) : ?>
    <mh-number-search-field
            :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            :filters="props.filters"
            :dependencies="props.dependencies"
            class="myhome-field myhome-field--double"
    >
        <div slot-scope="mainNumberField" v-if="mainNumberField.isVisible">
            <div class="myhome-field__fields">
                <mh-number-search-field
                        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                        :filters="props.filters"
                        :dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(NumberSearchField::COMPARE_TYPE_GREATER); ?>"
                >
                    <div
                            slot-scope="numberField"
                            class="myhome-field"
                            :class="{'myhome-field--active': numberField.value !== ''}"
                    >
                        <div class="myhome-relative">
                            <input
                                    :value="numberField.value"
                                    @input="numberField.setValue($event.target.value)"
                                    type="text"
                                    placeholder="<?php echo esc_attr($mhSearchField->getPlaceholderFrom()); ?>"
                            >

                            <template>
                                <div
                                        v-if="numberField.value !== ''"
                                        @click.prevent="numberField.clear"
                                        class="myhome-field__icon myhome-field__icon--clear"
                                ></div>
                            </template>
                        </div>
                    </div>
                </mh-number-search-field>

                <mh-number-search-field
                        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                        :filters="props.filters"
                        :dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(NumberSearchField::COMPARE_TYPE_LESS); ?>"
                >
                    <div
                            slot-scope="numberField"
                            class="myhome-field"
                            :class="{'myhome-field--active': numberField.value !== ''}"
                    >
                        <div class="myhome-relative">
                            <input
                                    :value="numberField.value"
                                    @input="numberField.setValue($event.target.value)"
                                    type="text"
                                    placeholder="<?php echo esc_attr($mhSearchField->getPlaceholderTo()); ?>"
                            >

                            <template>
                                <div
                                        v-if="numberField.value !== ''"
                                        @click.prevent="numberField.clear"
                                        class="myhome-field__icon myhome-field__icon--clear"
                                ></div>
                            </template>
                        </div>
                    </div>
                </mh-number-search-field>
            </div>
        </div>
    </mh-number-search-field>
<?php
endif;