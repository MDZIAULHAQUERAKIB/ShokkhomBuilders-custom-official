<?php global $mhCurrentListings; ?>
<div class="myhome-listing-grid myhome-listing-grid--small-cards myhome-listing-grid--cards">
    <?php
    global $mhCurrentListing;
    foreach ($mhCurrentListings as $mhCurrentListing) : ?>
        <?php get_template_part('templates/partials/listing-card/listing_card_regular'); ?>
    <?php endforeach; ?>
</div>