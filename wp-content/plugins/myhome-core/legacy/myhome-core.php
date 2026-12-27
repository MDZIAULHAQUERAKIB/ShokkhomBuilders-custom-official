<?php

namespace {
    if (version_compare(PHP_VERSION, '5.6.0', '<')) {
        return;
    }

    require 'includes/libs/simple_html_dom.php';
}

namespace MyHomeCore {
    define('MYHOME_CORE_PATH', basename(dirname(__FILE__)));
    define('MYHOME_CORE_DIR', __DIR__);
    define('MYHOME_CORE_VIEWS', __DIR__ . '/views/');

    spl_autoload_register(
        function ($class_name) {
            if (0 !== strpos($class_name, 'MyHomeCore')) {
                return;
            }

            $path = plugin_dir_path(__FILE__) . 'includes/';
            $class_name = str_replace('MyHomeCore\\', '', $class_name);
            $class_name = str_replace('\\', '/', $class_name);
            $class = $path . $class_name . '.php';

            if (file_exists($class)) {
                return require_once($class);
            }
        }
    );

    function My_Home_Core()
    {
        return Core::get_instance();
    }

    $my_home_core = My_Home_Core();

    add_action('plugins_loaded', array($my_home_core, 'init'));

    add_action('init', function () {
        load_plugin_textdomain('myhome-core', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }, 0);

    // Plugin activation
    register_activation_hook(__FILE__, array($my_home_core, 'activation'));
}

namespace {
    $myhome_options = get_option('myhome_redux');

    if (isset($myhome_options['mh-agent-registration']) && !empty($myhome_options['mh-agent-registration'])) {
        if (!function_exists('wp_new_user_notification')) {
            function wp_new_user_notification($user_id, $deprecated = null, $notify = '')
            {
                return;
            }
        }
    }

    $myhome_options = null;

    function myhome_filter($var)
    {
        return $var;
    }
}