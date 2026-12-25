<?php

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Model;

/* @var Collection|Model[] $mhModels */
global $mhModels;
?>
<div class="myhome-listing-grid">
    <?php
    global $mhCurrentListing;
    foreach ($mhModels as $mhCurrentListing) :
        get_template_part('templates/partials/listing-card/listing_card_regular');
    endforeach;
    ?>
</div>