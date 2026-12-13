<?php
namespace Pagup\Lktags\Core;

class Request
{
    /**
     * Value of a request field when it is one of the accepted choices, sanitized; '' otherwise.
     *
     * The caller reads the request after its capability and nonce checks and passes it here
     * unslashed: this class never reads the request on its own.
     *
     * @param string $key     Field name.
     * @param array  $safe    Accepted values.
     * @param array  $request Unslashed request fields.
     * @return string
     */
    public static function post($key, $safe, $request)
    {
        if ( ! isset( $request[$key] ) || ! in_array( $request[$key], $safe, true ) ) {
            return '';
        }
        return sanitize_text_field( $request[$key] );
    }

    /**
     * Whether a request field is present and not empty.
     *
     * @param string $key     Field name.
     * @param array  $request Unslashed request fields.
     * @return bool
     */
    public static function check($key, $request)
    {
        return isset( $request[$key] ) && !empty( $request[$key] );
    }
}
