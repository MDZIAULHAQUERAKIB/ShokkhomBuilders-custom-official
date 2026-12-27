<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;

class BlogPostAuthorWidget extends BasePostSingleWidget
{
    public function getKey(): string
    {
        return 'blog_post_author';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post Author', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog_post_author');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addAvatarStyleSection();
        $this->addNameStyleSection();
        $this->addJobTitleStyleSection();
        $this->addDescriptionStyleSection();
    }

    private function addContentSection(): void
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'myhome-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_avatar',
            [
                'label' => esc_html__('Show Avatar', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'show_name',
            [
                'label' => esc_html__('Show Name', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'show_job_title',
            [
                'label' => esc_html__('Show Job Title', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'job_title_text',
            [
                'label' => esc_html__('Custom Job Title', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('Enter custom job title...', 'myhome-core'),
                'description' => esc_html__('Leave empty to use user\'s job title from profile', 'myhome-core'),
                'condition' => [
                    'show_job_title' => '1',
                ],
            ]
        );

        $this->add_control(
            'show_description',
            [
                'label' => esc_html__('Show Description', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->end_controls_section();
    }

    public function showAvatar(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_avatar'));
    }

    public function showName(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_name'));
    }

    public function showJobTitle(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_job_title'));
    }

    public function showDescription(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_description'));
    }

    public function getJobTitleText(): string
    {
        $customTitle = (string)$this->get_settings_for_display('job_title_text');
        if (!empty($customTitle)) {
            return $customTitle;
        }

        $user = $this->getUser();
        if (!$user) {
            return '';
        }

        return $user->getJobTitle() ?: '';
    }

    public function getUser()
    {
        $blogPost = $this->getBlogPost();
        if (!$blogPost) {
            return null;
        }
        return $blogPost->getUser();
    }

    public function getUserInitials(): string
    {
        $user = $this->getUser();
        if (!$user) {
            return '';
        }

        $mhUserName = $user->getDisplayName();
        $mhNameParts = explode(' ', trim($mhUserName));
        if (count($mhNameParts) >= 2) {
            return strtoupper(substr($mhNameParts[0], 0, 1) . substr($mhNameParts[1], 0, 1));
        } else {
            return strtoupper(substr($mhUserName, 0, 2));
        }
    }

    private function addAvatarStyleSection(): void
    {
        $this->startStyleControlsSection('avatar_style', esc_html__('Avatar', 'myhome-core'));

        $this->add_responsive_control(
            'avatar_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_control(
            'avatar_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__avatar' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_control(
            'avatar_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__avatar' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'avatar_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-blog-author-widget__avatar',
                'condition' => [
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__avatar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addNameStyleSection(): void
    {
        $this->startStyleControlsSection('name_style', esc_html__('Name', 'myhome-core'));

        $this->add_control(
            'name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__name' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_name' => '1',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'name_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-blog-author-widget__name',
                'condition' => [
                    'show_name' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'name_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_name' => '1',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addJobTitleStyleSection(): void
    {
        $this->startStyleControlsSection('job_title_style', esc_html__('Job Title', 'myhome-core'));

        $this->add_control(
            'job_title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__job-title' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_job_title' => '1',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'job_title_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-blog-author-widget__job-title',
                'condition' => [
                    'show_job_title' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'job_title_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__job-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_job_title' => '1',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addDescriptionStyleSection(): void
    {
        $this->startStyleControlsSection('description_style', esc_html__('Description', 'myhome-core'));

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_description' => '1',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-blog-author-widget__description',
                'condition' => [
                    'show_description' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-author-widget__description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_description' => '1',
                ],
            ]
        );

        $this->endControlsSection();
    }
}