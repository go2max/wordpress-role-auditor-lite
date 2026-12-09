# Manual test checklist

A hands-on checklist for trying **WordPress Role Auditor** on a real WordPress site before you rely on it. The automated tests cover the plugin's logic; this list covers what they can't: activation, the admin screens, saving, exporting and uninstalling.

> Use a throwaway site (LocalWP, Docker, or a staging copy), never a live one. Tick each box as you go and note anything odd.

**Environment:** WordPress ______  PHP ______  Theme ______  Date ______

## 1. Install and activate
- [ ] Copy the plugin folder into `wp-content/plugins/` (or upload the ZIP) and activate it.
- [ ] Activation shows no PHP warnings or notices (turn on `WP_DEBUG` and check `wp-content/debug.log`).
- [ ] The plugin appears in the Plugins list with the right name, version and author.
- [ ] Activating a second time, or alongside other plugins, causes no errors.

## 2. Menu and permissions
- [ ] Find the plugin's screen (under **Tools** or its own menu entry) as an administrator.
- [ ] Log in as a user *without* the required capability: the screen is hidden and a direct link is refused.

## 3. Main workflow
- [ ] Run the audit. Every role on the site is listed (compare with **Users → Add New → Role** dropdown).
- [ ] Sensitive capabilities (for example `manage_options`, `edit_users`, `install_plugins`) are flagged on the right roles.
- [ ] Create a custom role or give Editor an extra capability, re-run, and confirm the change shows up.
- [ ] Each role's assigned users match the **Users** screen counts.

## 4. Export
- [ ] Export the CSV; open it in a spreadsheet. Columns line up and nothing is cut off.
- [ ] A user name starting with `=` or `+` is exported as plain text, not as a formula.

## 5. Edge cases
- [ ] On a site with more than 500 users, the report says it was capped and doesn't hang.
- [ ] A role with zero users and a role with zero capabilities both display cleanly.
- [ ] Running the audit twice quickly gives the same result (cached results are fine).

## 6. Uninstall
- [ ] Deactivate, then delete the plugin from the Plugins screen.
- [ ] No errors appear. Plugin options, if any, are removed:
  - [ ] Check **Tools → Site Health → Info** or the `wp_options` table for leftover `wra_` entries.
- [ ] Your own content (posts, pages, media, users) is untouched.

## 7. Accessibility and security quick pass
- [ ] You can reach every control with the keyboard alone, and the focus outline is visible.
- [ ] Every form field has a label, and messages are readable without relying on colour.
- [ ] Forms use nonces: submitting a saved form after logging out is rejected.
- [ ] Odd input (`<script>alert(1)</script>`, very long text, emoji) is shown as plain text, never run.

## Results
| Section | Pass / Fail | Notes |
|---|---|---|
| Install | | |
| Permissions | | |
| Workflow | | |
| Export | | |
| Edge cases | | |
| Uninstall | | |
| Accessibility / security | | |

Found a bug? Open an issue and include your WordPress and PHP versions, the steps, and what you expected.

---
*Written by Maxxed AI. The plugin and these docs are AI-generated, so please check results yourself.*
