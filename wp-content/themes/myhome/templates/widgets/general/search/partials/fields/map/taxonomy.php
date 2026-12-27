<?php

use Tangibledesign\Framework\Search\Field\TaxonomySearchField;

/* @var TaxonomySearchField $mhSearchField */
global $mhSearchField, $mhMapSearchPortalTarget;

$disableLazyLoadTerms = $mhSearchField->disableLazyLoadTerms();
?>
<mh-taxonomy-search-field
        v-bind:field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        v-bind:filters="props.filters"
        v-bind:dependencies="props.dependencies"
        v-bind:term-count="props.termCount"
        v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
        order-type="<?php echo esc_attr($mhSearchField->getOrderType()); ?>"
    <?php if ($disableLazyLoadTerms) : ?>
        v-bind:initial-terms="<?php echo htmlspecialchars(json_encode($mhSearchField->getTerms())); ?>"
        v-bind:disable-fetch-terms="true"
    <?php else : ?>
        fetch-terms-request-url="<?php echo esc_url(admin_url('admin-post.php?action=' . tdf_prefix() . '/search/terms/fetch')); ?>"
    <?php endif; ?>
>
    <template slot-scope="taxonomyField">
        <mh-map-search-taxonomy-dropdown
                v-if="taxonomyField.isVisible"
                v-bind:selected-term-ids="taxonomyField.selectedTermIds"
                v-bind:selected-terms="taxonomyField.selectedTerms"
                v-bind:multiple="<?php echo esc_attr($mhSearchField->isSelectMultipleControl() ? 'true' : 'false'); ?>"
                v-bind:disabled="taxonomyField.isDisabled"
                v-bind:searchable="<?php echo esc_attr($mhSearchField->searchable() ? 'true' : 'false'); ?>"
                v-bind:show-term-count="<?php echo esc_attr($mhSearchField->showTermCount() ? 'true' : 'false'); ?>"
                placeholder="<?php echo esc_attr($mhSearchField->getPlaceholder()); ?>"
                selected-label="<?php echo esc_attr(tdf_string('selected')); ?>"
                done-label="<?php echo esc_attr(tdf_string('done')); ?>"
                search-placeholder="<?php echo esc_attr(tdf_string('search_dots')); ?>"
                no-options-label="<?php echo esc_attr(tdf_string('no_options')); ?>"
                loading-options-label="<?php echo esc_attr(tdf_string('loading_options')); ?>"
                v-on:apply="taxonomyField.setTerms"
                v-on:clear="taxonomyField.clear"
        >
            <div
                    slot-scope="mapTaxonomy"
                    class="myhome-map-taxonomy myhome-search-form-field"
                    v-bind:class="[
                        'myhome-search-form-field--<?php echo esc_attr($mhSearchField->getKey()); ?>',
                        {
                            'myhome-map-taxonomy--open': mapTaxonomy.open,
                            'myhome-map-taxonomy--disabled': taxonomyField.isDisabled,
                        }
                    ]"
                    v-bind="mapTaxonomy.rootAttrs"
            >
                <button
                        type="button"
                        class="myhome-button myhome-map-taxonomy__trigger"
                        v-bind:class="{
                            'myhome-map-taxonomy__trigger--active': mapTaxonomy.hasCommittedSelection,
                            'myhome-map-taxonomy__trigger--open': mapTaxonomy.open,
                        }"
                        v-bind:disabled="taxonomyField.isDisabled"
                        v-bind:aria-expanded="mapTaxonomy.open ? 'true' : 'false'"
                        aria-haspopup="dialog"
                        v-on:click.stop.prevent="mapTaxonomy.toggleDropdown"
                        v-bind="mapTaxonomy.triggerAttrs"
                >
                    <span class="myhome-map-taxonomy__label" v-html="mapTaxonomy.triggerLabel"></span>

                    <span class="myhome-map-taxonomy__controls">
                        <span
                                v-if="mapTaxonomy.hasCommittedSelection"
                                class="myhome-map-taxonomy__clear myhome-search-map-v2-endcap myhome-search-map-v2-clear"
                                v-on:click.stop.prevent="mapTaxonomy.clearSelection"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <path d="M1 1L9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9 1L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>

                        <span v-else class="myhome-map-taxonomy__arrow myhome-search-map-v2-endcap myhome-search-map-v2-endcap--arrow" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5" viewBox="0 0 7 5" fill="none">
                                <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z" fill="currentColor"/>
                            </svg>
                        </span>
                    </span>
                </button>

                <portal v-if="mapTaxonomy.open" to="<?php echo esc_attr($mhMapSearchPortalTarget); ?>" slim>
                    <div
                            v-cloak
                            class="myhome-map-taxonomy__dropdown"
                            v-bind:class="'myhome-map-taxonomy__dropdown--' + mapTaxonomy.dropdownPlacement"
                            v-on:click.stop
                            v-bind:style="mapTaxonomy.dropdownStyle"
                            v-bind="mapTaxonomy.dropdownAttrs"
                    >
                        <div v-if="mapTaxonomy.searchable" class="myhome-map-taxonomy__search">
                            <div
                                    class="myhome-input"
                                    v-bind:class="{'myhome-input--active': taxonomyField.keyword !== ''}"
                            >
                                <input
                                        type="text"
                                        v-bind:value="taxonomyField.keyword"
                                        v-bind:placeholder="mapTaxonomy.searchPlaceholder"
                                        v-on:input="taxonomyField.setKeyword($event.target.value)"
                                        v-on:keydown.esc.stop.prevent="mapTaxonomy.closeDropdown"
                                >

                                <template>
                                    <div
                                            v-if="taxonomyField.keyword !== ''"
                                            class="myhome-input__clear"
                                            v-on:click.stop.prevent="taxonomyField.setKeyword('')"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6"
                                             fill="none">
                                            <path d="M0.667016 0.000289049C0.534874 0.000452754 0.405782 0.0400233 0.296228 0.113946C0.186675 0.187868 0.101634 0.292787 0.05197 0.415298C0.00230608 0.53781 -0.00972662 0.672352 0.0174091 0.801739C0.0445448 0.931126 0.109617 1.04948 0.204313 1.14169L2.06032 2.99857L0.204313 4.85546C0.140536 4.91672 0.0896183 4.9901 0.0545414 5.07129C0.0194646 5.15249 0.000933792 5.23987 3.43907e-05 5.32832C-0.00086501 5.41677 0.0158851 5.50452 0.0493036 5.58641C0.0827221 5.6683 0.132137 5.7427 0.194655 5.80525C0.257173 5.8678 0.331537 5.91724 0.413391 5.95067C0.495245 5.9841 0.582945 6.00086 0.671354 5.99996C0.759763 5.99906 0.847104 5.98052 0.928262 5.94543C1.00942 5.91034 1.08276 5.85939 1.144 5.79559L3 3.9387L4.856 5.79559C4.91723 5.85939 4.99058 5.91034 5.07173 5.94543C5.15289 5.98053 5.24023 5.99907 5.32864 5.99997C5.41705 6.00087 5.50475 5.98411 5.58661 5.95067C5.66846 5.91724 5.74283 5.8678 5.80535 5.80525C5.86786 5.74271 5.91728 5.66831 5.9507 5.58641C5.98412 5.50452 6.00087 5.41678 5.99997 5.32832C5.99907 5.23987 5.98053 5.15249 5.94546 5.07129C5.91038 4.9901 5.85946 4.91672 5.79568 4.85546L3.93968 2.99857L5.79568 1.14169C5.89171 1.0483 5.9573 0.928073 5.98385 0.796753C6.01041 0.665433 5.99669 0.529151 5.94449 0.405766C5.8923 0.282381 5.80407 0.177648 5.69136 0.105294C5.57865 0.0329402 5.44672 -0.00366036 5.31286 0.000289049C5.14022 0.00543568 4.97636 0.0776237 4.856 0.20156L3 2.05844L1.144 0.20156C1.08199 0.137793 1.00783 0.0871234 0.925898 0.0525512C0.843967 0.017979 0.755935 0.000207391 0.667016 0.000289049Z"
                                                  fill="#F09965"/>
                                        </svg>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="myhome-map-taxonomy__options">
                            <button
                                    v-for="option in taxonomyField.currentOptions"
                                    v-bind:key="option.id"
                                    type="button"
                                    class="myhome-map-taxonomy__option"
                                    v-bind:class="{
                                        'myhome-map-taxonomy__option--selected': mapTaxonomy.isDraftSelected(option.id),
                                        'myhome-select__option--active': mapTaxonomy.isDraftSelected(option.id),
                                        'myhome-map-taxonomy__option--disabled': option.disabled && !mapTaxonomy.isDraftSelected(option.id),
                                    }"
                                    v-bind:disabled="option.disabled && !mapTaxonomy.isDraftSelected(option.id)"
                                    v-on:click.stop.prevent="mapTaxonomy.toggleDraftOption(option)"
                            >
                                <span
                                        class="myhome-map-taxonomy__option-main"
                                        v-bind:class="{'myhome-select__label-with-checkbox': mapTaxonomy.multiple}"
                                >
                                    <span v-if="mapTaxonomy.multiple" class="myhome-select__checkbox-wrapper">
                                        <span
                                                class="myhome-select__checkbox"
                                                v-bind:class="{
                                                    'myhome-checkbox--checked': mapTaxonomy.isDraftSelected(option.id),
                                                }"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"
                                                 viewBox="0 0 10 10" fill="none">
                                                <path d="M9.76184 0.728889L8.8648 0.0970432C8.6166 -0.0771195 8.27655 -0.0102893 8.11043 0.244879L3.71321 6.96431L1.69244 4.87031C1.48138 4.65159 1.13741 4.65159 0.926348 4.87031L0.1583 5.66619C-0.0527667 5.88491 -0.0527667 6.24133 0.1583 6.46207L3.26567 9.68205C3.43961 9.86229 3.71321 10 3.95946 10C4.2057 10 4.4539 9.84001 4.61415 9.59902L9.90646 1.50857C10.0745 1.2534 10.01 0.903051 9.76184 0.728889Z"
                                                      fill="#FDFDFE"/>
                                            </svg>
                                        </span>
                                    </span>

                                    <span v-else class="myhome-map-taxonomy__radio-wrapper">
                                        <span
                                                class="myhome-radio"
                                                v-bind:class="{
                                                    'myhome-radio--active': mapTaxonomy.isDraftSelected(option.id),
                                                }"
                                        ></span>
                                    </span>

                                    <span class="myhome-map-taxonomy__option-label" v-html="option.name"></span>
                                </span>

                                <span v-if="mapTaxonomy.showTermCount" class="myhome-map-taxonomy__count myhome-select__count">
                                    {{ option.count }}
                                </span>
                            </button>

                            <div v-if="!taxonomyField.currentOptions.length" class="myhome-map-taxonomy__empty">
                                {{ taxonomyField.loadingTerms ? mapTaxonomy.loadingOptionsLabel : mapTaxonomy.noOptionsLabel }}
                            </div>
                        </div>

                        <div class="myhome-map-taxonomy__footer">
                            <div class="myhome-map-taxonomy__footer-actions myhome-search-map-v2-footer-actions">
                                <button
                                        type="button"
                                        class="myhome-button myhome-button--regular myhome-button--height-45 myhome-button-border-radius-selector myhome-map-taxonomy__footer-button myhome-map-taxonomy__footer-button--ghost myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--reset"
                                        v-on:click.stop.prevent="mapTaxonomy.clearSelection"
                                >
                                    <?php echo esc_html(tdf_string('clear')); ?>
                                </button>

                                <button
                                        type="button"
                                        class="myhome-button myhome-button--primary-1 myhome-button--height-45 myhome-map-taxonomy__footer-button myhome-map-taxonomy__footer-button--primary myhome-search-map-v2-footer-button myhome-search-map-v2-footer-button--confirm"
                                        v-on:click.stop.prevent="mapTaxonomy.closeDropdown"
                                >
                                    {{ mapTaxonomy.doneLabel }}
                                </button>
                            </div>
                        </div>
                    </div>
                </portal>
            </div>
        </mh-map-search-taxonomy-dropdown>
    </template>
</mh-taxonomy-search-field>
