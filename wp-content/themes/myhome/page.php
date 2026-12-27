<?php

if (class_exists('Vc_Manager')) {
    require 'myhome-legacy/page.php';
    return;
}

if (post_password_required()) {
    echo get_the_password_form();
    return;
}

myhome_load_template('templates/blog/page');