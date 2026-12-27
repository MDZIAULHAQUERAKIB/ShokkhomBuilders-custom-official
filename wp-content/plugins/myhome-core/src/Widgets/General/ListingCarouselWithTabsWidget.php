<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\ModelTabsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HighlightFeaturedListingsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\SlidesPerViewControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\TabsStyleControls;

class ListingCarouselWithTabsWidget extends BaseGeneralWidget
{
    use ModelTabsControl;
    use TabsStyleControls;
    use HighlightFeaturedListingsControl;
    use SlidesPerViewControl;

    public function getKey(): string
    {
        return 'listing_carousel_with_tabs';
    }

    public function getName(): string
    {
        return esc_html__('Listing Carousel With Tabs', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addModelTabsControls();

        $this->addSlidesPerViewControl();

        $this->addSlidesGapControl();

        $this->addContentMarginTopControl();

        $this->addShowFeaturedLabelControl();

        $this->addHighlightFeaturedListingsControl();

        $this->endControlsSection();

        $this->addTabsStyleSection();

        $this->addNavigationStyleSection();
    }

    /**
     * @return array
     */
    public function getSwiperConfig(): array
    {
        $desktopGap = $this->getSlidesGapDesktop();
        $tabletGap = $this->getSlidesGapTablet();
        $mobileGap = $this->getSlidesGapMobile();

        return [
            'loop' => false,
            'slidesPerView' => $this->getSlidesPerViewMobile(),
            'spaceBetween' => $mobileGap,
            'breakpoints' => [
                768 => [
                    'slidesPerView' => $this->getSlidesPerViewTablet(),
                    'spaceBetween' => $tabletGap,
                ],
                1025 => [
                    'slidesPerView' => $this->getSlidesPerViewDesktop(),
                    'spaceBetween' => $desktopGap,
                ],
            ]
        ];
    }

    private function addNavigationStyleSection(): void
    {
        $this->startStyleControlsSection('myhome_nav_style', esc_html__('Navigation', 'myhome-core'));

        $this->add_control(
            'nav_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow path' => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'nav_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'nav_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'border-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'nav_border_width',
            [
                'label' => esc_html__('Border Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'box-sizing: border-box; border-style: solid; border-width: {{VALUE}}px;'
                ]
            ]
        );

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
                    '{{WRAPPER}} .myhome-listing-carousel-with-tabs__content' => '--mh-listing-carousel-gap-desktop: {{SIZE}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-listing-carousel-with-tabs__content' => '--mh-listing-carousel-gap-tablet: {{SIZE}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-listing-carousel-with-tabs__content' => '--mh-listing-carousel-gap-mobile: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addContentMarginTopControl(): void
    {
        $this->add_responsive_control(
            'content_margin_top',
            [
                'label' => esc_html__('Margin Top', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel-with-tabs__content' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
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
