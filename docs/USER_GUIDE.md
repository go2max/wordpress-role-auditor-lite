# User Guide

## Where to find it

**Tools > Role Auditor** in the WordPress admin. There is also a "Settings" link under the plugin's name on the Plugins screen; it opens the same page. Only users with `manage_options` can see it.

## Running an audit

Click **Build role and user inventory**. The plugin reads your roles and up to 500 users, then reloads the page with results. Each administrator has their own cached report, kept for one hour.

## Reading the Roles table

| Column | Meaning |
|---|---|
| Role | Display name and internal slug. |
| Enabled capabilities | How many capabilities the role has switched on. |
| Sensitive capabilities | Which of the nine watched capabilities the role has, or "None detected". |

Watched capabilities: `manage_options`, `edit_users`, `create_users`, `delete_users`, `install_plugins`, `update_plugins`, `delete_plugins`, `update_core`, `unfiltered_html`.

## Reading the Users table

| Signal | Meaning | Suggested action |
|---|---|---|
| `standard` | No sensitive role. | Usually nothing. |
| `privileged` | One role with sensitive capabilities. | Confirm the person still needs it. |
| `multiple-privileged-roles` | Two or more such roles. | Check that overlap is intended. |
| `no-role` | The account has no role. | Often a leftover; consider reviewing it. |

These are prompts for review, not accusations.

## The safety limit

At most 500 users are read per audit (lowest IDs first). If the cap is reached, a warning appears above the table. Accounts beyond the cap are not included.

## Exporting CSV

Click **Export CSV** after an audit. The file has one row per role and one per user, with columns: Record, ID or slug, Name or login, Email or capability count, Roles or sensitive capabilities, Signal. It re-uses the cached report, so if it has expired (after one hour) run a fresh audit first.

Values that a spreadsheet could treat as a formula (starting with `=`, `+`, `-` or `@`) are prefixed with a `'` so they open as plain text.

Remember the CSV contains email addresses.

## Making changes

The plugin cannot change roles. Use the Users screen or a role-management tool, then re-run the audit.
