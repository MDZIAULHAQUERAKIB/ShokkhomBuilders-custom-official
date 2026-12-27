<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\UsersControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\LinkStyleControls;

class UserProfilesWidget extends BaseGeneralWidget
{
    use UsersControl;
    use LinkStyleControls;

    public function getKey(): string
    {
        return 'user_profiles';
    }

    public function getName(): string
    {
        return tdf_admin_string('user_profiles');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addGeneralStyleSection();

        $this->addCardStyleSection();

        $this->addNameStyleSection();

        $this->addJobTitleStyleSection();

        $this->addContactLinkStyleSection();

        $this->addSocialsStyleSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->addGridControls();

        $this->endControlsSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addShowJobTitleControl();

        $this->addShowSocialsControl();

        $this->addUsersControl();

        $this->endControlsSection();
    }

    private function addGridControls(): void
    {
        $this->add_responsive_control(
            'grid_columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-profiles' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr))',
                ]
            ]
        );

        $this->add_responsive_control(
            'gap_columns',
            [
                'label' => esc_html__('Columns Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-profiles' => 'grid-column-gap: {{VALUE}}px'
                ]
            ]
        );

        $this->add_responsive_control(
            'gap_rows',
            [
                'label' => esc_html__('Rows Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-profiles' => 'grid-row-gap: {{VALUE}}px'
                ]
            ]
        );
    }

    private function addShowJobTitleControl(): void
    {
        $this->add_responsive_control(
            'show_job_title',
            [
                'label' => esc_html__('Display Job Title', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showJobTitle(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_job_title'));
    }

    private function addShowSocialsControl(): void
    {
        $this->add_responsive_control(
            'show_socials',
            [
                'label' => esc_html__('Display Socials', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showSocials(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_socials'));
    }

    private function addNameStyleSection(): void
    {
        $this->startStyleControlsSection('name', esc_html__('Name', 'myhome-core'));

        $this->add_control(
            'name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'name_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-single-user-profile__label',
            ]
        );

        $this->add_responsive_control(
            'name_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addJobTitleStyleSection(): void
    {
        $this->startStyleControlsSection('job_title', esc_html__('Job Title', 'myhome-core'));

        $this->add_control(
            'job_title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__job-title' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'job_title_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-single-user-profile__job-title',
            ]
        );

        $this->add_responsive_control(
            'job_title_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__job-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addContactLinkStyleSection(): void
    {
        $this->startStyleControlsSection('contact_link', esc_html__('Contact Link', 'myhome-core'));

        $this->add_responsive_control(
            'contact_links_gap',
            [
                'label' => esc_html__('Gap between links (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__contact-info-container' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'contact_links_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__contact-info-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->addLinkStyleControls('.myhome-single-user-profile__contact-info');

        $this->endControlsSection();
    }

    private function addSocialsStyleSection(): void
    {
        $this->startStyleControlsSection('socials', esc_html__('Socials', 'myhome-core'));

        $this->add_responsive_control(
            'socials_gap',
            [
                'label' => esc_html__('Gap between socials (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'socials_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__socials' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'socials_separator_heading',
            [
                'label' => esc_html__('Separator', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'socials_separator_show',
            [
                'label' => esc_html__('Show', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
                'prefix_class' => 'myhome-user-profiles--separator-',
            ]
        );

        $this->add_control(
            'socials_separator_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'condition' => [
                    'socials_separator_show' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--mh-user-profiles-separator-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'socials_separator_spacing',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 80,
                    ],
                ],
                'condition' => [
                    'socials_separator_show' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--mh-user-profiles-separator-spacing: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'socials_icon_colors_heading',
            [
                'label' => esc_html__('Icon Colors', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs('socials_icon_style_tabs');

        // Normal state tab
        $this->start_controls_tab(
            'socials_icon_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'socials_icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon svg path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'socials_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'socials_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        // Hover state tab
        $this->start_controls_tab(
            'socials_icon_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'socials_icon_hover_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon:hover svg path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'socials_background_hover_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'socials_border_hover_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addCardStyleSection(): void
    {
        $this->startStyleControlsSection('card', esc_html__('Card', 'myhome-core'));

        // Background Color
        $this->add_control(
            'card_background',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__content' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        // Border Style
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .myhome-single-user-profile__content',
            ]
        );

        // Border Radius for image (top)
        $this->add_responsive_control(
            'card_image_border_radius',
            [
                'label' => esc_html__('Image Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        // Border Radius for content
        $this->add_responsive_control(
            'card_content_border_radius',
            [
                'label' => esc_html__('Content Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-single-user-profile__content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        // Content Padding
        $this->add_responsive_control(
            'card_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        // Image Aspect Ratio
        $this->add_responsive_control(
            'image_aspect_ratio',
            [
                'label' => esc_html__('Image Aspect Ratio', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '4/5',
                'options' => [
                    '1/1' => '1:1',
                    '4/3' => '4:3',
                    '16/9' => '16:9',
                    '3/2' => '3:2',
                    '2/1' => '2:1',
                    '3/1' => '3:1',
                    '4/5' => '4:5',
                    '3/4' => '3:4',
                    '9/16' => '9:16',
                    '2/3' => '2:3',
                    '1/2' => '1:2',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__image img' => 'aspect-ratio: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        // Hover Effect Style
        $this->add_control(
            'hover_effect_style',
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
                    '{{WRAPPER}} .myhome-single-user-profile:hover' => '--mh-user-profile-hover-transform: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        // Modern lift shadow (conditional)
        $this->add_control(
            'user_profile_modern_lift_shadow',
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'var(--mh-shadow-card-hover-light)',
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile:hover' => '--mh-user-profile-hover-shadow: {{VALUE}};',
                ],
                'condition' => [
                    'hover_effect_style' => 'modern-lift',
                ],
            ]
        );

        // Modern lift border color (conditional)
        $this->add_control(
            'user_profile_modern_lift_border',
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'transparent',
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile:hover .myhome-single-user-profile__content' => '--mh-user-profile-hover-border-color: {{VALUE}};',
                ],
                'condition' => [
                    'hover_effect_style' => 'modern-lift',
                ],
            ]
        );

        // Disable Image Zoom on Hover
        $this->add_control(
            'disable_image_zoom',
            [
                'label' => esc_html__('Disable Image Zoom on Hover', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-user-profile__image img' => 'transform: scale(1) !important;',
                    '{{WRAPPER}} .myhome-single-user-profile:hover .myhome-single-user-profile__image img' => 'transform: scale(1) !important;',
                ],
            ]
        );

        $this->endControlsSection();
    }
}
