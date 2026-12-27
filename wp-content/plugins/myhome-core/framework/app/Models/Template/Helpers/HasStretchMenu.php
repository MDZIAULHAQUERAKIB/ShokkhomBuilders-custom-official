<?php


namespace Tangibledesign\Framework\Models\Template\Helpers;


use Elementor\Core\Base\Document;

trait HasStretchMenu
{
    /**
     * @return Document|false
     */
    abstract public function getDocument();

    public function hasStretchMenu(): bool
    {
        return !empty((int)$this->getDocument()->get_settings('tdf_stretch_menu'));
    }

    /**
     * @param int $enabled
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setStretchMenu($enabled): void
    {
        $this->getDocument()->update_settings([
            'tdf_stretch_menu' => !empty($enabled),
        ]);
    }
}
