<?php
/* @var \Tangibledesign\MyHome\Widgets\User\UserBoxWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhUser = $mhCurrentWidget->getUser();
if (!$mhUser) {
    return;
}

$mhImage = $mhCurrentWidget->getImage();
?>
<div class="myhome-user-box">
    <div class="myhome-user-box__top">
        <div class="myhome-user-box__left">
            <?php if ($mhImage) : ?>
                <div class="myhome-user-box__avatar">
                    <img
                            src="<?php echo esc_url($mhImage->getImageUrl('myhome_400_400')); ?>"
                            alt="<?php echo esc_attr($mhUser->getDisplayName()); ?>"
                    >
                </div>
            <?php endif; ?>

            <div class="myhome-user-box__data">
                <?php
                foreach ($mhCurrentWidget->getElements() as $mhElement) :
                    get_template_part('templates/widgets/user/user-box/' . $mhElement['type'], args: [
                        'element' => $mhElement,
                        'user' => $mhUser,
                    ]);
                endforeach;
                ?>
            </div>
        </div>

        <div class="myhome-user-box__right">
            <div class="myhome-user-box__socials">
                <div class="myhome-social-icons">
                    <?php if (!empty($mhUser->getFacebookProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getFacebookProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($mhUser->getTwitterProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getTwitterProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($mhUser->getLinkedInProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getLinkedInProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($mhUser->getInstagramProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getInstagramProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($mhUser->getYouTubeProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getYouTubeProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($mhUser->getTiktokProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getTiktokProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($mhUser->getTelegramProfile()))  : ?>
                        <a
                                class="myhome-social-icon myhome-social-icon--smaller myhome-social-icon--color-1 myhome-social-icon--hover-color-primary"
                                href="<?php echo esc_url($mhUser->getTelegramProfile()); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M248 8C111 8 0 119 0 256S111 504 248 504 496 393 496 256 385 8 248 8zM363 176.7c-3.7 39.2-19.9 134.4-28.1 178.3-3.5 18.6-10.3 24.8-16.9 25.4-14.4 1.3-25.3-9.5-39.3-18.7-21.8-14.3-34.2-23.2-55.3-37.2-24.5-16.1-8.6-25 5.3-39.5 3.7-3.8 67.1-61.5 68.3-66.7 .2-.7 .3-3.1-1.2-4.4s-3.6-.8-5.1-.5q-3.3 .7-104.6 69.1-14.8 10.2-26.9 9.9c-8.9-.2-25.9-5-38.6-9.1-15.5-5-27.9-7.7-26.8-16.3q.8-6.7 18.5-13.7 108.4-47.2 144.6-62.3c68.9-28.6 83.2-33.6 92.5-33.8 2.1 0 6.6 .5 9.6 2.9a10.5 10.5 0 0 1 3.5 6.7A43.8 43.8 0 0 1 363 176.7z"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="myhome-user-box__contact-buttons">
                <?php foreach ($mhCurrentWidget->getContactButtons() as $contactButton) : ?>
                    <?php
                    if ($contactButton['type'] === 'phone') : ?>
                        <a
                            <?php if (empty($contactButton['button_type']) || $contactButton['button_type'] === 'secondary') : ?>
                                class="myhome-button myhome-button--secondary"
                            <?php else : ?>
                                class="myhome-button myhome-button--primary-1"
                            <?php endif; ?>
                                href="tel:<?php echo esc_attr($mhUser->getPhoneUrl()); ?>"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                            </svg>

                            <?php if (empty($contactButton['label'])) : ?>
                                <?php echo esc_html(tdf_string('call')); ?>
                            <?php else : ?>
                                <?php echo esc_html($contactButton['label']); ?>
                            <?php endif; ?>
                        </a>
                    <?php elseif ($contactButton['type'] === 'whatsapp' && $mhUser->hasWhatsApp() && !tdf_settings()->disableWhatsApp()) : ?>
                        <a
                            <?php if (empty($contactButton['button_type']) || $contactButton['button_type'] === 'secondary') : ?>
                                class="myhome-button myhome-button--secondary"
                            <?php else : ?>
                                class="myhome-button myhome-button--primary-1"
                            <?php endif; ?>
                                href="https://wa.me/<?php echo esc_attr($mhUser->getWhatsAppUrl()); ?>?text=<?php echo esc_attr(''); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
                            </svg>

                            <?php if (empty($contactButton['label'])) : ?>
                                <?php echo esc_html(tdf_string('whatsapp')); ?>
                            <?php else : ?>
                                <?php echo esc_html($contactButton['label']); ?>
                            <?php endif; ?>
                        </a>
                    <?php elseif ($contactButton['type'] === 'viber' && $mhUser->hasViber() && !tdf_settings()->disableViber()) : ?>
                        <a
                            <?php if (empty($contactButton['button_type']) || $contactButton['button_type'] === 'secondary') : ?>
                                class="myhome-button myhome-button--secondary"
                            <?php else : ?>
                                class="myhome-button myhome-button--primary-1"
                            <?php endif; ?>
                                href="viber://chat?number=<?php echo esc_attr(str_replace('+', '', $mhUser->getPhoneUrl())); ?>&text=<?php echo esc_attr(urlencode('')); ?>"
                                target="_blank"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M444 49.9C431.3 38.2 379.9 .9 265.3 .4c0 0-135.1-8.1-200.9 52.3C27.8 89.3 14.9 143 13.5 209.5c-1.4 66.5-3.1 191.1 117 224.9h.1l-.1 51.6s-.8 20.9 13 25.1c16.6 5.2 26.4-10.7 42.3-27.8 8.7-9.4 20.7-23.2 29.8-33.7 82.2 6.9 145.3-8.9 152.5-11.2 16.6-5.4 110.5-17.4 125.7-142 15.8-128.6-7.6-209.8-49.8-246.5zM457.9 287c-12.9 104-89 110.6-103 115.1-6 1.9-61.5 15.7-131.2 11.2 0 0-52 62.7-68.2 79-5.3 5.3-11.1 4.8-11-5.7 0-6.9 .4-85.7 .4-85.7-.1 0-.1 0 0 0-101.8-28.2-95.8-134.3-94.7-189.8 1.1-55.5 11.6-101 42.6-131.6 55.7-50.5 170.4-43 170.4-43 96.9 .4 143.3 29.6 154.1 39.4 35.7 30.6 53.9 103.8 40.6 211.1zm-139-80.8c.4 8.6-12.5 9.2-12.9 .6-1.1-22-11.4-32.7-32.6-33.9-8.6-.5-7.8-13.4 .7-12.9 27.9 1.5 43.4 17.5 44.8 46.2zm20.3 11.3c1-42.4-25.5-75.6-75.8-79.3-8.5-.6-7.6-13.5 .9-12.9 58 4.2 88.9 44.1 87.8 92.5-.1 8.6-13.1 8.2-12.9-.3zm47 13.4c.1 8.6-12.9 8.7-12.9 .1-.6-81.5-54.9-125.9-120.8-126.4-8.5-.1-8.5-12.9 0-12.9 73.7 .5 133 51.4 133.7 139.2zM374.9 329v.2c-10.8 19-31 40-51.8 33.3l-.2-.3c-21.1-5.9-70.8-31.5-102.2-56.5-16.2-12.8-31-27.9-42.4-42.4-10.3-12.9-20.7-28.2-30.8-46.6-21.3-38.5-26-55.7-26-55.7-6.7-20.8 14.2-41 33.3-51.8h.2c9.2-4.8 18-3.2 23.9 3.9 0 0 12.4 14.8 17.7 22.1 5 6.8 11.7 17.7 15.2 23.8 6.1 10.9 2.3 22-3.7 26.6l-12 9.6c-6.1 4.9-5.3 14-5.3 14s17.8 67.3 84.3 84.3c0 0 9.1 .8 14-5.3l9.6-12c4.6-6 15.7-9.8 26.6-3.7 14.7 8.3 33.4 21.2 45.8 32.9 7 5.7 8.6 14.4 3.8 23.6z"/>
                            </svg>

                            <?php if (empty($contactButton['label'])) : ?>
                                <?php echo esc_html(tdf_string('viber')); ?>
                            <?php else : ?>
                                <?php echo esc_html($contactButton['label']); ?>
                            <?php endif; ?>
                        </a>
                    <?php elseif ($contactButton['type'] === 'email') : ?>
                        <a
                            <?php if (empty($contactButton['button_type']) || $contactButton['button_type'] === 'secondary') : ?>
                                class="myhome-button myhome-button--secondary"
                            <?php else : ?>
                                class="myhome-button myhome-button--primary-1"
                            <?php endif; ?>
                                href="mailto:<?php echo esc_attr($mhUser->getMail()); ?>"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M64 112c-8.8 0-16 7.2-16 16v22.1L220.5 291.7c20.7 17 50.4 17 71.1 0L464 150.1V128c0-8.8-7.2-16-16-16H64zM48 212.2V384c0 8.8 7.2 16 16 16H448c8.8 0 16-7.2 16-16V212.2L322 328.8c-38.4 31.5-93.7 31.5-132 0L48 212.2zM0 128C0 92.7 28.7 64 64 64H448c35.3 0 64 28.7 64 64V384c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V128z"/>
                            </svg>

                            <?php if (empty($contactButton['label'])) : ?>
                                <span><?php echo esc_html(tdf_string('email')); ?></span>
                            <?php else : ?>
                                <span><?php echo esc_html($contactButton['label']); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
