<?php



add_filter('myhome/model/slug', function () {
    return tdf_slug('listing');
});

add_filter('myhome/model/archiveSlug', function () {
    return tdf_slug('listings');
});

add_filter('myhome/model/postType', function () {
    return 'myhome_listing';
});

add_filter('myhome/models', function () {
    return [
        tdf_model_post_type(),
    ];
});