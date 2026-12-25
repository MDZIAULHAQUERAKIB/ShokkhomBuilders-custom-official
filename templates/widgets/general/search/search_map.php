<?php

use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\MyHome\Widgets\General\Search\SearchMapWidget;

/* @var SearchMapWidget $mhCurrentWidget */
global $mhCurrentWidget, $mhCurrentListings, $mhSelectedDependencyTerms;

$mhInitialFilters = $mhCurrentWidget->getInitialFilters();
$mhCurrentListings = $mhCurrentWidget->getListings($mhInitialFilters);
$mhSelectedDependencyTerms = $mhCurrentWidget->getSelectedDependencyTerms($mhInitialFilters);
$mhLocationField = tdf_settings()->getCardLocationField()->find(static function ($field) {
    return $field instanceof LocationField;
});

if (!$mhLocationField instanceof LocationField) {
    $mhLocationField = tdf_location_fields()->first(false);
}

if (!$mhLocationField instanceof LocationField) {
    return;
}
?>
<div class="myhome-app">
    <mh-map-tabs
            initial-tab="listings"
            overflow-class="myhome-overflow-hidden"
    >
        <div
                slot-scope="tabs"
                class="myhome-map-search-wrapper"
                :class="{
                    'myhome-map-search-wrapper--map-view': tabs.tab === 'map',
                    'myhome-map-search-wrapper--results-view': tabs.tab === 'listings',
                }"
        >
            <mh-query-models
                    prefix="myhome"
                    base-url="<?php echo esc_url($mhCurrentWidget->getBaseUrl()); ?>"
                    request-url="<?php echo esc_url(get_rest_url() . 'myhome/v1/listings'); ?>"
                    :dependency-terms="<?php echo htmlspecialchars(json_encode(tdf_app('dependency_terms'))); ?>"
                    :initial-filters="<?php echo htmlspecialchars(json_encode($mhInitialFilters)); ?>"
                    initial-template="<?php echo esc_attr($mhCurrentWidget->getInitialTemplate()); ?>"
                    wrapper-class="myhome-search-results__list-results"
                    :limit="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
                    :initial-page="<?php echo esc_attr($mhCurrentWidget->getCurrentPage()); ?>"
                    :initial-count="<?php echo esc_attr($mhCurrentWidget->getCount()); ?>"
                    :initial-term-count="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getTermCount())); ?>"
                    scroll-to-selector=".myhome-search-results"
                    :map="true"
                    :initial-markers="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getMarkers())); ?>"
                    initial-sort-by="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
                    initial-title="<?php echo esc_attr($mhCurrentWidget->getSearchTitle()); ?>"
                    initial-description="<?php echo esc_attr($mhCurrentWidget->getSearchDescription()); ?>"
                    :update-title="<?php echo esc_attr(tdf_settings()->searchOverrideTitleTag() ? 'true' : 'false'); ?>"
                <?php if (tdf_settings()->getCardLocationField()) : ?>
                    :location-field-id="<?php echo esc_attr($mhLocationField->getId()); ?>"
                <?php endif; ?>
            >
                <div
                        slot-scope="props"
                        class="myhome-map-search"
                        :class="{'myhome-loading': props.inProgress}"
                >
                    <div class="myhome-map-search__left">
                        <?php get_template_part('templates/widgets/general/search/search_form'); ?>

                        <div class="myhome-container">
                            <?php get_template_part('templates/widgets/general/search/results'); ?>
                        </div>
                    </div>

                    <div class="myhome-map-search__right">
                        <div class="myhome-map-search__map">
                            <?php get_template_part('templates/widgets/general/search/map'); ?>
                        </div>
                    </div>
                </div>
            </mh-query-models>

            <template v-if="tabs.tab === 'listings'">
                <div
                        class="myhome-search-map-switcher"
                        @click="tabs.setTab('map')"
                >
                    <div class="myhome-search-map-switcher__inner">
                        <div class="myhome-search-map-switcher__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18"
                                 fill="none">
                                <path d="M12.6316 0C10.7714 0 9.26316 1.5036 9.26316 3.35811C9.26316 5.75665 12.6316 9.23481 12.6316 9.23481C12.6316 9.23481 16 5.75665 16 3.35811C16 1.5036 14.4918 0 12.6316 0ZM12.6316 2.15785C13.296 2.15785 13.8355 2.69573 13.8355 3.35811C13.8355 4.0205 13.296 4.55838 12.6316 4.55838C11.9672 4.55838 11.4276 4.0205 11.4276 3.35811C11.4276 2.69573 11.9672 2.15785 12.6316 2.15785ZM5.02632 2.46448L0.529605 4.25831C0.209605 4.38592 0 4.6938 0 5.03717V16.7906C0 17.3841 0.601342 17.791 1.15461 17.5711L5.07895 16.0052L10.1316 17.6842L14.6283 15.892C14.9483 15.7636 15.1579 15.4549 15.1579 15.1115V8.8872C14.5752 9.62598 14.0602 10.1773 13.8421 10.4023L13.4737 10.7827V14.5442L10.9474 15.551V9.8907C10.5019 9.39202 9.86611 8.63442 9.26316 7.73612V15.6264L5.89474 14.5081V4.5223L7.93914 5.20114C7.71851 4.58409 7.57895 3.9609 7.57895 3.35811C7.57895 3.343 7.58224 3.32895 7.58224 3.31384L5.02632 2.46448ZM4.21053 4.59773V14.5425L1.68421 15.551V5.60615L4.21053 4.59773Z"
                                      fill="#FDFDFE"/>
                            </svg>
                        </div>

                        <?php echo esc_html(tdf_string('map_view')); ?>
                    </div>
                </div>
            </template>

            <template v-if="tabs.tab === 'map'">
                <div
                        class="myhome-search-map-switcher"
                        @click="tabs.setTab('listings')"
                >
                    <div class="myhome-search-map-switcher__inner">
                        <div class="myhome-search-map-switcher__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18"
                                 fill="none">
                                <path d="M12.6316 0C10.7714 0 9.26316 1.5036 9.26316 3.35811C9.26316 5.75665 12.6316 9.23481 12.6316 9.23481C12.6316 9.23481 16 5.75665 16 3.35811C16 1.5036 14.4918 0 12.6316 0ZM12.6316 2.15785C13.296 2.15785 13.8355 2.69573 13.8355 3.35811C13.8355 4.0205 13.296 4.55838 12.6316 4.55838C11.9672 4.55838 11.4276 4.0205 11.4276 3.35811C11.4276 2.69573 11.9672 2.15785 12.6316 2.15785ZM5.02632 2.46448L0.529605 4.25831C0.209605 4.38592 0 4.6938 0 5.03717V16.7906C0 17.3841 0.601342 17.791 1.15461 17.5711L5.07895 16.0052L10.1316 17.6842L14.6283 15.892C14.9483 15.7636 15.1579 15.4549 15.1579 15.1115V8.8872C14.5752 9.62598 14.0602 10.1773 13.8421 10.4023L13.4737 10.7827V14.5442L10.9474 15.551V9.8907C10.5019 9.39202 9.86611 8.63442 9.26316 7.73612V15.6264L5.89474 14.5081V4.5223L7.93914 5.20114C7.71851 4.58409 7.57895 3.9609 7.57895 3.35811C7.57895 3.343 7.58224 3.32895 7.58224 3.31384L5.02632 2.46448ZM4.21053 4.59773V14.5425L1.68421 15.551V5.60615L4.21053 4.59773Z"
                                      fill="#FDFDFE"/>
                            </svg>
                        </div>

                        <?php echo esc_html(tdf_string('list_view')); ?>
                    </div>
                </div>
            </template>
        </div>
    </mh-map-tabs>
</div>