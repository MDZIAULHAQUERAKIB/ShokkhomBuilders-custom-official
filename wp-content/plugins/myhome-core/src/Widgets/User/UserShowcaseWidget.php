<?php

namespace Tangibledesign\MyHome\Widgets\User;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\MyHome\Widgets\Helpers\UserListingsTrait;
use Tangibledesign\Framework\Interfaces\HasReviewsInterface;
use Tangibledesign\Framework\Models\Review;
use Tangibledesign\Framework\Models\User\User;
use Tangibledesign\Framework\Widgets\Helpers\BaseUserWidget;
use Tangibledesign\MyHome\Traits\Widgets\RatingContentControlsTrait;
use Tangibledesign\MyHome\Traits\Widgets\ReviewsContentControlsTrait;
use Tangibledesign\MyHome\Traits\Widgets\ReviewsStyleControlsTrait;

class UserShowcaseWidget extends BaseUserWidget
{
    use ReviewsStyleControlsTrait;
    use ReviewsContentControlsTrait;
    use RatingContentControlsTrait;
    use UserListingsTrait;

    public function getKey(): string
    {
        return 'user_showcase';
    }

    public function getName(): string
    {
        return esc_html__('User Showcase', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/' . $this->getTemplateDirectory() . 'user-showcase/' . $this->getKey());
    }

    protected function register_controls(): void
    {
        $this->addListingsContentSection();

        $this->addReviewsContentSection();

        $this->addRatingContentSection();

        $this->addMainTabsStyleSection();

        $this->addReviewsBaseListStyleSection();

        $this->addReviewStyleSection();

        $this->addReviewFormStyleSection();

        $this->addReviewsModalStyleSection();

        $this->addVisibilitySection();
    }

    public function getListingsLimit(): int
    {
        $limit = (int)$this->get_settings_for_display('listings_limit');
        if ($limit < 1) {
            return 6;
        }

        return $limit;
    }

    private function addListingsContentSection(): void
    {
        $this->startContentControlsSection('listings_content', esc_html__('Listings', 'myhome-core'));

        $this->addListingsTabsControl();

        $this->add_control(
            'listings_limit',
            [
                'label' => esc_html__('Limit', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'placeholder' => '6',
            ]
        );

        $this->addSortByControls();

        $this->endControlsSection();
    }

    private function addReviewsContentSection(): void
    {
        $this->startContentControlsSection('reviews_content', esc_html__('Reviews', 'myhome-core'));

        $this->addInitialReviewsNumberControl();

        $this->addReviewsLimitControl();

        $this->addInitialRatingControl();

        $this->endControlsSection();
    }

    public function getReviewType(): string
    {
        return Review::TYPE_USER;
    }

    public function getReviewSubjectId(): int
    {
        $user = $this->getUser();

        return $user ? $user->getId() : 0;
    }

    public function getReviewSubject(): ?HasReviewsInterface
    {
        $user = $this->getUser();

        return $user instanceof User ? $user : null;
    }

    private function addMainTabsStyleSection(): void
    {
        $this->startStyleControlsSection('main_tabs_style', esc_html__('Main Tabs', 'myhome-core'));

        $this->add_control(
            'main_tab_heading',
            [
                'label' => esc_html__('Tab', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'main_tab_text_align',
            [
                'label' => esc_html__('Text Align', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'main_tab_underline_width',
            [
                'label' => esc_html__('Underline Thickness', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab' => 'border-bottom-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'main_tab_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('main_tabs_states');

        $this->start_controls_tab('main_tab_normal', [
            'label' => esc_html__('Normal', 'myhome-core'),
        ]);

        $this->add_control(
            'main_tab_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab:not(.myhome-user-showcase__tab--active)' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'main_tab_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-user-showcase__tab:not(.myhome-user-showcase__tab--active)',
            ]
        );

        $this->add_control(
            'main_tab_underline_color',
            [
                'label' => esc_html__('Underline Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab:not(.myhome-user-showcase__tab--active)' => 'border-bottom-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('main_tab_hover', [
            'label' => esc_html__('Hover', 'myhome-core'),
        ]);

        $this->add_control(
            'main_tab_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab:not(.myhome-user-showcase__tab--active):hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'main_tab_hover_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-user-showcase__tab:not(.myhome-user-showcase__tab--active):hover',
            ]
        );
        $this->add_control(
            'main_tab_hover_underline_color',
            [
                'label' => esc_html__('Underline Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab:not(.myhome-user-showcase__tab--active):hover' => 'border-bottom-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('main_tab_active', [
            'label' => esc_html__('Active', 'myhome-core'),
        ]);

        $this->add_control(
            'main_tab_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab--active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'main_tab_active_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-user-showcase__tab--active',
            ]
        );

        $this->add_control(
            'main_tab_active_underline_color',
            [
                'label' => esc_html__('Underline Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-showcase__tab--active' => 'border-bottom-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
