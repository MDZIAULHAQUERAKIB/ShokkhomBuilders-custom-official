<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp;

class HostedPlatformMapsContext
{
    public const NOTICE = 'We\'ve enabled maps for you so you can see how they work. This is temporary, so to keep them running, add your own Google Maps API key below. Your maps will look and work exactly the same. Google offers a free account that\'s enough for most websites. Alternatively, switch the Map Provider below to "Starter / Open" and add a free LocationIQ key. Need help? Email support@tangiblewp.com.';

    public function getEffectiveGoogleMapsApiKey(string $storedApiKey): string
    {
        $storedApiKey = trim($storedApiKey);
        if ($storedApiKey !== '') {
            return $storedApiKey;
        }

        return $this->getPlatformGoogleMapsApiKey();
    }

    public function isPlatformGoogleMapsFallbackActive(string $storedApiKey): bool
    {
        return trim($storedApiKey) === '' && $this->getPlatformGoogleMapsApiKey() !== '';
    }

    public function getEffectiveGoogleMapId(string $storedMapId, string $storedApiKey = ''): string
    {
        $storedMapId = trim($storedMapId);
        if ($storedMapId !== '') {
            return $storedMapId;
        }

        if (trim($storedApiKey) !== '') {
            return '';
        }

        return $this->getPlatformGoogleMapId();
    }

    public function getPlatformNotice(): string
    {
        return self::NOTICE;
    }

    private function getPlatformGoogleMapsApiKey(): string
    {
        $platformMaps = $this->getPlatformMapsContext();
        if (!$this->isEnabled($platformMaps['enabled'] ?? false)) {
            return '';
        }

        $apiKey = $platformMaps['google_maps_api_key'] ?? '';

        return is_string($apiKey) ? trim($apiKey) : '';
    }

    private function getPlatformGoogleMapId(): string
    {
        $platformMaps = $this->getPlatformMapsContext();
        if (!$this->isEnabled($platformMaps['enabled'] ?? false)) {
            return '';
        }

        $mapId = $platformMaps['google_map_id'] ?? '';

        return is_string($mapId) ? trim($mapId) : '';
    }

    /**
     * @return array<string, mixed>
     */
    private function getPlatformMapsContext(): array
    {
        $context = apply_filters('myhome/hosted/platform_maps/context', null);

        if ($context === null && isset($GLOBALS['hwp_customer_agent_context'])) {
            $context = $GLOBALS['hwp_customer_agent_context'];
        }

        if ($context === null && function_exists('hwp_customer_agent_context')) {
            $context = hwp_customer_agent_context();
        }

        $context = $this->normalizeContext($context);
        if (isset($context['platform_maps']) && is_array($context['platform_maps'])) {
            return $context['platform_maps'];
        }

        if (isset($context['google_maps_api_key']) || isset($context['google_map_id'])) {
            return $context;
        }

        return [];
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
     * @param mixed $enabled
     */
    private function isEnabled($enabled): bool
    {
        if (is_bool($enabled)) {
            return $enabled;
        }

        if (is_int($enabled)) {
            return $enabled === 1;
        }

        if (!is_string($enabled)) {
            return false;
        }

        return in_array(strtolower(trim($enabled)), ['1', 'true', 'yes', 'on'], true);
    }
}
