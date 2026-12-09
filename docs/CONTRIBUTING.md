# Contributing

Thanks for helping! Small, focused changes are easiest to review.

1. Fork and branch.
2. Keep the plugin read-only: it must never change roles, capabilities or users.
3. Put pure logic in `WRA_Rules` and add tests in `tests/RulesTest.php`.
4. Escape all output, check capabilities, and use nonces for any new action.
5. Run `php tests/run-plain.php` (or `vendor/bin/phpunit`) and `php -l` on changed files.
6. Open a pull request describing what and why.

Be kind and assume good intent. By contributing you agree your work is licensed GPL-2.0-or-later.
