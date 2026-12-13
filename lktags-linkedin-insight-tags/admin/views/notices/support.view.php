<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div data-dismissible="lktags-rating-120" class="notice notice-success is-dismissible">
    
    <p>
        <?php
        /* translators: %s: URL of the review form of the plugin on WordPress.org. */
        echo sprintf( wp_kses( __( 'Show support for Lktags - Linkedin Insight Tags » <a href="%s" target="_blank">Click here</a>', 'lktags-linkedin-insight-tags' ), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_url( "https://wordpress.org/support/plugin/lktags-linkedin-insight-tags/reviews/?rate=5#new-post" ) );
        ?>
    </p>
    
</div>
