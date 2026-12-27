<?php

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

add_filter('tdf/portals', static function ($portals) use ($mhCurrentWidget) {
    $portals[] = 'contact_form-' . $mhCurrentWidget->get_id();

    return $portals;
});
?>
<div class="myhome-contact-user-box__form">
    <h3 class="myhome-contact-user-box__form-heading"><?php echo esc_html(tdf_string('get_in_touch')); ?></h3>

    <div class="myhome-contact-user-box__form-content">
        <?php $mhCurrentWidget->displayContactForm($mhUser->getId()); ?>
    </div>
</div>
