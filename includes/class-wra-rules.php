<?php
/**
 * The "brain" of the audit: two small, pure functions that decide what counts
 * as sensitive and how to label a user.
 *
 * "Pure" means they call no WordPress functions and touch no database, so they
 * can be unit tested with plain PHP. That is why the ABSPATH guard below also
 * accepts the WRA_TESTING constant that the test bootstrap defines.
 *
 * @package WordPressRoleAuditor
 */
if ( ! defined( 'ABSPATH' ) && ! defined( 'WRA_TESTING' ) ) { exit; }

final class WRA_Rules {

	/**
	 * The capabilities this plugin treats as "sensitive". Having one is not
	 * wrong - administrators need them - but they are the powers worth
	 * double-checking when you review who can do what.
	 *
	 * @return string[]
	 */
	public static function sensitive() {
		return array( 'manage_options', 'edit_users', 'create_users', 'delete_users', 'install_plugins', 'update_plugins', 'delete_plugins', 'update_core', 'unfiltered_html' );
	}

	/**
	 * Which of the sensitive capabilities does this role actually have switched on?
	 *
	 * @param array $capabilities Role capability map, e.g. array( 'edit_posts' => true ).
	 * @return string[] Sensitive capability names whose value is truthy, in the order of sensitive().
	 */
	public static function enabled( array $capabilities ) {
		$found = array();
		foreach ( self::sensitive() as $capability ) {
			// A capability set to false means "explicitly denied", so we only count truthy values.
			if ( ! empty( $capabilities[ $capability ] ) ) {
				$found[] = $capability;
			}
		}
		return $found;
	}

	/**
	 * Give a user a short review label based on their roles.
	 *
	 * - 'no-role'                   : the account has no role at all (worth a look).
	 * - 'multiple-privileged-roles' : two or more roles that hold sensitive capabilities.
	 * - 'privileged'                : exactly one role that holds sensitive capabilities.
	 * - 'standard'                  : none of their roles hold sensitive capabilities.
	 *
	 * These are prompts for a human to review, not verdicts.
	 *
	 * @param string[] $roles            Role slugs assigned to the user.
	 * @param string[] $privileged_roles Role slugs known to hold sensitive capabilities.
	 * @return string One of the four labels above.
	 */
	public static function user_signal( array $roles, array $privileged_roles ) {
		if ( ! $roles ) {
			return 'no-role';
		}
		$matches = array_values( array_intersect( $roles, $privileged_roles ) );
		if ( count( $matches ) > 1 ) {
			return 'multiple-privileged-roles';
		}
		return $matches ? 'privileged' : 'standard';
	}

	/**
	 * Make a value safe to put in a CSV cell that may be opened in a
	 * spreadsheet. Values starting with =, +, -, @, tab or carriage return can
	 * be run as formulas by Excel, LibreOffice and Google Sheets ("CSV
	 * injection"), and user logins/emails are attacker-controllable on sites
	 * with open registration. Such values are prefixed with a single quote so
	 * they are shown as plain text.
	 *
	 * @param mixed $value Cell value.
	 * @return string
	 */
	public static function csv_cell( $value ) {
		$value = (string) $value;
		if ( '' !== $value && false !== strpos( "=+-@\t\r", $value[0] ) ) {
			return "'" . $value;
		}
		return $value;
	}

	/**
	 * Apply the user safety limit to a list that was fetched with one extra
	 * item (limit + 1), so we can tell "exactly at the limit" apart from
	 * "there are more".
	 *
	 * @param array $items Items, fetched with a limit of $limit + 1.
	 * @param int   $limit Maximum number of items to keep.
	 * @return array{0: array, 1: bool} The kept items and whether any were cut off.
	 */
	public static function apply_limit( array $items, $limit ) {
		$items = array_values( $items );
		return array( array_slice( $items, 0, $limit ), count( $items ) > $limit );
	}
}
