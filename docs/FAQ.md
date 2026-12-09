# FAQ

**Does it change roles, capabilities or users?** No. It is read-only.

**Where are results stored?** In a per-admin transient that expires after one hour. Nothing permanent.

**Is any data sent elsewhere?** No. The plugin makes no external requests.

**Why only 500 users?** A safety limit so large sites cannot run out of memory or time. The page warns when it is reached.

**Why is Administrator flagged?** Administrators legitimately have sensitive capabilities. The flag marks what to review, not what is wrong.

**What does `no-role` mean?** The account has no WordPress role assigned.

**Who can use it?** Users with `manage_options`.

**Can I change which capabilities are watched?** Not from the UI. Edit `WRA_Rules::sensitive()` in `includes/class-wra-rules.php`.

**Does it work on multisite?** It has not been specifically designed or tested for multisite.

**Can I trust AI-written code?** Review it first. See the About section in the README.

**The export says to run a fresh audit.** The cached report expired or was never built. Click **Build role and user inventory** again.
