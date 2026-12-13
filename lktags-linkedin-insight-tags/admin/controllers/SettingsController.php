<?php

namespace Pagup\Lktags\Controllers;

use Pagup\Lktags\Core\Option;
use Pagup\Lktags\Core\Plugin;
use Pagup\Lktags\Core\Request;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SettingsController {
    private $partner_id_error = '';

    /**
     * Partner ID to save. A value that is not a complete Partner ID keeps the saved value as it is and
     * records the notice; an empty field clears it. Empty means made only of the spaces, tabs and line
     * breaks that Option::parse_partner_id() trims: a vertical tab or a NUL byte is a refused value.
     *
     * @param array $request Unslashed settings request, read after the capability and nonce checks.
     * @return string Digits only, or ''.
     */
    private function sanitize_partner_id( $request ) {
        if ( !isset( $request['lktags_id'] ) ) {
            return '';
        }

        $raw_input = $request['lktags_id'];

        if ( is_string( $raw_input ) && '' === trim( $raw_input, " \t\r\n" ) ) {
            return '';
        }

        $partner_id = Option::parse_partner_id( $raw_input );

        if ( '' !== $partner_id ) {
            return $partner_id;
        }

        $this->partner_id_error = __( 'The LinkedIn Partner ID could not be extracted. Other settings were saved, but the previous Partner ID was kept. Enter only the numeric Partner ID or paste the official LinkedIn Insight Tag code.', 'lktags-linkedin-insight-tags' );

        // Keep exactly what was saved, "0" included, which Option::check() reads as empty.
        $saved = Option::all();
        return ( is_array( $saved ) && isset( $saved['lktags_id'] ) && is_scalar( $saved['lktags_id'] ) ) ? (string) $saved['lktags_id'] : '';
    }

    public function add_settings() {
        add_options_page(
            'Linkedin Insight Tags Settings',
            'Linkedin Insight Tag',
            'manage_options',
            'lktags',
            array(&$this, 'page')
        );
    }

    public function page() {
        $safe = [
            "lktags_event_yes",
            "lktags_event_no",
            "enable_lktags",
            "lktags_woo",
            "lktags-bigta",
            "lktags-mobilook",
            "lktags-vidseo",
            "boost-alt",
            "boost-robot",
            'lktags-settings',
            'lktags-faq',
            "lktags_remove_settings"
        ];
        $success = '';
        if ( isset( $_POST['update'] ) ) {
            if ( function_exists( 'current_user_can' ) && !current_user_can( 'manage_options' ) ) {
                die( 'Sorry, not allowed...' );
            }
            check_admin_referer( 'lktags__settings', 'lktags__nonce' );
            if ( !isset( $_POST['lktags__nonce'] ) || !wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lktags__nonce'] ) ), 'lktags__settings' ) ) {
                die( 'Sorry, not allowed. Nonce doesn\'t verify' );
            }
            // Read once, after the capability and nonce checks. Each field is validated below.
            $request = wp_unslash( $_POST );
            $options = [
                'enable_lktags'          => Request::post( 'enable_lktags', $safe, $request ),
                'lktags_id'              => $this->sanitize_partner_id( $request ),
                'lktags_woo'             => Request::post( 'lktags_woo', $safe, $request ),
                'lktags_remove_settings' => Request::post( 'lktags_remove_settings', $safe, $request ),
                'boost-robot'            => Request::post( 'boost-robot', $safe, $request ),
                'boost-alt'              => Request::post( 'boost-alt', $safe, $request ),
                'lktags-mobilook'        => Request::post( 'lktags-mobilook', $safe, $request ),
                'lktags-bigta'           => Request::post( 'lktags-bigta', $safe, $request ),
                'lktags-vidseo'          => Request::post( 'lktags-vidseo', $safe, $request ),
            ];
            update_option( 'lktags', $options );
            // update options
            echo '<div class="notice lktags-notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Settings saved.', 'lktags-linkedin-insight-tags' ) . '</strong></p></div>';
            if ( '' !== $this->partner_id_error ) {
                echo '<div class="notice lktags-notice notice-warning is-dismissible"><p><strong>' . esc_html( $this->partner_id_error ) . '</strong></p></div>';
            }
        }
        $options = new Option();
        $text_domain = Plugin::domain();
        $notification = new \Pagup\Lktags\Controllers\NotificationController();
        // The view prints the notice; support() returns nothing.
        $notification->support();
        //set active class for navigation tabs
        $active_tab = ( isset( $_GET['tab'] ) && in_array( $_GET['tab'], $safe ) ? sanitize_key( $_GET['tab'] ) : 'lktags-settings' );
        // purchase notification
        $purchase_url = "options-general.php?page=lktags-pricing";
        /* translators: %s: URL of the pricing page. */
        $get_pro = sprintf( wp_kses( __( '<a href="%s">Get Pro version</a> to enable', 'lktags-linkedin-insight-tags' ), array(
            'a' => array(
                'href'   => array(),
                'target' => array(),
            ),
        ) ), esc_url( $purchase_url ) );
        // Return Views
        if ( $active_tab == 'lktags-settings' ) {
            return Plugin::view( 'settings', compact(
                'active_tab',
                'options',
                'text_domain',
                'get_pro',
                'success'
            ) );
        }
        if ( $active_tab == 'lktags-faq' ) {
            return Plugin::view( "faq", compact( 'active_tab', 'text_domain' ) );
        }
    }

}

$lktags_settings_controller = new SettingsController();
