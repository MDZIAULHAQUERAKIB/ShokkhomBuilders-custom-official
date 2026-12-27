<?php

$viewData = isset($viewData) && is_array($viewData) ? $viewData : [];

$connected = !empty($viewData['connected']);
$noticeMessage = isset($viewData['noticeMessage']) ? (string) $viewData['noticeMessage'] : '';
$noticeType = isset($viewData['noticeType']) ? (string) $viewData['noticeType'] : 'success';
$reconnectRequired = !empty($viewData['reconnectRequired']);
$connectUrl = isset($viewData['connectUrl']) ? (string) $viewData['connectUrl'] : '';
$partialsPath = __DIR__.'/idx_mls_integration/partials';
?>
<div class="tdf-app wrap myhome-idx-integration">
    <h1 class="wp-heading-inline">
        <?php esc_html_e('IDX / MLS Integration', 'myhome-core'); ?>
    </h1>

    <?php if ($noticeMessage !== '') : ?>
        <div class="notice notice-<?php echo esc_attr($noticeType === 'error' ? 'error' : 'success'); ?> inline myhome-idx-integration__notice">
            <p><?php echo tdf_filter(esc_html($noticeMessage)); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($reconnectRequired) : ?>
        <div class="notice notice-warning inline myhome-idx-integration__notice">
            <p>
                <?php esc_html_e('Reconnect is required to sync design settings to idxplugin.', 'myhome-core'); ?>
                <a class="button button-secondary" href="<?php echo esc_url($connectUrl); ?>">
                    <?php esc_html_e('Reconnect now', 'myhome-core'); ?>
                </a>
            </p>
        </div>
    <?php endif; ?>

    <?php if (!$connected) : ?>
        <?php require $partialsPath.'/disconnected.php'; ?>
    <?php else : ?>
        <?php require $partialsPath.'/connected_tabs.php'; ?>
    <?php endif; ?>
</div>
