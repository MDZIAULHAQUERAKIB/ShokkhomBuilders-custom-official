<?php

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Model;

/* @var Collection|Model[] $mhModels */
global $mhModels;

global $mhCurrentListing;
foreach ($mhModels as $mhCurrentListing) : ?>
    <div class="myhome-swiper-slide">
        <?php get_template_part('templates/partials/listing-card/listing_card_regular'); ?>
    </div>
<?php
endforeach;