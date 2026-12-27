<?php
/* @var array $args */

$element = $args['element'] ?? null;
$user = $args['user'] ?? null;
$model = $args['model'] ?? null;

if (
    !$element
    || !$user instanceof \Tangibledesign\Framework\Models\User\User
    || !$model instanceof \Tangibledesign\Framework\Models\Model
) {
    return;
}

if (empty($user->getJobTitle())) {
    return;
}
?>
<div class="myhome-contact-user-box__job-title">
    <?php if (!empty($element['text_before'])) : ?>
        <span class="myhome-contact-user-box__job-title-text-before">
            <?php echo esc_html($element['text_before']); ?>
        </span>
    <?php endif; ?>

    <span class="myhome-contact-user-box__job-title-value">
        <?php echo esc_html($user->getJobTitle()); ?>
    </span>

    <?php if (!empty($element['text_after'])) : ?>
        <span class="myhome-contact-user-box__job-title-text-after">
            <?php echo esc_html($element['text_after']); ?>
        </span>
    <?php endif; ?>
</div>