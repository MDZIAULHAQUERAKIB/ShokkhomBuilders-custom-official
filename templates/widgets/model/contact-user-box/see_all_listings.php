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
?>
<a
    class="myhome-button myhome-button--full-width myhome-button-primary-1-selector myhome-contact-user-box__cta-button"
    href="<?php echo esc_url($user->getUrl()); ?>"
>
    <?php if (!empty($element['custom_label'])) : ?>
        <?php echo esc_html($element['custom_label']); ?>
    <?php else : ?>
        <?php echo esc_html(tdf_string('view_all_listings')); ?>
    <?php endif; ?>
</a>
