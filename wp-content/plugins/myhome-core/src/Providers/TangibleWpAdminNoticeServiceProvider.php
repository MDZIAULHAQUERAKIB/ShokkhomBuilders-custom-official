<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore;

class TangibleWpAdminNoticeServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        add_action('all_admin_notices', [$this, 'notice']);
    }

    public function notice(): void
    {
        if (!$this->canShowAdminNotice()) {
            return;
        }

        $connectionNotice = $this->connectionNotice();
        if ($connectionNotice !== null) {
            $this->renderConnectionNotice($connectionNotice['type'], $connectionNotice['message']);
        }

        if ($this->shouldShowActivationNotice()) {
            $myhomeTangibleWpLicenseNoticeReturnUrl = $this->returnUrl();

            require MYHOME_PATH . 'views/admin/tangiblewp-license-notice.php';
        }
    }

    private function canShowAdminNotice(): bool
    {
        return is_admin()
            && current_user_can('manage_options')
            && !$this->shouldHideSelfHostedCommerceUi();
    }

    private function shouldShowActivationNotice(): bool
    {
        return !$this->store()->isConnected()
            && !$this->isPageWithOwnLicenseMessaging();
    }

    private function isPageWithOwnLicenseMessaging(): bool
    {
        $page = isset($_GET['page']) && is_string($_GET['page'])
            ? sanitize_key(wp_unslash($_GET['page']))
            : '';

        return in_array($page, [
            'myhome_license',
            'myhome_support',
            'myhome_demo_importer',
            'myhome-updater',
        ], true);
    }

    /**
     * @return array{type: string, message: string}|null
     */
    private function connectionNotice(): ?array
    {
        $status = isset($_GET['connection']) && is_string($_GET['connection'])
            ? sanitize_key(wp_unslash($_GET['connection']))
            : '';

        if ($status === TangibleWpConnectionStore::STATUS_CONNECTED) {
            return [
                'type' => 'success',
                'message' => __('Your MyHome license has been activated successfully.', 'myhome-core'),
            ];
        }

        if ($status === TangibleWpConnectionStore::STATUS_INVALID_STATE) {
            return [
                'type' => 'error',
                'message' => __('License activation could not be verified. Start again.', 'myhome-core'),
            ];
        }

        if ($status === TangibleWpConnectionStore::STATUS_EXCHANGE_FAILED) {
            return [
                'type' => 'error',
                'message' => __('License activation could not be completed. Start again.', 'myhome-core'),
            ];
        }

        return null;
    }

    private function renderConnectionNotice(string $type, string $message): void
    {
        ?>
        <div class="notice notice-<?php echo esc_attr($type); ?> is-dismissible myhome-tangiblewp-connection-notice">
            <p><strong><?php echo esc_html($message); ?></strong></p>
        </div>
        <script>
            (function () {
                document.addEventListener('click', function (event) {
                    var target = event.target;

                    if (!target || !target.closest) {
                        return;
                    }

                    var button = target.closest('.myhome-tangiblewp-connection-notice .notice-dismiss');

                    if (!button) {
                        return;
                    }

                    var notice = button.closest('.myhome-tangiblewp-connection-notice');

                    if (window.URL && window.history && window.history.replaceState) {
                        var url = new URL(window.location.href);
                        url.searchParams.delete('connection');
                        window.history.replaceState(window.history.state, '', url.toString());
                    }

                    if (notice && notice.parentNode) {
                        notice.parentNode.removeChild(notice);
                    }
                });
            })();
        </script>
        <?php
    }

    private function store(): TangibleWpConnectionStore
    {
        return new TangibleWpConnectionStore();
    }

    private function shouldHideSelfHostedCommerceUi(): bool
    {
        return class_exists(HostedProfileContext::class)
            && (new HostedProfileContext())->shouldHideSelfHostedCommerceUi();
    }

    private function returnUrl(): string
    {
        $requestUri = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])
            ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI']))
            : '';

        if ($requestUri === '') {
            return admin_url();
        }

        $path = preg_replace('#^.*?/wp-admin/?#', '', $requestUri);

        return admin_url(ltrim(is_string($path) ? $path : '', '/'));
    }
}
