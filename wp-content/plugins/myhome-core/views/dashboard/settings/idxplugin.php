<?php

use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginConnectionStore;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClient;

$store = new IdxPluginConnectionStore();
$connection = $store->get();
$connected = $store->isConnected();
$client = new IdxPluginClient();
$consoleBaseUrl = $connection['console_base_url'] ?: $client->getConsoleBaseUrl();
$statusSnapshot = $connection['status_snapshot'] ?? [];
$integrationSnapshot = [];
if (isset($statusSnapshot['integration']) && is_array($statusSnapshot['integration'])) {
    $integrationSnapshot = $statusSnapshot['integration'];
}

$designSystemCssUrl = '';
if (isset($statusSnapshot['design_system_css_url']) && is_string($statusSnapshot['design_system_css_url'])) {
    $designSystemCssUrl = trim($statusSnapshot['design_system_css_url']);
}

$missingDesignSystemCssUrl = $connected && $designSystemCssUrl === '';

$noticeMessage = isset($_GET['idxplugin_notice']) ? sanitize_text_field(wp_unslash($_GET['idxplugin_notice'])) : '';
$noticeType = isset($_GET['idxplugin_notice_type']) ? sanitize_text_field(wp_unslash($_GET['idxplugin_notice_type'])) : 'success';
$reconnectRequired = isset($_GET['idxplugin_reconnect_required'])
    && (int) sanitize_text_field(wp_unslash($_GET['idxplugin_reconnect_required'])) === 1;

$connectLabel = $connected
    ? esc_html__('Reconnect', 'myhome-core')
    : esc_html__('Connect', 'myhome-core');

$connectUrl = add_query_arg([
    'nonce' => wp_create_nonce('myhome_idxplugin_connect_start'),
], tdf_action_url('myhome/idxplugin/connect/start'));

$refreshStatusUrl = add_query_arg([
    'nonce' => wp_create_nonce('myhome_idxplugin_status_refresh'),
], tdf_action_url('myhome/idxplugin/status/refresh'));

$disconnectUrl = add_query_arg([
    'nonce' => wp_create_nonce('myhome_idxplugin_disconnect'),
], tdf_action_url('myhome/idxplugin/disconnect'));

$syncDesignUrl = add_query_arg([
    'nonce' => wp_create_nonce('myhome_idxplugin_design_sync'),
], tdf_action_url('myhome/idxplugin/design/sync'));

$syncDesignJsonUrl = add_query_arg([
    'nonce' => wp_create_nonce('myhome_idxplugin_design_sync'),
], tdf_action_url('myhome/idxplugin/design/sync/json'));
?>

<?php if ($noticeMessage !== '') : ?>
    <div class="notice notice-<?php echo esc_attr($noticeType === 'error' ? 'error' : 'success'); ?> inline">
        <p><?php echo esc_html($noticeMessage); ?></p>
    </div>
<?php endif; ?>

<?php if ($missingDesignSystemCssUrl) : ?>
    <div class="notice notice-warning inline">
        <p><?php esc_html_e('Brak URL variables.css w snapshot; użyj Check Status.', 'myhome-core'); ?></p>
    </div>
<?php endif; ?>

<?php if ($reconnectRequired) : ?>
    <div class="notice notice-warning inline">
        <p>
            <?php esc_html_e('Reconnect is required to sync design settings to idxplugin.', 'myhome-core'); ?>
            <a class="button button-secondary" href="<?php echo esc_url($connectUrl); ?>">
                <?php esc_html_e('Reconnect now', 'myhome-core'); ?>
            </a>
        </p>
    </div>
<?php endif; ?>

<table class="form-table">
    <tbody>
    <tr>
        <th scope="row">
            <?php esc_html_e('Connection Status', 'myhome-core'); ?>
        </th>

        <td>
            <?php if ($connected) : ?>
                <strong style="color:#1d7f1d;">
                    <?php esc_html_e('Connected', 'myhome-core'); ?>
                </strong>
            <?php else : ?>
                <strong style="color:#a91f1f;">
                    <?php esc_html_e('Not connected', 'myhome-core'); ?>
                </strong>
            <?php endif; ?>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <?php esc_html_e('Console Base URL', 'myhome-core'); ?>
        </th>

        <td>
            <?php echo esc_html($consoleBaseUrl); ?>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <?php esc_html_e('Connected Site URL', 'myhome-core'); ?>
        </th>

        <td>
            <?php echo esc_html($connection['site_url'] ?: '-'); ?>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <?php esc_html_e('Connected At', 'myhome-core'); ?>
        </th>

        <td>
            <?php echo esc_html($connection['connected_at'] ?: '-'); ?>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <?php esc_html_e('Last Status Check', 'myhome-core'); ?>
        </th>

        <td>
            <?php echo esc_html($connection['status_checked_at'] ?: '-'); ?>
        </td>
    </tr>
    </tbody>
</table>

<?php if (!empty($statusSnapshot)) : ?>
    <h3><?php esc_html_e('Last Status Snapshot', 'myhome-core'); ?></h3>

    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><?php esc_html_e('Account Email', 'myhome-core'); ?></th>
            <td><?php echo esc_html($statusSnapshot['account_email'] ?? '-'); ?></td>
        </tr>

        <tr>
            <th scope="row"><?php esc_html_e('Client Name', 'myhome-core'); ?></th>
            <td><?php echo esc_html($integrationSnapshot['client_name'] ?? '-'); ?></td>
        </tr>

        <tr>
            <th scope="row"><?php esc_html_e('Integration Website URL', 'myhome-core'); ?></th>
            <td><?php echo esc_html($integrationSnapshot['website_url'] ?? '-'); ?></td>
        </tr>

        <tr>
            <th scope="row"><?php esc_html_e('IDX API Key', 'myhome-core'); ?></th>
            <td>
                <?php
                if (isset($integrationSnapshot['has_api_key'])) {
                    echo esc_html(!empty($integrationSnapshot['has_api_key'])
                        ? __('Configured', 'myhome-core')
                        : __('Missing', 'myhome-core'));
                } else {
                    echo '-';
                }
                ?>
            </td>
        </tr>

        <tr>
            <th scope="row"><?php esc_html_e('Sync Status', 'myhome-core'); ?></th>
            <td><?php echo esc_html($integrationSnapshot['sync_status'] ?? '-'); ?></td>
        </tr>

        <tr>
            <th scope="row"><?php esc_html_e('Design System CSS URL', 'myhome-core'); ?></th>
            <td>
                <?php if (!empty($statusSnapshot['design_system_css_url'])) : ?>
                    <a href="<?php echo esc_url($statusSnapshot['design_system_css_url']); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo esc_html($statusSnapshot['design_system_css_url']); ?>
                    </a>
                <?php else : ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        </tbody>
    </table>
<?php endif; ?>

<p class="submit">
    <a class="button button-primary" href="<?php echo esc_url($connectUrl); ?>">
        <?php echo esc_html($connectLabel); ?>
    </a>

    <?php if ($connected) : ?>
        <mh-idxplugin-design-sync
                request-url="<?php echo esc_url($syncDesignJsonUrl); ?>"
                connect-url="<?php echo esc_url($connectUrl); ?>"
                confirm-title="<?php echo esc_attr__('Sync design settings to idxplugin?', 'myhome-core'); ?>"
                confirm-warning="<?php echo esc_attr__('This will overwrite Primary Color, Regular Border Radius, and Larger Border Radius in idxplugin.', 'myhome-core'); ?>"
                confirm-delay="<?php echo esc_attr__('Changes may take a few minutes to become visible because cache refresh runs in the background.', 'myhome-core'); ?>"
                confirm-button-text="<?php echo esc_attr__('Sync now', 'myhome-core'); ?>"
                cancel-button-text="<?php echo esc_attr__('Cancel', 'myhome-core'); ?>"
                loading-title="<?php echo esc_attr__('Sync in progress', 'myhome-core'); ?>"
                loading-text="<?php echo esc_attr__('Sending design settings to idxplugin and starting cache refresh...', 'myhome-core'); ?>"
                success-title="<?php echo esc_attr__('Sync started', 'myhome-core'); ?>"
                error-title="<?php echo esc_attr__('Sync failed', 'myhome-core'); ?>"
                reconnect-button-text="<?php echo esc_attr__('Reconnect now', 'myhome-core'); ?>"
        >
            <a
                    slot-scope="props"
                    class="button button-secondary"
                    href="<?php echo esc_url($syncDesignUrl); ?>"
                    @click.stop.prevent="props.onSync"
                    :style="props.isProcessing ? 'pointer-events:none;opacity:0.7;' : ''"
                    :aria-disabled="props.isProcessing ? 'true' : 'false'"
            >
                <span v-if="props.isProcessing"><?php esc_html_e('Syncing...', 'myhome-core'); ?></span>
                <span v-else><?php esc_html_e('Sync Design to idxplugin', 'myhome-core'); ?></span>
            </a>
        </mh-idxplugin-design-sync>

        <a class="button button-secondary" href="<?php echo esc_url($refreshStatusUrl); ?>">
            <?php esc_html_e('Check Status', 'myhome-core'); ?>
        </a>

        <a
                class="button button-secondary"
                href="<?php echo esc_url($disconnectUrl); ?>"
                onclick="return confirm('<?php echo esc_attr__('Disconnect idxplugin from this MyHome site?', 'myhome-core'); ?>');"
        >
            <?php esc_html_e('Disconnect', 'myhome-core'); ?>
        </a>
    <?php endif; ?>
</p>
