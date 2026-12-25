<?php
/* @var array $args */
$models = $args['models'] ?? tdf_collect();
?>
<div class="myhome-listings-grid myhome-listings-grid--rows">
    <?php
    global $mhCurrentListing;
    foreach ($models as $mhCurrentListing) : ?>
        <?php get_template_part('templates/partials/listing-card/listing_card_row'); ?>
    <?php endforeach; ?>
</div>