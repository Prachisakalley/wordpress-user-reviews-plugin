<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class User_Reviews_Admin_Menu {

    public function __construct() {

        add_action(
            'admin_menu',
            [ $this, 'create_admin_menu' ]
        );
    }

    public function create_admin_menu() {

        add_menu_page(
            'User Reviews',
            'User Reviews',
            'manage_options',
            'user-reviews',
            [ $this, 'render_admin_page' ],
            'dashicons-star-filled',
            20
        );
    }

    public function render_admin_page() {

        global $wpdb;

        $table_name = $wpdb->prefix . 'user_reviews';

        $reviews = $wpdb->get_results(
            "SELECT * FROM $table_name ORDER BY id DESC"
        );

        ?>

        <div class="wrap">

            <h1>User Reviews</h1>

            <table class="widefat fixed striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Rating</th>
                        <th>Note</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ( ! empty( $reviews ) ) : ?>

                        <?php foreach ( $reviews as $review ) : ?>

                            <tr>

                                <td>
                                    <?php echo esc_html( $review->id ); ?>
                                </td>

                                <td>
                                    <?php
                                    echo esc_html(
                                        $review->first_name . ' ' . $review->last_name
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php echo esc_html( $review->email ); ?>
                                </td>

                                <td>
                                    <?php echo esc_html( $review->review ); ?>
                                </td>

                                <td>
                                    <?php echo esc_html( $review->note ); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="5">
                                No reviews found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <?php
    }
}