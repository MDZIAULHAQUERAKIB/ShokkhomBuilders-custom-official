<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\GalleryFieldControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\IncludeExcludedControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\LimitControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\PriceFieldControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SortByControls;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextColorControl;

class FooterListingListWidget extends BaseGeneralWidget
{
    use PriceFieldControl;
    use GalleryFieldControl;
    use LimitControl;
    use TextColorControl;
    use IncludeExcludedControl;
    use SortByControls;

    public function getKey(): string
    {
        return 'footer_listing_list';
    }

    public function getName(): string
    {
        return esc_html__('Mini Listings', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLimitControl('', 4);

        $this->addSortByControls(false);

        $this->addPriceFieldControl();

        $this->addGalleryFieldControl();

        $this->addIncludeExcludedControl();

        $this->endControlsSection();
    }

    private function addStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Title Typography', 'myhome-core'),
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .myhome-mini-listing__label',
            ]
        );

        $this->start_controls_tabs('title_color_tabs');

        $this->start_controls_tab(
            'title_color_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listing__label' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'title_color_hover_tab',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'title_color_hover',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listing__label:hover' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Price Typography', 'myhome-core'),
                'name' => 'price_typography',
                'selector' => '{{WRAPPER}} .myhome-mini-listing__value',
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label' => esc_html__('Price Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listing__value' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'listings_gap',
            [
                'label' => esc_html__('Gap between listings', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 80],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listings' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label' => esc_html__('Image width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 200],
                    '%' => ['min' => 5, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listing__image' => 'width: {{SIZE}}{{UNIT}}; flex-basis: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => esc_html__('Image height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 200],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listing__image' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-mini-listing__image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_price_gap',
            [
                'label' => esc_html__('Title / price spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 40],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listing__content' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'mobile_divider_heading',
            [
                'label' => esc_html__('Mobile Divider', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'mobile_divider_color',
            [
                'label' => esc_html__('Mobile divider color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listings' => '--mh-mini-listings-mobile-divider-color: {{VALUE}}; --mh-mini-listings-mobile-divider-width: 1px;',
                ],
            ]
        );

        $this->add_control(
            'mobile_divider_top_spacing',
            [
                'label' => esc_html__('Mobile divider top spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 80],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-mini-listings' => '--mh-mini-listings-mobile-divider-top-spacing: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    public function getListings(): Collection
    {
        $query = tdf_query_models()
            ->take($this->getLimit());

        if (!$this->includeExcluded()) {
            $query->notIn(tdf_app('models_excluded_from_search'));
        }

        $query->orderBy($this->getOrderBy());

        return $query->get();
    }

    public function getOrderBy(): string
    {
        $orderBy = $this->get_settings_for_display('sort_by_initial');
        if (empty($orderBy)) {
            return 'newest';
        }

        return $orderBy;
    }

}
