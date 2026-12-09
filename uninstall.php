<?php
/**
 * Guarded, non-destructive uninstall for WordPress Role Auditor.
 *
 * WordPress runs this file only when an admin deletes the plugin from the
 * Plugins screen.
 *
 * This plugin is read-only: it never modifies roles, capabilities, or users.
 * Uninstall only removes the plugin's own temporary audit-result cache
 * (WordPress "transients"). It deliberately leaves everything else untouched.
 * Nothing here deletes user, role, or site content.
 *
 * @package WordPressRoleAuditor
 */

// Only run when WordPress itself is uninstalling the plugin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Remove only the per-user audit-result transients this plugin created
// (wra_results_<user id>) and their matching expiry rows. The backslashes
// escape "_" so SQL LIKE treats it as a literal underscore.
$wpdb->query(
	"DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_wra\\_results\\_%' OR option_name LIKE '\\_transient\\_timeout\\_wra\\_results\\_%'"
);
