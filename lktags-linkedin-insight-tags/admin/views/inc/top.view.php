<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<h2><span class="dashicons dashicons-media-text" style="margin-top: 6px; font-size: 24px;"></span> Lktags - Linkedin Insight Tags
    <?php echo  esc_html__( 'Settings', 'lktags-linkedin-insight-tags' ); ?>
</h2>

<h2 class="nav-tab-wrapper">
    <a href="<?php echo esc_url( '?page=lktags&tab=lktags-settings' ); ?>" class="nav-tab <?php echo $active_tab == 'lktags-settings' ? 'nav-tab-active' : ''; ?>"><?php echo esc_html__( 'Settings', 'lktags-linkedin-insight-tags' ); ?></a>
    <a href="<?php echo esc_url( '?page=lktags&tab=lktags-faq' ); ?>" class="nav-tab <?php echo $active_tab == 'lktags-faq' ? 'nav-tab-active' : ''; ?>"><?php echo esc_html__( 'FAQ', 'lktags-linkedin-insight-tags' ); ?></a>
</h2>