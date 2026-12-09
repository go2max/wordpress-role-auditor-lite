# Installation

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer
- An account with the `manage_options` capability (normally an Administrator)

## Option 1: Upload a ZIP

1. Zip the plugin folder so the zip contains a single `wordpress-role-auditor/` directory.
2. In WordPress go to **Plugins > Add New > Upload Plugin**, choose the zip, and click **Install Now**.
3. Click **Activate**.

## Option 2: Copy the folder

1. Copy the `wordpress-role-auditor` folder into `wp-content/plugins/` (via SFTP or your host's file manager).
2. Go to **Plugins** and click **Activate** under WordPress Role Auditor.

## First run

Open **Tools > Role Auditor** and click **Build role and user inventory**.

## Updating

Replace the plugin folder with the newer version. There are no settings or database tables to migrate.

## Uninstalling

Deactivate, then delete the plugin from the Plugins screen. Uninstall removes only the temporary cached reports (transients named `wra_results_*`). Roles, capabilities and users are never touched.

## Trying it safely

If you can, test on a staging copy of your site first.
