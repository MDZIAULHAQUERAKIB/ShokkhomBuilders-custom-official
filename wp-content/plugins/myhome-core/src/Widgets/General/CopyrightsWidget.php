<?php


namespace Tangibledesign\MyHome\Widgets\General;


use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;

/**
 * Class CopyrightsWidget
 * @package Tangibledesign\MyHome\Widgets\General
 */
class CopyrightsWidget extends BaseGeneralWidget
{
    use TextControls;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return 'copyrights';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('Copyrights', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addTextControls('.myhome-copyrights__container');

        $this->add_control(
            'background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-copyrights' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

}