<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp;

class HostedProfileContext
{
    private const CUSTOMER_FACING_PROFILES = [
        'sandbox',
        'hosted_trial',
        'customer_managed',
    ];

    public function profile(): string
    {
        $profile = $this->normalizeProfile(apply_filters('myhome/hosted/profile', null));
        if ($profile !== '') {
            return $profile;
        }

        if (function_exists('hwp_customer_agent_profile')) {
            $profile = $this->normalizeProfile(hwp_customer_agent_profile());
            if ($profile !== '') {
                return $profile;
            }
        }

        return $this->profileFromContext($this->context());
    }

    public function isHostedCustomerSite(): bool
    {
        return in_array($this->profile(), self::CUSTOMER_FACING_PROFILES, true);
    }

    public function shouldHideSelfHostedCommerceUi(): bool
    {
        return $this->isHostedCustomerSite();
    }

    public function allowsThemeUpdates(): bool
    {
        return $this->rule('allow_theme_update', true) !== false;
    }

    public function allowsProductDemoImporters(): bool
    {
        return $this->rule('allow_product_demo_importers', true) !== false;
    }

    /**
     * @return mixed
     */
    public function rule(string $rule, bool $default = true)
    {
        $filtered = apply_filters('myhome/hosted/rule', null, $rule, $default);
        if ($filtered !== null) {
            return $filtered;
        }

        if (function_exists('hwp_customer_agent_rule')) {
            return hwp_customer_agent_rule($rule, $default);
        }

        return $default;
    }

    /**
     * @return array<string, mixed>
     */
    private function context(): array
    {
        $context = apply_filters('myhome/hosted/context', null);

        if ($context === null && function_exists('hwp_customer_agent_context')) {
            $context = hwp_customer_agent_context();
        }

        $normalized = $this->normalizeContext($context);
        if ($normalized !== []) {
            return $normalized;
        }

        return isset($GLOBALS['hwp_customer_agent_context'])
            ? $this->normalizeContext($GLOBALS['hwp_customer_agent_context'])
            : [];
    }

    /**
     * @param mixed $context
     * @return array<string, mixed>
     */
    private function normalizeContext($context): array
    {
        if (is_array($context)) {
            return $this->normalizeArray($context);
        }

        if (is_object($context)) {
            return $this->normalizeArray(get_object_vars($context));
        }

        return [];
    }

    /**
     * @param array<mixed> $context
     * @return array<string, mixed>
     */
    private function normalizeArray(array $context): array
    {
        $normalized = [];
        foreach ($context as $key => $value) {
            $normalized[(string)$key] = is_object($value)
                ? $this->normalizeContext($value)
                : (is_array($value) ? $this->normalizeArray($value) : $value);
        }

        return $normalized;
    }

    /**
     * @param array<string, mixed> $context
     */
    private function profileFromContext(array $context): string
    {
        foreach (['profile', 'customer_profile'] as $key) {
            if (!array_key_exists($key, $context)) {
                continue;
            }

            $profile = $this->normalizeProfile($context[$key]);
            if ($profile !== '') {
                return $profile;
            }
        }

        return '';
    }

    /**
     * @param mixed $profile
     */
    private function normalizeProfile($profile): string
    {
        return is_scalar($profile) ? sanitize_key((string)$profile) : '';
    }
}
