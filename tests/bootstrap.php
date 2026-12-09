<?php
/**
 * Minimal test bootstrap: loads only the pure-logic rules class, so no full
 * WordPress test install is needed. WRA_Rules allows the WRA_TESTING constant
 * in place of ABSPATH so it can be loaded outside WordPress.
 */

define( 'WRA_TESTING', true );

require_once dirname( __DIR__ ) . '/includes/class-wra-rules.php';
