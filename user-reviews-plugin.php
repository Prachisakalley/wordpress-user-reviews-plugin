<?php
/**
 * Plugin Name: User Reviews Plugin
 * Plugin URI: https://example.com
 * Description: Custom review system plugin
 * Version: 1.0
 * Author: Prachi Sakalley
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/class-database.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-review-form.php';

require_once plugin_dir_path( __FILE__ ) . 'admin/class-admin-menu.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/class-review-column.php';

class User_Reviews_Plugin {

    public function __construct() {

        new User_Reviews_Form();

        new User_Reviews_Admin_Menu();

        new User_Reviews_Column();

        register_activation_hook(
            __FILE__,
            [ 'User_Reviews_Database', 'create_table' ]
        );

        add_action( 'init', [ $this, 'init_plugin' ] );
    }

    public function init_plugin() {

        wp_enqueue_style(
            'user-reviews-style',
            plugin_dir_url( __FILE__ ) . 'assets/style.css',
            [],
            '1.0'
        );
        wp_register_script(
    'user-reviews-block',
    plugin_dir_url( __FILE__ ) . 'blocks/user-reviews/index.js',
    [ 'wp-blocks', 'wp-element', 'wp-editor' ],
    '1.0',
    true
);

        register_block_type(
    plugin_dir_path( __FILE__ ) . 'blocks/user-reviews',
    [
        'editor_script' => 'user-reviews-block',

        'render_callback' => function() {

            return do_shortcode('[user_reviews_form]');
        }
    ]
);
    }
}

new User_Reviews_Plugin();