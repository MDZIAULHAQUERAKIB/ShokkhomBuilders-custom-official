<?php

use Tangibledesign\MyHome\Widgets\General\Search\SearchVerticalWidget;

/* @var SearchVerticalWidget $mhCurrentWidget */
global $mhCurrentWidget, $mhCurrentListings, $mhSelectedDependencyTerms;

$mhInitialFilters = $mhCurrentWidget->getInitialFilters();
$mhCurrentListings = $mhCurrentWidget->getListings($mhInitialFilters);
$mhSelectedDependencyTerms = $mhCurrentWidget->getSelectedDependencyTerms($mhInitialFilters);
if (is_author()) {
    $mhUser = $mhCurrentWidget->getUser();
} else {
    $mhUser = false;
}
?>
<div class="myhome-app">
    <mh-query-models
            prefix="myhome"
            request-url="<?php echo esc_url(get_rest_url() . 'myhome/v1/listings'); ?>"
            v-bind:dependency-terms="<?php echo htmlspecialchars(json_encode(tdf_app('dependency_terms'))); ?>"
            v-bind:initial-filters="<?php echo htmlspecialchars(json_encode($mhInitialFilters)); ?>"
            initial-template="<?php echo esc_attr($mhCurrentWidget->getInitialTemplate()); ?>"
            wrapper-class="myhome-search-results__list-results"
            v-bind:limit="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
            v-bind:initial-page="<?php echo esc_attr($mhCurrentWidget->getCurrentPage()); ?>"
            v-bind:initial-count="<?php echo esc_attr($mhCurrentWidget->getCount()); ?>"
            initial-sort-by="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
            scroll-to-selector=".myhome-search-results"
            card-type="<?php echo esc_attr(\Tangibledesign\MyHome\Widgets\Helpers\CardType::CARD); ?>"
            row-type="<?php echo esc_attr(\Tangibledesign\MyHome\Widgets\Helpers\CardType::ROW); ?>"
            initial-title="<?php echo esc_attr($mhCurrentWidget->getSearchTitle()); ?>"
            initial-description="<?php echo esc_attr($mhCurrentWidget->getSearchDescription()); ?>"
            v-bind:update-title="<?php echo esc_attr(tdf_settings()->searchOverrideTitleTag() ? 'true' : 'false'); ?>"
        <?php if ($mhCurrentListings->isNotEmpty()) : ?>
            v-bind:initial-term-count="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getTermCount())); ?>"
        <?php endif; ?>
        <?php if ($mhUser) : ?>
            v-bind:user-ids="<?php echo htmlspecialchars(json_encode([$mhUser->getId()])); ?>"
            base-url="<?php echo esc_url($mhUser->getUrl()); ?>"
        <?php else : ?>
            base-url="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
        <?php endif; ?>
        >
            <div
                    slot-scope="props"
                    class="myhome-search-v2"
                    v-bind:class="{'myhome-loading': props.inProgress}"
        >
            <div class="myhome-search-v2__primary-form">
                <?php get_template_part('templates/widgets/general/search/partials/primary_search_form'); ?>
            </div>

            <div class="myhome-search-v2__container">
                <div class="myhome-search-v2__breadcrumbs">
                    <?php get_template_part('templates/widgets/general/search/partials/breadcrumbs'); ?>
                </div>

                <div class="myhome-search-v2__content">
                    <mh-search-sidebar
                            prefix="myhome"
                        <?php if ($mhCurrentWidget->isStickySidebar()) : ?>
                            class="myhome-search-v2__sidebar myhome-search-v2__sidebar--sticky"
                        <?php else : ?>
                            class="myhome-search-v2__sidebar"
                        <?php endif; ?>
                    >
                        <div slot-scope="sidebarProps">
                            <!-- Desktop sidebar -->
                            <div class="myhome-search-v2__sidebar myhome-search-v2__sidebar--desktop">
                                <?php get_template_part('templates/widgets/general/search/partials/sidebar'); ?>
                            </div>

                            <!-- Mobile sidebar (całość w portalu) -->
                            <portal to="footer">
                                <div
                                        class="myhome-search-v2__sidebar-mobile"
                                        v-bind:class="{'myhome-search-v2__sidebar-mobile--open': sidebarProps.open}"
                                >
                                    <div
                                            class="myhome-search-v2__overlay"
                                            v-bind:class="{'myhome-search-v2__overlay--visible': sidebarProps.open}"
                                            v-on:click.stop="sidebarProps.onOpen"
                                    ></div>
                                    <div
                                            class="myhome-search-sidebar myhome-search-sidebar--mobile"
                                            v-bind:class="{'myhome-search-sidebar--mobile-open': sidebarProps.open}"
                                    >
                                        <div class="myhome-search-sidebar__header">
                                            <div
                                                    class="myhome-search-sidebar__close"
                                                    v-on:click.stop.prevent="sidebarProps.onOpen"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                                                     viewBox="0 0 17 17"
                                                     fill="none">
                                                    <path d="M15.9999 15.9999L1 1" stroke="currentColor" stroke-width="2"
                                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M16 1L1 16" stroke="currentColor" stroke-width="2"
                                                          stroke-linecap="round"
                                                          stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <?php get_template_part('templates/widgets/general/search/partials/sidebar'); ?>
                                    </div>
                                </div>
                            </portal>
                        </div>
                    </mh-search-sidebar>

                    <div class="myhome-search-v2__results">
                        <mh-open-sidebar-filters>
                            <div slot-scope="openSidebarFilters" class="myhome-search-v2__more-filters">
                                <button
                                        class="myhome-simple-button myhome-simple-button--full-width myhome-simple-button--height-45 myhome-simple-button--background-primary-1"
                                        v-on:click="openSidebarFilters.onClick"
                                >
                                    <span class="myhome-simple-button__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="16"
                                             viewBox="0 0 14 16" fill="none">
                                            <path d="M0 0V1.49148L0.139205 1.67045L5.09091 7.85511V15.2727L6.10511 14.517L8.65057 12.608L8.90909 12.4091V7.85511L13.8608 1.67045L14 1.49148V0H0ZM1.4517 1.27273H12.5483L7.97443 7H6.02557L1.4517 1.27273ZM6.36364 8.27273H7.63636V11.7727L6.36364 12.7273V8.27273Z"
                                                  fill="#FDFDFE"/>
                                        </svg>
                                    </span>

                                    <?php echo esc_html(tdf_string('more_filters')); ?>
                                </button>
                            </div>
                        </mh-open-sidebar-filters>

                        <?php get_template_part('templates/widgets/general/search/partials/results'); ?>
                    </div>
                </div>
            </div>
        </div>
    </mh-query-models>
</div>
