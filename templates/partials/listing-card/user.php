<?php

use Tangibledesign\Framework\Core\Image\RenderUserImage;
use Tangibledesign\Framework\Models\User\User;

/* @var array $args */
$mhUser = $args['user'] ?? null;
if (!$mhUser instanceof User) {
    return;
}
?>
<div class="myhome-listing-card-user">
    <div class="myhome-listing-card-user__icon-wrapper">
        <div class="myhome-listing-card-user__icon">
            <?php RenderUserImage::render($mhUser, 'myhome_100_100', RenderUserImage::PLACEHOLDER_CIRCLE); ?>
        </div>
    </div>

    <div class="myhome-listing-card-user__name">
        <?php echo esc_html($mhUser->getDisplayName()); ?>
    </div>
</div>
