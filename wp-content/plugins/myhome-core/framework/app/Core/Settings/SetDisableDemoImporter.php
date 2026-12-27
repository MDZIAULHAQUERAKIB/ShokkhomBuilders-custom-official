<?php


namespace Tangibledesign\Framework\Core\Settings;


/**
 * Trait SetDisableDemoImporter
 * @package Tangibledesign\Framework\Core\Settings
 */
trait SetDisableDemoImporter
{
    use Setting;

    /**
     * @param int $disable
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setDisableDemoImporter($disable): void
    {
        $this->setSetting(SettingKey::DISABLE_DEMO_IMPORTER, (int)$disable);
    }

    public function demoImporterIsAvailable(): bool
    {
        return (bool)apply_filters(tdf_prefix() . '/demoImporter/isAvailable', true);
    }

    /**
     * @return bool
     */
    public function showDemoImporter(): bool
    {
        if (!$this->demoImporterIsAvailable()) {
            return false;
        }

        return (bool)apply_filters(
            tdf_prefix() . '/demoImporter/showInMenu',
            empty((int)$this->getSetting(SettingKey::DISABLE_DEMO_IMPORTER))
        );
    }

    public function showDemoImporterVisibilitySetting(): bool
    {
        if (!$this->demoImporterIsAvailable()) {
            return false;
        }

        return (bool)apply_filters(tdf_prefix() . '/demoImporter/showVisibilitySetting', true);
    }

}
