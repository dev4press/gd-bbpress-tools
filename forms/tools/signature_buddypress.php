<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>

<div>
    <label for="signature"><?php esc_html_e( 'Forum Signature', 'gd-bbpress-tools' ); ?></label>
    <textarea name="signature" id="signature" rows="5" cols="30"><?php echo esc_textarea( $_signature ?? '' ); ?></textarea><br/>
    <span class="description">
        <?php echo sprintf( esc_html__( 'Signature length is limited to %s characters.', 'gd-bbpress-tools' ), ( $this->max_length ?? 512 ) ); ?><br/>
        <?php
        /**
         * Fires after the signature length notice in the BuddyPress profile form.
         *
         * Callbacks can output additional guidance inside the field description.
         * The same action fires in the bbPress signature form.
         */
        do_action( 'bbp_user_edit_signature_info' );
        ?>
    </span>
</div>
