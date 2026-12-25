<?php

use Tangibledesign\MyHome\Widgets\General\IdxPluginConsoleWidget;

/* @var IdxPluginConsoleWidget $mhCurrentWidget */
global $mhCurrentWidget;

if ($mhCurrentWidget->shouldRenderEditorPlaceholder()) :
    $editorPlaceholderData = $mhCurrentWidget->getEditorPlaceholderData();
    $editorVariantClass = sanitize_html_class((string) ($editorPlaceholderData['variant'] ?? 'ready'));
    ?>
    <div class="myhome-idxplugin-editor-preview myhome-idxplugin-editor-preview--<?php echo esc_attr($editorVariantClass); ?>">
        <div class="myhome-idxplugin-editor-preview__brand">
            <svg class="myhome-idxplugin-editor-preview__logo" viewBox="0 0 665 146" aria-hidden="true" focusable="false">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M352 116H333V30H363.44C371.661 30 378.682 31.2353 384.505 33.7058C390.413 36.1763 394.951 39.7117 398.119 44.312C401.373 48.9123 403 54.5775 403 61.3076C403 68.208 401.416 74.0436 398.248 78.8143C395.165 83.4998 390.755 87.0778 385.018 89.5483C379.281 92.0188 372.431 93.2541 364.468 93.2541H352V116ZM363.954 76.003H352V47.2511H363.954C368.064 47.2511 371.575 47.7623 374.486 48.7845C377.483 49.8068 379.752 51.3829 381.294 53.5126C382.92 55.5572 383.734 58.1555 383.734 61.3076C383.734 64.63 382.92 67.3987 381.294 69.6137C379.752 71.7434 377.526 73.3621 374.615 74.4695C371.703 75.4918 368.15 76.003 363.954 76.003ZM427 30H408V116H427V30ZM622.582 70.224C624.801 68.5173 627.617 67.664 631.03 67.664C634.529 67.664 637.345 68.5173 639.478 70.224C641.697 71.8453 643.361 74.0213 644.47 76.752C645.579 79.4827 646.134 82.4693 646.134 85.712V116H664.31V83.536C664.31 77.3067 663.073 71.6747 660.598 66.64C658.123 61.6053 654.411 57.5947 649.462 54.608C644.598 51.536 638.454 50 631.03 50C623.606 50 617.462 51.536 612.598 54.608C607.734 57.5947 604.065 61.648 601.59 66.768C599.201 71.8027 598.006 77.392 598.006 83.536L598 116H616.182V85.712C616.182 82.384 616.694 79.3973 617.718 76.752C618.742 74.0213 620.363 71.8453 622.582 70.224ZM533.768 146C526.344 146 519.859 144.421 514.312 141.264C508.851 138.107 504.669 133.584 501.768 127.696L516.872 119.504C518.237 122.235 520.285 124.539 523.016 126.416C525.747 128.379 529.245 129.36 533.512 129.36C537.096 129.36 540.211 128.549 542.856 126.928C545.587 125.392 547.72 123.088 549.256 120.016C550.792 117.029 551.56 113.488 551.56 109.392V108.27C550.055 110.183 548.007 111.837 545.416 113.232C542.173 115.024 538.035 115.92 533 115.92C527.112 115.92 521.736 114.512 516.872 111.696C512.008 108.88 508.125 104.997 505.224 100.048C502.408 95.0987 501 89.5093 501 83.28C501 77.136 502.493 71.5467 505.48 66.512C508.552 61.4773 512.648 57.4667 517.768 54.48C522.973 51.4933 528.819 50 535.304 50C541.875 50 547.763 51.4507 552.968 54.352C558.173 57.2533 562.269 61.2213 565.256 66.256C568.243 71.2053 569.736 76.88 569.736 83.28V108.88C569.736 116.389 568.157 122.917 565 128.464C561.928 134.011 557.661 138.32 552.2 141.392C546.824 144.464 540.68 146 533.768 146ZM535.048 98.768C538.12 98.768 540.851 98.0853 543.24 96.72C545.715 95.3547 547.677 93.4773 549.128 91.088C550.579 88.6133 551.304 85.8827 551.304 82.896C551.304 79.824 550.579 77.136 549.128 74.832C547.677 72.4427 545.715 70.5653 543.24 69.2C540.851 67.8347 538.12 67.152 535.048 67.152C532.061 67.152 529.331 67.8347 526.856 69.2C524.381 70.5653 522.419 72.4427 520.968 74.832C519.603 77.136 518.92 79.824 518.92 82.896C518.92 85.8827 519.603 88.6133 520.968 91.088C522.419 93.4773 524.381 95.3547 526.856 96.72C529.331 98.0853 532.061 98.768 535.048 98.768ZM471.936 96.0396C469.888 97.6603 467.285 98.4707 464.128 98.4707C461.056 98.4707 458.453 97.6603 456.32 96.0396C454.272 94.3336 452.736 92.1158 451.712 89.3862C450.688 86.5712 450 83.5378 450 80.3817V50H432V82.4768C432 88.6185 433.195 94.2483 435.584 99.3664C438.059 104.484 441.685 108.536 446.464 111.522C451.243 114.507 457.131 116 464.128 116C471.211 116 477.141 114.507 481.92 111.522C486.699 108.536 490.283 104.527 492.672 99.4943C495.147 94.3763 496 89.2144 496 82.9874V50H478.208V80.3016C478.208 83.5431 477.696 86.5712 476.672 89.3862C475.648 92.1158 474.069 94.3336 471.936 96.0396ZM593 50H575V116H593V50Z" fill="#182040"/>
                <rect x="575" y="24" width="18" height="18" rx="9" fill="#182040"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M60 20L102 41L120 50V30L60 0L0 30V116L60 116L120 116V86L102 95L96 98L60 116V98H18V41L60 20Z" fill="#182040"/>
                <path d="M76 46L120 68L76 90V46Z" fill="#50BF00"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M155 30H174V116H155V30ZM259 73.0639C259 79.6236 257.842 85.5443 255.526 90.8261C253.21 96.108 249.908 100.623 245.619 104.371C241.416 108.12 236.441 111.016 230.694 113.061C225.033 115.02 218.771 116 211.909 116H180V30H212.295C221.644 30 229.793 31.789 236.741 35.367C243.775 38.945 249.222 43.9713 253.081 50.4458C257.027 56.8351 259 64.3744 259 73.0639ZM239.7 73.0639C239.7 67.8673 238.542 63.3522 236.226 59.5186C233.996 55.685 230.822 52.7033 226.705 50.5736C222.588 48.3586 217.784 47.2511 212.295 47.2511H198.785V99.26H211.909C216.026 99.26 219.757 98.6637 223.103 97.471C226.448 96.1932 229.364 94.4468 231.852 92.2318C234.425 89.9317 236.355 87.1629 237.642 83.9257C239.014 80.6885 239.7 77.0679 239.7 73.0639ZM245.01 30H267.895L286.419 56.5262L304.948 30H327.835L297.909 72.9792L327.952 116H304.877L286.418 89.4827L267.954 116H245V115.824L274.928 72.9776L245.01 30Z" fill="#50BF00"/>
            </svg>
        </div>

        <div class="myhome-idxplugin-editor-preview__copy">
            <p class="myhome-idxplugin-editor-preview__message">
                <?php echo esc_html($editorPlaceholderData['primary_message']); ?>
            </p>

            <p class="myhome-idxplugin-editor-preview__message">
                <?php echo esc_html($editorPlaceholderData['secondary_message']); ?>
            </p>

            <?php if (!empty($editorPlaceholderData['status_note'])) : ?>
                <p class="myhome-idxplugin-editor-preview__status-note">
                    <?php echo esc_html($editorPlaceholderData['status_note']); ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="myhome-idxplugin-editor-preview__meta">
            <div class="myhome-idxplugin-editor-preview__meta-item">
                <span class="myhome-idxplugin-editor-preview__meta-label">
                    <?php echo esc_html__('Widget Type', 'myhome'); ?>
                </span>

                <span class="myhome-idxplugin-editor-preview__meta-value">
                    <?php echo esc_html($editorPlaceholderData['type_label']); ?>
                </span>
            </div>

            <div class="myhome-idxplugin-editor-preview__meta-item">
                <span class="myhome-idxplugin-editor-preview__meta-label">
                    <?php echo esc_html__('Selected Widget', 'myhome'); ?>
                </span>

                <span class="myhome-idxplugin-editor-preview__meta-value">
                    <?php echo esc_html($editorPlaceholderData['widget_label']); ?>
                </span>
            </div>
        </div>
    </div>
<?php
    return;
endif;

$embedCode = $mhCurrentWidget->getResolvedEmbedCode();

if ($embedCode !== '') {
    // Trusted embed code comes from the IDX widget catalog integration.
    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo tdf_filter($embedCode);

    return;
}

if (!$mhCurrentWidget->shouldShowDiagnosticPlaceholder()) {
    return;
}
?>
<div class="elementor-alert elementor-alert-warning myhome-elementor-placeholder myhome-elementor-placeholder--idxplugin-console">
    <span class="elementor-alert-title">
        <?php echo esc_html__('IDX Plugin Widget', 'myhome'); ?>
    </span>

    <span class="elementor-alert-description">
        <?php echo esc_html($mhCurrentWidget->getDiagnosticMessage()); ?>
    </span>
</div>
