<?php

namespace Tangibledesign\MyHome\Providers\Listing;

use Tangibledesign\Framework\Core\ServiceProvider;

class ListingCardCssServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        add_action('myhome/dynamicCss', static function () {
            $cardSize = tdf_app('listing_card_image_size');
            $rowSize = tdf_app('listing_row_image_size');

            ob_start();
            ?>
            .myhome-mini-listing-carousel-card__image img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }

            .myhome-listing-card-v3__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }

            .myhome-listing-card__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }

            .myhome-search-map-v2-popup__media-stage {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }

            .myhome-skeleton-listing-card-v3__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }

            .myhome-skeleton-listing-card__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }

            .myhome-listing-card-row__gallery img {
            aspect-ratio: <?php echo esc_html($rowSize['width']); ?> / <?php echo esc_html($rowSize['height']); ?>;
            }

            .myhome-listing-row__gallery img {
            aspect-ratio: <?php echo esc_html($rowSize['width']); ?> / <?php echo esc_html($rowSize['height']); ?>;
            }

            .myhome-skeleton-listing-row__gallery img {
            aspect-ratio: <?php echo esc_html($rowSize['width']); ?> / <?php echo esc_html($rowSize['height']); ?>;
            }

            .myhome-skeleton-listing-row__gallery img {
            aspect-ratio: <?php echo esc_html($rowSize['width']); ?> / <?php echo esc_html($rowSize['height']); ?>;
            }

            @media (max-width: <?php echo esc_html(tdf_app('tablet_breakpoint')); ?>) {
            .myhome-listing-card-row__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }
            }

            @media (max-width: <?php echo esc_html(tdf_app('tablet_breakpoint')); ?>) {
            .myhome-listing-row__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }
            }

            @media (max-width: <?php echo esc_html(tdf_app('tablet_breakpoint')); ?>) {
            .myhome-skeleton-listing-row__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }
            }

            @media (max-width: <?php echo esc_html(tdf_app('tablet_breakpoint')); ?>) {
            .myhome-skeleton-listing-row__gallery img {
            aspect-ratio: <?php echo esc_html($cardSize['width']); ?> / <?php echo esc_html($cardSize['height']); ?>;
            }
            }
            <?php
            echo ob_get_clean();
        });
    }

}
