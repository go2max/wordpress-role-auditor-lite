<?php
/**
 * Plugin Name:       WordPress Role Auditor
 * Plugin URI:        https://github.com/go2max/wordpress-role-auditor-lite
 * Description:       Build a read-only inventory of roles, sensitive capabilities, and assigned users.
 * Version:           1.2.0
 * Author:            Maxxed AI
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wordpress-role-auditor
 * Requires at least: 6.2
 * Requires PHP:      7.4
 *
 * Designed and written by Maxxed AI (AI-generated code, human-reviewed and directed).
 * Please review the code before using it on a production site.
 *
 * This is the plugin's "front door". WordPress reads the header above to learn
 * the plugin's name and requirements, then runs this file. All we do here is
 * define a few constants and load the two classes that do the real work.
 *
 * @package WordPressRoleAuditor
 */

// Safety net: if someone requests this file directly in a browser (outside
// WordPress), stop immediately.
if ( ! defined( 'ABSPATH' ) ) { exit; }

// The plugin's version. Also used as the CSS "cache buster" so browsers fetch
// fresh styles after an update.
define( 'WRA_VERSION', '1.2.0' );

// Absolute filesystem path to this plugin folder (with trailing slash).
define( 'WRA_DIR', plugin_dir_path( __FILE__ ) );

// Public URL of this plugin folder (with trailing slash), used for assets.
define( 'WRA_URL', plugin_dir_url( __FILE__ ) );

// e.g. "wordpress-role-auditor/wordpress-role-auditor.php" - used to attach
// the quick link on the Plugins screen.
define( 'WRA_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Load the pure rules (no WordPress calls) and then the admin screen/controller.
require_once WRA_DIR . 'includes/class-wra-rules.php';
require_once WRA_DIR . 'includes/class-wordpress-role-auditor.php';

// Hook everything into WordPress.
WordPress_Role_Auditor::boot();
