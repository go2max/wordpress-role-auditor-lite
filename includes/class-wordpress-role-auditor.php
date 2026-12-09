<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * The admin screen and request handlers for WordPress Role Auditor.
 *
 * Everything the plugin does happens here:
 *  - adds the Tools > Role Auditor page,
 *  - handles the "Build inventory" button (scan),
 *  - handles the "Export CSV" button (export),
 *  - draws the results page.
 *
 * The plugin is strictly read-only with respect to roles, capabilities and
 * users. The only thing it writes is a short-lived, per-admin cached copy of
 * the latest report (a WordPress transient that expires after one hour).
 *
 * @package WordPressRoleAuditor
 */
final class WordPress_Role_Auditor {
	// Slug of the admin page (Tools > Role Auditor). Appears in the URL as ?page=...
	const PAGE       = 'wordpress-role-auditor';

	// Safety limit: at most this many user accounts are read per audit, so a
	// very large site cannot exhaust memory or time out. The report tells you
	// when this limit is reached.
	const USER_LIMIT = 500;

	/**
	 * Connect the plugin to WordPress by registering all hooks.
	 */
	public static function boot() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_wra_scan', array( __CLASS__, 'scan' ) );
		add_action( 'admin_post_wra_export', array( __CLASS__, 'export' ) );
		add_filter( 'plugin_action_links_' . WRA_PLUGIN_BASENAME, array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Add "Role Auditor" under the Tools menu. Only users with manage_options
	 * (normally administrators) will see it.
	 */
	public static function menu() {
		add_management_page( 'WordPress Role Auditor', 'Role Auditor', 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
	}

	/**
	 * Load the stylesheet, but only on our own admin page.
	 *
	 * @param string $hook Identifier of the admin page being loaded.
	 */
	public static function assets( $hook ) {
		if ( 'tools_page_' . self::PAGE === $hook ) {
			wp_enqueue_style( 'wra-admin', WRA_URL . 'assets/admin.css', array(), WRA_VERSION );
		}
	}

	/**
	 * Name of the transient that caches this admin's latest report.
	 * One cache per user, so two admins never see each other's results.
	 *
	 * @return string
	 */
	private static function key() {
		return 'wra_results_' . get_current_user_id();
	}

	/**
	 * Gatekeeper for every form submission: the person must be allowed to
	 * manage options AND the request must carry a valid nonce (a one-time
	 * token proving the form came from our own page, which blocks CSRF).
	 *
	 * @param string $action Nonce action name.
	 */
	private static function authorize( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.', '', array( 'response' => 403 ) );
		}
		check_admin_referer( $action );
	}

	/**
	 * Add a quick "Settings" link on the Plugins screen that opens the auditor.
	 *
	 * @param string[] $links Existing action links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		$extra = array(
			'settings' => '<a href="' . esc_url( admin_url( 'tools.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'wordpress-role-auditor' ) . '</a>',
		);
		return array_merge( $extra, $links );
	}

	/**
	 * Handle the "Build role and user inventory" button.
	 *
	 * Reads every role (and which sensitive capabilities it has), then reads up
	 * to USER_LIMIT users and labels each one. Results are cached briefly and
	 * the browser is sent back to the report page.
	 */
	public static function scan() {
		self::authorize( 'wra_scan' );
		// Step 1: roles. Remember which ones hold sensitive capabilities.
		$roles      = wp_roles()->roles;
		$role_rows  = array();
		$privileged = array();
		foreach ( $roles as $slug => $role ) {
			$sensitive = WRA_Rules::enabled( $role['capabilities'] ?? array() );
			if ( $sensitive ) {
				$privileged[] = $slug;
			}
			$role_rows[] = array(
				'slug'             => $slug,
				'name'             => translate_user_role( $role['name'] ),
				'capability_count' => count( array_filter( $role['capabilities'] ?? array() ) ),
				'sensitive'        => implode( ', ', $sensitive ),
			);
		}
		// Step 2: users, oldest account first, capped at USER_LIMIT.
		$users     = get_users( array( 'number' => self::USER_LIMIT, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => array( 'ID', 'user_login', 'user_email' ) ) );
		$user_rows = array();
		foreach ( $users as $user ) {
			$full     = get_userdata( $user->ID );
			$assigned = is_object( $full ) ? array_values( $full->roles ) : array();
			$user_rows[] = array(
				'id'     => (int) $user->ID,
				'login'  => $user->user_login,
				'email'  => $user->user_email,
				'roles'  => implode( ', ', $assigned ),
				'signal' => WRA_Rules::user_signal( $assigned, $privileged ),
			);
		}
		// Step 3: cache the report for one hour (it is never stored permanently).
		// 'truncated' is true when we hit the cap, so the page can warn about it.
		set_transient(
			self::key(),
			array(
				'created'   => time(),
				'roles'     => $role_rows,
				'users'     => $user_rows,
				'truncated' => count( $users ) === self::USER_LIMIT,
			),
			HOUR_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'wra_notice' => 'scanned' ), admin_url( 'tools.php' ) ) );
		exit;
	}

	/**
	 * Handle the "Export CSV" button: stream the cached report as a CSV
	 * download. Nothing new is read from the database - it only re-formats the
	 * cached results. If there is no cached report, ask for a fresh audit.
	 */
	public static function export() {
		self::authorize( 'wra_export' );
		$data = get_transient( self::key() );
		if ( ! is_array( $data ) ) {
			wp_die( 'Run a fresh audit first.' );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=wordpress-role-audit-' . gmdate( 'Y-m-d-His' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'Record', 'ID or slug', 'Name or login', 'Email or capability count', 'Roles or sensitive capabilities', 'Signal' ) );
		foreach ( $data['roles'] as $row ) {
			fputcsv( $out, array( 'role', $row['slug'], $row['name'], $row['capability_count'], $row['sensitive'], $row['sensitive'] ? 'privileged' : 'standard' ) );
		}
		foreach ( $data['users'] as $row ) {
			fputcsv( $out, array( 'user', $row['id'], $row['login'], $row['email'], $row['roles'], $row['signal'] ) );
		}
		fclose( $out );
		exit;
	}

	/**
	 * Draw the small "Settings & About" panel at the bottom of the page.
	 * The plugin has no options to configure, and the panel says so.
	 */
	private static function render_about() {
		echo '<section class="wra-panel wra-about"><h2>' . esc_html__( 'Settings &amp; About', 'wordpress-role-auditor' ) . '</h2>';
		echo '<p>' . esc_html__( 'WordPress Role Auditor has no configurable options beyond running an audit and exporting results. Everything is read-only.', 'wordpress-role-auditor' ) . '</p>';
		echo '<h3>' . esc_html__( 'About', 'wordpress-role-auditor' ) . '</h3>';
		echo '<p>' . esc_html__( 'WordPress Role Auditor was designed and written by Maxxed AI (AI-generated code, human-reviewed and directed). Please review it before using it on a production site.', 'wordpress-role-auditor' ) . '</p>';
		echo '</section>';
	}

	/**
	 * Draw the Tools > Role Auditor page: the scan button, and - if a cached
	 * report exists - the export button plus the roles and users tables.
	 * Every value is escaped before it is printed.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		// The cached report from the last audit (false if none or expired).
		$data = get_transient( self::key() );
		echo '<div class="wrap wra-wrap"><h1>WordPress Role Auditor</h1><p>Read-only inventory. Sensitive capabilities may be intentional; review every role and account before changing access.</p><form class="wra-panel" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="wra_scan">';
		wp_nonce_field( 'wra_scan' );
		submit_button( 'Build role and user inventory', 'primary', 'submit', false );
		echo '</form>';

		if ( is_array( $data ) ) {
			echo '<section class="wra-panel"><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="wra_export">';
			wp_nonce_field( 'wra_export' );
			submit_button( 'Export CSV', 'secondary', 'submit', false );
			echo '</form><h2>Roles</h2><table class="widefat striped"><thead><tr><th>Role</th><th>Enabled capabilities</th><th>Sensitive capabilities</th></tr></thead><tbody>';
			foreach ( $data['roles'] as $row ) {
				echo '<tr><td>' . esc_html( $row['name'] ) . '<br><code>' . esc_html( $row['slug'] ) . '</code></td><td>' . esc_html( $row['capability_count'] ) . '</td><td>' . esc_html( $row['sensitive'] ?: 'None detected' ) . '</td></tr>';
			}
			echo '</tbody></table><h2>Users</h2>';
			if ( ! empty( $data['truncated'] ) ) {
				echo '<p class="notice notice-warning">The user inventory reached the 500-account safety limit.</p>';
			}
			echo '<table class="widefat striped"><thead><tr><th>Account</th><th>Roles</th><th>Signal</th></tr></thead><tbody>';
			foreach ( $data['users'] as $row ) {
				echo '<tr><td>' . esc_html( $row['login'] ) . '<br>' . esc_html( $row['email'] ) . '</td><td>' . esc_html( $row['roles'] ?: 'None' ) . '</td><td>' . esc_html( $row['signal'] ) . '</td></tr>';
			}
			echo '</tbody></table></section>';
		}

		self::render_about();
		echo '</div>';
	}
}
