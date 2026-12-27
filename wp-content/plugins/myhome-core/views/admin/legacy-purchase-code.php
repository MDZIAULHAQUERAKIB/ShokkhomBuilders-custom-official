<?php

use Tangibledesign\MyHome\Integrations\TangibleWp\LegacyPurchaseCodeStore;
use Tangibledesign\MyHome\Providers\LegacyPurchaseCodeServiceProvider;

if (!class_exists(LegacyPurchaseCodeStore::class) || !class_exists(LegacyPurchaseCodeServiceProvider::class)) {
    return;
}

$myhomeLegacyPurchaseCodeStore = new LegacyPurchaseCodeStore();
$myhomeLegacyPurchaseCode = $myhomeLegacyPurchaseCodeStore->code();

if ($myhomeLegacyPurchaseCode === '') {
    return;
}

$myhomeLegacyPurchaseCodeContext = isset($myhomeLegacyPurchaseCodeContext) && is_string($myhomeLegacyPurchaseCodeContext)
    ? sanitize_html_class($myhomeLegacyPurchaseCodeContext)
    : 'default';

if (!isset($myhomeLegacyPurchaseCodeReturnUrl) || !is_string($myhomeLegacyPurchaseCodeReturnUrl) || $myhomeLegacyPurchaseCodeReturnUrl === '') {
    $myhomeLegacyPurchaseCodeRequestUri = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])
        ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI']))
        : '';
    $myhomeLegacyPurchaseCodePath = preg_replace('#^.*?/wp-admin/?#', '', $myhomeLegacyPurchaseCodeRequestUri);
    $myhomeLegacyPurchaseCodeReturnUrl = admin_url(ltrim(is_string($myhomeLegacyPurchaseCodePath) ? $myhomeLegacyPurchaseCodePath : '', '/'));
}

$myhomeLegacyPurchaseCodeCopyId = 'myhome-legacy-purchase-code-' . wp_unique_id();
?>

<div class="myhome-legacy-purchase-code myhome-legacy-purchase-code--<?php echo esc_attr($myhomeLegacyPurchaseCodeContext); ?>">
    <div class="myhome-legacy-purchase-code__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="7.5" cy="15.5" r="5.5"/>
            <path d="m21 2-9.6 9.6"/>
            <path d="m15.5 7.5 3 3L22 7l-3-3"/>
        </svg>
    </div>

    <div class="myhome-legacy-purchase-code__content">
        <p class="myhome-legacy-purchase-code__intro">
            <?php esc_html_e("You added this purchase code earlier in MyHome Updater. This site's domain still needs to be activated.", 'myhome-core'); ?>
        </p>

        <div class="myhome-legacy-purchase-code__box">
            <div class="myhome-legacy-purchase-code__header">
                <span class="myhome-legacy-purchase-code__label">
                    <?php esc_html_e('Purchase code', 'myhome-core'); ?>
                </span>

                <form
                        action="<?php echo esc_url(admin_url('admin-post.php?action=' . LegacyPurchaseCodeServiceProvider::REMOVE_ACTION)); ?>"
                        method="post"
                        class="myhome-legacy-purchase-code__remove-form"
                >
                    <?php wp_nonce_field(LegacyPurchaseCodeServiceProvider::NONCE); ?>
                    <input type="hidden" name="return_url" value="<?php echo esc_url($myhomeLegacyPurchaseCodeReturnUrl); ?>">
                    <button type="submit" class="myhome-legacy-purchase-code__remove">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
                        </svg>
                        <?php esc_html_e('Remove', 'myhome-core'); ?>
                    </button>
                </form>
            </div>

            <div class="myhome-legacy-purchase-code__code-row">
                <code
                        id="<?php echo esc_attr($myhomeLegacyPurchaseCodeCopyId); ?>"
                        class="myhome-legacy-purchase-code__code"
                        data-myhome-legacy-purchase-code-value
                ><?php echo esc_html($myhomeLegacyPurchaseCode); ?></code>

                <button
                        type="button"
                        class="button button-secondary myhome-legacy-purchase-code__copy"
                        data-myhome-legacy-purchase-code-copy
                        data-copy-target="<?php echo esc_attr($myhomeLegacyPurchaseCodeCopyId); ?>"
                        data-copy-label="<?php echo esc_attr__('Copy', 'myhome-core'); ?>"
                        data-copied-label="<?php echo esc_attr__('Copied', 'myhome-core'); ?>"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                    </svg>
                    <span class="myhome-legacy-purchase-code__copy-label">
                        <?php esc_html_e('Copy', 'myhome-core'); ?>
                    </span>
                </button>
            </div>
        </div>

        <p class="myhome-legacy-purchase-code__note">
            <?php esc_html_e('Activate this site to keep your updates and support working.', 'myhome-core'); ?>
        </p>
    </div>
</div>

<?php if (empty($GLOBALS['myhome_legacy_purchase_code_script_printed'])) : ?>
    <?php $GLOBALS['myhome_legacy_purchase_code_script_printed'] = true; ?>
    <script>
        (function () {
            function copyText(text) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    return navigator.clipboard.writeText(text);
                }

                return new Promise(function (resolve, reject) {
                    var textarea = document.createElement('textarea');
                    textarea.value = text;
                    textarea.setAttribute('readonly', 'readonly');
                    textarea.style.position = 'fixed';
                    textarea.style.left = '-9999px';
                    document.body.appendChild(textarea);
                    textarea.select();

                    try {
                        document.execCommand('copy') ? resolve() : reject();
                    } catch (error) {
                        reject(error);
                    } finally {
                        document.body.removeChild(textarea);
                    }
                });
            }

            document.addEventListener('click', function (event) {
                var button = event.target && event.target.closest
                    ? event.target.closest('[data-myhome-legacy-purchase-code-copy]')
                    : null;

                if (!button) {
                    return;
                }

                var target = document.getElementById(button.getAttribute('data-copy-target'));
                if (!target) {
                    return;
                }

                copyText(target.textContent.trim()).then(function () {
                    var originalLabel = button.getAttribute('data-copy-label') || 'Copy';
                    var label = button.querySelector('.myhome-legacy-purchase-code__copy-label');

                    if (!label) {
                        return;
                    }

                    label.textContent = button.getAttribute('data-copied-label') || 'Copied';

                    window.setTimeout(function () {
                        label.textContent = originalLabel;
                    }, 1800);
                });
            });
        })();
    </script>
<?php endif; ?>
