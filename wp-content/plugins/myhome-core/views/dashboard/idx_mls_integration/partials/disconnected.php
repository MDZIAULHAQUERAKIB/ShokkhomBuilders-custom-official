<?php

$connectUrl = isset($viewData['connectUrl']) ? (string) $viewData['connectUrl'] : '';
$gatewayState = isset($viewData['gatewayState']) ? (string) $viewData['gatewayState'] : 'unknown';
$showTransitionStep = !empty($viewData['showTransitionStep']);
$gatewayYesUrl = isset($viewData['gatewayYesUrl']) ? (string) $viewData['gatewayYesUrl'] : '';
$gatewayNoUrl = isset($viewData['gatewayNoUrl']) ? (string) $viewData['gatewayNoUrl'] : '';
$gatewayIntroText = isset($viewData['gatewayIntroText']) ? (string) $viewData['gatewayIntroText'] : '';
$gatewayQuestionText = isset($viewData['gatewayQuestionText']) ? (string) $viewData['gatewayQuestionText'] : '';
$supportedRegions = isset($viewData['supportedRegions']) && is_array($viewData['supportedRegions'])
    ? $viewData['supportedRegions']
    : [];
$unsupportedState = isset($viewData['unsupportedState']) && is_array($viewData['unsupportedState'])
    ? $viewData['unsupportedState']
    : [];
$supportEmail = isset($viewData['supportEmail']) ? (string) $viewData['supportEmail'] : '';
$supportEmailUrl = isset($viewData['supportEmailUrl']) ? (string) $viewData['supportEmailUrl'] : '';
$idxBrokerUrl = isset($viewData['idxBrokerUrl']) ? (string) $viewData['idxBrokerUrl'] : '';
$idxPluginUrl = isset($viewData['idxPluginUrl']) ? (string) $viewData['idxPluginUrl'] : '';
$featureCards = isset($viewData['featureCards']) && is_array($viewData['featureCards'])
    ? $viewData['featureCards']
    : [];
$featureIcons = isset($viewData['featureIcons']) && is_array($viewData['featureIcons'])
    ? $viewData['featureIcons']
    : [];
$featureIconAllowedHtml = isset($viewData['featureIconAllowedHtml']) && is_array($viewData['featureIconAllowedHtml'])
    ? $viewData['featureIconAllowedHtml']
    : [];
$flowSteps = isset($viewData['flowSteps']) && is_array($viewData['flowSteps'])
    ? $viewData['flowSteps']
    : [];
?>

<?php if ($showTransitionStep) : ?>
    <section class="myhome-idx-gateway">
        <div class="myhome-idx-gateway__card">
            <div class="myhome-idx-gateway__copy">
                <p><?php echo esc_html($gatewayIntroText); ?></p>

                <ul class="myhome-idx-gateway__regions">
                    <?php foreach ($supportedRegions as $supportedRegion) : ?>
                        <li class="myhome-idx-gateway__region">
                            <span class="myhome-idx-gateway__region-flag">
                                <?php echo esc_html((string) ($supportedRegion['flag'] ?? '')); ?>
                            </span>

                            <strong class="myhome-idx-gateway__region-label">
                                <?php echo esc_html((string) ($supportedRegion['label'] ?? '')); ?>
                            </strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="myhome-idx-gateway__choice">
                <p class="myhome-idx-gateway__question">
                    <?php echo esc_html($gatewayQuestionText); ?>
                </p>

                <div class="myhome-idx-gateway__actions">
                    <a class="button button-primary myhome-idx-gateway__button" href="<?php echo esc_url($gatewayYesUrl); ?>">
                        <?php esc_html_e('Yes', 'myhome-core'); ?>
                    </a>

                    <a class="button button-secondary myhome-idx-gateway__button" href="<?php echo esc_url($gatewayNoUrl); ?>">
                        <?php esc_html_e('No', 'myhome-core'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php elseif ($gatewayState === 'unsupported') : ?>
    <section class="myhome-idx-gateway myhome-idx-gateway--confirmation">
        <div class="myhome-idx-gateway__card">
            <div class="myhome-idx-gateway__confirmation-icon" aria-hidden="true">
                <span class="dashicons dashicons-yes-alt"></span>
            </div>

            <h2><?php echo esc_html((string) ($unsupportedState['title'] ?? '')); ?></h2>

            <p><?php echo esc_html((string) ($unsupportedState['message'] ?? '')); ?></p>

            <p class="myhome-idx-gateway__hint">
                <?php echo esc_html((string) ($unsupportedState['hintPrefix'] ?? '')); ?>
                <strong><?php echo esc_html((string) ($unsupportedState['hintPath'] ?? '')); ?></strong>
            </p>
        </div>
    </section>
<?php else : ?>
    <section>
        <div class="myhome-idx-hero">
            <h2><?php esc_html_e('Your MLS Listings. Live on Your Site. Instantly.', 'myhome-core'); ?></h2>

            <p>
                <?php esc_html_e('Automatically display properties from your MLS with a fully integrated search, listing presentation, and lead capture system designed to match your brand perfectly.', 'myhome-core'); ?>
            </p>

            <div class="myhome-idx-hero__actions">
                <a class="button button-primary button-hero myhome-idx-hero__cta" href="<?php echo esc_url($connectUrl); ?>">
                    <?php esc_html_e('Connect MyHome to IDX Plugin →', 'myhome-core'); ?>
                </a>
            </div>

            <p class="myhome-idx-hero__support-text">
                <?php esc_html_e('Need help before connecting? Contact us at', 'myhome-core'); ?>
                <a href="<?php echo esc_url($supportEmailUrl); ?>" target="_blank" rel="noopener noreferrer"><?php echo tdf_filter(esc_html($supportEmail)); ?></a>
            </p>
        </div>

        <h2 class="myhome-idx-integration__section-title">
            <?php
            echo tdf_filter(wp_kses_post(sprintf(
                esc_html__('What you get when you connect MyHome to %1$s via %2$s', 'myhome-core'),
                sprintf(
                    '<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
                    esc_url($idxBrokerUrl),
                    esc_html__('IDX Broker', 'myhome-core')
                ),
                sprintf(
                    '<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
                    esc_url($idxPluginUrl),
                    esc_html__('IDX Plugin', 'myhome-core')
                )
            )));
            ?>
        </h2>

        <div class="myhome-idx-feature-grid">
            <?php foreach ($featureCards as $featureCard) : ?>
                <?php
                $featureIconClass = 'myhome-idx-feature-grid__icon';
                if (($featureCard['icon_variant'] ?? 'blue') === 'green') {
                    $featureIconClass .= ' myhome-idx-feature-grid__icon--green';
                }
                ?>
                <article class="myhome-idx-feature-grid__card">
                    <div class="<?php echo esc_attr($featureIconClass); ?>">
                        <?php
                        echo tdf_filter(wp_kses(
                            $featureIcons[$featureCard['icon']] ?? '',
                            $featureIconAllowedHtml
                        ));
                        ?>
                    </div>

                    <div class="myhome-idx-feature-grid__body">
                        <h3><?php echo tdf_filter($featureCard['title']); ?></h3>
                        <p><?php echo tdf_filter($featureCard['description']); ?></p>

                        <?php if (!empty($featureCard['links'])) : ?>
                            <div class="myhome-idx-feature-grid__links">
                                <?php if (!empty($featureCard['links_label'])) : ?>
                                    <span class="myhome-idx-feature-grid__links-label">
                                        <?php echo tdf_filter($featureCard['links_label']); ?>
                                    </span>
                                <?php endif; ?>

                                <div class="myhome-idx-feature-grid__links-row">
                                    <?php foreach ($featureCard['links'] as $featureLink) : ?>
                                        <a href="<?php echo esc_url($featureLink['url']); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo tdf_filter($featureLink['label']); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($featureCard['meta'])) : ?>
                            <div class="myhome-idx-feature-grid__meta">
                                <?php foreach ($featureCard['meta'] as $featureMeta) : ?>
                                    <?php
                                    $featureMetaClass = 'myhome-idx-feature-grid__meta-item';
                                    if (($featureMeta['variant'] ?? '') === 'green') {
                                        $featureMetaClass .= ' myhome-idx-feature-grid__meta-item--green';
                                    } else {
                                        $featureMetaClass .= ' myhome-idx-feature-grid__meta-item--neutral';
                                    }
                                    ?>
                                    <span class="<?php echo esc_attr($featureMetaClass); ?>">
                                        <?php echo tdf_filter($featureMeta['label']); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="myhome-idx-data-flow">
            <h3 class="myhome-idx-data-flow__title"><?php esc_html_e('Why MyHome connects to IDX Broker through IDX Plugin', 'myhome-core'); ?></h3>
            <p class="myhome-idx-data-flow__description">
                <?php esc_html_e('Your MLS holds the listing data. IDX Broker pulls it in and hosts the IDX pages where visitors search and browse. IDX Plugin sits between IDX Broker and your website, adding additional features and design options that make your site stand out.', 'myhome-core'); ?>
            </p>

            <div class="myhome-idx-data-flow__label">
                <?php esc_html_e('SIMPLIFIED DATA FLOW', 'myhome-core'); ?>
            </div>

            <div class="myhome-idx-data-flow__steps">
                <?php foreach ($flowSteps as $flowStep) : ?>
                    <div
                        class="myhome-idx-data-flow__step"
                        style="<?php echo esc_attr(sprintf('border-color: %1$s; background: %2$s;', $flowStep['border_color'], $flowStep['background_color'])); ?>"
                    >
                        <div
                            class="myhome-idx-data-flow__step-title"
                            style="<?php echo esc_attr(sprintf('color: %s;', $flowStep['accent_color'])); ?>"
                        >
                            <span
                                class="myhome-idx-data-flow__step-num"
                                style="<?php echo esc_attr(sprintf('background: %s;', $flowStep['accent_color'])); ?>"
                            >
                                <?php echo tdf_filter(esc_html($flowStep['step'])); ?>
                            </span>

                            <?php echo tdf_filter($flowStep['title']); ?>
                        </div>

                        <ul>
                            <?php foreach ($flowStep['items'] as $flowStepItem) : ?>
                                <li><?php echo tdf_filter($flowStepItem); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="myhome-idx-hero myhome-idx-hero--bottom">
            <h2><?php esc_html_e('Ready to get started?', 'myhome-core'); ?></h2>

            <p>
                <?php esc_html_e('Automatically display properties from your MLS with a fully integrated search, listing presentation, and lead capture system designed to match your brand perfectly.', 'myhome-core'); ?>
            </p>

            <div class="myhome-idx-hero__actions">
                <a class="button button-primary button-hero myhome-idx-hero__cta" href="<?php echo esc_url($connectUrl); ?>">
                    <?php esc_html_e('Connect MyHome to IDX Plugin →', 'myhome-core'); ?>
                </a>
            </div>

            <p class="myhome-idx-hero__support-text">
                <?php esc_html_e('Need help before connecting? Contact us at', 'myhome-core'); ?>
                <a href="<?php echo esc_url($supportEmailUrl); ?>" target="_blank" rel="noopener noreferrer"><?php echo tdf_filter(esc_html($supportEmail)); ?></a>
            </p>
        </div>
    </section>
<?php endif; ?>
