<?php
if (class_exists('Vc_Manager')) {
    if (is_tax()) {
        require 'myhome-legacy/taxonomy.php';
        return;
    }

    require 'myhome-legacy/index.php';
    return;
}

myhome_load_template('templates/blog/index');