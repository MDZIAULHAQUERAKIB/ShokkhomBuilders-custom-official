<?php

use Tangibledesign\MyHome\Widgets\General\Search\SearchWidget;

/* @var SearchWidget $mhCurrentWidget */
global $mhCurrentWidget, $mhSelectedDependencyTerms;

$mhSelectedDependencyTerms = $mhCurrentWidget->getSelectedDependencyTerms($mhCurrentWidget->getInitialFilters());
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
            :dependency-terms="<?php echo htmlspecialchars(json_encode(tdf_app('dependency_terms'))); ?>"
            :initial-filters="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getInitialFilters())); ?>"
            initial-template="<?php echo esc_attr($mhCurrentWidget->getInitialTemplate()); ?>"
            wrapper-class="myhome-search-results__list-results"
            :limit="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
            :initial-page="<?php echo esc_attr($mhCurrentWidget->getCurrentPage()); ?>"
            :initial-count="<?php echo esc_attr($mhCurrentWidget->getCount()); ?>"
            :initial-term-count="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getTermCount())); ?>"
            initial-sort-by="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
            scroll-to-selector=".myhome-search-results"
            card-type="<?php echo esc_attr($mhCurrentWidget->getCardType()); ?>"
            initial-title="<?php echo esc_attr($mhCurrentWidget->getSearchTitle()); ?>"
            initial-description="<?php echo esc_attr($mhCurrentWidget->getSearchDescription()); ?>"
            :update-title="<?php echo esc_attr(tdf_settings()->searchOverrideTitleTag() ? 'true' : 'false'); ?>"
        <?php if ($mhUser) : ?>
            :user-ids="<?php echo htmlspecialchars(json_encode([$mhUser->getId()])); ?>"
            base-url="<?php echo esc_url($mhUser->getUrl()); ?>"
        <?php else : ?>
            base-url="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
        <?php endif; ?>
    >
        <div slot-scope="props" :class="{'myhome-loading': props.inProgress}">
            <?php get_template_part('templates/widgets/general/search/partials/search-form'); ?>

            <div class="myhome-container">
                <?php get_template_part('templates/widgets/general/search/partials/results'); ?>
            </div>
        </div>
    </mh-query-models>
</div>