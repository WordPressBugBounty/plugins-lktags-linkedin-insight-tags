<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap lktags-containter">

    <?php 
Pagup\Lktags\Core\Plugin::view( 'inc/top', compact( 'active_tab' ) );
?>

    <!-- start main settings column -->
    <div class="lktags-row">
        <div class="lktags-column col-9">
            <div class="lktags-main">
                <form method="post">

                    <?php 
if ( function_exists( 'wp_nonce_field' ) ) {
    wp_nonce_field( 'lktags__settings', 'lktags__nonce' );
}
?>
                    
                    <br />

                    <div class="lktags-note">
                        <h3><?php 
echo esc_html__( 'Linkedin Insight tag, how does it work?', 'lktags-linkedin-insight-tags' );
?></h3>
                        <p><?php 
/* translators: %s: URL of the LinkedIn Insight Tag FAQ. */
echo sprintf( wp_kses( __( 'LinkedIn Insight tag (or pixel) allows you to measure the activity of users on your website and track conversion to help you understand which campaign or ad is driving the most conversions. You can also build audiences using the tag, such as people who visited a specific page on your site, or build an audience of people who converted in the past to create a remarketing ad for them. Don\'t forget to check on your pages to find META BOX feature under WordPress post editor (for Event pixel). If you have any doubt, please refer to <a href="%s" target="_blank">Linkedin documentation</a>. Enjoy.', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( 'https://www.linkedin.com/help/lms/answer/65521/the-linkedin-insight-tag-frequently-asked-questions?lang=en' ) );
?></p>
                    </div>
                    
                    <div class="lktags-segment">

                        <h2><?php 
echo esc_html__( 'LinkedIn Insight Tags', 'lktags-linkedin-insight-tags' );
?></h2>

                        <div class="lktags-row">

                            <div class="lktags-column col-4">
                                <span class="lktags-label"><?php 
echo esc_html__( 'Enable LinkedIn Insight Tag', 'lktags-linkedin-insight-tags' );
?></span>
                            </div>

                            <div class="lktags-column col-8">
                                <label class="lktags-switch">
                                    <input type="checkbox" id="enable_lktags" name="enable_lktags" value="enable_lktags"
                                    <?php 
if ( $options::check( 'enable_lktags' ) ) {
    echo 'checked';
}
?> />
                                    <span class="lktags-slider lktags-round"></span>
                                </label>
                                &nbsp;
                                <span><?php 
echo esc_html__( 'This feature adds the LinkedIn base code to regular public pages. WooCommerce product, cart, and checkout coverage is handled by the Premium option.', 'lktags-linkedin-insight-tags' );
?></span>
                            </div>

                        </div>

                        <div class="lktags-row">

                            <div class="lktags-column col-4">
                                <label for="lktags_id" class="lktags-label"><?php echo esc_html__( 'Enter LinkedIn Insight TAG ID', 'lktags-linkedin-insight-tags' ); ?></label>
                                &nbsp;
                                <div class="lktags-tooltip">
                                    <span class="dashicons dashicons-editor-help"></span>
                                    <span class="lktags-tooltiptext"><?php 
echo esc_html__( 'Please refer to FAQ section : How to find your TAG ID - Please do NOT enter anything else BUT your TAG ID', 'lktags-linkedin-insight-tags' );
?></span>
                                </div>
                            </div>

                            <div class="lktags-column col-8">
                                <?php
                                $lktags_saved_id = $options::raw( 'lktags_id' );
                                $lktags_id_state = $options::partner_id_state( 'lktags_id' );
                                // Text inputs drop line breaks and esc_attr() preserves entities that the
                                // browser decodes. Either can turn an invalid paste into digits on save.
                                if ( 'invalid' === $lktags_id_state && false !== strpbrk( $lktags_saved_id, "\r\n&" ) ) {
                                    ?>
                                    <textarea name="lktags_id" id="lktags_id" class="lktags-field" rows="3" placeholder="1234567890">
<?php echo esc_textarea( $lktags_saved_id ); ?></textarea>
                                <?php } else { ?>
                                    <input type="text" name="lktags_id" id="lktags_id" class="lktags-field" value="<?php echo esc_attr( $lktags_saved_id ); ?>" placeholder="1234567890">
                                <?php } ?>

                                <?php
if ( 'empty' === $lktags_id_state ) {
    if ( $options::check( 'enable_lktags' ) ) {
        ?>

                                    <div class="lktags-alert lktags-warning"><span class="closebtn">&times;</span><?php
        echo esc_html__( 'It seems you enabled LinkedIn Insight tag above but forgot to enter TAG ID. Please make sure to enter TAG ID otherwise it won\'t work.', 'lktags-linkedin-insight-tags' );
        ?></div>

                                <?php
    }
} elseif ( 'invalid' === $lktags_id_state ) {
    ?>

                                    <div class="lktags-alert lktags-warning lktags-invalid-id"><span class="closebtn">&times;</span><?php
    echo esc_html__( 'The saved Partner ID is not valid, so the LinkedIn Insight Tag is not printed. Enter the numeric Partner ID.', 'lktags-linkedin-insight-tags' );
    ?></div>

                                <?php
}
?>
                            </div>

                        </div>

                    </div>

                    <div class="lktags-segment lktags-readiness lktags-readiness-locked">

                        <h2><?php echo esc_html__( 'LinkedIn Tag Health & B2B Readiness', 'lktags-linkedin-insight-tags' ); ?></h2>

                        <p><?php echo esc_html__( 'Upgrade to Pro to unlock a local diagnostic for your LinkedIn setup: Partner ID, base tag activation, WooCommerce coverage, custom conversion events, and WordPress visibility.', 'lktags-linkedin-insight-tags' ); ?></p>

                        <div class="lktags-readiness-summary">
                            <?php echo esc_html__( 'Available in Pro', 'lktags-linkedin-insight-tags' ); ?>
                        </div>

                        <div class="lktags-readiness-list">
                            <?php
                            $lktags_locked_checks = array(
                                array(
                                    'label'  => __( 'Partner ID', 'lktags-linkedin-insight-tags' ),
                                    'detail' => __( 'Check whether a usable numeric LinkedIn Partner ID is saved.', 'lktags-linkedin-insight-tags' ),
                                ),
                                array(
                                    'label'  => __( 'Base Insight Tag', 'lktags-linkedin-insight-tags' ),
                                    'detail' => __( 'Confirm whether the base Insight Tag can run from WordPress.', 'lktags-linkedin-insight-tags' ),
                                ),
                                array(
                                    'label'  => __( 'WooCommerce coverage', 'lktags-linkedin-insight-tags' ),
                                    'detail' => __( 'See whether product, cart, and checkout pages are covered.', 'lktags-linkedin-insight-tags' ),
                                ),
                                array(
                                    'label'  => __( 'Custom conversion events', 'lktags-linkedin-insight-tags' ),
                                    'detail' => __( 'Track which posts, pages, or products use a custom LinkedIn event code.', 'lktags-linkedin-insight-tags' ),
                                ),
                                array(
                                    'label'  => __( 'Site visibility', 'lktags-linkedin-insight-tags' ),
                                    'detail' => __( 'Check whether WordPress is configured for public search visibility.', 'lktags-linkedin-insight-tags' ),
                                ),
                            );
                            foreach ( $lktags_locked_checks as $lktags_locked_check ) {
                            ?>
                                <div class="lktags-readiness-item lktags-readiness-info lktags-readiness-disabled">
                                    <div class="lktags-readiness-head">
                                        <strong><?php echo esc_html( $lktags_locked_check['label'] ); ?></strong>
                                        <span><?php echo esc_html__( 'Pro', 'lktags-linkedin-insight-tags' ); ?></span>
                                    </div>
                                    <p><?php echo esc_html( $lktags_locked_check['detail'] ); ?></p>
                                </div>
                            <?php } ?>
                        </div>

                        <p class="lktags-readiness-actions">
                            <a href="<?php echo esc_url( admin_url( 'options-general.php?page=lktags-pricing' ) ); ?>"><?php echo esc_html__( 'View Pro options', 'lktags-linkedin-insight-tags' ); ?></a>
                        </p>

                    </div>

                    <div class="lktags-segment">

                        <h2><?php 
echo esc_html__( 'WooCommerce page coverage and conversions', 'lktags-linkedin-insight-tags' );
?></h2>
                        
                        <div class="lktags-row">

                            <div class="lktags-column col-4">
                                <span class="lktags-label"><?php 
echo esc_html__( 'Cover WooCommerce pages', 'lktags-linkedin-insight-tags' );
?></span>
                            </div>

                            <div class="lktags-column col-8">

                            <?php 
// free only
?>

                                    <label class="lktags-switch"><input id="enable_on_products" type="checkbox" name="enable_on_products" value="enable_on_products" disabled />
                                    <span class='lktags-slider lktags-round'></span></label>
                                    &nbsp;
                                    <div class="lktags-tooltip">
                                        <span class="dashicons dashicons-editor-help"></span>
                                        <span class="lktags-tooltiptext"><?php 
echo sprintf( wp_kses( __( 'Premium can add the base tag to WooCommerce pages and fire LinkedIn conversion IDs created in Campaign Manager.', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( LKTAGS_PLUGIN_DIR . '/admin/assets/imgs/code.jpg' ) );
?></span>
                                    </div>
                                    <br />
                                    <div class="lktags-alert lktags-info">
                                        <span class="closebtn">&times;</span> 
                                        <?php 
echo wp_kses( $get_pro, array( 'a' => array( 'href' => array(), 'target' => array() ) ) ) . ' ' . esc_html__( 'WooCommerce product, cart, checkout, purchase confirmation, and LinkedIn conversion ID support.', 'lktags-linkedin-insight-tags' );
?>
                                    </div>

                                <?php 
?>

                            </div>

                        </div>
                        
                    </div>
                    

                    

                    <?php 
// free only
?>

                        <div class="lktags-alert lktags-info"><span class="closebtn">&times;</span><?php 
/* translators: %s: URL of the screenshot of the META BOX feature. */
echo wp_kses( $get_pro, array( 'a' => array( 'href' => array(), 'target' => array() ) ) ) . sprintf( wp_kses( __( ' specific "Event pixels", which are managed with a &nbsp;<a href="%s" target="_blank">META BOX feature</a>', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( LKTAGS_PLUGIN_DIR . '/admin/assets/imgs/meta-box.png' ) );
?></div>

                    <?php 
?>

                    <div class="lktags-segment">

                        <div class="lktags-row">

                        <div class="lktags-column col-4">
                            <span class="lktags-label"><?php 
echo esc_html__( 'Check B2B crawler and AI readiness', 'lktags-linkedin-insight-tags' );
?></span>
                        </div>
                        
                        <div class="lktags-column col-8">
                            
                        <label class="lktags-switch lktags-boost-robot-label">
                            <input type="checkbox" id="boost-robot" name="boost-robot" value="boost-robot" <?php 
if ( $options::check( 'boost-robot' ) ) {
    echo 'checked="checked"';
}
?> />
                            <span class="lktags-slider lktags-round"></span>
                        </label>

                            &nbsp; <span><?php 
echo esc_html__( 'Review robots.txt, sitemap, and AI crawler rules for your B2B site', 'lktags-linkedin-insight-tags' );
?></span>
                            
                            <div class="lktags-boost-robot" <?php 
if ( $options::check( 'boost-robot' ) ) {
    echo 'style="display: inline;"';
} else {
    echo 'style="display: none;"';
}
?>>

                            <div class="lktags-alert lktags-success" style="margin-top: 10px;"><?php 
/* translators: 1: URL of the B2B AI visibility guide, 2: URL of the free crawl audit. */
echo sprintf( wp_kses( __( 'Review your <a href="%1$s" target="_blank">B2B AI visibility guide</a>, or run the <a href="%2$s" target="_blank">free crawl audit</a>.', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( "https://better-robots.com/linkedin-b2b-ai-visibility/" ), esc_url( "https://better-robots.com/check" ) );
?>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="lktags-row">

                        <div class="lktags-column col-4">
                            <span class="lktags-label"><?php 
echo esc_html__( 'Boost your Alt texts', 'lktags-linkedin-insight-tags' );
?></span>
                        </div>
                        
                        <div class="lktags-column col-8">
                            
                        <label class="lktags-switch lktags-boost-alt-label">
                            <input type="checkbox" id="boost-alt" name="boost-alt" value="boost-alt" <?php 
if ( $options::check( 'boost-alt' ) ) {
    echo 'checked="checked"';
}
?> />
                            <span class="lktags-slider lktags-round"></span>
                        </label>

                            &nbsp; <span><?php 
echo esc_html__( 'Improve image alt text coverage', 'lktags-linkedin-insight-tags' );
?></span>
                            
                            <div class="lktags-boost-alt" <?php 
if ( $options::check( 'boost-alt' ) ) {
    echo 'style="display: inline;"';
} else {
    echo 'style="display: none;"';
}
?>>

                                <div class="lktags-alert lktags-success" style="margin-top: 10px;"><?php 
/* translators: 1: URL of the plugin on WordPress.org, 2: the same URL. */
echo sprintf( wp_kses( __( 'Click <a href="%1$s" target="_blank">HERE</a> to Install <a href="%2$s" target="_blank">BIALTY Wordpress plugin</a> & auto-optimize all your alt texts for FREE', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( "https://wordpress.org/plugins/bulk-image-alt-text-with-yoast/" ), esc_url( "https://wordpress.org/plugins/bulk-image-alt-text-with-yoast/" ) );
?>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="lktags-row">

                        <div class="lktags-column col-4">
                            <span class="lktags-label"><?php 
echo esc_html__( 'Mobile-Friendly & responsive design', 'lktags-linkedin-insight-tags' );
?></span>
                        </div>
                        
                        <div class="lktags-column col-8">
                            
                        <label class="lktags-switch lktags-mobi-label">
                            <input type="checkbox" id="lktags-mobilook" name="lktags-mobilook" value="lktags-mobilook" <?php 
if ( $options::check( 'lktags-mobilook' ) ) {
    echo 'checked="checked"';
}
?> />
                            <span class="lktags-slider lktags-round"></span>
                        </label>

                            &nbsp; <span><?php 
echo esc_html__( 'Get dynamic mobile previews of your pages/posts/products + Facebook debugger', 'lktags-linkedin-insight-tags' );
?></span>
                            
                            <div class="lktags-mobi" <?php 
if ( $options::check( 'lktags-mobilook' ) ) {
    echo 'style="display: inline;"';
} else {
    echo 'style="display: none;"';
}
?>>

                                <div class="lktags-alert lktags-success" style="margin-top: 10px;"><?php 
/* translators: 1: URL of the plugin on WordPress.org, 2: the same URL. */
echo sprintf( wp_kses( __( 'Click <a href="%1$s" target="_blank">HERE</a> to Install <a href="%2$s" target="_blank">Mobilook</a> and test your website on Dualscreen format (Galaxy fold)', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( "https://wordpress.org/plugins/mobilook/" ), esc_url( "https://wordpress.org/plugins/mobilook/" ) );
?>
                                </div>
                            </div>
                        </div>
                        
                    </div>
        
                    <div class="lktags-row">

                    <div class="lktags-column col-4">
                        <span class="lktags-label"><?php 
echo esc_html__( 'Boost your image title attribute', 'lktags-linkedin-insight-tags' );
?></span>
                    </div>

                    <div class="lktags-column col-8">

                    <label class="lktags-switch lktags-bigta-label">
                        <input type="checkbox" id="lktags-bigta" name="lktags-bigta" value="lktags-bigta" <?php 
if ( $options::check( 'lktags-bigta' ) ) {
    echo 'checked="checked"';
}
?> />
                        <span class="lktags-slider lktags-round"></span>
                    </label>

                    &nbsp; <span><?php 
echo esc_html__( 'Optimize all your image title attributes for UX & search engines performance', 'lktags-linkedin-insight-tags' );
?></span>

                        <div class="lktags-bigta" <?php 
if ( $options::check( 'lktags-bigta' ) ) {
    echo 'style="display: inline;"';
} else {
    echo 'style="display: none;"';
}
?>>

                            <div class="lktags-alert lktags-success" style="margin-top: 10px;"><?php 
/* translators: 1: URL of the plugin on WordPress.org, 2: the same URL. */
echo sprintf( wp_kses( __( 'Click <a href="%1$s" target="_blank">HERE</a> to Install <a href="%2$s" target="_blank">BIGTA</a> Wordpress plugin & auto-optimize all your image title attributes for FREE', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( "https://wordpress.org/plugins/bulk-image-title-attribute/" ), esc_url( "https://wordpress.org/plugins/bulk-image-title-attribute/" ) );
?>
                            </div>
                        </div>
                    </div>

                    </div>

                    <div class="lktags-row">

                    <div class="lktags-column col-4">
                        <span class="lktags-label no-colon"><?php 
echo esc_html__( 'Looking for FREE unlimited content for SEO?', 'lktags-linkedin-insight-tags' );
?></span>
                    </div>

                    <div class="lktags-column col-8">

                    <label class="lktags-switch lktags-vidseo-label">
                        <input type="checkbox" id="lktags-vidseo" name="lktags-vidseo" value="lktags-vidseo" <?php 
if ( $options::check( 'lktags-vidseo' ) ) {
    echo 'checked="checked"';
}
?> />
                        <span class="lktags-slider lktags-round"></span>
                    </label>

                    &nbsp; <span><?php 
echo esc_html__( 'Get access to billions of non-indexed content with Video transcripts (Youtube)', 'lktags-linkedin-insight-tags' );
?></span>

                        <div class="lktags-vidseo" <?php 
if ( $options::check( 'lktags-vidseo' ) ) {
    echo 'style="display: inline;"';
} else {
    echo 'style="display: none;"';
}
?>>

                            <div class="lktags-alert lktags-success" style="margin-top: 10px;"><?php 
/* translators: 1: URL of the plugin on WordPress.org, 2: the same URL. */
echo sprintf( wp_kses( __( 'Click <a href="%1$s" target="_blank">HERE</a> to learn more about <a href="%2$s" target="_blank">VidSEO</a> Wordpress plugin & how to skyrocket your SEO', 'lktags-linkedin-insight-tags' ), array(
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
    'a' => array(
        'href'   => array(),
        'target' => array(),
    ),
) ), esc_url( "https://wordpress.org/plugins/vidseo/" ), esc_url( "https://wordpress.org/plugins/vidseo/" ) );
?>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="lktags-segment">

                        <div class="lktags-row">

                            <div class="lktags-column col-4">
                                <span class="lktags-label"><?php 
echo esc_html__( 'Delete Settings', 'lktags-linkedin-insight-tags' );
?></span>
                            </div>

                            <div class="lktags-column col-8">
                                <label class="lktags-switch">
                                    <input type="checkbox" id="lktags_remove_settings" name="lktags_remove_settings" value="lktags_remove_settings"
                                    <?php 
if ( $options::check( 'lktags_remove_settings' ) ) {
    echo 'checked="checked"';
}
?> />
                                    <span class="lktags-slider lktags-round"></span>
                                </label>
                                &nbsp;
                                <span><?php 
echo esc_html__( 'Checking this box will remove all settings when you deactivate plugin.', 'lktags-linkedin-insight-tags' );
?></span>
                            </div>

                        </div>

                    </div>

                
                    <p class="submit"><input type="submit" name="update" class="button-primary" value="<?php 
echo esc_attr__( 'Save Changes', 'lktags-linkedin-insight-tags' );
?>" /></p>
                </form>

                <div class="lktags-note"><p><?php 
echo esc_html__( "Note: once the codes are added, make sure to clear your cache. Then, you must add the domain for approval. To do this, go to the Insight Tag page, and on the right side, you must add your domain. WWW is not required. Once users enter your website, the tag will recognize and start running. At this point, you will see that LinkedIn has confirmed your domain.", 'lktags-linkedin-insight-tags' );
?></p></div>
    
            </div>
            <!-- end lktags-main -->

            <?php
Pagup\Lktags\Core\Plugin::view( 'inc/agent-control' );
?>

        </div>
        <!-- end main settings lktags-column col-8 -->

        <div class="lktags-column col-3 lktags-txt">

            <?php 
Pagup\Lktags\Core\Plugin::view( 'inc/side', compact( 'text_domain' ) );
?>

        </div>

    </div>

</div>
