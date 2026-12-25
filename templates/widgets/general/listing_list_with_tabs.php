<?php
/* @var Tangibledesign\MyHome\Widgets\General\ListingListWithTabsWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app <?php echo esc_attr($mhCurrentWidget->getFeaturedLabelClasses()); ?>">
    <mh-model-list-with-tabs
            initial-tab="<?php echo esc_attr($mhCurrentWidget->getInitialTab()); ?>"
            v-bind:limit="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
            request-url="<?php echo esc_url(tdf_action_url('myhome/modelWidget/queryByTab')); ?>"
            v-bind:include-excluded="<?php echo esc_attr($mhCurrentWidget->includeExcluded() ? 'true' : 'false'); ?>"
            template="listing_grid_card"
            selector-class="myhome-listing-list-with-tabs__dynamic"
            order-by="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
            v-bind:featured-only="<?php echo esc_attr($mhCurrentWidget->onlyFeatured() ? 'true' : 'false'); ?>"
    >
        <div slot-scope="props" class="myhome-listing-list-with-tabs">
            <div class="myhome-listing-list-with-tabs__head">
                <div class="myhome-listing-list-with-tabs__tabs myhome-tabs">
                    <?php if ($mhCurrentWidget->showAllTab()) : ?>
                        <div
                                class="myhome-tabs__tab myhome-tab-v2"
                                v-bind:class="{'myhome-tab-v2--active': props.tab === 'all'}"
                                v-on:click.prevent="props.setTab('all')"
                        >
                            <?php echo esc_html(tdf_string('all')); ?>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($mhCurrentWidget->getTabs() as $mhTab) : ?>
                        <div
                                class="myhome-tabs__tab myhome-tab-v2"
                                v-bind:class="{'myhome-tab-v2--active': props.tab === '<?php echo esc_attr($mhTab->getId()); ?>'}"
                                v-on:click.prevent="props.setTab('<?php echo esc_attr($mhTab->getId()); ?>')"
                        >
                            <?php echo esc_html($mhTab->getName()); ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="myhome-listing-list-with-tabs__button">
                    <a
                            class="myhome-button myhome-button--primary-1"
                            href="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
                    >
                        <span>
                            <?php echo esc_html(tdf_string('view_all')); ?>
                        </span>
                    </a>
                </div>
            </div>

            <div class="myhome-listing-list-with-tabs__list">
                <template>
                    <div v-if="props.inProgress" class="myhome-listing-grid">
                        <?php for ($mhI = 0; $mhI < $mhCurrentWidget->getLimit(); $mhI++): ?>
                            <?php get_template_part('templates/partials/listing-card/skeleton_listing_card_regular'); ?>
                        <?php endfor; ?>
                    </div>
                </template>

                <div v-if="!props.showContent && !props.inProgress">
                    <?php
                    global $mhModels, $mhShowFeaturedLabel;
                    $mhModels = $mhCurrentWidget->getModels();
                    $mhShowFeaturedLabel = $mhCurrentWidget->showFeaturedLabel();

                    get_template_part('templates/partials/listing_grid_card');
                    ?>
                </div>

                <template v-show="props.showContent && !props.inProgress">
                    <div class="myhome-listing-list-with-tabs__dynamic"></div>
                </template>
            </div>
        </div>
    </mh-model-list-with-tabs>
</div>
