<?php

use Tangibledesign\Framework\Search\Field\TaxonomySearchField;

/* @var TaxonomySearchField $mhSearchField */
global $mhSearchField;
$disableLazyLoadTerms = $mhSearchField->disableLazyLoadTerms();
?>
<mh-taxonomy-search-field
        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        :terms="<?php echo htmlspecialchars(json_encode($mhSearchField->getTerms())); ?>"
        :filters="props.filters"
        :dependencies="props.dependencies"
        :term-count="props.termCount"
        :multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
    <?php if ($disableLazyLoadTerms) : ?>
        :initial-terms="<?php echo htmlspecialchars(json_encode($mhSearchField->getTerms())); ?>"
        :disable-fetch-terms="true"
    <?php else : ?>
        fetch-terms-request-url="<?php echo esc_url(admin_url('admin-post.php?action='.tdf_prefix().'/search/terms/fetch')); ?>"
    <?php endif; ?>
>
    <div
            slot-scope="taxonomyField"
            v-if="taxonomyField.isVisible"
            class="myhome-field"
            :class="{
                'myhome-field--1': taxonomyField.activeParentTerms.length === 1,
                'myhome-field--2': taxonomyField.activeParentTerms.length === 2,
                'myhome-field--3': taxonomyField.activeParentTerms.length === 3,
                'myhome-field--4': taxonomyField.activeParentTerms.length === 4,
            }"
    >
        <?php if ($mhSearchField->isSelectControl()) : ?>
            <div class="myhome-field">
                <mh-select
                        :options="taxonomyField.options"
                        @input="taxonomyField.addTerm"
                        :searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                        active-text-class="myhome-select__active-text"
                        highlight-option-class="myhome-select__option--highlight-row"
                        order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                        :disabled="taxonomyField.isDisabled"
                        :is-selected="taxonomyField.isSelected"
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
                        <?php if ($mhSearchField->searchable()) : ?>
                            class="myhome-select myhome-select--searchable"
                        <?php else: ?>
                            class="myhome-select"
                        <?php endif; ?>
                            :class="{
                                'myhome-select__field--active': taxonomyField.selectedTerms.length,
                                'myhome-select--disabled': taxonomyField.isDisabled,
                            }"
                    >
                        <div
                                v-if="!taxonomyField.currentSelectedTermIds.length"
                                @click="select.onOpen"
                                class="myhome-select__field"
                        >
                            <?php echo esc_html($mhSearchField->getPlaceholder()); ?>
                        </div>

                        <template>
                            <div
                                    v-if="taxonomyField.currentSelectedTermIds.length"
                                    @click="select.onOpen"
                                    class="myhome-select__field"
                            >
                                <div
                                        v-if="taxonomyField.currentSelectedTermIds.length === 1"
                                        v-for="term in taxonomyField.selectedTerms"
                                        v-html="term.name"
                                ></div>

                                <div v-if="taxonomyField.currentSelectedTermIds.length > 1">
                                    {{ taxonomyField.selectedTerms.length
                                    }} <?php echo esc_html(tdf_string('selected')); ?>
                                </div>
                            </div>

                            <div v-if="select.open" class="myhome-select__dropdown">
                                <?php if ($mhSearchField->searchable()) : ?>
                                    <div class="myhome-select__search">
                                        <div class="myhome-select__search__inner">
                                            <input
                                                    type="text"
                                                    @input="select.setKeyword($event.target.value)"
                                                    :value="select.keyword"
                                                    placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                    @keydown.up.prevent.stop
                                                    @keydown.down.prevent.stop
                                            >
                                        </div>
                                    </div>
                                <?php endif; ?>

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
                                                'myhome-select__option--highlight-row': index === select.optionIndex,
                                                'myhome-select__option--disabled': option.disabled && !option.selected,
                                            }"
                                    >
                                        <div class="myhome-select__value" v-html="option.label"></div>

                                        <?php if ($mhSearchField->showTermCount()) : ?>
                                            <div class="myhome-select__count">
                                                ({{ option.count }})
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div
                                    v-if="taxonomyField.selectedTermIds.length === 0"
                                    @click.prevent="select.onOpen"
                                    class="myhome-field__icon myhome-field__icon--arrow"
                            ></div>

                            <div
                                    v-if="taxonomyField.currentSelectedTermIds.length > 0"
                                    @click.prevent="taxonomyField.clear"
                                    class="myhome-field__icon myhome-field__icon--clear"
                            ></div>
                        </template>
                    </div>
                </mh-select>
            </div>

            <?php if ($mhSearchField->showChildren()) : ?>
                <template>
                    <mh-taxonomy-search-field
                            v-for="term in taxonomyField.activeParentTerms"
                            :field="taxonomyField.field"
                            :initial-terms="taxonomyField.terms"
                            :filters="props.filters"
                            :dependencies="props.dependencies"
                            :term-count="props.termCount"
                            :parent="term.id"
                            :key="term.id"
                            :multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                    >
                        <div slot-scope="taxonomyFieldProps" class="myhome-field">
                            <mh-select
                                    :options="taxonomyFieldProps.options"
                                    @input="taxonomyFieldProps.addTerm"
                                    :searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                    active-text-class="myhome-select__active-text"
                                    highlight-option-class="myhome-select__option--highlight"
                                    order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                    :disabled="taxonomyFieldProps.isDisabled"
                                    :is-selected="taxonomyFieldProps.isSelected"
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
                                    <?php if ($mhSearchField->searchable()) : ?>
                                        class="myhome-select myhome-select--searchable"
                                    <?php else: ?>
                                        class="myhome-select"
                                    <?php endif; ?>
                                        :class="{
                                            'myhome-select__field--active': taxonomyFieldProps.currentSelectedTermIds.length,
                                            'myhome-select--disabled': taxonomyFieldProps.isDisabled,
                                        }"
                                >
                                    <div
                                            v-if="!taxonomyFieldProps.currentSelectedTermIds.length"
                                            @click="select.onOpen"
                                            class="myhome-select__field"
                                    >
                                        {{ term.searchFormPlaceholder }}
                                    </div>

                                    <div
                                            v-if="taxonomyFieldProps.currentSelectedTermIds.length"
                                            @click="select.onOpen"
                                            class="myhome-select__field"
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

                                    <div v-if="select.open" class="myhome-select__dropdown">
                                        <?php if ($mhSearchField->searchable()) : ?>
                                            <div class="myhome-select__search">
                                                <div class="myhome-select__search__inner">
                                                    <input
                                                            type="text"
                                                            @input="select.setKeyword($event.target.value)"
                                                            :value="select.keyword"
                                                            placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                            @keydown.up.prevent.stop
                                                            @keydown.down.prevent.stop
                                                    >
                                                </div>
                                            </div>
                                        <?php endif; ?>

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

                                                <?php if ($mhSearchField->showTermCount()) : ?>
                                                    <div class="myhome-select__count">
                                                        ({{ option.count }})
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                            v-if="taxonomyFieldProps.currentSelectedTermIds.length === 0"
                                            @click.prevent="select.onOpen"
                                            class="myhome-field__icon myhome-field__icon--arrow"
                                    ></div>

                                    <div
                                            v-if="taxonomyFieldProps.currentSelectedTermIds.length > 0"
                                            @click.prevent="taxonomyFieldProps.clear"
                                            class="myhome-field__icon myhome-field__icon--clear"
                                    ></div>
                                </div>
                            </mh-select>
                        </div>
                    </mh-taxonomy-search-field>
                </template>
            <?php endif; ?>
        <?php elseif ($mhSearchField->isSelectMultipleControl()) : ?>
            <div class="myhome-field">
                <mh-select
                        :options="taxonomyField.options"
                        :multiple="true"
                        :searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                        active-text-class="myhome-select__active-text"
                        highlight-option-class="myhome-select__option--highlight"
                        @input="taxonomyField.addTerm"
                        order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                        :disabled="taxonomyField.isDisabled"
                        :is-selected="taxonomyField.isSelected"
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
                        <?php if ($mhSearchField->searchable()) : ?>
                            class="myhome-select myhome-select--searchable"
                        <?php else: ?>
                            class="myhome-select"
                        <?php endif; ?>
                            :class="{
                                'myhome-select__field--active': taxonomyField.currentSelectedTermIds.length,
                                'myhome-select--disabled': taxonomyField.isDisabled,
                            }"
                    >
                        <div
                                v-if="!taxonomyField.selectedTerms.length"
                                @click="select.onOpen"
                                class="myhome-select__field"
                        >
                            <?php echo esc_html($mhSearchField->getPlaceholder()) ?>
                        </div>

                        <template>
                            <div
                                    v-if="taxonomyField.selectedTerms.length"
                                    @click="select.onOpen"
                            >
                                <div
                                        v-if="taxonomyField.selectedTerms.length === 1"
                                        v-for="term in taxonomyField.selectedTerms"
                                        v-html="term.name"
                                        class="myhome-select__field"
                                ></div>

                                <div
                                        v-if="taxonomyField.selectedTerms.length > 1"
                                        v-html="taxonomyField.selectedTerms.length + ' <?php echo esc_attr(tdf_string('selected')); ?>'"
                                        class="myhome-select__field"
                                ></div>
                            </div>

                            <div v-if="select.open" class="myhome-select__dropdown">
                                <div class="myhome-select__mobile-dropdown-top">
                                    <h3 class="myhome-select__mobile-title">
                                        <?php echo esc_html($mhSearchField->getName()); ?>
                                    </h3>

                                    <div
                                            @click.prevent="select.onClose"
                                            class="myhome-select__mobile-close"
                                    >
                                        <i class="fa fa-times"></i>
                                    </div>
                                </div>

                                <?php if ($mhSearchField->searchable()) : ?>
                                    <div class="myhome-select__search">
                                        <div class="myhome-select__search__inner">
                                            <input
                                                    type="text"
                                                    @input="select.setKeyword($event.target.value)"
                                                    :value="select.keyword"
                                                    placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                    @keydown.up.prevent.stop
                                                    @keydown.down.prevent.stop
                                            >
                                        </div>
                                    </div>
                                <?php endif; ?>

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
                                            <div class="myhome-select__count">
                                                ({{ option.count }})
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="myhome-select__mobile-dropdown-bottom">
                                    <button
                                            @click.prevent="select.onClose"
                                            class="myhome-primary-button myhome-primary-button--icon myhome-primary-button--full-width"
                                    >
                                        <span class="myhome-primary-button__text">
                                            <?php echo esc_html(tdf_string('apply')); ?>
                                        </span>

                                        <span class="myhome-primary-button__icon">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>

                            <div
                                    v-if="taxonomyField.selectedTermIds.length === 0 || select.open"
                                    @click.prevent="select.onOpen"
                                    class="myhome-field__icon myhome-field__icon--arrow"
                            ></div>

                            <div
                                    v-if="taxonomyField.selectedTermIds.length > 0 && !select.open"
                                    @click.prevent="taxonomyField.clear"
                                    class="myhome-field__icon myhome-field__icon--clear"
                            ></div>
                        </template>
                    </div>
                </mh-select>
            </div>

            <?php if ($mhSearchField->showChildren()) : ?>
                <template>
                    <mh-taxonomy-search-field
                            v-for="term in taxonomyField.activeParentTerms"
                            :field="taxonomyField.field"
                            :terms="taxonomyField.terms"
                            :filters="props.filters"
                            :dependencies="props.dependencies"
                            :term-count="props.termCount"
                            :parent="term.id"
                            :key="term.id"
                            :multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                    >
                        <div slot-scope="taxonomyFieldProps" class="myhome-field">
                            <mh-select
                                    :options="taxonomyFieldProps.options"
                                    :multiple="true"
                                    :searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                                    active-text-class="myhome-select__active-text"
                                    highlight-option-class="myhome-select__option--highlight"
                                    @input="taxonomyFieldProps.addTerm"
                                    order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
                                    :disabled="taxonomyFieldProps.isDisabled"
                                    :is-selected="taxonomyFieldProps.isSelected"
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
                                    <?php if ($mhSearchField->searchable()) : ?>
                                        class="myhome-select myhome-select--searchable"
                                    <?php else: ?>
                                        class="myhome-select"
                                    <?php endif; ?>
                                        :class="{
                                            'myhome-select__field--active': taxonomyFieldProps.currentSelectedTermIds.length,
                                            'myhome-select--disabled': taxonomyFieldProps.isDisabled,
                                        }"
                                >
                                    <div
                                            v-if="!taxonomyFieldProps.selectedTerms.length"
                                            @click="select.onOpen"
                                            class="myhome-select__field"
                                    >
                                        {{ term.searchFormPlaceholder }}
                                    </div>

                                    <div
                                            v-if="taxonomyFieldProps.selectedTerms.length"
                                            @click="select.onOpen"
                                    >
                                        <div
                                                v-if="taxonomyFieldProps.selectedTerms.length === 1"
                                                v-for="term in taxonomyFieldProps.selectedTerms"
                                                v-html="term.name"
                                                class="myhome-select__field"
                                        ></div>

                                        <div
                                                v-if="taxonomyFieldProps.selectedTerms.length > 1"
                                                v-html="taxonomyFieldProps.selectedTerms.length + ' <?php echo esc_attr(tdf_string('selected')); ?>'"
                                                class="myhome-select__field"
                                        ></div>
                                    </div>

                                    <div v-if="select.open" class="myhome-select__dropdown">
                                        <div class="myhome-select__mobile-dropdown-top">
                                            <h3 class="myhome-select__mobile-title">
                                                <?php echo esc_html($mhSearchField->getName()); ?>
                                            </h3>

                                            <div
                                                    @click.prevent="select.onClose"
                                                    class="myhome-select__mobile-close"
                                            >
                                                <i class="fa fa-times"></i>
                                            </div>
                                        </div>

                                        <?php if ($mhSearchField->searchable()) : ?>
                                            <div class="myhome-select__search">
                                                <div class="myhome-select__search__inner">
                                                    <input
                                                            type="text"
                                                            @input="select.setKeyword($event.target.value)"
                                                            :value="select.keyword"
                                                            placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                                                            @keydown.up.prevent.stop
                                                            @keydown.down.prevent.stop
                                                    >
                                                </div>
                                            </div>
                                        <?php endif; ?>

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

                                                    <div class="myhome-select__value" v-html="option.label"></div>
                                                </div>

                                                <?php if ($mhSearchField->showTermCount()) : ?>
                                                    <div class="myhome-select__count">
                                                        ({{ option.count }})
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="myhome-select__mobile-dropdown-bottom">
                                            <button
                                                    @click.prevent="select.onClose"
                                                    class="myhome-primary-button myhome-primary-button--icon myhome-primary-button--full-width"
                                            >
                                                <span class="myhome-primary-button__text">
                                                    <?php echo esc_html(tdf_string('apply')); ?>
                                                </span>

                                                <span class="myhome-primary-button__icon">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                            </button>
                                        </div>
                                    </div>

                                    <div
                                            v-if="taxonomyFieldProps.currentSelectedTermIds.length === 0 || select.open"
                                            @click.prevent="select.onOpen"
                                            class="myhome-field__icon myhome-field__icon--arrow"
                                    ></div>

                                    <div
                                            v-if="taxonomyFieldProps.currentSelectedTermIds.length > 0 && !select.open"
                                            @click.prevent="taxonomyFieldProps.clear"
                                            class="myhome-field__icon myhome-field__icon--clear"
                                    ></div>
                                </div>
                            </mh-select>
                        </div>
                    </mh-taxonomy-search-field>
                </template>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</mh-taxonomy-search-field>
