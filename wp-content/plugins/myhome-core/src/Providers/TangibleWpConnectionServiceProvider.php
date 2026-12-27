<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClient;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClientException;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore;

class TangibleWpConnectionServiceProvider extends ServiceProvider
{
    public const CONNECT_ACTION = 'myhome_tangiblewp_connect';
    public const CALLBACK_ACTION = 'myhome_tangiblewp_connection_callback';
    public const NONCE = 'myhome_tangiblewp_connect';
    public const CONTEXT_GENERAL = 'general';
    public const CONTEXT_DEMO_IMPORTER = 'demo_importer';
    public const CONTEXT_UPDATER = 'updater';

    public function afterInitiation(): void
    {
        add_action('admin_post_'.self::CONNECT_ACTION, [$this, 'connect']);
        add_action('admin_post_'.self::CALLBACK_ACTION, [$this, 'callback']);
    }

    public function connect(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized', 'Unauthorized', ['response' => 403]);
        }

        if ($this->shouldHideSelfHostedCommerceUi()) {
            wp_die('License activation is not available on this hosted MyHome site.', 'License activation', [
                'response' => 403,
            ]);
        }

        check_admin_referer(self::NONCE);

        $context = $this->activationContextFromRequest();
        $returnUrl = $this->returnUrlForContext($context);
        $state = wp_generate_password(48, false, false);
        $this->store()->startState($state, $returnUrl, $context);

        wp_redirect($this->client()->connectUrl(
            $state,
            admin_url('admin-post.php?action='.self::CALLBACK_ACTION),
            $this->updaterVersion(),
            $context
        ));
        exit;
    }

    public function callback(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized', 'Unauthorized', ['response' => 403]);
        }

        if ($this->shouldHideSelfHostedCommerceUi()) {
            wp_die('License activation is not available on this hosted MyHome site.', 'License activation', [
                'response' => 403,
            ]);
        }

        $code = isset($_GET['code']) && is_string($_GET['code'])
            ? sanitize_text_field(wp_unslash($_GET['code']))
            : '';
        $state = isset($_GET['state']) && is_string($_GET['state'])
            ? sanitize_text_field(wp_unslash($_GET['state']))
            : '';
        $pendingState = $this->store()->pendingState($state);
        $returnUrl = $pendingState['return_url'] !== ''
            ? $pendingState['return_url']
            : admin_url();

        if ($code === '' || $state === '' || $pendingState['state'] === '' || !hash_equals($pendingState['state'], $state)) {
            $this->store()->markStatus(TangibleWpConnectionStore::STATUS_INVALID_STATE);
            $this->redirectBack($returnUrl, TangibleWpConnectionStore::STATUS_INVALID_STATE);
        }

        try {
            $payload = $this->client()->exchangeCode($code, $state);
        } catch (TangibleWpClientException $exception) {
            $this->store()->markStatus(TangibleWpConnectionStore::STATUS_EXCHANGE_FAILED);
            $this->redirectBack($returnUrl, TangibleWpConnectionStore::STATUS_EXCHANGE_FAILED);
        }

        $token = isset($payload['access_token']) && is_string($payload['access_token'])
            ? $payload['access_token']
            : '';
        $activation = isset($payload['activation']) && is_array($payload['activation'])
            ? $payload['activation']
            : [];
        $domain = isset($activation['domain']) && is_string($activation['domain'])
            ? $activation['domain']
            : site_url();
        $environment = isset($activation['environment']) && is_string($activation['environment'])
            ? $activation['environment']
            : '';
        $licenseDetails = isset($payload['license']) && is_array($payload['license'])
            ? $payload['license']
            : [];

        if ($environment !== '') {
            $licenseDetails['activation_environment'] = $environment;
        }

        if ($token === '') {
            $this->store()->markStatus(TangibleWpConnectionStore::STATUS_EXCHANGE_FAILED);
            $this->redirectBack($returnUrl, TangibleWpConnectionStore::STATUS_EXCHANGE_FAILED);
        }

        $this->store()->saveConnected($token, $domain, $state, $licenseDetails);
        $this->redirectBack($returnUrl, TangibleWpConnectionStore::STATUS_CONNECTED);
    }

    private function activationContextFromRequest(): string
    {
        $context = isset($_POST['activation_context']) && is_string($_POST['activation_context'])
            ? sanitize_key(wp_unslash($_POST['activation_context']))
            : self::CONTEXT_GENERAL;

        return in_array($context, $this->allowedActivationContexts(), true)
            ? $context
            : self::CONTEXT_GENERAL;
    }

    /**
     * @return array<int, string>
     */
    private function allowedActivationContexts(): array
    {
        return [
            self::CONTEXT_GENERAL,
            self::CONTEXT_DEMO_IMPORTER,
            self::CONTEXT_UPDATER,
        ];
    }

    private function returnUrlForContext(string $context): string
    {
        if ($context === self::CONTEXT_DEMO_IMPORTER) {
            return admin_url('admin.php?page=myhome_demo_importer');
        }

        if ($context === self::CONTEXT_UPDATER) {
            return admin_url('admin.php?page=myhome-updater');
        }

        $returnUrl = '';
        if (isset($_POST['return_url']) && is_string($_POST['return_url'])) {
            $returnUrl = esc_url_raw(wp_unslash($_POST['return_url']));
        }

        return wp_validate_redirect($returnUrl, admin_url());
    }

    private function redirectBack(string $returnUrl, string $status): void
    {
        wp_safe_redirect(add_query_arg(['connection' => $status], $returnUrl));
        exit;
    }

    private function store(): TangibleWpConnectionStore
    {
        return new TangibleWpConnectionStore();
    }

    private function client(): TangibleWpClient
    {
        return new TangibleWpClient($this->store());
    }

    private function shouldHideSelfHostedCommerceUi(): bool
    {
        return class_exists(HostedProfileContext::class)
            && (new HostedProfileContext())->shouldHideSelfHostedCommerceUi();
    }

    private function updaterVersion(): ?string
    {
        return defined('MYHOME_UPDATER_VERSION') ? MYHOME_UPDATER_VERSION : null;
    }
}
