<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp;

class TangibleWpConnectionStore
{
    public const STATUS_CONNECTED = 'connected';
    public const STATUS_INVALID = 'invalid';
    public const STATUS_INVALID_STATE = 'invalid_state';
    public const STATUS_EXCHANGE_FAILED = 'exchange_failed';

    private const APP_URL_OPTION = 'myhome_tangiblewp_app_url';
    private const ACCESS_TOKEN_OPTION = 'myhome_tangiblewp_access_token';
    private const CONNECTED_DOMAIN_OPTION = 'myhome_tangiblewp_connected_domain';
    private const CONNECTION_STATUS_OPTION = 'myhome_tangiblewp_connection_status';
    private const CONNECTION_STATE_OPTION = 'myhome_tangiblewp_connection_state';
    private const LICENSE_DETAILS_OPTION = 'myhome_tangiblewp_license_details';
    private const LICENSE_DETAILS_REFRESHED_AT_OPTION = 'myhome_tangiblewp_license_details_refreshed_at';
    private const DEFAULT_CONTEXT = 'general';

    public function appUrl(): string
    {
        $appUrl = get_option(self::APP_URL_OPTION);

        if (!is_string($appUrl) || trim($appUrl) === '') {
            return TangibleWpClient::DEFAULT_APP_URL;
        }

        return rtrim(trim($appUrl), '/');
    }

    public function accessToken(): string
    {
        $token = get_option(self::ACCESS_TOKEN_OPTION);

        return is_string($token) ? trim($token) : '';
    }

    public function isConnected(): bool
    {
        return $this->accessToken() !== '' && $this->status() === self::STATUS_CONNECTED;
    }

    public function connectedDomain(): string
    {
        $domain = get_option(self::CONNECTED_DOMAIN_OPTION);

        return is_string($domain) && trim($domain) !== '' ? trim($domain) : site_url();
    }

    public function status(): string
    {
        $status = get_option(self::CONNECTION_STATUS_OPTION);

        return is_string($status) ? $status : '';
    }

    /**
     * @return array{source: string, source_label: string, purchase_code_mask: string, purchased_at: string, manage_url: string, activation_environment: string, support: array{status: string, active: bool, expires_at: string, manage_url: string, renew_url: string}}
     */
    public function licenseDetails(): array
    {
        return $this->normalizeLicenseDetails(get_option(self::LICENSE_DETAILS_OPTION));
    }

    public function supportIsActive(): bool
    {
        $details = $this->licenseDetails();

        return $details['support']['active'];
    }

    public function licenseDetailsNeedRefresh(): bool
    {
        if (!$this->isConnected()) {
            return false;
        }

        $details = $this->licenseDetails();

        if ($details['source_label'] === '' || $details['manage_url'] === '') {
            return true;
        }

        if ($details['support']['active'] && $details['support']['renew_url'] === '') {
            return true;
        }

        $refreshedAt = get_option(self::LICENSE_DETAILS_REFRESHED_AT_OPTION);
        $refreshedAt = is_numeric($refreshedAt) ? (int)$refreshedAt : 0;

        return $refreshedAt <= 0 || time() - $refreshedAt > 12 * HOUR_IN_SECONDS;
    }

    public function startState(string $state, string $returnUrl, string $context = 'general'): void
    {
        $states = $this->pendingStates();
        $states[$state] = $this->statePayload($returnUrl, $context);

        $this->savePendingStates($states);
    }

    /**
     * @return array{state: string, return_url: string, context: string}
     */
    public function pendingState(?string $stateToken = null): array
    {
        if ($stateToken !== null && $stateToken !== '') {
            $pendingState = $this->pendingStates()[$stateToken] ?? null;

            if (is_array($pendingState)) {
                return $this->stateResult($stateToken, $pendingState);
            }
        }

        return $this->legacyPendingState();
    }

    /**
     * @param array<string, mixed> $licenseDetails
     */
    public function saveConnected(string $accessToken, string $domain, ?string $state = null, array $licenseDetails = []): void
    {
        update_option(self::ACCESS_TOKEN_OPTION, $accessToken, false);
        update_option(self::CONNECTED_DOMAIN_OPTION, $domain !== '' ? $domain : site_url(), false);
        update_option(self::CONNECTION_STATUS_OPTION, self::STATUS_CONNECTED, false);
        $this->saveLicenseDetails($licenseDetails);
        $this->clearPendingState($state);
        delete_option('myhome_invalid_purchase_code');
    }

    /**
     * @param array<string, mixed> $licenseDetails
     */
    public function saveLicenseDetails(array $licenseDetails): void
    {
        update_option(self::LICENSE_DETAILS_OPTION, $this->normalizeLicenseDetails($licenseDetails), false);
        update_option(self::LICENSE_DETAILS_REFRESHED_AT_OPTION, time(), false);
    }

    public function markStatus(string $status): void
    {
        update_option(self::CONNECTION_STATUS_OPTION, $status, false);

        if ($status === self::STATUS_INVALID) {
            $this->clearProtectedContentCache();
            delete_option(self::LICENSE_DETAILS_OPTION);
            delete_option(self::LICENSE_DETAILS_REFRESHED_AT_OPTION);
        }
    }

    private function clearProtectedContentCache(): void
    {
        delete_option('myhome_tangiblewp_update_manifest');
        delete_option('myhome_updates');
        delete_option('myhome_updates_last_checked_at');
    }

    /**
     * @param mixed $details
     * @return array{source: string, source_label: string, purchase_code_mask: string, purchased_at: string, manage_url: string, activation_environment: string, support: array{status: string, active: bool, expires_at: string, manage_url: string, renew_url: string}}
     */
    private function normalizeLicenseDetails($details): array
    {
        if (!is_array($details)) {
            $details = [];
        }

        return [
            'source' => $this->stringValue($details, 'source'),
            'source_label' => $this->stringValue($details, 'source_label'),
            'purchase_code_mask' => $this->stringValue($details, 'purchase_code_mask'),
            'purchased_at' => $this->stringValue($details, 'purchased_at'),
            'manage_url' => $this->stringValue($details, 'manage_url'),
            'activation_environment' => $this->stringValue($details, 'activation_environment'),
            'support' => $this->normalizeSupportDetails($details['support'] ?? []),
        ];
    }

    /**
     * @param mixed $details
     * @return array{status: string, active: bool, expires_at: string, manage_url: string, renew_url: string}
     */
    private function normalizeSupportDetails($details): array
    {
        if (!is_array($details)) {
            $details = [];
        }

        $active = isset($details['active']) && $details['active'] === true;
        $status = $this->stringValue($details, 'status');

        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = $active ? 'active' : 'inactive';
        }

        return [
            'status' => $status,
            'active' => $active,
            'expires_at' => $this->stringValue($details, 'expires_at'),
            'manage_url' => $this->stringValue($details, 'manage_url'),
            'renew_url' => $this->stringValue($details, 'renew_url'),
        ];
    }

    /**
     * @param array<string, mixed> $details
     */
    private function stringValue(array $details, string $key): string
    {
        $value = $details[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function clearPendingState(?string $stateToken): void
    {
        if ($stateToken === null || $stateToken === '') {
            delete_option(self::CONNECTION_STATE_OPTION);
            return;
        }

        $states = $this->pendingStates();
        if ($states === []) {
            delete_option(self::CONNECTION_STATE_OPTION);
            return;
        }

        unset($states[$stateToken]);

        if ($states === []) {
            delete_option(self::CONNECTION_STATE_OPTION);
            return;
        }

        $this->savePendingStates($states);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function pendingStates(): array
    {
        $storedState = get_option(self::CONNECTION_STATE_OPTION);

        if (is_array($storedState) && isset($storedState['states']) && is_array($storedState['states'])) {
            return $storedState['states'];
        }

        $legacyState = $this->legacyPendingState($storedState);
        if ($legacyState['state'] === '') {
            return [];
        }

        return [
            $legacyState['state'] => $this->statePayload(
                $legacyState['return_url'],
                $legacyState['context']
            ),
        ];
    }

    /**
     * @param array<string, array<string, mixed>> $states
     */
    private function savePendingStates(array $states): void
    {
        update_option(self::CONNECTION_STATE_OPTION, [
            'states' => $states,
        ], false);
    }

    /**
     * @return array{return_url: string, context: string, created_at: int}
     */
    private function statePayload(string $returnUrl, string $context): array
    {
        return [
            'return_url' => $returnUrl,
            'context' => $context !== '' ? $context : self::DEFAULT_CONTEXT,
            'created_at' => time(),
        ];
    }

    /**
     * @param array<string, mixed> $pendingState
     * @return array{state: string, return_url: string, context: string}
     */
    private function stateResult(string $state, array $pendingState): array
    {
        return [
            'state' => $state,
            'return_url' => is_string($pendingState['return_url'] ?? null) ? $pendingState['return_url'] : '',
            'context' => is_string($pendingState['context'] ?? null) ? $pendingState['context'] : self::DEFAULT_CONTEXT,
        ];
    }

    /**
     * @param mixed $storedState
     * @return array{state: string, return_url: string, context: string}
     */
    private function legacyPendingState($storedState = null): array
    {
        if ($storedState === null) {
            $storedState = get_option(self::CONNECTION_STATE_OPTION);
        }

        if (is_array($storedState)) {
            return [
                'state' => is_string($storedState['state'] ?? null) ? $storedState['state'] : '',
                'return_url' => is_string($storedState['return_url'] ?? null) ? $storedState['return_url'] : '',
                'context' => is_string($storedState['context'] ?? null) ? $storedState['context'] : self::DEFAULT_CONTEXT,
            ];
        }

        return [
            'state' => is_string($storedState) ? $storedState : '',
            'return_url' => '',
            'context' => self::DEFAULT_CONTEXT,
        ];
    }
}
