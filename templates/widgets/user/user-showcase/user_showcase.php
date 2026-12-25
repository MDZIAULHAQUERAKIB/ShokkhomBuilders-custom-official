<?php
/* @var Tangibledesign\MyHome\Widgets\User\UserShowcaseWidget $mhCurrentWidget */
global $mhCurrentWidget;

if (!$mhCurrentWidget->getListingsNumber() && !tdf_settings()->reviewsEnabled()) {
    return;
}

$mhUser = $mhCurrentWidget->getUser();
if (!$mhUser) {
    return;
}
?>
<div class="myhome-user-showcase myhome-app">
    <mh-tabs
            initial-tab="<?php echo esc_attr($mhCurrentWidget->getInitialTab()); ?>"
            tabs-id="myhome-user-showcase"
    >
        <div slot-scope="tabs">
            <div class="myhome-user-showcase__tabs">
                <?php if (!empty($mhCurrentWidget->getListingsNumber())) : ?>
                    <div
                            class="myhome-user-showcase__tab"
                            v-bind:class="{ 'myhome-user-showcase__tab--active': tabs.tab === 'listings' }"
                            v-on:click="tabs.setTab('listings')"
                    >
                        <?php echo esc_html(tdf_string('models') . ' (' . $mhCurrentWidget->getListingsNumber() . ')'); ?>
                    </div>
                <?php endif; ?>

                <?php if (tdf_settings()->reviewsEnabled()) : ?>
                    <div
                            class="myhome-user-showcase__tab"
                            v-bind:class="{ 'myhome-user-showcase__tab--active': tabs.tab === 'reviews' }"
                            v-on:click="tabs.setTab('reviews')"
                    >
                        <?php echo tdf_string('reviews'); ?>
                        <?php if ($mhUser->getReviewNumber() > 0): ?>
                            (<?php echo esc_html($mhUser->getReviewNumber()); ?>)
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="myhome-user-showcase__content">
                <?php if (!empty($mhCurrentWidget->getListingsNumber())): ?>
                    <div v-show="tabs.tab === 'listings'">
                        <?php get_template_part('templates/widgets/user/user-showcase/listings'); ?>
                    </div>
                <?php endif; ?>

                <?php if (tdf_settings()->reviewsEnabled()) : ?>
                    <div v-show="tabs.tab === 'reviews'">
                        <?php get_template_part('templates/widgets/shared/reviews/reviews'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </mh-tabs>
</div>
