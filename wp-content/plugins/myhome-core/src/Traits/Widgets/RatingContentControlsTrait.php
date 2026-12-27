<?php

namespace Tangibledesign\MyHome\Traits\Widgets;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Interfaces\HasReviewsInterface;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait RatingContentControlsTrait
{
    use Control;

    abstract public function getReviewSubject(): ?HasReviewsInterface;

    protected function addRatingContentSection(): void
    {
        $this->startContentControlsSection('rating_content', esc_html__('Rating', 'myhome-core'));

        $this->addShowStarsControl();

        $this->addShowRatingControl();

        $this->addShowRatingCountControl();

        $this->endControlsSection();
    }

    protected function addShowStarsControl(): void
    {
        $this->add_control(
            'show_stars',
            [
                'label' => esc_html__('Display Stars', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '1',
                'return_value' => '1',
            ]
        );
    }

    protected function addStarSizeControl(): void
    {
        $this->add_control(
            'star_size',
            [
                'label' => esc_html__('Star Size', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'small' => esc_html__('Small', 'myhome-core'),
                    'medium' => esc_html__('Medium', 'myhome-core'),
                    'large' => esc_html__('Large', 'myhome-core'),
                ],
            ]
        );
    }

    public function getStarSize(): string
    {
        $size = $this->get_settings_for_display('star_size');
        if (empty($size)) {
            return 'small';
        }

        return (string)$size;
    }

    protected function addShowRatingControl(): void
    {
        $this->add_control(
            'show_rating',
            [
                'label' => esc_html__('Display Rating', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '1',
                'return_value' => '1',
            ]
        );
    }

    protected function addShowRatingCountControl(): void
    {
        $this->add_control(
            'show_rating_count',
            [
                'label' => esc_html__('Display Rating Count', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '1',
                'return_value' => '1',
            ]
        );
    }

    public function showStars(): bool
    {
        return !empty($this->get_settings_for_display('show_stars'));
    }

    public function showRating(): bool
    {
        return !empty($this->get_settings_for_display('show_rating'));
    }

    public function showRatingCount(): bool
    {
        return !empty($this->get_settings_for_display('show_rating_count'));
    }
}