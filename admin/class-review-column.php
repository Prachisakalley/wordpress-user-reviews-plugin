<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class User_Reviews_Column {

    public function __construct() {

        add_filter(
            'manage_posts_columns',
            [ $this, 'add_reviews_column' ]
        );

        add_action(
            'manage_posts_custom_column',
            [ $this, 'show_reviews_column' ],
            10,
            2
        );
    }

    public function add_reviews_column( $columns ) {

        $columns['user_reviews'] = 'Reviews';

        return $columns;
    }

    public function show_reviews_column( $column, $post_id ) {

        if ( 'user_reviews' === $column ) {

            global $wpdb;

            $table_name = $wpdb->prefix . 'user_reviews';

            $count = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT COUNT(*) FROM $table_name WHERE post_id = %d",
                    $post_id
                )
            );

            echo esc_html( $count );
        }
    }
}