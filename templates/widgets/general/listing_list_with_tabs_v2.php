<?php
/* @var Tangibledesign\MyHome\Widgets\General\ListingListWithTabsV2Widget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app <?php echo esc_attr($mhCurrentWidget->getFeaturedLabelClasses()); ?>">
    <mh-model-list-with-tabs
            initial-tab="<?php echo esc_attr($mhCurrentWidget->getInitialTab()); ?>"
            v-bind:limit="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
            request-url="<?php echo esc_url(tdf_action_url('myhome/modelWidget/queryByTab')); ?>"
            v-bind:include-excluded="<?php echo esc_attr($mhCurrentWidget->includeExcluded() ? 'true' : 'false'); ?>"
            template="listing_grid_<?php echo esc_attr(Tangibledesign\MyHome\Widgets\Helpers\CardType::CARD); ?>"
            selector-class="myhome-listing-list-with-tabs-v2__dynamic"
    >
        <div slot-scope="props" class="myhome-listing-list-with-tabs-v2">
            <div class="myhome-listing-list-with-tabs-v2__head">
                <div class="myhome-listing-list-with-tabs-v2__left">
                    <div class="myhome-heading myhome-heading--left myhome-heading--tablet-left myhome-heading--mobile-left">
                        <?php if ($mhCurrentWidget->hasSmallHeading())  : ?>
                            <h3 class="myhome-heading__small-text">
                                <?php echo esc_html($mhCurrentWidget->getSmallHeading()); ?>
                            </h3>
                        <?php endif; ?>

                        <h2 class="myhome-heading__text">
                            <?php echo wp_kses_post(nl2br($mhCurrentWidget->getHeading())); ?>
                        </h2>
                    </div>
                </div>

                <div class="myhome-listing-list-with-tabs-v2__right">
                    <div class="myhome-listing-list-with-tabs-v2__tabs myhome-tabs">
                        <?php if ($mhCurrentWidget->showAllTab()) : ?>
                            <div
                                    class="myhome-tabs__tab myhome-tab-v2 myhome-tab-v2--primary-2"
                                    v-bind:class="{'myhome-tab-v2--active': props.tab === 'all'}"
                                    v-on:click.prevent="props.setTab('all')"
                            >
                                <?php echo esc_html(tdf_string('all')); ?>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($mhCurrentWidget->getTabs() as $mhTab) : ?>
                            <div
                                    class="myhome-tabs__tab myhome-tab-v2 myhome-tab-v2--primary-2"
                                    v-bind:class="{'myhome-tab-v2--active': props.tab === '<?php echo esc_attr($mhTab->getId()); ?>'}"
                                    v-on:click.prevent="props.setTab('<?php echo esc_attr($mhTab->getId()); ?>')"
                            >
                                <?php echo esc_html($mhTab->getName()); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="myhome-listing-list-with-tabs-v2__button">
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
            </div>

            <div class="myhome-listing-list-with-tabs-v2__list">
                <template>
                    <div v-if="props.inProgress" class="myhome-listing-grid">
                        <?php
                        for ($mhI = 0; $mhI < $mhCurrentWidget->getLimit(); $mhI++):
                            get_template_part('templates/partials/listing-card/skeleton_listing_card_regular');
                        endfor;
                        ?>
                    </div>
                </template>

                <div v-if="!props.showContent && !props.inProgress">
                    <div class="myhome-listing-grid">
                        <?php
                        global $mhCurrentListing;
                        foreach ($mhCurrentWidget->getModels() as $mhCurrentListing) :
                            get_template_part('templates/partials/listing-card/listing_card_regular');
                        endforeach;
                        ?>
                    </div>
                </div>

                <template v-show="props.showContent && !props.inProgress">
                    <div class="myhome-listing-list-with-tabs-v2__dynamic"></div>
                </template>
            </div>
        </div>
    </mh-model-list-with-tabs>
</div>
