<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;


trait CardTypeControl
{
    use Control;

    protected function addCardTypeControl(): void
    {
        $this->add_control(
            'card_type',
            [
                'label' => esc_html__('Card Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'regular' => esc_html__('Regular', 'myhome-core'),
                    'simple' => esc_html__('Simple', 'myhome-core'),
                ],
                'default' => 'regular',
            ]
        );
    }

    public function getCardType(): string
    {
        $type = $this->get_settings_for_display('card_type');

        if (empty($type)) {
            return 'regular';
        }

        return $type;
    }

    public function loadCard(): void
    {
        get_template_part('templates/partials/listing-card/listing_card_v3');
    }

}