<?php


namespace Tangibledesign\MyHome\Widgets\Helpers;


use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\SlidesPerViewControl;

/**
 * Trait ListingCarousel
 * @package Tangibledesign\MyHome\Widgets\Helpers
 */
trait ListingCarousel
{
    use Control;
    use SlidesPerViewControl;

    protected function addSlidesGapControl(): void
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
                'default' => [
                    'size' => 15,
                    'unit' => 'px',
                ],
                'tablet_default' => [
                    'size' => 15,
                    'unit' => 'px',
                ],
                'mobile_default' => [
                    'size' => 15,
                    'unit' => 'px',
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

    protected function addHeadingControl(): void
    {
        $this->add_control(
            'heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );
    }

    /**
     * @return string
     */
    public function getHeading(): string
    {
        return (string)$this->get_settings_for_display('heading');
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

    protected function getSlidesGapDesktop(): float
    {
        $value = $this->getGapValue('slides_gap');

        if ($value === null) {
            return 15.0;
        }

        return $value;
    }

    protected function getSlidesGapTablet(): float
    {
        $value = $this->getGapValue('slides_gap_tablet');

        if ($value === null) {
            return $this->getSlidesGapDesktop();
        }

        return $value;
    }

    protected function getSlidesGapMobile(): float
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
