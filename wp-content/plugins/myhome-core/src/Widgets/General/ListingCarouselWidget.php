<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\QueryModelsControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SortByControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HeadingControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\SlidesPerViewControl;

class ListingCarouselWidget extends BaseGeneralWidget
{
    use HeadingControls;
    use QueryModelsControl;
    use SlidesPerViewControl;
    use SortByControls;

    public function getKey(): string
    {
        return 'listing_carousel';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('Listing carousel', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControls();

        $this->addSlidesPerViewControl();

        $this->addSlidesGapControl();

        $this->addQueryModelsControls();

        $this->addSortByControls(false);

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->addBoxArrowBackgroundColorControl();

        $this->addViewAllButtonStyleControls();

        $this->endControlsSection();
    }

    private function addSlidesGapControl(): void
    {
        $this->add_responsive_control(
            'slides_gap',
            [
                'label' => esc_html__('Slides gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel__content' => '--mh-listing-carousel-gap-desktop: {{SIZE}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-listing-carousel__content' => '--mh-listing-carousel-gap-tablet: {{SIZE}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-listing-carousel__content' => '--mh-listing-carousel-gap-mobile: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addBoxArrowBackgroundColorControl(): void
    {
        $this->add_control(
            'box_arrow_bg_color',
            [
                'label' => esc_html__('Navigation background color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'box_arrow_border_color',
            [
                'label' => esc_html__('Navigation border color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'border-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'box_arrow_border_width',
            [
                'label' => esc_html__('Navigation border width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'box-sizing: border-box; border-style: solid; border-width: {{VALUE}}px;'
                ]
            ]
        );
    }

    private function addViewAllButtonStyleControls(): void
    {
        $this->add_control(
            'view_all_button_heading',
            [
                'label' => esc_html__('View All Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('view_all_button_style_tabs');

        $this->start_controls_tab(
            'view_all_button_style_normal',
            ['label' => esc_html__('Normal', 'myhome-core')]
        );

        $this->add_control(
            'view_all_button_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel__button .myhome-button, {{WRAPPER}} .myhome-listing-carousel__mobile-bottom .myhome-button' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'view_all_button_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel__button .myhome-button, {{WRAPPER}} .myhome-listing-carousel__mobile-bottom .myhome-button' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'view_all_button_style_hover',
            ['label' => esc_html__('Hover', 'myhome-core')]
        );

        $this->add_control(
            'view_all_button_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel__button .myhome-button:hover, {{WRAPPER}} .myhome-listing-carousel__mobile-bottom .myhome-button:hover' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'view_all_button_hover_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel__button .myhome-button:hover, {{WRAPPER}} .myhome-listing-carousel__mobile-bottom .myhome-button:hover' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    public function getSwiperConfig(): array
    {
        $desktopGap = $this->getSlidesGapDesktop();
        $tabletGap = $this->getSlidesGapTablet();
        $mobileGap = $this->getSlidesGapMobile();

        return [
            'containerModifierClass' => 'myhome-swiper-container-',
            'slideClass' => 'myhome-swiper-slide',
            'slideActiveClass' => 'myhome-swiper-slide-active',
            'slideDuplicateActiveClass' => 'myhome-swiper-slide-duplicate-active',
            'slideVisibleClass' => 'myhome-swiper-slide-visible',
            'slideDuplicateClass' => 'myhome-swiper-slide-duplicate',
            'slideNextClass' => 'myhome-swiper-slide-next',
            'slideDuplicateNextClass' => 'myhome-swiper-slide-duplicate-next',
            'slidePrevClass' => 'myhome-swiper-slide-prev',
            'slideDuplicatePrevClass' => 'myhome-swiper-slide-duplicate-prev',
            'wrapperClass' => 'myhome-swiper-wrapper',
            'loop' => false,
            'spaceBetween' => $desktopGap,
            'breakpoints' => [
                0 => [
                    'slidesPerView' => $this->getSlidesPerViewMobile(),
                    'spaceBetween' => $mobileGap
                ],
                768 => [
                    'slidesPerView' => $this->getSlidesPerViewTablet(),
                    'spaceBetween' => $tabletGap
                ],
                1024 => [
                    'slidesPerView' => $this->getSlidesPerViewDesktop(),
                    'spaceBetween' => $desktopGap
                ],
            ],
        ];
    }

    private function getSlidesGapDesktop(): float
    {
        $value = $this->getGapValue('slides_gap');

        if ($value === null) {
            return 15.0;
        }

        return $value;
    }

    private function getSlidesGapTablet(): float
    {
        $value = $this->getGapValue('slides_gap_tablet');

        if ($value === null) {
            return $this->getSlidesGapDesktop();
        }

        return $value;
    }

    private function getSlidesGapMobile(): float
    {
        $value = $this->getGapValue('slides_gap_mobile');

        if ($value === null) {
            return $this->getSlidesGapTablet();
        }

        return $value;
    }

    private function getGapValue(string $key): ?float
    {
        $value = $this->get_settings_for_display($key);

        if (is_array($value) && isset($value['size']) && is_numeric($value['size'])) {
            return (float)$value['size'];
        }

        if (is_numeric($value)) {
            return (float)$value;
        }

        return null;
    }
}
