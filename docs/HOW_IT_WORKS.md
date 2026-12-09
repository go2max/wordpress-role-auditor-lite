# How It Works

## File map

```
wordpress-role-auditor/
├── wordpress-role-auditor.php          Plugin header, constants, loads the classes, calls boot()
├── includes/
│   ├── class-wra-rules.php             Pure logic: sensitive capability list + user labels
│   └── class-wordpress-role-auditor.php  Admin page, scan, export, hooks
├── assets/admin.css                    Panel/table styling for our page only
├── uninstall.php                       Removes cached report transients
├── tests/                              RulesTest.php, bootstrap.php, run-plain.php
├── docs/                               Documentation
└── readme.txt                          WordPress.org-format readme
```

## Architecture

Two classes keep a clear split:

- `WRA_Rules` has no WordPress dependencies. It answers: "which watched capabilities does this role have?" (`enabled()`) and "what label does this user get?" (`user_signal()`). Because it is pure, it is unit tested.
- `WordPress_Role_Auditor` talks to WordPress: menu, assets, forms, reading roles and users, caching, CSV, and HTML output.

## Data flow

1. **Scan.** The button posts to `admin-post.php?action=wra_scan` with nonce `wra_scan`. `scan()` checks `manage_options` and the nonce.
2. Roles come from `wp_roles()->roles`. Each role's capability map goes through `WRA_Rules::enabled()`; roles with any match become the "privileged" list.
3. Users come from `get_users()` (limit 500, ordered by ID ascending). For each, `get_userdata()` gives the role slugs, and `WRA_Rules::user_signal()` labels them.
4. The report array (`created`, `roles`, `users`, `truncated`) is saved with `set_transient( 'wra_results_<user id>', ..., HOUR_IN_SECONDS )`.
5. The browser is redirected to `tools.php?page=wordpress-role-auditor`, where `render()` reads the transient and prints tables.
6. **Export.** `export()` (action `wra_export`, nonce `wra_export`) reads the same transient and streams CSV via `php://output`.

## Options, hooks and storage

- **Options:** none.
- **Transient:** `wra_results_<user id>` (1 hour). Removed by `uninstall.php`.
- **Hooks used:** `admin_menu`, `admin_enqueue_scripts`, `admin_post_wra_scan`, `admin_post_wra_export`, and the `plugin_action_links_<basename>` filter.
- **Constants:** `WRA_VERSION`, `WRA_DIR`, `WRA_URL`, `WRA_PLUGIN_BASENAME`. Class constants: `PAGE` and `USER_LIMIT` (500).
- The plugin defines no custom hooks of its own.

## Security

- Capability check (`manage_options`) on the page and on both actions.
- Nonces on both forms (`check_admin_referer`).
- Every printed value goes through `esc_html()` / `esc_url()`.
- No external requests, no writes besides the transient.
