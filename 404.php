<?php
if (class_exists('Vc_Manager')) {
    require 'myhome-legacy/404.php';
    return;
}

myhome_load_template('templates/blog/404');