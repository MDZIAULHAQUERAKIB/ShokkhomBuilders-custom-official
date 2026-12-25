<?php
/* @var array $args */
$models = $args['models'] ?? tdf_collect();
?>
<div class="myhome-listings-grid">
    <?php
    global $mhCurrentListing;
    foreach ($models as $mhCurrentListing) : ?>
        <?php get_template_part('templates/partials/listing-card/listing_card_regular'); ?>
    <?php endforeach; ?>
</div>