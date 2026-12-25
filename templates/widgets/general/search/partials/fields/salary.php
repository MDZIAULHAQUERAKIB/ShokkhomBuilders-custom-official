<?php

use Tangibledesign\Framework\Search\Field\SalarySearchField;

/* @var SalarySearchField $mhSearchField */
global $mhSearchField;

if ($mhSearchField->isSelectControl()) :?>
    <mh-price-search-field
        <?php if ($mhSearchField->getCompareType() === SalarySearchField::COMPARE_TYPE_GREATER) : ?>
            field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>_from"
        <?php else : ?>
            field-key="<?php echo esc_attr($mhSearchField->getKey()); ?>_to"
        <?php endif; ?>
            :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            :filters="props.filters"
            :dependencies="props.dependencies"
            compare-type="<?php echo esc_attr($mhSearchField->getCompareType()); ?>"
            :options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectOptions())); ?>"
    >
        <div slot-scope="salaryField" v-if="salaryField.isVisible">
            <mh-select
                    :options="salaryField.options"
                    @input="salaryField.setValue"
                    :is-selected="salaryField.isSelected"
                    active-text-class="myhome-select__active-text"
                    highlight-option-class="myhome-select__option--highlight"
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
                            'myhome-select__field--active': salaryField.value !== '',
                        }"
                >
                    <div
                            v-if="salaryField.value === ''"
                            @click="select.onOpen"
                            class="myhome-select__field"
                    >
                        <?php echo esc_html($mhSearchField->getName()); ?>
                    </div>

                    <template>
                        <div
                                v-if="salaryField.value !== ''"
                                @click="select.onOpen"
                                class="myhome-select__field"
                        >
                            <div v-html="salaryField.currentValue.name"></div>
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
                                v-if="salaryField.value === ''"
                                @click.prevent="select.onOpen"
                                class="myhome-field__icon myhome-field__icon--arrow"
                        ></div>

                        <div
                                v-if="salaryField.value !== ''"
                                @click.prevent="salaryField.clear"
                                class="myhome-field__icon myhome-field__icon--clear"
                        ></div>
                    </template>
                </div>
            </mh-select>
        </div>
    </mh-price-search-field>
<?php elseif ($mhSearchField->isTextInputRangeControl()) : ?>
    <mh-price-search-field
            :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            :filters="props.filters"
            :dependencies="props.dependencies"
            class="myhome-field myhome-field--double"
    >
        <div slot-scope="mainPriceField" v-if="mainPriceField.isVisible">
            <div class="myhome-field__fields">
                <mh-price-search-field
                        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                        :filters="props.filters"
                        :dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_GREATER); ?>"
                >
                    <div
                            slot-scope="salaryField"
                            class="myhome-field"
                            :class="{'myhome-field--active': salaryField.value !== ''}"
                    >
                        <div class="myhome-relative">
                            <input
                                    :value="salaryField.value"
                                    @input="salaryField.setValue($event.target.value)"
                                    type="text"
                                    placeholder="<?php echo esc_attr($mhSearchField->getPlaceholderFrom()); ?>"
                            >

                            <template>
                                <div
                                        v-if="salaryField.value !== ''"
                                        @click.prevent="salaryField.clear"
                                        class="myhome-field__icon myhome-field__icon--clear"
                                ></div>
                            </template>
                        </div>
                    </div>
                </mh-price-search-field>

                <mh-price-search-field
                        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                        :filters="props.filters"
                        :dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_LESS); ?>"
                >
                    <div
                            slot-scope="salaryField"
                            class="myhome-field"
                            slot-scope="salaryField"
                            :class="{'myhome-field--active': salaryField.value !== ''}"
                    >
                        <div class="myhome-relative">
                            <input
                                    :value="salaryField.value"
                                    @input="salaryField.setValue($event.target.value)"
                                    type="text"
                                    placeholder="<?php echo esc_attr($mhSearchField->getPlaceholderTo()); ?>"
                            >

                            <template>
                                <div
                                        v-if="salaryField.value !== ''"
                                        @click.prevent="salaryField.clear"
                                        class="myhome-field__icon myhome-field__icon--clear"
                                ></div>
                            </template>
                        </div>
                    </div>
                </mh-price-search-field>
            </div>
        </div>
    </mh-price-search-field>
<?php elseif ($mhSearchField->isSelectRangeControl()) : ?>
    <mh-price-search-field
            :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
            :filters="props.filters"
            :dependencies="props.dependencies"
            class="myhome-field myhome-field--double"

    >
        <div slot-scope="mainPriceField" v-if="mainPriceField.isVisible">
            <div class="myhome-field__fields">
                <mh-price-search-field
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_from'); ?>"
                        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        :filters="props.filters"
                        :dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_GREATER); ?>"
                        :options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectFromOptions())); ?>"
                >
                    <div slot-scope="salaryField" v-if="salaryField.isVisible">
                        <mh-select
                                :options="salaryField.options"
                                @input="salaryField.setValue"
                                :is-selected="salaryField.isSelected"
                                active-text-class="myhome-select__active-text"
                                highlight-option-class="myhome-select__option--highlight"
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
                                    'myhome-select__field--active': salaryField.value !== '',
                                }"
                            >
                                <div
                                        v-if="salaryField.value === ''"
                                        @click="select.onOpen"
                                        class="myhome-select__field"
                                >
                                    <?php echo esc_html($mhSearchField->getName()); ?>
                                </div>

                                <template>
                                    <div
                                            v-if="salaryField.value !== ''"
                                            @click="select.onOpen"
                                            class="myhome-select__field"
                                    >
                                        <div v-html="salaryField.currentValue.name"></div>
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
                                            v-if="salaryField.value === ''"
                                            @click.prevent="select.onOpen"
                                            class="myhome-field__icon myhome-field__icon--arrow"
                                    ></div>

                                    <div
                                            v-if="salaryField.value !== ''"
                                            @click.prevent="salaryField.clear"
                                            class="myhome-field__icon myhome-field__icon--clear"
                                    ></div>
                                </template>
                            </div>
                        </mh-select>
                    </div>
                </mh-price-search-field>

                <mh-price-search-field
                        field-key="<?php echo esc_attr($mhSearchField->getKey() . '_to'); ?>"
                        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
                        :filters="props.filters"
                        :dependencies="props.dependencies"
                        compare-type="<?php echo esc_attr(SalarySearchField::COMPARE_TYPE_LESS); ?>"
                        :options="<?php echo htmlspecialchars(json_encode($mhSearchField->getSelectToOptions())); ?>"
                >
                    <div slot-scope="salaryField" v-if="salaryField.isVisible">
                        <mh-select
                                :options="salaryField.options"
                                @input="salaryField.setValue"
                                :is-selected="salaryField.isSelected"
                                active-text-class="myhome-select__active-text"
                                highlight-option-class="myhome-select__option--highlight"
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
                                    'myhome-select__field--active': salaryField.value !== '',
                                }"
                            >
                                <div
                                        v-if="salaryField.value === ''"
                                        @click="select.onOpen"
                                        class="myhome-select__field"
                                >
                                    <?php echo esc_html($mhSearchField->getName()); ?>
                                </div>

                                <template>
                                    <div
                                            v-if="salaryField.value !== ''"
                                            @click="select.onOpen"
                                            class="myhome-select__field"
                                    >
                                        <div v-html="salaryField.currentValue.name"></div>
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
                                            v-if="salaryField.value === ''"
                                            @click.prevent="select.onOpen"
                                            class="myhome-field__icon myhome-field__icon--arrow"
                                    ></div>

                                    <div
                                            v-if="salaryField.value !== ''"
                                            @click.prevent="salaryField.clear"
                                            class="myhome-field__icon myhome-field__icon--clear"
                                    ></div>
                                </template>
                            </div>
                        </mh-select>
                    </div>
                </mh-price-search-field>
            </div>
        </div>
    </mh-price-search-field>
<?php
endif;