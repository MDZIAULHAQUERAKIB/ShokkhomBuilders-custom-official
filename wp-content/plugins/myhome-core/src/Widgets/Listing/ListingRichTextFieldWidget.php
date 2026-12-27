<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\RichTextFieldControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SimpleLabelControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;

class ListingRichTextFieldWidget extends BaseModelSingleWidget
{
    use SimpleLabelControl;
    use RichTextFieldControl;
    use TextControls;

    public function getKey(): string
    {
        return 'listing_rich_text_field';
    }

    public function getName(): string
    {
        return esc_html__('Listing Rich Text Field', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addRichTextFieldControl();

        $this->addLabelControl();

        $this->addLabelStyleControls('.myhome-listing-section__label');

        $this->add_control(
            'text_heading',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addTextControls($this->getSelector());

        $this->endControlsSection();

        $this->addVisibilitySection();
    }

    private function getSelector(): string
    {
        return '.myhome-listing-rich-text-field';
    }

    public function getValue(): string
    {
        $listing = $this->getModel();
        $richTextField = $this->getRichTextField();

        if (!$listing || !$richTextField) {
            return '';
        }

        return $richTextField->getValue($listing);
    }
}