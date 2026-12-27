<?php
/* @var \Tangibledesign\Framework\Search\Field\KeywordSearchField $mhSearchField */
global $mhSearchField, $mhCurrentWidget;
$mhResetValues = $mhCurrentWidget instanceof \Tangibledesign\Framework\Widgets\General\SearchWidget;
?>
<mh-keyword-search-field
        class="myhome-field myhome-field--keyword"
        request-url="<?php echo esc_url(tdf_action_url('myhome/keyword')); ?>"
        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        :filters="props.filters"
        :min-characters="<?php echo esc_attr($mhSearchField->getMinCharacters()); ?>"
        :taxonomy-keys="<?php echo htmlspecialchars(json_encode($mhSearchField->getTaxonomyKeys())); ?>"
        highlight-option-class="myhome-select__option--highlight-row"
        :keyword-suggestion-limit="<?php echo esc_attr($mhSearchField->getKeywordSuggestionLimit()); ?>"
        active-text-class="myhome-select__option--highlight-text"
        save-search-nonce="<?php echo esc_attr(wp_create_nonce('myhome_save_search')); ?>"
        :reset-values="<?php echo esc_attr($mhResetValues ? 'true' : 'false'); ?>"
>
    <div
            slot-scope="keywordProps"
            :class="{'myhome-field--active': keywordProps.keyword.length > 0}"
    >
        <div class="myhome-relative">
            <div class="myhome-keyword-icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                          d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
            </div>

            <template>
                <div v-show="keywordProps.showPlaceholder" class="myhome-select__placeholder">
                    {{ keywordProps.placeholder }}
                </div>
            </template>

            <input
                    @keyup.stop.prevent
                    @input="keywordProps.setKeyword($event.target.value)"
                    :value="keywordProps.keyword"
                    type="text"
                    placeholder="<?php echo esc_attr($mhSearchField->getPlaceholder()); ?>"
                    @focusin="keywordProps.focusin"
                    @focusout="keywordProps.focusout"
                    @keyup.up.stop="keywordProps.decreaseOptionIndex"
                    @keyup.down.stop="keywordProps.increaseOptionIndex"
                    @keyup.enter="keywordProps.setOptionByIndex"
                    @keydown.down.stop.prevent
                    @keydown.up.stop.prevent
            >

            <template>
                <div
                        v-if="keywordProps.keyword.length > 0"
                        @click.prevent="keywordProps.clear"
                        class="myhome-field__icon myhome-field__icon--clear"
                ></div>

                <div v-if="keywordProps.open" class="myhome-select__dropdown">
                    <div class="myhome-select__options">
                        <div
                                class="myhome-select__option"
                                v-for="(option, index) in keywordProps.options"
                                :key="option.id"
                                @click.prevent="keywordProps.setOption(option)"
                                :class="{'myhome-select__option--highlight-row': index === keywordProps.optionIndex}"
                        >
                            <div v-if="option.keyword !== ''">
                                <span v-html="option.label"></span>

                                <span v-if="option.term !== ''" class="myhome-select__in-category">
                                    <?php echo esc_html(tdf_string('_in')); ?>

                                    <span v-html="option.term"></span>
                                </span>
                            </div>

                            <div v-if="option.keyword === '' && option.label !== ''" v-html="option.label"></div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</mh-keyword-search-field>