<?php
/* @var string $myhomeTangibleWpLicenseNoticeReturnUrl */
?>

<div id="myhome-tangiblewp-license-notice" class="notice notice-info">
    <div class="myhome-tangiblewp-license-notice__main">
        <div class="myhome-tangiblewp-license-notice__content">
            <span class="dashicons dashicons-awards" aria-hidden="true"></span>
            <p>
                <strong><?php esc_html_e("Your MyHome Theme isn't verified yet.", 'myhome-core'); ?></strong>
                <?php esc_html_e('Confirm your license and domain to link this site to your purchase.', 'myhome-core'); ?>
            </p>
        </div>

        <form
                action="<?php echo esc_url(admin_url('admin-post.php?action=' . \Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider::CONNECT_ACTION)); ?>"
                method="post"
                target="_blank"
                rel="noopener noreferrer"
        >
            <?php wp_nonce_field(\Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider::NONCE); ?>
            <input type="hidden" name="return_url" value="<?php echo esc_url($myhomeTangibleWpLicenseNoticeReturnUrl); ?>">
            <input type="hidden" name="activation_context" value="<?php echo esc_attr(\Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider::CONTEXT_GENERAL); ?>">
            <button type="submit" class="button button-primary">
                <?php esc_html_e('Activate license', 'myhome-core'); ?>
            </button>
        </form>
    </div>

    <?php
    $myhomeLegacyPurchaseCodeContext = 'notice';
    $myhomeLegacyPurchaseCodeReturnUrl = $myhomeTangibleWpLicenseNoticeReturnUrl;
    require MYHOME_PATH . 'views/admin/legacy-purchase-code.php';
    ?>
</div>
