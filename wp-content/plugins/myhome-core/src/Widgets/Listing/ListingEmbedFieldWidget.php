<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\EmbedFieldControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;

class ListingEmbedFieldWidget extends BaseModelSingleWidget
{
    use EmbedFieldControl;
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function getKey(): string
    {
        return 'listing_embed_field';
    }

    public function getName(): string
    {
        return esc_html__('Listing Embed Field', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addLabelStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addEmbedFieldControl();

        $this->endControlsSection();
    }

    public function getEmbedCode(): string
    {
        $listing = $this->getModel();
        $embedField = $this->getEmbedField();

        if (!$listing || !$embedField) {
            return '';
        }

        return $embedField->getEmbedCode($listing);
    }
}