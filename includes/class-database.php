<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class User_Reviews_Database {

    public static function create_table() {

        global $wpdb;

        $table_name = $wpdb->prefix . 'user_reviews';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (

            id BIGINT(20) NOT NULL AUTO_INCREMENT,
            post_id BIGINT(20) NOT NULL,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            review INT(1) NOT NULL,
            note TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)

        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta( $sql );
    }
}