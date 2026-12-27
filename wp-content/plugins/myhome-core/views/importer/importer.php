<?php

use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;
use Tangibledesign\MyHome\Integrations\TangibleWp\Admin\DemoImporterViewDataBuilder;

if (
    class_exists(HostedProfileContext::class)
    && !(new HostedProfileContext())->allowsProductDemoImporters()
) {
    wp_die('Demo Importer is not available on this hosted site.', 'Demo Importer', [
        'response' => 403,
    ]);
}

$viewData = isset($viewData) && is_array($viewData)
    ? $viewData
    : (new DemoImporterViewDataBuilder())->build();

$myhomeRequestUrl = isset($viewData['requestUrl']) ? (string)$viewData['requestUrl'] : admin_url('admin-post.php');
$myhomeSourceUrl = isset($viewData['sourceUrl']) ? (string)$viewData['sourceUrl'] : '';
$myhomeRedirectUrl = isset($viewData['redirectUrl']) ? (string)$viewData['redirectUrl'] : admin_url('admin.php?page=myhome_basic_setup');
$myhomeReturnUrl = isset($viewData['returnUrl']) ? (string)$viewData['returnUrl'] : admin_url('admin.php?page=myhome_demo_importer');
$myhomeConnectActionUrl = isset($viewData['connectActionUrl']) ? (string)$viewData['connectActionUrl'] : '';
$myhomeConnectNonce = isset($viewData['connectNonce']) ? (string)$viewData['connectNonce'] : '';
$myhomeRequiresTangibleWpConnection = !empty($viewData['requiresTangibleWpConnection']);
$myhomeIsConnectedToTangibleWp = !empty($viewData['isConnectedToTangibleWp']);
$myhomeDemoImportCards = isset($viewData['demoCards']) && is_array($viewData['demoCards']) ? $viewData['demoCards'] : [];
$myhomeDemoImportNamesBySlug = isset($viewData['demoNamesBySlug']) && is_array($viewData['demoNamesBySlug']) ? $viewData['demoNamesBySlug'] : [];
$myhomeDemoImportError = isset($viewData['demoImportError']) ? (string)$viewData['demoImportError'] : '';
$myhomeDemoImportCatalogError = isset($viewData['demoImportCatalogError']) ? (string)$viewData['demoImportCatalogError'] : '';
$myhomeDemoImporterProgressSteps = isset($viewData['progressSteps']) && is_array($viewData['progressSteps']) ? $viewData['progressSteps'] : [];
?>
<div class="tdf-app wrap">
    <mh-demo-importer
            prefix="myhome"
            request-url="<?php echo esc_url($myhomeRequestUrl); ?>"
            demo-url="<?php echo esc_url($myhomeSourceUrl); ?>"
            redirect-url="<?php echo esc_url($myhomeRedirectUrl); ?>"
            :use-new-flow="<?php echo $myhomeRequiresTangibleWpConnection ? 'true' : 'false'; ?>"
    >
        <div slot-scope="importerProps" class="tdf-importer">
            <div class="tdf-importer__header">
                <div class="tdf-importer__heading">
                    <h1 class="tdf-importer__title">
                        <?php esc_html_e('MyHome Demo Importer', 'myhome-core'); ?>
                    </h1>

                    <p v-if="!importerProps.inProgress" class="tdf-importer__subtitle">
                        <?php esc_html_e('Choose a starter site to import content, settings, media, and layouts.', 'myhome-core'); ?>
                    </p>
                </div>

            </div>

                <div class="tdf-importer__content">
                    <template v-if="importerProps.showProgress">
                        <div class="tdf-importer-progress">
                            <div class="tdf-importer-progress__header">
                                <div>
                                    <h2 class="tdf-importer-progress__title">
                                        <template v-if="importerProps.demoKey">
                                            <?php esc_html_e('Importing', 'myhome-core'); ?>
                                            {{ <?php echo wp_json_encode($myhomeDemoImportNamesBySlug); ?>[importerProps.demoKey] || importerProps.demoKey }}
                                            <?php esc_html_e('demo', 'myhome-core'); ?>
                                        </template>
                                        <template v-else>
                                            <?php esc_html_e('Importing demo', 'myhome-core'); ?>
                                        </template>
                                    </h2>
                                    <p class="tdf-importer-progress__copy">
                                        <?php esc_html_e('Setting up your starter site. This may take a few minutes.', 'myhome-core'); ?>
                                    </p>
                                </div>

                                <div class="tdf-importer-progress__percent">
                                    {{ importerProps.progress }}%
                                </div>
                            </div>

                            <div
                                    class="tdf-importer-progress__bar"
                                    role="progressbar"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    :aria-valuenow="importerProps.progress"
                            >
                                <div
                                        class="tdf-importer-progress__bar-fill"
                                        :style="{ width: importerProps.progress + '%' }"
                                ></div>
                            </div>

                            <div class="tdf-importer-progress__steps">
                                <?php foreach ($myhomeDemoImporterProgressSteps as $myhomeDemoImporterProgressStep) : ?>
                                    <div
                                            class="tdf-importer-progress__step"
                                            :class="{
                                                'tdf-importer-progress__step--done': importerProps.progress >= <?php echo esc_attr((string)$myhomeDemoImporterProgressStep['doneAt']); ?>,
                                                'tdf-importer-progress__step--active': importerProps.progress >= <?php echo esc_attr((string)$myhomeDemoImporterProgressStep['activeStart']); ?> && importerProps.progress <= <?php echo esc_attr((string)$myhomeDemoImporterProgressStep['activeEnd']); ?>
                                            }"
                                    >
                                        <span class="tdf-importer-progress__step-marker" aria-hidden="true"></span>
                                        <span><?php echo esc_html($myhomeDemoImporterProgressStep['label']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <p class="tdf-importer-progress__note">
                                <?php esc_html_e('Please keep this tab open until the import is complete.', 'myhome-core'); ?>
                            </p>
                        </div>
                    </template>

                    <div v-if="!importerProps.showProgress">
                        <?php if (!function_exists('curl_version') && !ini_get('allow_url_fopen')) : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--error">
                                <div>
                                    CURL extension is not installed on your server or allow_url_fopen option is
                                    disabled. This may generate problems when importing the demo.
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!extension_loaded('mbstring')) : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--error">
                                <div>
                                    The PHP extension 'mbstring' is not installed on your hosting. This can lead to
                                    unexpected behavior.
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!function_exists('gd_info') || !extension_loaded('gd')) : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--error">
                                <div>
                                    The PHP GD extension is not installed on your hosting. This can lead to a problem
                                    with image thumbnail generation.
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!$myhomeIsConnectedToTangibleWp) : ?>
                            <div class="tdf-importer-setup">
                                <div class="tdf-importer-setup__main">
                                    <div class="tdf-importer-setup__eyebrow">
                                        <?php esc_html_e('Activation required', 'myhome-core'); ?>
                                    </div>

                                    <h2 class="tdf-importer-setup__title">
                                        <?php esc_html_e('Activate your MyHome license to continue', 'myhome-core'); ?>
                                    </h2>

                                    <p class="tdf-importer-setup__copy">
                                        <?php esc_html_e('To import demo content, activate your MyHome license for this site. It takes under a minute.', 'myhome-core'); ?>
                                    </p>

                                    <?php
                                    $myhomeLegacyPurchaseCodeContext = 'demo-importer';
                                    $myhomeLegacyPurchaseCodeReturnUrl = admin_url('admin.php?page=myhome_demo_importer');
                                    require MYHOME_PATH . 'views/admin/legacy-purchase-code.php';
                                    ?>

                                    <form
                                            class="tdf-importer-setup__actions"
                                            action="<?php echo esc_url($myhomeConnectActionUrl); ?>"
                                            method="post"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                    >
                                        <?php wp_nonce_field($myhomeConnectNonce); ?>
                                        <input
                                                type="hidden"
                                                name="return_url"
                                                value="<?php echo esc_url($myhomeReturnUrl); ?>"
                                        >
                                        <input
                                                type="hidden"
                                                name="activation_context"
                                                value="<?php echo esc_attr(\Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider::CONTEXT_DEMO_IMPORTER); ?>"
                                        >
                                        <button type="submit" class="button button-primary">
                                            <?php esc_html_e('Activate license', 'myhome-core'); ?>
                                        </button>
                                    </form>

                                    <p class="tdf-importer-setup__note">
                                        <?php
                                        printf(
                                            wp_kses(
                                                __('Trouble activating? Email us at <a href="%s">support@tangiblewp.com</a> and we will help.', 'myhome-core'),
                                                ['a' => ['href' => []]]
                                            ),
                                            esc_url('mailto:support@tangiblewp.com')
                                        );
                                        ?>
                                    </p>
                                </div>

                            </div>
                        <?php else : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--warning">
                                <div>
                                    <strong><?php esc_html_e('Importing a demo will replace current site content.', 'myhome-core'); ?></strong>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($myhomeDemoImportCatalogError !== '') : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--info">
                                <div><?php echo esc_html($myhomeDemoImportCatalogError); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ($myhomeDemoImportError !== '') : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--error">
                                <div><?php echo esc_html($myhomeDemoImportError); ?></div>
                            </div>
                        <?php elseif ($myhomeDemoImportCards === []) : ?>
                            <div class="tdf-importer__notice tdf-importer__notice--info">
                                <div><?php esc_html_e('No compatible TangibleWP demo packages are available for this MyHome version.', 'myhome-core'); ?></div>
                            </div>
                        <?php else : ?>
                            <p class="tdf-importer__section-label">
                                <?php echo esc_html($myhomeIsConnectedToTangibleWp ? __('Available demos', 'myhome-core') : __('Demos you will unlock', 'myhome-core')); ?>
                            </p>

                            <div class="tdf-importer__demos">
                                <?php foreach ($myhomeDemoImportCards as $mhDemo) :
                                    $demoKey = isset($mhDemo['slug']) && is_string($mhDemo['slug']) ? $mhDemo['slug'] : '';
                                    $demoName = isset($mhDemo['name']) && is_string($mhDemo['name']) ? $mhDemo['name'] : $demoKey;
                                    $demoImage = isset($mhDemo['image_url']) && is_string($mhDemo['image_url']) ? $mhDemo['image_url'] : '';
                                    $demoImageFallback = isset($mhDemo['image_fallback_url']) && is_string($mhDemo['image_fallback_url']) ? $mhDemo['image_fallback_url'] : '';
                                    if ($demoKey === '') {
                                        continue;
                                    }
                                    ?>
                            <div class="tdf-importer-demo<?php echo $myhomeIsConnectedToTangibleWp ? '' : ' tdf-importer-demo--locked'; ?>">
                                <div class="tdf-importer-demo__image">
                                    <span class="dashicons dashicons-format-image" aria-hidden="true"></span>

                                    <?php if ($demoImage !== '') : ?>
                                        <img
                                                src="<?php echo esc_url($demoImage); ?>"
                                                <?php if ($demoImageFallback !== '') : ?>
                                                    data-fallback-src="<?php echo esc_url($demoImageFallback); ?>"
                                                <?php endif; ?>
                                                alt=""
                                                onerror="if (this.dataset.fallbackSrc) { this.src = this.dataset.fallbackSrc; delete this.dataset.fallbackSrc; } else { this.remove(); }"
                                        >
                                    <?php endif; ?>

                                    <?php if (!$myhomeIsConnectedToTangibleWp) : ?>
                                        <span class="tdf-importer-demo__lock" aria-hidden="true">
                                            <span class="dashicons dashicons-lock"></span>
                                        </span>

                                        <div class="tdf-importer-demo__overlay">
                                            <form
                                                    action="<?php echo esc_url($myhomeConnectActionUrl); ?>"
                                                    method="post"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                            >
                                                <?php wp_nonce_field($myhomeConnectNonce); ?>
                                                <input
                                                        type="hidden"
                                                        name="return_url"
                                                        value="<?php echo esc_url($myhomeReturnUrl); ?>"
                                                >
                                                <input
                                                        type="hidden"
                                                        name="activation_context"
                                                        value="<?php echo esc_attr(\Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider::CONTEXT_DEMO_IMPORTER); ?>"
                                                >
                                                <button type="submit" class="button button-primary">
                                                    <?php esc_html_e('Activate license', 'myhome-core'); ?>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="tdf-importer-demo__body">
                                    <div class="tdf-importer-demo__bottom">
                                        <h3 class="tdf-importer-demo__name">
                                            <?php echo esc_html($demoName); ?>
                                        </h3>

                                        <?php if ($myhomeIsConnectedToTangibleWp) : ?>
                                            <button
                                                    class="button button-primary button-small"
                                                    @click.prevent="importerProps.onImport('<?php echo esc_attr($demoKey); ?>')"
                                            >
                                                <?php esc_html_e('Import', 'myhome-core'); ?>
                                            </button>
                                        <?php else : ?>
                                            <button class="button button-secondary button-small" disabled>
                                                <?php esc_html_e('Import', 'myhome-core'); ?>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($myhomeIsConnectedToTangibleWp) : ?>
                            <p class="tdf-importer__support-note">
                                <?php
                                printf(
                                    wp_kses(
                                        __('Trouble importing a demo? Email us at <a href="%s">support@tangiblewp.com</a> and we will help.', 'myhome-core'),
                                        ['a' => ['href' => []]]
                                    ),
                                    esc_url('mailto:support@tangiblewp.com')
                                );
                                ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
        </div>
    </mh-demo-importer>
</div>
