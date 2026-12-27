<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Helpers\HasUser;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\LimitControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SortByControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ButtonTypeControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HighlightFeaturedListingsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ListingCardStyleControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\SimpleButtonStyleControls;
use Tangibledesign\MyHome\Widgets\Helpers\ListingCarousel;

class ListingUserListingsWidget extends BaseModelSingleWidget
{
    use HasUser;
    use LimitControl;
    use ListingCarousel;
    use ButtonTypeControl;
    use HighlightFeaturedListingsControl;
    use ListingCardStyleControls;
    use SimpleButtonStyleControls;
    use SortByControls;

    public function getKey(): string
    {
        return 'listing_user_listings';
    }

    public function getName(): string
    {
        return esc_html__('User Listings', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControl();

        $this->addLimitControl();

        $this->addSortByControls(false);

        $this->addSlidesPerViewControl(4, 3, 1);

        $this->addSlidesGapControl();

        $this->addShowFeaturedLabelControl();

        $this->addHighlightFeaturedListingsControl();

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->addHeadingStyleControls();

        $this->addNavigationControls();

        $this->addSimpleButtonStyleControls();

        $this->addButtonTypeControl('primary_2');

        $this->addMarginControl();

        $this->endControlsSection();

        $this->addListingCardStyleSection();

        $this->addVisibilitySection();
    }

    /**
     * @return Collection|Model[]
     */
    public function getListings(): Collection
    {
        $userId = $this->getUserId();
        if (empty($userId)) {
            return tdf_collect();
        }

        $listing = $this->getModel();

        $query = tdf_query_models()
            ->take($this->getLimit())
            ->userIn($userId)
            ->orderBy($this->getInitialSortBy());

        if ($listing) {
            $query->notIn($listing->getId());
        }

        return $query->get();
    }

    private function addMarginControl(): void
    {
        $this->add_responsive_control(
            'widget_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );
    }

    private function addHeadingStyleControls(): void
    {
        $this->add_control(
            'label_heading',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-carousel__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'label_typography',
                'selector' => '{{WRAPPER}} .myhome-listing-carousel__label',
            ]
        );
    }

    private function addNavigationControls(): void
    {
        $this->add_control(
            'navigation_heading',
            [
                'label' => esc_html__('Navigation', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'navigation_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_border_width',
            [
                'label' => esc_html__('Border Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'box-sizing: border-box; border-style: solid; border-width: {{VALUE}}px;',
                ]
            ]
        );
    }
}
