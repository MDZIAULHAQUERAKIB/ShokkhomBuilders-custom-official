<?php


namespace Tangibledesign\Framework\Models\Template\Helpers;


use Elementor\Core\Base\Document;

trait HasStickyMenu
{
    /**
     * @return Document|false
     */
    abstract public function getDocument();

    public function hasStickyMenu(): bool
    {
        return !empty((int) $this->getDocument()->get_settings('tdf_sticky_menu'));
    }

    /**
     * @param int $enabled
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setStickyMenu($enabled): void
    {
        $this->getDocument()->update_settings([
            'tdf_sticky_menu' => !empty($enabled),
        ]);
    }
}
