<?php

use Tangibledesign\Framework\Core\Image\RenderUserImage;

/* @var Tangibledesign\MyHome\Widgets\Listing\ContactUserBoxWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}

$mhUser = $mhModel->getUser();
if (!$mhUser) {
    return;
}

$mhElements = $mhCurrentWidget->getElements();
$mhMetaElements = $mhElements->filter(static function ($element) {
    return ($element['type'] ?? '') !== 'see_all_listings';
});

$mhSeeAllElement = $mhElements->find(static function ($element) {
    return ($element['type'] ?? '') === 'see_all_listings';
});

$mhRenderableContactButtons = $mhCurrentWidget->getRenderableContactButtons($mhUser);
$mhHasRenderableContactButtons = $mhRenderableContactButtons->isNotEmpty();
$mhShouldShowPhone = $mhCurrentWidget->showPhone() && $mhUser->hasPhone();
$mhShouldShowContactSection = $mhShouldShowPhone || $mhHasRenderableContactButtons;
?>
<div class="myhome-contact-user-box myhome-app">
    <div class="myhome-contact-user-box__header">
        <div class="myhome-contact-user-box__avatar-wrapper">
            <?php if ($mhUser->isFacebookImage()) : ?>
                <div class="myhome-contact-user-box__facebook-icon">
                    <i class="fab fa-facebook"></i>
                </div>
            <?php endif; ?>

            <a
                <?php if (!$mhUser->hasImageUrl('myhome_100_100') && !$mhUser->hasSocialImage()) : ?>
                    class="myhome-contact-user-box__avatar myhome-contact-user-box__avatar--no-image"
                <?php else : ?>
                    class="myhome-contact-user-box__avatar"
                <?php endif; ?>
                    href="<?php echo esc_url($mhUser->getUrl()); ?>"
            >
                <?php RenderUserImage::render($mhUser, 'myhome_100_100', RenderUserImage::PLACEHOLDER_CIRCLE); ?>
            </a>
        </div>

        <div class="myhome-contact-user-box__user">
            <a
                class="myhome-contact-user-box__name"
                href="<?php echo esc_url($mhUser->getUrl()); ?>"
            >
                <?php echo esc_html($mhUser->getDisplayName()); ?>
            </a>

            <?php if ($mhMetaElements->isNotEmpty()) : ?>
                <?php
                // Determine if any meta element will actually render content.
                $mhHasRenderableMeta = false;
                foreach ($mhMetaElements as $mhElement) {
                    $mhType = $mhElement['type'] ?? '';
                    switch ($mhType) {
                        case 'job_title':
                            $mhHasRenderableMeta = !empty($mhUser->getJobTitle());
                            break;
                        case 'rating':
                            $mhHasRenderableMeta = !empty($mhUser->getAccountType()) && !empty($mhUser->getRating());
                            break;
                        case 'address':
                            $mhHasRenderableMeta = !empty($mhUser->getAddress());
                            break;
                        case 'state':
                            // State always renders a label (online/offline)
                            $mhHasRenderableMeta = true;
                            break;
                        default:
                            // Unknown custom element: assume it renders
                            $mhHasRenderableMeta = true;
                            break;
                    }
                    if ($mhHasRenderableMeta) {
                        break;
                    }
                }
                ?>

                <?php if ($mhHasRenderableMeta) : ?>
                    <div class="myhome-contact-user-box__meta">
                        <?php foreach ($mhMetaElements as $mhElement) : ?>
                            <?php get_template_part('templates/widgets/model/contact-user-box/' . $mhElement['type'], args: [
                                'element' => $mhElement,
                                'user' => $mhUser,
                                'model' => $mhModel,
                            ]); ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($mhShouldShowContactSection) : ?>
        <div class="myhome-contact-user-box__contact">
            <?php if ($mhShouldShowPhone) : ?>
                <?php get_template_part('templates/widgets/model/contact-user-box/phone'); ?>
            <?php endif; ?>

            <?php if ($mhHasRenderableContactButtons) : ?>
                <?php get_template_part('templates/widgets/model/contact-user-box/contact_buttons', args: [
                    'model' => $mhModel,
                    'user' => $mhUser,
                    'buttons' => $mhRenderableContactButtons,
                ]); ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($mhSeeAllElement) : ?>
        <div class="myhome-contact-user-box__cta">
            <?php get_template_part('templates/widgets/model/contact-user-box/see_all_listings', args: [
                'element' => $mhSeeAllElement,
                'user' => $mhUser,
                'model' => $mhModel,
            ]); ?>
        </div>
    <?php endif; ?>

    <?php if ($mhCurrentWidget->hasContactForm()) : ?>
        <?php get_template_part('templates/widgets/model/contact-user-box/contact_form'); ?>
    <?php endif; ?>
</div>
