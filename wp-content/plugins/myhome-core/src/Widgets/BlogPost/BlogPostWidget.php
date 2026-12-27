<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SocialShareControls;

class BlogPostWidget extends BasePostSingleWidget
{
    use SocialShareControls;

    public function getKey(): string
    {
        return 'blog_post';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog-post/blog_post');
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addGeneralStyleSection();

        $this->addMainImageStyleSection();

        $this->addMetaDataStyleSection();

        $this->addTitleStyleSection();

        $this->addContentStyleSection();

        $this->addTagsStyleSection();

        $this->addSocialIconsStyleSection();

        $this->addFooterStyleSection();

        $this->addUserStyleSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'content_visibility_heading',
            [
                'label' => esc_html__('Content Visibility', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addMetaDataControl();

        $this->addShowMainImageControl();

        $this->addShowTitleControl();

        $this->addShowMetaCategoriesControl();

        $this->addShowUserControl();

        $this->addShowTagsControl();

        $this->addSocialShareControls();

        $this->endControlsSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__meta-wrapper' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__main' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-single-post__footer' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addShowMainImageControl(): void
    {
        $this->add_control(
            'show_main_image',
            [
                'label' => esc_html__('Main Image', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showMainImage(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_main_image'));
    }

    private function addShowTitleControl(): void
    {
        $this->add_control(
            'show_title',
            [
                'label' => esc_html__('Post Title', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showTitle(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_title'));
    }

    private function addShowMetaCategoriesControl(): void
    {
        $this->add_control(
            'show_meta_categories',
            [
                'label' => esc_html__('Categories Under Image', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showMetaCategories(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_meta_categories'));
    }

    private function addShowUserControl(): void
    {
        $this->add_control(
            'show_user',
            [
                'label' => esc_html__('User', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showUser(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_user'));
    }

    private function addShowTagsControl(): void
    {
        $this->add_control(
            'show_tags',
            [
                'label' => esc_html__('Tags', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showTags(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_tags'));
    }

    private function addContentStyleSection(): void
    {
        $this->startStyleControlsSection('content_style_section', esc_html__('Content', 'myhome-core'));

        $this->add_control(
            'text_heading',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content :not(:is(blockquote, blockquote *, cite, a, a *))' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content :not(:is(blockquote, blockquote *, cite))',
            ]
        );

        $this->add_control(
            'links_heading',
            [
                'label' => esc_html__('Links', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'links_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_hover_color',
            [
                'label' => esc_html__('Hover Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__content a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__content a:active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'heading_1_heading',
            [
                'label' => esc_html__('H1', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_1_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content h1' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_1_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content h1',
            ]
        );

        $this->add_control(
            'heading_2_heading',
            [
                'label' => esc_html__('H2', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_2_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content h2' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_2_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content h2',
            ]
        );

        $this->add_control(
            'heading_3_heading',
            [
                'label' => esc_html__('H3', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_3_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content h3' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_3_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content h3',
            ]
        );

        $this->add_control(
            'heading_4_heading',
            [
                'label' => esc_html__('H4', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_4_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content h4' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_4_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content h4',
            ]
        );

        $this->add_control(
            'heading_5_heading',
            [
                'label' => esc_html__('H5', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_5_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content h5' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_5_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content h5',
            ]
        );

        $this->add_control(
            'heading_6_heading',
            [
                'label' => esc_html__('H6', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_6_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__content h6' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_6_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__content h6',
            ]
        );

        $this->endControlsSection();
    }

    public function showFooter(): bool
    {
        return $this->showTags()
            || $this->showUser()
            || $this->showTwitter()
            || $this->showFacebook()
            || $this->showMessenger()
            || $this->showWhatsApp();
    }

    private function addTitleStyleSection(): void
    {
        $this->startStyleControlsSection('title_style_section', esc_html__('Title', 'myhome-core'));

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__title' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__title',
            ]
        );

        $this->endControlsSection();
    }

    private function addMainImageStyleSection(): void
    {
        $this->startStyleControlsSection('main_image_style_section', esc_html__('Main Image', 'myhome-core'));

        $this->add_responsive_control(
            'main_image_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'main_image_aspect_ratio',
            [
                'label' => esc_html__('Aspect ratio', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1/1' => '1:1',
                    '4/3' => '4:3',
                    '16/9' => '16:9',
                    '3/2' => '3:2',
                    '2/1' => '2:1',
                    '3/1' => '3:1',
                    '3/4' => '3:4',
                    '9/16' => '9:16',
                    '2/3' => '2:3',
                    '1/2' => '1:2',
                ],
                'default' => '16/9',
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__main-image img' => 'aspect-ratio: {{VALUE}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'main_image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__main-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addMetaDataStyleSection(): void
    {
        $this->startStyleControlsSection('meta_data_style_section', esc_html__('Meta Data', 'myhome-core'));

        $this->add_control(
            'meta_data_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__meta-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'meta_data_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__meta-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'meta_data_icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'meta_data_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__data-icon path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'meta_data_icon_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__data-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-single-post__data-icon svg' => 'height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'meta_data_icon_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__data-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'meta_data_heading',
            [
                'label' => esc_html__('Meta Data', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('meta_data_tabs');

        $this->start_controls_tab('meta_data_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'meta_data_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__meta' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__meta a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__categories-separator' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_data_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__meta',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('meta_data_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'meta_data_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__meta a:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_data_hover_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__meta a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addTagsStyleSection(): void
    {
        $this->startStyleControlsSection('tags_style_section', esc_html__('Tags', 'myhome-core'));

        $this->add_responsive_control(
            'tags_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tags' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'tags_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tags' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'tags_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tags' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'tag_heading',
            [
                'label' => esc_html__('Tags', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'tag_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );


        $this->add_control(
            'tag_border_style',
            [
                'label' => esc_html__('Border Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'border-style: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tag_border_width',
            [
                'label' => esc_html__('Border Width', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'tag_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->start_controls_tabs('tag_tabs');

        $this->start_controls_tab('tag_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'tag_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tag_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tag_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__tag',
            ]
        );

        $this->add_control(
            'tag_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tag_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'tag_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tag_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tag_hover_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__tag:hover',
            ]
        );

        $this->add_control(
            'tag_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__tag:hover' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addSocialIconsStyleSection(): void
    {
        $this->startStyleControlsSection('social_icons_style_section', esc_html__('Social Icons', 'myhome-core'));

        $this->add_responsive_control(
            'social_icon_box_size',
            [
                'label' => esc_html__('Icon Box Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 120,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__socials .myhome-social-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'social_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 8,
                        'max' => 64,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__socials .myhome-social-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-single-post__socials .myhome-social-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addFooterStyleSection(): void
    {
        $this->startStyleControlsSection('footer_style_section', esc_html__('Footer', 'myhome-core'));

        $this->add_control(
            'footer_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__footer' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'footer_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__footer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'footer_separator_heading',
            [
                'label' => esc_html__('Separator', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'footer_separator_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__footer-top' => 'border-top-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'footer_separator_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__footer-top' => 'border-top-width: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'footer_separator_style',
            [
                'label' => esc_html__('Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__footer-top' => 'border-top-style: {{VALUE}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addUserStyleSection(): void
    {
        $this->startStyleControlsSection('user_style_section', esc_html__('User', 'myhome-core'));

        $this->add_responsive_control(
            'user_gap',
            [
                'label' => esc_html__('Gap between user image and user data', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'user_data_gap',
            [
                'label' => esc_html__('Gap between user data elements', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user-data' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'user_image_heading',
            [
                'label' => esc_html__('Image', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'user_image_width',
            [
                'label' => esc_html__('Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user-avatar' => 'width: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-single-post__user-avatar img' => 'width: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_responsive_control(
            'user_image_height',
            [
                'label' => esc_html__('Height (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user-avatar' => 'height: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-single-post__user-avatar img' => 'height: {{VALUE}}px;',
                ]
            ]
        );

        //border radius
        $this->add_responsive_control(
            'user_image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'user_name_heading',
            [
                'label' => esc_html__('Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'user_name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user-name' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'user_name_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__user-name',
            ]
        );

        $this->add_control(
            'user_job_title_heading',
            [
                'label' => esc_html__('Job Title', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'user_job_title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-single-post__user-job-title' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'user_job_title_typography',
                'selector' => '{{WRAPPER}} .myhome-single-post__user-job-title',
            ]
        );

        $this->endControlsSection();
    }

    private function addMetaDataControl(): void
    {
        $metaData = new Repeater();

        $metaData->add_control(
            'custom_icon',
            [
                'label' => esc_html__('Custom Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
            ]
        );

        $metaData->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'publish_date' => esc_html__('Publish Date', 'myhome-core'),
                    'publish_date_diff' => esc_html__('Publish Date Difference', 'myhome-core'),
                    'modified_date' => esc_html__('Modified Date', 'myhome-core'),
                    'comments' => esc_html__('Comments', 'myhome-core'),
                    'user' => esc_html__('User', 'myhome-core'),
                    'categories' => esc_html__('Categories', 'myhome-core'),
                    'tags' => esc_html__('Tags', 'myhome-core'),
                ],
            ]
        );

        $this->add_control(
            'meta_data_items',
            [
                'label' => esc_html__('Meta Data', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $metaData->get_controls(),
                'default' => [
                    [
                        'type' => 'publish_date',
                    ],
                    [
                        'type' => 'comments',
                    ],
                    [
                        'type' => 'categories',
                    ],
                ],
            ]
        );
    }

    public function getMetaDataItems(): array
    {
        $items = $this->get_settings_for_display('meta_data_items');
        if (!is_array($items)) {
            return [];
        }

        if (!$this->showMetaCategories()) {
            $items = array_values(array_filter(
                $items,
                static fn($item) => ($item['type'] ?? '') !== 'categories'
            ));
        }

        return $items;
    }
}
