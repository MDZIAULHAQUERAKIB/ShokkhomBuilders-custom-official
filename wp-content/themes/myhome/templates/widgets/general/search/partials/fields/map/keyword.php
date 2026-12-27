<?php

use Tangibledesign\Framework\Search\Field\KeywordSearchField;
use Tangibledesign\Framework\Widgets\General\SearchWidget;

/* @var KeywordSearchField $mhSearchField */
global $mhSearchField, $mhCurrentWidget, $mhMapSearchPortalTarget;
$mhResetValues = $mhCurrentWidget instanceof SearchWidget;
$mhAutocompleteClass = 'myhome-autocomplete-input';

if ($mhSearchField->hasIcon()) {
    $mhAutocompleteClass .= ' myhome-autocomplete-input--with-icon';
}
?>
<mh-keyword-search-field
        class="myhome-field-v2 myhome-search-form-field"
        request-url="<?php echo esc_url(tdf_action_url('myhome/keyword')); ?>"
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        v-bind:filters="props.filters"
        v-bind:min-characters="<?php echo esc_attr($mhSearchField->getMinCharacters()); ?>"
        v-bind:taxonomy-keys="<?php echo htmlspecialchars(json_encode($mhSearchField->getTaxonomyKeys())); ?>"
        highlight-option-class="myhome-autocomplete-input__option--highlight"
        v-bind:keyword-suggestion-limit="<?php echo esc_attr($mhSearchField->getKeywordSuggestionLimit()); ?>"
        active-text-class="myhome-autocomplete-input__option--highlight-text"
        save-search-nonce="<?php echo esc_attr(wp_create_nonce('myhome_save_search')); ?>"
        v-bind:reset-values="<?php echo esc_attr($mhResetValues ? 'true' : 'false'); ?>"
        portal-target="<?php echo esc_attr($mhMapSearchPortalTarget); ?>"
>
    <div
            slot-scope="keywordProps"
            class="myhome-map-keyword myhome-field-v2 myhome-search-form-field myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>"
            v-bind="keywordProps.rootAttrs"
    >
        <div
                v-on:click.prevent="keywordProps.focusInput"
                class="<?php echo esc_attr($mhAutocompleteClass); ?>"
                v-bind:class="{
                    'myhome-autocomplete-input--active': keywordProps.keyword.length > 0 || keywordProps.open,
                    'myhome-autocomplete-input--open': keywordProps.open,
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
                            v-show="keywordProps.showPlaceholder"
                            class="myhome-autocomplete-input__placeholder"
                            v-html="keywordProps.placeholder"
                    >
                    </div>
                </template>

                <input
                        v-on:click.stop
                        v-on:keyup.stop.prevent
                        v-on:input="keywordProps.setKeyword($event.target.value)"
                        v-bind:value="keywordProps.keyword"
                        type="text"
                        placeholder="<?php echo esc_attr($mhSearchField->getPlaceholder()); ?>"
                        v-on:focusin="keywordProps.focusin"
                        v-on:focusout="keywordProps.focusout"
                        v-on:keyup.up.stop="keywordProps.decreaseOptionIndex"
                        v-on:keyup.down.stop="keywordProps.increaseOptionIndex"
                        v-on:keyup.enter="keywordProps.setOptionByIndex"
                        v-on:keydown.down.stop.prevent
                        v-on:keydown.up.stop.prevent
                >
            </div>

            <template>
                <div
                        v-if="keywordProps.keyword.length > 0"
                        class="myhome-search-map-v2-endcap myhome-search-map-v2-clear myhome-search-map-v2-clear--autocomplete"
                        v-on:click.stop.prevent="keywordProps.clear"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10"
                         fill="none">
                        <path d="M1 1L9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 1L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <portal v-if="keywordProps.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                    <div
                            v-cloak
                            class="myhome-autocomplete-input__dropdown myhome-map-keyword__dropdown"
                            v-on:mousedown.prevent
                            v-on:click.stop
                            v-bind:style="keywordProps.dropdownStyle"
                            v-bind="keywordProps.dropdownAttrs"
                    >
                        <div
                                v-for="(option, index) in keywordProps.options"
                                v-bind:key="option.id"
                                class="myhome-autocomplete-input__option myhome-map-keyword__option"
                                v-on:click.prevent="keywordProps.setOption(option)"
                                v-bind:class="{'myhome-autocomplete-input__option--highlight': index === keywordProps.optionIndex}"
                        >
                            <div v-if="option.keyword !== ''">
                                <span v-html="option.label"></span>

                                <span v-if="option.term !== ''" class="myhome-autocomplete-input__in-category">
                                    <?php echo esc_html(tdf_string('_in')); ?>

                                    <span v-html="option.term"></span>
                                </span>
                            </div>

                            <div v-if="option.keyword === '' && option.label !== ''" v-html="option.label"></div>
                        </div>
                    </div>
                </portal>
            </template>
        </div>
    </div>
</mh-keyword-search-field>
