# Changelog

## 1.2.0
- Fix: CSV export now neutralises spreadsheet formulas (CSV injection) in logins, emails and role names, and uses standard RFC 4180 quoting.
- Fix: a site with exactly 500 users is no longer reported as truncated.
- Roles table shows how many users hold each role; summary line with flagged-account count and report age.
- "Audit complete" notice after a scan; colour-coded signal badges.
- All admin-screen strings are now translatable.
- GitHub Actions CI (PHP lint + PHPUnit on PHP 7.4 to 8.3).

## 1.1.0
- Single, standalone plugin layout (main file, `includes/`, `assets/`).
- Settings/About panel.
- Guarded, non-destructive uninstall.
- Automated tests for the rules engine.
- Heavily documented code and docs.

## 1.0.0
- Initial role, capability and user inventory with CSV export.
