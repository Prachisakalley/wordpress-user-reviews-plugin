<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class User_Reviews_Form {

    public function __construct() {

        add_shortcode(
            'user_reviews_form',
            [ $this, 'render_review_form' ]
        );

        add_action(
            'init',
            [ $this, 'handle_form_submission' ]
        );
    }

    public function render_review_form() {

        ob_start();

        if ( isset( $_GET['review_submitted'] ) ) {

            echo '<div class="review-success-message">';
            echo 'Review submitted successfully!';
            echo '</div>';
        }

        ?>


<form method="post" class="user-review-form">


    <?php wp_nonce_field( 'submit_review_action', 'submit_review_nonce' ); ?>

    <p>
        <label>First Name *</label><br>
        <input type="text" name="first_name" required>
    </p>

    <p>
        <label>Last Name *</label><br>
        <input type="text" name="last_name" required>
    </p>

    <p>
        <label>Email *</label><br>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Phone</label><br>
        <input type="text" name="phone">
    </p>

    <p>
        <label>Review (1-5) *</label><br>
        <select name="review" required>
            <option value="">Select Rating</option>
            <option value="1">1 Star</option>
            <option value="2">2 Stars</option>
            <option value="3">3 Stars</option>
            <option value="4">4 Stars</option>
            <option value="5">5 Stars</option>
        </select>
    </p>

    <p>
        <label>Note</label><br>
        <textarea name="note"></textarea>
    </p>

    <p>
        <input type="submit" name="submit_review" value="Submit Review">
    </p>

</form>

<?php

        return ob_get_clean();
    }

    public function handle_form_submission() {

        if (
            isset( $_POST['submit_review'] ) &&
            isset( $_POST['submit_review_nonce'] ) &&
            wp_verify_nonce(
                $_POST['submit_review_nonce'],
                'submit_review_action'
            )
        ) {

            global $wpdb;

            $table_name = $wpdb->prefix . 'user_reviews';

            $first_name = sanitize_text_field( $_POST['first_name'] );
            $last_name  = sanitize_text_field( $_POST['last_name'] );
            $email      = sanitize_email( $_POST['email'] );
            $phone      = sanitize_text_field( $_POST['phone'] );
            $review     = intval( $_POST['review'] );
            $note       = sanitize_textarea_field( $_POST['note'] );

            $post_id = get_queried_object_id();

            $wpdb->insert(
                $table_name,
                [
                    'post_id'    => $post_id,
                    'first_name' => $first_name,
                    'last_name'  => $last_name,
                    'email'      => $email,
                    'phone'      => $phone,
                    'review'     => $review,
                    'note'       => $note,
                    'created_at' => current_time( 'mysql' ),
                ]
            );

            wp_redirect(
                add_query_arg(
                    'review_submitted',
                    'true',
                    get_permalink()
                )
            );

            exit;
        }
    }
}