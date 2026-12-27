<?php

namespace Tangibledesign\Framework\Core\Settings;

trait SetMailSettings
{
    use Setting;

    public function setMailFooter($text): void
    {
        $this->setSetting(SettingKey::MAIL_FOOTER, $text);
    }

    public function getMailFooter(): string
    {
        return (string)$this->getSetting(SettingKey::MAIL_FOOTER);
    }

}
