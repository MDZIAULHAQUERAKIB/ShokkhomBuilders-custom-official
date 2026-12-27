<?php
/* @var Tangibledesign\MyHome\Widgets\General\MenuWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhMenu = $mhCurrentWidget->getMenu();
?>
<div class="myhome-app">
    <div class="myhome-menu-sticky-holder"></div>

    <mh-mobile-menu prefix="myhome">
        <div slot-scope="props">
            <div
                    class="myhome-menu-mobile"
                    v-bind:class="{'myhome-menu-mobile--open': props.show}"
            >
                <div class="myhome-menu-mobile__top">
                    <div class="myhome-menu-mobile__buttons">
                        <?php if ($mhCurrentWidget->getPrimaryCtaButtonType() === 'button') : ?>
                            <a
                                    class="myhome-button myhome-button--primary-1"
                                    href="<?php echo esc_url($mhCurrentWidget->getPrimaryCtaButtonUrl()); ?>"
                            >
                                <span>
                                    <?php echo esc_html($mhCurrentWidget->getPrimaryCtaButtonText()); ?>

                                    <?php if ($mhCurrentWidget->hasPrimaryCtaButtonIcon()) : ?>
                                        <i class="<?php echo esc_attr($mhCurrentWidget->getPrimaryCtaButtonIcon()); ?>"></i>
                                    <?php endif; ?>
                                </span>                            
                            </a>
                        <?php endif; ?>
                        
                        <?php if (!$mhCurrentWidget->isSecondaryCtaButtonHiddenOnMobile()) : ?>
                            <?php if ($mhCurrentWidget->getSecondaryCtaButtonType() === 'button') : ?>
                                <a
                                        class="myhome-button myhome-button--secondary"
                                        href="<?php echo esc_url($mhCurrentWidget->getSecondaryCtaButtonUrl()); ?>"
                                >
                                    <span>
                                        <?php echo esc_html($mhCurrentWidget->getSecondaryCtaButtonText()); ?>

                                        <?php if ($mhCurrentWidget->hasSecondaryCtaButtonIcon()) : ?>
                                            <i class="<?php echo esc_attr($mhCurrentWidget->getSecondaryCtaButtonIcon()); ?>"></i>
                                        <?php endif; ?>
                                    </span>
                                </a>
                            <?php elseif ($mhCurrentWidget->getSecondaryCtaButtonType() === 'phone') : ?>
                                <a
                                        class="myhome-button myhome-button--secondary"
                                        href="tel:<?php echo esc_attr($mhCurrentWidget->getSecondaryCtaPhoneNumberUrl()); ?>"
                                >
                                    <span>
                                        <?php echo esc_html($mhCurrentWidget->getSecondaryCtaPhoneNumber()); ?>

                                        <?php if ($mhCurrentWidget->hasSecondaryCtaButtonIcon()) : ?>
                                            <i class="<?php echo esc_attr($mhCurrentWidget->getSecondaryCtaButtonIcon()); ?>"></i>
                                        <?php else : ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                                            </svg>
                                        <?php endif; ?>
                                    </span>
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <div
                            class="myhome-menu-mobile__close"
                            v-on:click.prevent="props.onShow"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                            <path d="M15.9999 15.9999L1 1" stroke="#2A3946" stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                            <path d="M16 1L1 16" stroke="#2A3946" stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>

                <?php if ($mhMenu) : ?>
                    <?php $mhMenu->display('myhome-menu-mobile', $mhCurrentWidget->getMenuMobileArgs()); ?>
                <?php endif; ?>

                <div class="myhome-menu-mobile__info">
                    <?php if (tdf_currencies()->count() > 1) : ?>
                        <mh-currency-switcher
                                v-bind:initial-currency-id="<?php echo esc_attr(tdf_current_currency()->getId()); ?>"
                                request-url="<?php echo esc_url(tdf_action_url('myhome/currency/switch')); ?>"
                        >
                            <div slot-scope="switcher" class="myhome-menu-mobile__data">
                                <div class="myhome-menu-mobile__data-label">
                                    <?php echo esc_html(tdf_string('currency')); ?>
                                </div>

                                <div class="myhome-menu-mobile__data-value myhome-menu-mobile__currencies">
                                    <?php foreach (tdf_currencies() as $mhCurrency) : ?>
                                        <div
                                                class="myhome-menu-mobile__currency"
                                                v-bind:class="{'myhome-menu-mobile__currency--current': switcher.currencyId === <?php echo esc_attr($mhCurrency->getId()); ?>}"
                                                v-on:click.stop.prevent="switcher.setCurrency(<?php echo esc_attr($mhCurrency->getId()); ?>)"
                                        >
                                            <?php echo esc_html($mhCurrency->getName()); ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </mh-currency-switcher>
                    <?php endif; ?>

                    <?php if (!empty(tdf_settings()->getPhone())) : ?>
                        <div class="myhome-menu-mobile__data">
                            <div class="myhome-menu-mobile__data-label">
                                <?php echo esc_html(tdf_string('call_support')); ?>
                            </div>

                            <div class="myhome-menu-mobile__data-value">
                                <a href="tel:<?php echo esc_attr(tdf_settings()->getPhoneUrl()); ?>">
                                    <?php echo esc_html(tdf_settings()->getPhone()); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty(tdf_settings()->getMail())) : ?>
                        <div class="myhome-menu-mobile__data">
                            <div class="myhome-menu-mobile__data-label">
                                <?php echo esc_html(tdf_string('email_address')); ?>
                            </div>

                            <div class="myhome-menu-mobile__data-value">
                                <a href="mailto:<?php echo esc_attr(tdf_settings()->getMail()); ?>">
                                    <?php echo esc_html(tdf_settings()->getMail()); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="myhome-menu-mobile__socials">
                    <div class="myhome-social-icons">
                        <?php if (!empty(tdf_settings()->getFacebookProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getFacebookProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getTwitterProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getTwitterProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getLinkedInProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getLinkedInProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getInstagramProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getInstagramProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getYouTubeProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getYouTubeProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getTiktokProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getTiktokProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getTelegramProfile()))  : ?>
                            <a
                                    class="myhome-social-icons__icon myhome-social-icon myhome-social-icon--color-1"
                                    href="<?php echo esc_url(tdf_settings()->getTelegramProfile()); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M248 8C111 8 0 119 0 256S111 504 248 504 496 393 496 256 385 8 248 8zM363 176.7c-3.7 39.2-19.9 134.4-28.1 178.3-3.5 18.6-10.3 24.8-16.9 25.4-14.4 1.3-25.3-9.5-39.3-18.7-21.8-14.3-34.2-23.2-55.3-37.2-24.5-16.1-8.6-25 5.3-39.5 3.7-3.8 67.1-61.5 68.3-66.7 .2-.7 .3-3.1-1.2-4.4s-3.6-.8-5.1-.5q-3.3 .7-104.6 69.1-14.8 10.2-26.9 9.9c-8.9-.2-25.9-5-38.6-9.1-15.5-5-27.9-7.7-26.8-16.3q.8-6.7 18.5-13.7 108.4-47.2 144.6-62.3c68.9-28.6 83.2-33.6 92.5-33.8 2.1 0 6.6 .5 9.6 2.9a10.5 10.5 0 0 1 3.5 6.7A43.8 43.8 0 0 1 363 176.7z"/>
                                </svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div
                    class="myhome-dark-mask"
                    v-bind:class="{'myhome-dark-mask--active': props.show}"
                    v-on:click.prevent="props.onShow"
            ></div>
        </div>
    </mh-mobile-menu>

    <div class="myhome-menu-wrapper">
        <header class="myhome-menu myhome-menu--simple myhome-menu--<?php echo esc_attr($mhCurrentWidget->getMenuStyle()); ?>">
            <div class="myhome-menu__container">
                <mh-open-mobile-menu class="myhome-menu__mobile-button">
                    <div
                            slot-scope="props"
                            class="myhome-menu__mobile-button"
                            v-on:click.prevent="props.onOpen"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M2.5 4.16668C2.38958 4.16512 2.27994 4.18552 2.17747 4.2267C2.07499 4.26787 1.98173 4.32901 1.90308 4.40655C1.82444 4.48408 1.762 4.57648 1.71937 4.67836C1.67675 4.78024 1.6548 4.88957 1.6548 5.00001C1.6548 5.11045 1.67675 5.21979 1.71937 5.32167C1.762 5.42355 1.82444 5.51594 1.90308 5.59348C1.98173 5.67102 2.07499 5.73215 2.17747 5.77333C2.27994 5.81451 2.38958 5.83491 2.5 5.83335H17.5C17.6104 5.83491 17.7201 5.81451 17.8225 5.77333C17.925 5.73215 18.0183 5.67102 18.0969 5.59348C18.1756 5.51594 18.238 5.42355 18.2806 5.32167C18.3233 5.21979 18.3452 5.11045 18.3452 5.00001C18.3452 4.88957 18.3233 4.78024 18.2806 4.67836C18.238 4.57648 18.1756 4.48408 18.0969 4.40655C18.0183 4.32901 17.925 4.26787 17.8225 4.2267C17.7201 4.18552 17.6104 4.16512 17.5 4.16668H2.5ZM2.5 9.16668C2.38958 9.16512 2.27994 9.18552 2.17747 9.2267C2.07499 9.26787 1.98173 9.32901 1.90308 9.40655C1.82444 9.48408 1.762 9.57648 1.71937 9.67836C1.67675 9.78024 1.6548 9.88957 1.6548 10C1.6548 10.1104 1.67675 10.2198 1.71937 10.3217C1.762 10.4235 1.82444 10.5159 1.90308 10.5935C1.98173 10.671 2.07499 10.7322 2.17747 10.7733C2.27994 10.8145 2.38958 10.8349 2.5 10.8333H17.5C17.6104 10.8349 17.7201 10.8145 17.8225 10.7733C17.925 10.7322 18.0183 10.671 18.0969 10.5935C18.1756 10.5159 18.238 10.4235 18.2806 10.3217C18.3233 10.2198 18.3452 10.1104 18.3452 10C18.3452 9.88957 18.3233 9.78024 18.2806 9.67836C18.238 9.57648 18.1756 9.48408 18.0969 9.40655C18.0183 9.32901 17.925 9.26787 17.8225 9.2267C17.7201 9.18552 17.6104 9.16512 17.5 9.16668H2.5ZM2.5 14.1667C2.38958 14.1651 2.27994 14.1855 2.17747 14.2267C2.07499 14.2679 1.98173 14.329 1.90308 14.4065C1.82444 14.4841 1.762 14.5765 1.71937 14.6784C1.67675 14.7802 1.6548 14.8896 1.6548 15C1.6548 15.1104 1.67675 15.2198 1.71937 15.3217C1.762 15.4235 1.82444 15.5159 1.90308 15.5935C1.98173 15.671 2.07499 15.7321 2.17747 15.7733C2.27994 15.8145 2.38958 15.8349 2.5 15.8333H17.5C17.6104 15.8349 17.7201 15.8145 17.8225 15.7733C17.925 15.7321 18.0183 15.671 18.0969 15.5935C18.1756 15.5159 18.238 15.4235 18.2806 15.3217C18.3233 15.2198 18.3452 15.1104 18.3452 15C18.3452 14.8896 18.3233 14.7802 18.2806 14.6784C18.238 14.5765 18.1756 14.4841 18.0969 14.4065C18.0183 14.329 17.925 14.2679 17.8225 14.2267C17.7201 14.1855 17.6104 14.1651 17.5 14.1667H2.5Z"
                                  fill="#2A3946"/>
                        </svg>
                    </div>
                </mh-open-mobile-menu>

                <div class="myhome-menu__left">
                    <?php if ($mhCurrentWidget->hasLogo()) :
                        $mhLogo = $mhCurrentWidget->getLogo();
                        ?>
                        <a
                                class="myhome-menu__logo"
                                href="<?php echo esc_url(get_site_url()); ?>"
                                title="<?php echo esc_attr(get_bloginfo('name')); ?>"
                        >
                            <img
                                    src="<?php echo esc_url($mhCurrentWidget->getLogoUrl()); ?>"
                                    alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                                    style="aspect-ratio: <?php echo esc_attr($mhLogo->getWidth()); ?> / <?php echo esc_attr($mhLogo->getHeight()); ?>"
                            >
                        </a>

                        <a
                                class="myhome-menu__logo myhome-menu__logo--sticky"
                                href="<?php echo esc_url(get_site_url()); ?>"
                                title="<?php echo esc_attr(get_bloginfo('name')); ?>"
                        >
                            <img
                                    src="<?php echo esc_url($mhCurrentWidget->getStickyLogoUrl()); ?>"
                                    alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                            >
                        </a>
                    <?php endif; ?>

                    <?php
                    if ($mhMenu) :
                        $mhMenu->display('', $mhCurrentWidget->getMenuArgs());
                    endif;
                    ?>
                </div>

                <div class="myhome-menu__right">
                    <?php if (tdf_currencies()->count() > 1) : ?>
                        <mh-currency-switcher
                                v-bind:initial-currency-id="<?php echo esc_attr(tdf_current_currency()->getId()); ?>"
                                request-url="<?php echo esc_url(tdf_action_url('myhome/currency/switch')); ?>"
                        >
                            <div slot-scope="switcher"
                                 class="myhome-menu__currency-switcher myhome-currency-switcher">
                                <div class="myhome-currency-switcher__current">
                                    <?php echo esc_html(tdf_current_currency()->getName()); ?>

                                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5" viewBox="0 0 7 5"
                                         fill="none">
                                        <path opacity="0.4"
                                              d="M3.5 2.56793L5.87477 0.193161C6.13207 -0.0641413 6.54972 -0.0641413 6.80702 0.193161C7.06433 0.450464 7.06433 0.868114 6.80702 1.12542L3.9394 3.99304C3.6964 4.23604 3.30298 4.23604 3.0606 3.99304L0.192977 1.12542C-0.0643257 0.868114 -0.0643257 0.450464 0.192977 0.193161C0.45028 -0.0641413 0.86793 -0.0641413 1.12523 0.193161L3.5 2.56793Z"
                                              fill="#2A3946"/>
                                    </svg>
                                </div>

                                <div class="myhome-currency-switcher__dropdown">
                                    <?php foreach (tdf_currencies() as $mhCurrency) : ?>
                                        <div
                                                v-on:click="switcher.setCurrency(<?php echo esc_attr($mhCurrency->getId()); ?>)"
                                                class="myhome-currency-switcher__option"
                                                v-bind:class="{'myhome-currency-switcher__option--selected': switcher.currencyId === <?php echo esc_attr($mhCurrency->getId()); ?>}"
                                        >                                        
                                            <div
                                                    class="myhome-currency-switcher__checkbox"
                                                    v-bind:class="{'myhome-currency-switcher__checkbox--checked': switcher.currencyId === <?php echo esc_attr($mhCurrency->getId()); ?>}"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"
                                                     viewBox="0 0 10 10" fill="none">
                                                    <path d="M9.76184 0.728889L8.8648 0.0970432C8.6166 -0.0771195 8.27655 -0.0102893 8.11043 0.244879L3.71321 6.96431L1.69244 4.87031C1.48138 4.65159 1.13741 4.65159 0.926348 4.87031L0.1583 5.66619C-0.0527667 5.88491 -0.0527667 6.24133 0.1583 6.46207L3.26567 9.68205C3.43961 9.86229 3.71321 10 3.95946 10C4.2057 10 4.4539 9.84001 4.61415 9.59902L9.90646 1.50857C10.0745 1.2534 10.01 0.903051 9.76184 0.728889Z"
                                                          fill="#FDFDFE"/>
                                                </svg>
                                            </div>

                                            <?php echo esc_html($mhCurrency->getName()); ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </mh-currency-switcher>
                    <?php endif; ?>

                    <div class="myhome-menu__cta-buttons">
                        <?php if ($mhCurrentWidget->getSecondaryCtaButtonType() === 'button') : ?>
                            <div class="myhome-menu__secondary-cta-button">
                                <a
                                        class="myhome-button myhome-button--secondary"
                                        href="<?php echo esc_url($mhCurrentWidget->getSecondaryCtaButtonUrl()); ?>"
                                >
                                    <?php tdf_render_icon($mhCurrentWidget->getSecondaryCtaButtonIcon()); ?>

                                    <?php echo esc_html($mhCurrentWidget->getSecondaryCtaButtonText()); ?>
                                </a>
                            </div>
                        <?php elseif ($mhCurrentWidget->getSecondaryCtaButtonType() === 'phone') : ?>
                            <div class="myhome-myhome-menu__secondary-cta-button">
                                <a
                                        class="myhome-button myhome-button--secondary"
                                        href="tel:<?php echo esc_attr($mhCurrentWidget->getSecondaryCtaPhoneNumberUrl()); ?>"
                                >
                                    <?php if ($mhCurrentWidget->hasSecondaryCtaButtonIcon()) : ?>
                                        <?php tdf_render_icon($mhCurrentWidget->getSecondaryCtaButtonIcon()); ?>
                                    <?php else : ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                                        </svg>
                                    <?php endif; ?>

                                    <?php echo esc_html($mhCurrentWidget->getSecondaryCtaPhoneNumber()); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if ($mhCurrentWidget->getPrimaryCtaButtonType() === 'button') : ?>
                            <div class="myhome-menu__primary-cta-button">
                                <a
                                        class="myhome-button myhome-button--primary-1"
                                        href="<?php echo esc_url($mhCurrentWidget->getPrimaryCtaButtonUrl()); ?>"
                                >
                                    <?php tdf_render_icon($mhCurrentWidget->getPrimaryCtaButtonIcon()); ?>

                                    <?php echo esc_html($mhCurrentWidget->getPrimaryCtaButtonText()); ?>
                                </a>
                            </div>
                        <?php elseif ($mhCurrentWidget->getPrimaryCtaButtonType() === 'phone') : ?>
                            <div class="myhome-myhome-menu__primary-cta-button">
                                <a
                                        class="myhome-button myhome-button--primary-1"
                                        href="tel:<?php echo esc_attr($mhCurrentWidget->getPrimaryCtaPhoneNumberUrl()); ?>"
                                >
                                    <?php if ($mhCurrentWidget->hasPrimaryCtaButtonIcon()) : ?>
                                        <?php tdf_render_icon($mhCurrentWidget->getPrimaryCtaButtonIcon()); ?>
                                    <?php else : ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                                        </svg>
                                    <?php endif; ?>

                                    <?php echo esc_html($mhCurrentWidget->getPrimaryCtaPhoneNumber()); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="myhome-menu__line"></div>
        </header>
    </div>
</div>
