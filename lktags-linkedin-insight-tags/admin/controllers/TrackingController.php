<?php

namespace Pagup\Lktags\Controllers;

use Pagup\Lktags\Core\Option;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TrackingController {
    private $pending_partner_id = '';

    public function __construct() {
        add_action( 'wp_head', array(&$this, 'linkedin_pixel') );
        add_action( 'wp_body_open', array( $this, 'linkedin_noscript' ) );
        add_action( 'wp_footer', array( $this, 'linkedin_noscript' ) );
    }

    public function linkedin_pixel() {
        $base_printed = false;
        if ( Option::check( 'enable_lktags' ) && Option::check( 'lktags_id' ) ) {
            if ( class_exists( 'woocommerce' ) ) {
                if ( !is_singular( 'product' ) && !is_cart() && !is_checkout() ) {
                    $base_printed = $this->linkedin( Option::get( 'lktags_id' ) );
                    echo "\n";
                }
            } else {
                $base_printed = $this->linkedin( Option::get( 'lktags_id' ) );
                echo "\n";
            }
        }
        // An event needs the base code of its page: tracking enabled and a valid Partner ID.
        if ( lktags_fs()->can_use_premium_code__premium_only() && $base_printed ) {
            $this->linkedin_event();
        }
    }

    /**
     * Prints the LinkedIn base code when the setting holds a complete Partner ID, and keeps that
     * ID for the noscript pixel printed in the body. Prints nothing otherwise.
     *
     * @param mixed $tag Saved Partner ID setting.
     * @return bool Whether the base code was printed.
     */
    protected function linkedin( $tag ) {
        $partner_id = Option::parse_partner_id( $tag );

        if ( '' === $partner_id ) {
            return false;
        }

        $this->pending_partner_id = $partner_id;

        printf(
            "<!-- LinkedIn Insight Base Code --><script type='text/javascript'>_linkedin_partner_id = '%s';window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];window._linkedin_data_partner_ids.push(_linkedin_partner_id);</script><script type='text/javascript'>(function(l){if(!l){window.lintrk=function(a,b){window.lintrk.q.push([a,b])};window.lintrk.q=[]}var s=document.getElementsByTagName('script')[0];var b=document.createElement('script');b.type='text/javascript';b.async=true;b.src='https://snap.licdn.com/li.lms-analytics/insight.min.js';s.parentNode.insertBefore(b,s)})(window.lintrk);</script><!-- End LinkedIn Insight Base Code -->",
            esc_js( $partner_id )
        );

        return true;
    }

    public function linkedin_noscript() {
        if ( '' === $this->pending_partner_id ) {
            return;
        }

        $collect_url = add_query_arg(
            array(
                'pid' => $this->pending_partner_id,
                'fmt' => 'gif',
            ),
            'https://dc.ads.linkedin.com/collect/'
        );
        // Themes may call both body hooks. Consume the ID on first output.
        $this->pending_partner_id = '';
        printf( '<noscript><img height="1" width="1" style="display:none;" alt="" src="%s" /></noscript>' . "\n", esc_url( $collect_url ) );
    }

    protected function linkedin_event() {
        return;
    }

}

$lktags_tracking_controller = new TrackingController();
