<?php

/*
 * My_Home_Plugins class
 *
 * Manage plugins included with theme.
 * Without plugins set as required theme won't work.
 */

if (!defined('ABSPATH')) {
    die('Access denied.');
}

if (!class_exists('My_Home_Plugins')) :

    class My_Home_Plugins
    {

        private $path = 'https://files.tangiblewp.com/myhome/plugins.php?key=4f6c8e5a9d2f56e31c7b6d8e31f4a7bf&plugin=';

        /*
         * register
         *
         * Initiate tgmpa plugin
         */
        public function register()
        {
            tgmpa($this->get_plugins(), $this->get_config());
        }

        /*
         * get_config
         *
         * Set config for tgmpa plugin
         */
        private function get_config()
        {
            return array(
                'id' => 'tgmpa',
                // Unique ID for hashing notices for multiple instances of TGMPA.
                'default_path' => '',
                // Default absolute path to bundled plugins.
                'menu' => 'tgmpa-install-plugins',
                // Menu slug.
                'parent_slug' => 'themes.php',
                // Parent menu slug.
                'capability' => 'edit_theme_options',
                // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
                'has_notices' => true,
                // Show admin notices or not.
                'dismissable' => true,
                // If false, a user cannot dismiss the nag message.
                'dismiss_msg' => '',
                // If 'dismissable' is false, this message will be output at top of nag.
                'is_automatic' => false,
                // Automatically activate plugins after installation or not.
                'message' => '',
                // Message to output right before the plugins table.
            );
        }

        /*
         * get_plugins
         *
         * List of plugins included with MyHome theme
         */
        private function get_plugins()
        {
            $plugins = array(
                // MyHome Core includes post types, taxonomies and other core modules
                array(
                    'name' => esc_html__('MyHome Core', 'myhome'),
                    'slug' => 'myhome-core',
                    'source' => WP_CONTENT_DIR . '/themes/myhome/src/tgm/plugins/myhome-core.zip',
                    'required' => true,
                    'version' => MYHOME_VERSION,
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // MyHome IDX Broker
                array(
                    'name' => esc_html__('MyHome IDX Broker', 'myhome'),
                    'slug' => 'myhome-idx-broker',
                    'source' => $this->path . 'myhome-idx-broker',
                    'required' => false,
                    'version' => '2.1.38',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // MyHome Updater
                array(
                    'name' => esc_html__('MyHome Updater', 'myhome'),
                    'slug' => 'myhome-updater',
                    'source' => $this->path . 'myhome-updater',
                    'required' => false,
                    'version' => '1.4',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // ACF Pro Plugin - https://www.advancedcustomfields.com
                array(
                    'name' => esc_html__('Advanced Custom Fields PRO', 'myhome'),
                    'slug' => 'advanced-custom-fields-pro',
                    'source' => $this->path . 'advanced-custom-fields-pro',
                    'required' => true,
                    'version' => '5.9.6',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // WPBakery Visual Composer - https://vc.wpbakery.com/
                array(
                    'name' => esc_html__('WPBakery Visual Composer', 'myhome'),
                    'slug' => 'js_composer',
                    'source' => $this->path . 'js_composer',
                    'required' => true,
                    'version' => '6.6',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // Contact Form 7 - https://wordpress.org/plugins/contact-form-7/
                array(
                    'name' => esc_html__('Contact Form 7', 'myhome'),
                    'slug' => 'contact-form-7',
                    'required' => false,
                    'version' => '5.3.1',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // ReduxFramework - https://reduxframework.com/
                array(
                    'name' => esc_html__('Redux Framework', 'myhome'),
                    'slug' => 'redux-framework',
                    'required' => true,
                    'version' => '4.1.24',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // Revolution Slider - https://revolution.themepunch.com/
                array(
                    'name' => esc_html__('Slider Revolution', 'myhome'),
                    'slug' => 'revslider',
                    'source' => $this->path . 'slider-revolution',
                    'required' => true,
                    'version' => '6.4.3',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // Mega Main Menu - http://menu.megamain.com/
                array(
                    'name' => esc_html__('Mega Main Menu', 'myhome'),
                    'slug' => 'mega_main_menu',
                    'source' => $this->path . 'mega-main-menu',
                    'required' => true,
                    'version' => '2.1.3',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // Ultimate Addons for WPBakery Page Builder - https://ultimate.brainstormforce.com/
                array(
                    'name' => esc_html__('Ultimate Addons for WPBakery Page Builder', 'myhome'),
                    'slug' => 'Ultimate_VC_Addons',
                    'source' => $this->path . 'ultimate-addons-for-visual-composer',
                    'required' => false,
                    'version' => '3.19.9',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // Easy Social Share Buttons - https://socialsharingplugin.com/
                array(
                    'name' => esc_html__('Easy Social Share Buttons', 'myhome'),
                    'slug' => 'easy-social-share-buttons3',
                    'source' => $this->path . 'easy-social-share-buttons',
                    'required' => false,
                    'version' => '7.9',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
                // MyHome Demo Importer
                array(
                    'name' => esc_html__('MyHome Demo Importer', 'myhome'),
                    'slug' => 'myhome-importer',
                    'source' => WP_CONTENT_DIR . '/themes/myhome/src/tgm/plugins/myhome-importer.zip',
                    'required' => false,
                    'version' => '4.0',
                    'force_activation' => false,
                    'force_deactivation' => false,
                ),
            );

            if (!$this->customerAgentRuleAllows('allow_theme_update')) {
                $plugins = array_values(array_filter($plugins, static function (array $plugin): bool {
                    return ($plugin['slug'] ?? '') !== 'myhome-updater';
                }));
            }

            if (!$this->customerAgentRuleAllows('allow_product_demo_importers')) {
                $plugins = array_values(array_filter($plugins, static function (array $plugin): bool {
                    return ($plugin['slug'] ?? '') !== 'myhome-importer';
                }));
            }

            return $plugins;
        }

        private function customerAgentRuleAllows($rule)
        {
            if (function_exists('hwp_customer_agent_rule')) {
                return hwp_customer_agent_rule((string)$rule, true) !== false;
            }

            return true;
        }

    }

endif;
