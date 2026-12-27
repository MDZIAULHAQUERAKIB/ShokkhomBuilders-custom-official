<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait SlidesPerViewControl
{
    use Control;

    protected function addSlidesPerViewControl(
        string $default = '4_slide',
        string $tabletDefault = '2_slide',
        string $mobileDefault = '1_slide'
    ): void
    {
        $this->add_responsive_control(
            'slides_per_view',
            [
                'label' => esc_html__('Slides per view', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1_slide' => esc_html__('1', 'myhome-core'),
                    '2_slide' => esc_html__('2', 'myhome-core'),
                    '3_slide' => esc_html__('3', 'myhome-core'),
                    '4_slide' => esc_html__('4', 'myhome-core'),
                    '5_slide' => esc_html__('5', 'myhome-core'),
                ],
                'default' => $default,
                'tablet_default' => $tabletDefault,
                'mobile_default' => $mobileDefault,
            ]
        );
    }

    public function getSlidesPerViewDesktop(): float
    {
        $value = (string)$this->get_settings_for_display('slides_per_view');
        if (empty($value)) {
            return 4;
        }

        return max(1, (float)(int)round((float)str_replace('_slide', '', $value)));
    }

    public function getSlidesPerViewTablet(): float
    {
        $value = (string)$this->get_settings_for_display('slides_per_view_tablet');
        if (empty($value)) {
            return 2;
        }

        return max(1, (float)(int)round((float)str_replace('_slide', '', $value)));
    }

    public function getSlidesPerViewMobile(): float
    {
        $value = (string)$this->get_settings_for_display('slides_per_view_mobile');
        if (empty($value)) {
            return 1;
        }

        return max(1, (float)(int)round((float)str_replace('_slide', '', $value)));
    }
}
