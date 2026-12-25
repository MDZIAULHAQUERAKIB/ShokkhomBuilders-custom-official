<?php
/* @var array $args */
$mhUser = $args['user'] ?? null;
$mhListing = $args['listing'] ?? null;
$mhInitiallyHidden = $args['initially_hidden'] ?? false;

if (!$mhUser || !$mhListing) {
    return;
}

if ($mhInitiallyHidden) : ?>
    <mh-phone
            v-bind:user-id="<?php echo esc_attr($mhUser->getId()); ?>"
            request-url="<?php echo esc_url(admin_url('admin-post.php?action=myhome/phone')); ?>"
            phone-nonce="<?php echo esc_attr(wp_create_nonce('phone_' . $mhUser->getId())) ?>"
        <?php if ($mhListing) : ?>
            v-bind:model-id="<?php echo esc_attr($mhListing->getId()); ?>"
        <?php endif; ?>
            class="myhome-listing-card-user-phone"
    >
        <div
                class="myhome-listing-card-user-phone"
                slot-scope="props"
        >
            <button
                    class="myhome-simple-button myhome-simple-button--full-width myhome-simple-button--height-45 myhome-simple-button--background-primary-1"
                    v-if="!props.phone"
                    v-on:click.prevent="props.onShow"
            >
                <span class="myhome-simple-button__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <path d="M16 64C16 28.7 44.7 0 80 0L304 0c35.3 0 64 28.7 64 64l0 384c0 35.3-28.7 64-64 64L80 512c-35.3 0-64-28.7-64-64L16 64zM224 448a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM304 64L80 64l0 320 224 0 0-320z"/>
                    </svg>
                </span>

                <?php echo wp_kses_post($mhUser->getPhonePlaceholder()); ?>
            </button>

            <template>
                <button
                        class="myhome-simple-button myhome-simple-button--full-width myhome-simple-button--height-45 myhome-simple-button--background-primary-1"
                        v-if="props.phone"
                        v-on:click.prevent="props.makeCall"
                >
                    <span class="myhome-simple-button__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M16 64C16 28.7 44.7 0 80 0L304 0c35.3 0 64 28.7 64 64l0 384c0 35.3-28.7 64-64 64L80 512c-35.3 0-64-28.7-64-64L16 64zM224 448a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM304 64L80 64l0 320 224 0 0-320z"/>
                        </svg>
                    </span>

                    {{ props.phone.label }}
                </button>
            </template>
        </div>
    </mh-phone>
<?php else : ?>
    <mh-phone
            v-bind:user-id="<?php echo esc_attr($mhUser->getId()); ?>"
            request-url="<?php echo esc_url(admin_url('admin-post.php?action=myhome/phone')); ?>"
            v-bind:initial-phone="<?php echo htmlspecialchars(json_encode([
                'label' => $mhUser->getPhone(),
                'url' => $mhUser->getPhoneUrl(),
            ])); ?>"
            phone-nonce="<?php echo esc_attr(wp_create_nonce('phone_' . $mhUser->getId())) ?>"
        <?php if ($mhListing) : ?>
            v-bind:model-id="<?php echo esc_attr($mhListing->getId()); ?>"
        <?php endif; ?>
            class="myhome-listing-card-user-phone"
    >
        <div
                class="myhome-listing-card-user-phone"
                slot-scope="props"
        >
            <button
                    class="myhome-simple-button myhome-simple-button--full-width myhome-simple-button--height-45 myhome-simple-button--background-primary-1"
                    v-on:click.prevent="props.makeCall"
            >
                <span class="myhome-simple-button__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <path d="M16 64C16 28.7 44.7 0 80 0L304 0c35.3 0 64 28.7 64 64l0 384c0 35.3-28.7 64-64 64L80 512c-35.3 0-64-28.7-64-64L16 64zM224 448a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM304 64L80 64l0 320 224 0 0-320z"/>
                    </svg>
                </span>

                <?php echo esc_html($mhUser->getDisplayPhone()); ?>
            </button>
        </div>
    </mh-phone>
<?php endif; ?>