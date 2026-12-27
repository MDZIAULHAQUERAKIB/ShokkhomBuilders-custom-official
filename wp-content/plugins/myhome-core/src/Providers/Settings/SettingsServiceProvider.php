<?php

namespace Tangibledesign\MyHome\Providers\Settings;

use Tangibledesign\Framework\Core\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public const TYPE_BASIC = 'basic';
    public const TYPE_ADVANCED = 'advanced';

    public function afterInitiation(): void
    {
        add_action('admin_post_myhome/settings/save', [$this, 'save']);
    }

    public function save(): void
    {
        $settingsType = $_REQUEST['type'] ?? '';

        do_action(
            'tdf/settings/save',
            $this->getSettingKeys($settingsType),
            $_POST
        );

        do_action(tdf_prefix().'/urls/flush');

        do_action('tdf/settings/saved', $settingsType);

        wp_safe_redirect($_POST['redirect'] ?? site_url());
        exit;
    }

    private function getSettingKeys(string $type): array
    {
        if ($type === self::TYPE_BASIC) {
            return Settings::getBasicSettings();
        }

        if ($type === self::TYPE_ADVANCED) {
            return Settings::getAdvancedSettings();
        }

        return [];
    }
}