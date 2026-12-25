<?php

use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Models\User\User;

/* @var array $args */
/* @var Tangibledesign\MyHome\Widgets\Listing\ContactUserBoxWidget $mhCurrentWidget */
global $mhCurrentWidget;

$element = $args['element'] ?? null;
$user = $args['user'] ?? null;
$model = $args['model'] ?? null;

if (
    !$element
    || !$user instanceof User
    || !$model instanceof Model
) {
    return;
}

if (empty($user->getAccountType())) {
    return;
}

$rating = $user->getRating();
if (empty($rating)) {
    return;
}
?>
<div class="myhome-contact-user-box__rating-wrapper">
    <div class="myhome-contact-user-box__rating">
        <?php if (!empty($element['text_before'])) : ?>
            <span class="myhome-contact-user-box__rating-text-before">
                <?php echo esc_html($element['text_before']); ?>
            </span>
        <?php endif; ?>

        <span class="myhome-contact-user-box__rating-value">
            <?php echo esc_html($rating); ?>
        </span>

        <?php if (!empty($element['show_user_ratings_number'])) : ?>
            <div class="myhome-contact-user-box__rating-count">(<?php echo esc_html($user->getReviewNumber()); ?>)</div>
        <?php endif; ?>
    </div>

    <div class="myhome-contact-user-box__stars">
        <?php get_template_part('templates/widgets/shared/rating', args: [
            'showRating' => false,
            'showCount' => false,
            'showStars' => true,
        ]) ?>
    </div>
</div>