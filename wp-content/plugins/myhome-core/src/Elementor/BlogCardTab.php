<?php

namespace Tangibledesign\MyHome\Elementor;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Group_Control_Typography;

class BlogCardTab extends Tab_Base
{

    public function get_id(): string
    {
        return 'myhome-blog-card';
    }

    public function get_title(): string
    {
        return esc_html__('Blog Card', 'myhome-core');
    }

    public function get_group(): string
    {
        return 'theme-style';
    }

    public function get_icon(): string
    {
        return 'fas fa-paint-brush';
    }

    protected function register_tab_controls(): void
    {
        $this->start_controls_section(
            'myhome_blog_card',
            [
                'label' => esc_html__('MyHome Blog Card', 'myhome-core'),
                'tab' => $this->get_id(),
            ]
        );

        $this->addHideUserControl();

        $this->addHidePublishDateControl();

        $this->addImageSizeControl();

        $this->addAspectRatioControl();

        $this->addLabelStyleControls();

        $this->addTextStyleControls();

        $this->addMetaDataStyleControls();

        $this->addBorderControls();

        $this->addDateIconControls();

        $this->addHoverShadowControls();

        $this->end_controls_section();
    }

    private function addBorderControls(): void
    {
        $this->add_control(
            'blog_card_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'blog_card_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5' => '--mh-blog-card-border-color: {{VALUE}};',
                ],
            ]
        );
    }

    private function addImageSizeControl(): void
    {
        $this->add_control(
            'myhome_blog_card_image_size',
            [
                'label' => esc_html__('Image Size', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => tdf_app('image_size_options'),
                'default' => tdf_prefix().'_360_240',
            ]
        );
    }

    private function addAspectRatioControl(): void
    {
        $this->add_control(
            'myhome_blog_card_aspect_ratio',
            [
                'label' => esc_html__('Image Aspect Ratio', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__('Default', 'myhome-core'),
                    '16/9' => '16:9',
                    '4/3' => '4:3',
                    '3/2' => '3:2',
                    '1/1' => esc_html__('1:1 (Square)', 'myhome-core'),
                    '21/9' => esc_html__('21:9 (Ultrawide)', 'myhome-core'),
                    '9/16' => esc_html__('9:16 (Portrait)', 'myhome-core'),
                    '3/4' => '3:4',
                ],
                'default' => 'default',
                'selectors_dictionary' => [
                    'default' => '',
                    '16/9' => '16 / 9',
                    '4/3' => '4 / 3',
                    '3/2' => '3 / 2',
                    '1/1' => '1 / 1',
                    '21/9' => '21 / 9',
                    '9/16' => '9 / 16',
                    '3/4' => '3 / 4',
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5__image img' => '--mh-blog-card-aspect-ratio: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-blog-post-card-v4__image img' => '--mh-blog-card-aspect-ratio: {{VALUE}};',
                ],
            ]
        );
    }

    private function addDateIconControls(): void
    {
        $this->add_control(
            'myhome_blog_card_date_icon_label',
            [
                'label' => esc_html__('Date icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_blog_card_date_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper().' .myhome-blog-post-card-v4__icon path' => 'fill: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-card-v5__icon' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-card-v5__icon svg' => 'stroke: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-mini-card__icon path' => 'fill: {{VALUE}};',
                ]
            ]
        );
    }

    private function addHoverShadowControls(): void
    {
        $this->add_control(
            'blog_card_hover_effects_heading',
            [
                'label' => esc_html__('Hover Effects', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'blog_card_hover_effect_style',
            [
                'label' => esc_html__('Hover Effect Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'modern-lift' => esc_html__('Modern Lift Effect', 'myhome-core'),
                ],
                'default' => 'none',
                'selectors_dictionary' => [
                    'none' => '',
                    'modern-lift' => 'translateY(-4px)',
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5:hover' => '--mh-blog-hover-transform: {{VALUE}};',
                ],
            ]
        );

        // Modern lift shadow (conditional)
        $this->add_control(
            'blog_card_modern_lift_shadow',
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'var(--mh-shadow-card-hover-light)',
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5:hover' => '--mh-blog-hover-shadow: {{VALUE}};',
                ],
                'condition' => [
                    'blog_card_hover_effect_style' => 'modern-lift',
                ],
            ]
        );

        // Modern lift border color (conditional)
        $this->add_control(
            'blog_card_modern_lift_border',
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'transparent',
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5:hover' => '--mh-blog-hover-border-color: {{VALUE}};',
                ],
                'condition' => [
                    'blog_card_hover_effect_style' => 'modern-lift',
                ],
            ]
        );

        $this->add_control(
            'blog_card_disable_image_zoom',
            [
                'label' => esc_html__('Disable Image Zoom on Hover', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '',
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5__image img' => 'transform: scale(1) !important;',
                    $this->getWrapper() . ' .myhome-blog-post-card-v5:hover .myhome-blog-post-card-v5__image img' => 'transform: scale(1) !important;',
                ],
            ]
        );

        // Custom hover shadow (disabled by default). If not set, the card has no hover shadow.
        $this->add_control(
            'blog_card_hover_shadow',
            [
                'label' => esc_html__('Custom Hover Shadow', 'myhome-core'),
                'type' => Controls_Manager::BOX_SHADOW,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-blog-post-card-v5' => '--mh-blog-post-card-v5-hover-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}};',
                ],
                'description' => esc_html__('Leave empty for no hover shadow. Note: Modern Lift Effect uses the default card hover shadow.', 'myhome-core'),
            ]
        );
    }

    private function addLabelStyleControls(): void
    {
        $this->add_control(
            'blog_card_label_heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'blog_card_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper().' .myhome-blog-post-card-v4__heading' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-card-v5__heading' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-mini-card__heading' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'blog_card_label_typography',
                'selector' => $this->getWrapper().' .myhome-blog-post-card-heading-selector',
            ]
        );
    }

    private function addTextStyleControls(): void
    {
        $this->add_control(
            'blog_card_text_heading',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'blog_card_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper().' .myhome-blog-post-card-v4__text' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-card-v5__text' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-mini-card__text' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'blog_card_text_typography',
                'selector' => $this->getWrapper().' .myhome-blog-post-card-text-selector',
            ]
        );
    }

    private function addMetaDataStyleControls(): void
    {
        $this->add_control(
            'blog_card_meta_data_heading',
            [
                'label' => esc_html__('Meta data', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'blog_card_meta_data_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper().' .myhome-blog-post-card-v4__meta-value' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-card-v5__meta-value' => 'color: {{VALUE}};',
                    $this->getWrapper().' .myhome-blog-post-mini-card__meta-value' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'blog_card_meta_data_typography',
                'selector' => $this->getWrapper().' .myhome-blog-post-card-meta-selector',
            ]
        );
    }

    private function addHidePublishDateControl(): void
    {
        $this->add_control(
            'blog_card_hide_publish_date',
            [
                'label' => esc_html__('Hide publish date', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    private function addHideUserControl(): void
    {

        $this->add_control(
            'blog_card_hide_user',
            [
                'label' => esc_html__('Hide user', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    private function getWrapper(): string
    {
        if (is_rtl()) {
            return '[dir] {{WRAPPER}}';
        }

        return '{{WRAPPER}}';
    }

}
