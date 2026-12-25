<?php

use Tangibledesign\MyHome\Widgets\General\ListingListWidget;

/* @var ListingListWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app <?php echo esc_attr($mhCurrentWidget->getFeaturedLabelClasses()); ?>">
    <div class="myhome-listing-list__grid">
        <?php
        global $mhCurrentListing;
        foreach ($mhCurrentWidget->getListings() as $mhCurrentListing) :
            get_template_part('templates/partials/listing-card/listing_card_regular');
        endforeach;
        ?>
    </div>

    <?php if (!empty($mhCurrentWidget->getText())) : ?>
        <div class="myhome-listing-list__button">
            <a
                    class="myhome-button myhome-button--primary-1"
                    href="<?php echo esc_url($mhCurrentWidget->getUrl()); ?>"
            >
                <span>
                    <?php echo esc_html($mhCurrentWidget->getText()); ?>
                </span>
            </a>
        </div>
    <?php endif; ?>

    <?php if ($mhCurrentWidget->showDecoration()) : ?>
        <div class="myhome-listing-list__decoration-outer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 645 990">
                <g>
                    <g>
                        <path d="M130.49995,-39.00028c284.15039,0 514.50005,230.34957 514.50005,514.50016c0,284.15021 -230.34966,514.49979 -514.50005,514.49979c-284.15028,0 -514.49993,-230.34957 -514.49993,-514.49979c0,-284.15059 230.34966,-514.50016 514.49993,-514.50016z"
                              fill="#ffffff" fill-opacity="1"></path>
                    </g>
                </g>
            </svg>
        </div>

        <div class="myhome-listing-list__decoration-inner">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 495 729">
                <g>
                    <g>
                        <path d="M130.49995,-0.00007c201.30775,0 364.50005,163.19209 364.50005,364.49995c0,201.30748 -163.19229,364.49995 -364.50005,364.49995c-201.30764,0 -364.49993,-163.19247 -364.49993,-364.49995c0,-201.30786 163.19229,-364.49995 364.49993,-364.49995z"
                              fill="#f1f4f8" fill-opacity="1"
                        ></path>
                    </g>
                </g>
            </svg>
        </div>
    <?php endif; ?>
</div>
