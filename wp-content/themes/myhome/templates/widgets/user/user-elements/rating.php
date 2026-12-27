<?php
$mhElement = $args['element'] ?? null;
if (!$mhElement) {
    return;
}
?>
<div class="myhome-user-elements__rating myhome-app">
    <?php get_template_part('templates/widgets/shared/rating', args: [
        'showSeeReviews' => !empty($mhElement['show_see_reviews_link']),
        'showCount' => false,
    ]); ?>
</div>