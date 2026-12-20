<?php
namespace Pagup\Lktags\Core;

class Option
{
    public static function all()
    {
        return get_option( 'lktags' );
    }

    public static function get($key)
    {
        $option = static::all();

        return $option[$key];
    }

    public static function check($key)
    {
        $option = static::all();
        return isset($option[$key]) && !empty($option[$key]);
    }

    /**
     * The saved value of a setting as text, for display only: "0" stays "0", where check() reads it
     * as empty. '' when the setting is missing or is not a scalar. Never validate this text: see
     * partner_id_state().
     *
     * @param string $key Setting key.
     * @return string
     */
    public static function raw( $key ) {
        $option = static::all();
        if ( ! is_array( $option ) || ! isset( $option[ $key ] ) || ! is_scalar( $option[ $key ] ) ) {
            return '';
        }
        // A text input posts its value even when only another setting changed. Keep an
        // imported true or whole float distinguishable from a valid sequence of digits.
        $value = $option[ $key ];
        if ( true === $value ) {
            return 'true';
        }
        $text = (string) $value;
        return is_float( $value ) && preg_match( '/\A[0-9]+\z/', $text ) ? $text . '.0' : $text;
    }

    /**
     * State of a saved Partner ID for the settings screen, read from the stored value itself with the
     * parser that the tag uses, never from the text raw() returns (Codex review of 1.2.16, C03: a saved
     * true read "1", a saved float 864209.0 read "864209", both printed no tag and showed no notice).
     *
     * @param string $key Setting key.
     * @return string 'empty' when nothing is saved: missing, null, false, or text made only of the
     *                spaces, tabs and line breaks that parse_partner_id() trims; 'invalid' when the
     *                parser refuses the saved value, a boolean true, a float or a non-scalar value
     *                included; '' when the tag can use it.
     */
    public static function partner_id_state( $key ) {
        $option = static::all();
        $value  = ( is_array( $option ) && array_key_exists( $key, $option ) ) ? $option[ $key ] : null;
        if ( null === $value || false === $value || ( is_string( $value ) && '' === trim( $value, " \t\r\n" ) ) ) {
            return 'empty';
        }
        return '' === static::parse_partner_id( $value ) ? 'invalid' : '';
    }

    public static function valid($option, $val)
    {
        return static::check($option) && static::get($option) == $val;
    }

    /**
     * Read a complete decimal Partner ID from a setting or a pasted tag. Accepted, once the spaces,
     * tabs and line breaks around the value are trimmed:
     *
     * 1. the ID itself: digits only, leading zeros kept, not made only of zeros;
     * 2. the text of the LinkedIn Insight Tag exactly as LinkedIn publishes it (the current code,
     *    the 2019 code and the former _linkedin_data_partner_id code) or as this plugin prints it,
     *    whole or as a run of consecutive parts (the script that assigns the ID, the loader script,
     *    the noscript pixel), or one of its lines: the assignment, the pixel img element or the
     *    pixel URL.
     *
     * The ID is the only variable part. The comparison tolerates only CRLF or CR line endings,
     * spaces and tabs at the start or end of a line, empty lines, a line break between a ">" and a
     * "<", "&amp;" or "&#038;" for the "&" of the pixel URL, and a copy of the code escaped as a
     * whole (no "<", some "&lt;"), unescaped once. Every ID of the text must be the same, and not made
     * only of zeros. Any other value returns ''.
     *
     * @param mixed $raw Saved setting or submitted field.
     * @return string Digits only, or ''.
     */
    public static function parse_partner_id( $raw ) {
        if ( ! is_string( $raw ) && ! is_int( $raw ) ) {
            return '';
        }
        $input = trim( (string) $raw, " \t\r\n" );
        if ( preg_match( '/\A[0-9]+\z/', $input ) ) {
            return static::partner_id_value( $input );
        }
        if ( false === strpos( $input, '<' ) && false !== strpos( $input, '&lt;' ) ) {
            $input = html_entity_decode( $input, ENT_QUOTES, 'UTF-8' );
        }

        $text = static::official_text_layout( $input );
        foreach ( static::official_text_patterns() as $pattern ) {
            if ( preg_match( $pattern, $text, $match ) ) {
                $ids = array_unique( array_slice( $match, 1 ) );
                return 1 === count( $ids ) ? static::partner_id_value( reset( $ids ) ) : '';
            }
        }
        return '';
    }

    /**
     * The ID, or '' when it is made only of zeros: no Partner ID is zero, and the rest of the plugin
     * reads "0" as empty (Option::check()).
     */
    private static function partner_id_value( $id ) {
        return '' === ltrim( $id, '0' ) ? '' : $id;
    }

    /**
     * The layout differences that the comparison tolerates, removed: CRLF and CR line endings,
     * spaces and tabs at the start or end of a line, empty lines, a line break between tags.
     */
    private static function official_text_layout( $text ) {
        $lines = array();
        foreach ( explode( "\n", str_replace( array( "\r\n", "\r" ), "\n", $text ) ) as $line ) {
            $line = trim( $line, " \t" );
            if ( '' !== $line ) {
                $lines[] = $line;
            }
        }
        return str_replace( ">\n<", '><', implode( "\n", $lines ) );
    }

    /**
     * Patterns of the official texts, with {ID} for the Partner ID, {AMP} for the "&" of the
     * pixel URL and {HOST} for its px or dc host.
     */
    private static function official_text_patterns() {
        static $patterns = null;
        if ( null !== $patterns ) {
            return $patterns;
        }

        $loader_end = "var s = document.getElementsByTagName(\"script\")[0];\n"
            . "var b = document.createElement(\"script\");\n"
            . "b.type = \"text/javascript\";b.async = true;\n"
            . "b.src = \"https://snap.licdn.com/li.lms-analytics/insight.min.js\";\n";
        $statement = '_linkedin_partner_id = "{ID}";';
        $former_statement = '_linkedin_data_partner_id = "{ID}";';
        $first = "<script type=\"text/javascript\">\n" . $statement . "\n"
            . "window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];\n"
            . "window._linkedin_data_partner_ids.push(_linkedin_partner_id);\n</script>";
        $former_first = "<script type=\"text/javascript\">\n" . $former_statement . "\n</script>";
        $loader = "<script type=\"text/javascript\">\n(function(l) {\n"
            . "if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};\n"
            . "window.lintrk.q=[]}\n" . $loader_end
            . "s.parentNode.insertBefore(b, s);})(window.lintrk);\n</script>";
        $former_loader = "<script type=\"text/javascript\">\n(function(){" . $loader_end
            . "s.parentNode.insertBefore(b, s);})();\n</script>";
        $img = '<img height="1" width="1" style="display:none;" alt="" src="https://%s.ads.linkedin.com/collect/?pid={ID}{AMP}fmt=gif" />';
        $img_px = sprintf( $img, 'px' );
        $img_dc = sprintf( $img, 'dc' );
        $pixel_px = "<noscript>\n" . $img_px . "\n</noscript>";
        $pixel_dc = "<noscript>\n" . $img_dc . "\n</noscript>";
        // The base code this plugin prints (TrackingController::linkedin()); its pixel is $pixel_dc.
        $plugin_head = "<!-- LinkedIn Insight Base Code --><script type='text/javascript'>_linkedin_partner_id = '{ID}';"
            . 'window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];'
            . "window._linkedin_data_partner_ids.push(_linkedin_partner_id);</script><script type='text/javascript'>"
            . '(function(l){if(!l){window.lintrk=function(a,b){window.lintrk.q.push([a,b])};window.lintrk.q=[]}'
            . "var s=document.getElementsByTagName('script')[0];var b=document.createElement('script');"
            . "b.type='text/javascript';b.async=true;b.src='https://snap.licdn.com/li.lms-analytics/insight.min.js';"
            . 's.parentNode.insertBefore(b,s)})(window.lintrk);</script><!-- End LinkedIn Insight Base Code -->';

        $texts = array( $statement, $former_statement, $img_px, $img_dc,
            'https://{HOST}.ads.linkedin.com/collect/?pid={ID}{AMP}fmt=gif' );
        $sources = array(
            array( $first, $loader, $pixel_px ),
            array( $first, $former_loader, $pixel_dc ),
            array( $former_first, $former_loader, $pixel_dc ),
            array( $plugin_head, $pixel_dc ),
        );
        foreach ( $sources as $parts ) {
            $count = count( $parts );
            for ( $from = 0; $from < $count; $from++ ) {
                for ( $to = $from; $to < $count; $to++ ) {
                    $run = implode( "\n", array_slice( $parts, $from, $to - $from + 1 ) );
                    if ( false !== strpos( $run, '{ID}' ) ) {
                        $texts[] = $run;
                    }
                }
            }
        }

        $patterns = array();
        foreach ( array_unique( $texts ) as $text ) {
            $quoted = preg_quote( static::official_text_layout( $text ), '/' );
            $patterns[] = '/\A' . str_replace(
                array( '\{ID\}', '\{AMP\}', '\{HOST\}' ),
                array( '([0-9]+)', '(?:&|&amp;|&#038;)', '(?:px|dc)' ),
                $quoted
            ) . '\z/';
        }
        return $patterns;
    }

    public static function post_meta($key)
    {
        global $post;

        if ( isset($post) && !empty( get_post_meta($post->ID, $key, true) ))
        {
            return get_post_meta($post->ID, $key, true);
        }

        return '';
        
    }
}
