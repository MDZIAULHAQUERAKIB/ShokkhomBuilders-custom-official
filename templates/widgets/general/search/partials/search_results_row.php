<?php global $mhCurrentListings; ?>
<div class="myhome-listing-grid myhome-listing-grid--rows-v2 myhome-listing-grid--1-col">
    <?php
    global $mhCurrentListing;
    foreach ($mhCurrentListings as $mhCurrentListing) : ?>
        <?php get_template_part('templates/partials/listing-card/listing_card_row'); ?>
    <?php endforeach; ?>
</div>