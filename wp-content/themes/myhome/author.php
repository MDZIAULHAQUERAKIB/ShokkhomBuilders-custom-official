<?php

if (class_exists('Vc_Manager')) {
    require 'myhome-legacy/author.php';
    return;
}

require get_template_directory() . '/index.php';