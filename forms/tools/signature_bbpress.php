<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>

<h2 class="entry-title"><?php bbp_is_user_home() ? esc_html_e( 'Your Forum Signature', 'gd-bbpress-tools' ) : esc_html_e( 'User Forum Signature', 'gd-bbpress-tools' ); ?></h2>
<fieldset class="bbp-form">
    <legend><?php bbp_is_user_home() ? esc_html_e( 'Your Forum Signature', 'gd-bbpress-tools' ) : esc_html_e( 'User Forum Signature', 'gd-bbpress-tools' ); ?></legend>
    <?php
    /**
     * Fires before the signature field in the bbPress profile form.
     *
     * Callbacks can output markup inside the signature fieldset, after its legend.
     */
    do_action( 'bbp_user_edit_before_signature' );
    ?>
    <div>
        <label for="signature"><?php esc_html_e( 'Signature', 'gd-bbpress-tools' ); ?></label>
        <fieldset class="bbp-form">
            <textarea name="signature" id="signature" rows="5" cols="30" style="width: 100%;"><?php echo esc_textarea( $_signature ?? '' ); ?></textarea>
            <span class="description">
                <?php echo sprintf( esc_html__( 'Signature length is limited to %s characters.', 'gd-bbpress-tools' ), ( $this->max_length ?? 512 ) ); ?><br/>
                <?php
                /**
                 * Fires after the signature length notice in the bbPress profile form.
                 *
                 * Callbacks can output additional guidance inside the field description.
                 * The same action fires in the BuddyPress signature form.
                 */
                do_action( 'bbp_user_edit_signature_info' );
                ?>
            </span>
        </fieldset>
    </div>
    <?php
    /**
     * Fires after the signature field and its description in the bbPress profile form.
     *
     * Callbacks can output markup before the signature fieldset closes.
     */
    do_action( 'bbp_user_edit_after_signature' );
    ?>
</fieldset>
