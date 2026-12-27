<?php

namespace Tangibledesign\Framework\Core\Settings;

trait SetListingLinkTarget
{
    use Setting;

    /**
     * @param string $target
     */
    public function setListingLinkTarget($target): void
    {
        $this->setSetting(SettingKey::LISTING_LINK_TARGET, $this->normalizeListingLinkTarget((string)$target));
    }

    public function getListingLinkTarget(): string
    {
        return $this->normalizeListingLinkTarget((string)$this->getSetting(SettingKey::LISTING_LINK_TARGET));
    }

    public function openListingLinksInNewTab(): bool
    {
        return $this->getListingLinkTarget() === SettingKey::LISTING_LINK_TARGET_NEW_TAB;
    }

    private function normalizeListingLinkTarget(string $target): string
    {
        if ($target === SettingKey::LISTING_LINK_TARGET_NEW_TAB) {
            return SettingKey::LISTING_LINK_TARGET_NEW_TAB;
        }

        return SettingKey::LISTING_LINK_TARGET_SAME_TAB;
    }
}
