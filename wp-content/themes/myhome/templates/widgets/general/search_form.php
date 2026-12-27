<?php

use Tangibledesign\MyHome\Widgets\General\SearchFormWidget;

/* @var SearchFormWidget $mhCurrentWidget */
global $mhCurrentWidget, $mhSelectedDependencyTerms;

$mhFields = $mhCurrentWidget->getFields();
$mhMainFieldTaxonomy = $mhCurrentWidget->getMainFieldTaxonomy();
$mhColumns = $mhFields->count() > 3 ? 3 : $mhFields->count();
$mhTermsData = $mhCurrentWidget->getMainFieldTermsData();
$mhMainFieldTerms = $mhCurrentWidget->getMainFieldTerms($mhTermsData);
if ($mhMainFieldTerms->isEmpty() || $mhCurrentWidget->hasMainFieldAllOption()) {
    $mhInitialFilters = null;
} else {
    $mhInitialFilters = $mhCurrentWidget->getInitialFilters($mhMainFieldTerms->first());
}

// Bootstrap selected dependency terms for initial server-side visibility
$mhSelectedDependencyTerms = $mhCurrentWidget->getSelectedDependencyTerms($mhInitialFilters ?? []);
?>
<div class="myhome-app myhome-search-form--wrapper">
    <mh-search-form
            base-url="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
            request-url="<?php echo esc_url(get_rest_url() . 'myhome/v1/listings'); ?>"
            v-bind:dependency-terms="<?php echo htmlspecialchars(json_encode(tdf_app('dependency_terms'))); ?>"
            v-bind:initial-term-count="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getTermCount())); ?>"
            initial-sort-by="<?php echo esc_attr(tdf_slug('newest')); ?>"
            field-selector=".myhome-search-form-field"
            v-bind:max-fields-per-row="3"
        <?php if ($mhInitialFilters) : ?>
            v-bind:initial-filters="<?php echo htmlspecialchars(json_encode($mhInitialFilters)); ?>"
        <?php endif; ?>
    >
        <div
                slot-scope="props"
            <?php if ($mhMainFieldTerms->isNotEmpty()) : ?>
                class="myhome-search-form myhome-search-form--inline-flex"
            <?php else : ?>
                class="myhome-search-form myhome-search-form--inline-flex myhome-search-form--no-tabs"
            <?php endif; ?>
        >
            <?php if ($mhMainFieldTaxonomy && $mhMainFieldTerms->isNotEmpty()) : ?>
                <mh-taxonomy-search-field
                        v-bind:field="<?php echo htmlspecialchars(json_encode($mhMainFieldTaxonomy->getSearchField([]))); ?>"
                        v-bind:initial-terms="<?php echo htmlspecialchars(json_encode($mhMainFieldTerms)); ?>"
                        v-bind:disable-fetch-terms="true"
                        v-bind:filters="props.filters"
                        v-bind:dependencies="props.dependencies"
                        v-bind:term-count="props.termCount"
                        v-bind:multiple="false"
                        v-bind:on-change-clear-other-taxonomies="true"
                >
                    <div class="myhome-search-form__tabs-wrapper" slot-scope="taxonomyField">
                        <div class="myhome-search-form__tabs">
                            <?php if ($mhCurrentWidget->hasMainFieldAllOption()) : ?>
                                <div
                                        v-on:click.prevent="taxonomyField.clear"
                                        class="myhome-search-form__tab"
                                        v-bind:class="{'myhome-search-form__tab--active': taxonomyField.values.length === 0}"
                                >
                                    <?php echo esc_html(tdf_string('all')); ?>
                                </div>
                            <?php endif; ?>

                            <?php foreach ($mhMainFieldTerms as $mhTerm) : ?>
                                <div
                                        v-on:click.prevent="taxonomyField.setTerm(<?php echo esc_attr($mhTerm->getId()); ?>)"
                                        class="myhome-search-form__tab"
                                        v-bind:class="{'myhome-search-form__tab--active': taxonomyField.selectedTermIds.indexOf(<?php echo esc_attr($mhTerm->getId()); ?>) !== -1}"
                                >
                                    <?php echo esc_html($mhTerm->getName()); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </mh-taxonomy-search-field>
            <?php endif; ?>

            <div class="myhome-search-form__inner">
                <div
                        class="myhome-search-form__fields myhome-search-form__fields--initial-<?php echo esc_attr($mhColumns); ?>"
                        v-bind:class="'myhome-search-form__fields--' + props.fieldsNumber"
                >
                    <?php
                    global $mhSearchField;
                    foreach ($mhFields as $mhSearchField) : ?>
                        <?php get_template_part('templates/widgets/general/search/partials/fields/horizontal/' . $mhSearchField->getType()); ?>
                    <?php endforeach; ?>
                </div>

                <button
                        v-on:click.prevent="props.onSearch"
                        class="myhome-search-form__button myhome-button-primary-1-colors-selector"
                        v-bind:class="{ 'myhome-search-form__button--loading': props.inProgress }"
                >
                    <span><?php echo esc_html($mhCurrentWidget->getButtonText()); ?></span>

                    <template>
                        <svg
                                width='40'
                                height='10'
                                viewBox='0 0 120 30'
                                xmlns='http://www.w3.org/2000/svg'
                                fill='#fff'
                                class="myhome-button__loading"
                        >
                            <circle cx='15' cy='15' r='15'>
                                <animate attributeName='r' from='15' to='15' begin='0s'
                                         dur='0.8s' values='15;9;15'
                                         calcMode='linear' repeatCount='indefinite'/>
                            </circle>

                            <circle cx='60' cy='15' r='9' fill-opacity='0.3'>
                                <animate attributeName='r' from='9' to='9' begin='0s'
                                         dur='0.8s' values='9;15;9'
                                         calcMode='linear' repeatCount='indefinite'/>
                            </circle>

                            <circle cx='105' cy='15' r='15'>
                                <animate attributeName='r' from='15' to='15' begin='0s'
                                         dur='0.8s' values='15;9;15'
                                         calcMode='linear' repeatCount='indefinite'/>
                            </circle>
                        </svg>
                    </template>
                </button>

                <div class="myhome-search-form__mobile-button">
                    <button
                            v-on:click.prevent="props.onSearch"
                            class="myhome-button myhome-button--primary-1"
                            v-bind:class="{ 'myhome-button--loading': props.inProgress }"
                    >
                        <span>
                            <?php echo esc_html($mhCurrentWidget->getButtonText()); ?>
                        </span>

                        <template>
                            <svg
                                    width='40'
                                    height='10'
                                    viewBox='0 0 120 30'
                                    xmlns='http://www.w3.org/2000/svg'
                                    fill='#fff'
                                    class="myhome-button__loading"
                            >
                                <circle cx='15' cy='15' r='15'>
                                    <animate attributeName='r' from='15' to='15' begin='0s'
                                             dur='0.8s' values='15;9;15'
                                             calcMode='linear' repeatCount='indefinite'/>
                                    <animate attributeName='fill-opacity' from='1' to='1'
                                             begin='0s' dur='0.8s'
                                             values='1;.5;1'
                                             calcMode='linear' repeatCount='indefinite'/>
                                </circle>

                                <circle cx='60' cy='15' r='9' fill-opacity='0.3'>
                                    <animate attributeName='r' from='9' to='9' begin='0s'
                                             dur='0.8s' values='9;15;9'
                                             calcMode='linear' repeatCount='indefinite'/>
                                    <animate attributeName='fill-opacity' from='0.5' to='0.5'
                                             begin='0s' dur='0.8s'
                                             values='.5;1;.5' calcMode='linear'
                                             repeatCount='indefinite'/>
                                </circle>

                                <circle cx='105' cy='15' r='15'>
                                    <animate attributeName='r' from='15' to='15' begin='0s'
                                             dur='0.8s' values='15;9;15'
                                             calcMode='linear' repeatCount='indefinite'/>
                                    <animate attributeName='fill-opacity' from='1' to='1'
                                             begin='0s' dur='0.8s'
                                             values='1;.5;1'
                                             calcMode='linear' repeatCount='indefinite'/>
                                </circle>
                            </svg>
                        </template>
                    </button>
                </div>
            </div>
        </div>
    </mh-search-form>
</div>
