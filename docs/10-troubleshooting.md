# Troubleshooting

## MuTMS patch / upgrade

### `tool_mutenancy requires patch mutenancy-5.1.4-01`

Merge `patch/mutenancy/MOODLE_501_STABLE`; verify `patch/mutenancy.php`.

### Missing dependencies on upgrade

Install `enrol_muprog`, blocks, `customfield_mutrain` — see [02-mutms-installation.md](02-mutms-installation.md).

## Nginx / PHP

### `/redpanda` returns PHP source

Add `location = /redpanda/index.php` with `fastcgi_pass` — [06-nginx-configuration.md](06-nginx-configuration.md).

### `/redpanda/login` shows landing

Separate nginx locations for `/redpanda/` and `/redpanda/login/`.

### `/redpanda` redirects to main login

Guest lost tenant on redirect. Deploy current [index.php](../artifacts/php/redpanda/index.php) (include muhome in same request).

## Login / tenant switch

### `Tenant members cannot switch tenant`

**Cause:** `local_tenantentry` called `switch(0)` on `/redpanda/login/index.php` or muhome.

**Fix:** Redeploy [after_config.php](../artifacts/php/local/tenantentry/classes/callback/after_config.php) — only reset on `/index.php`.

### `Failed opening required '../config.php'`

Use `chdir()` before `require login/index.php` in login wrapper.

### “Select Course” still visible

Re-apply [login-index-tenant-selector.patch](../artifacts/patches/login-index-tenant-selector.patch).

## MuTMS Home

### Tenant menu: “No pages found”

**Cause:** Page in tenant context, not category context.

**Fix:** Move page to Redpanda **category** — [09-editing-landing-and-home-pages.md](09-editing-landing-and-home-pages.md).

### Main site `/` shows Redpanda

**Cause:** Guest-visible page in **system** context, or `TENANT` cookie without reset.

**Fix:** Page in category context with `tenantid`; install `local_tenantentry`.

### Three duplicate home pages

Delete duplicates in Home pages management; keep one **Redpanda Home**.

## Logout

### Still redirects to `https://learn.datacouch.io/`

1. Confirm `auth` = `email,tenantlogout` (or your auth + `tenantlogout`)
2. **Plugins → Authentication** — enable **Tenant logout redirect**
3. **Local plugins → Tenant entry URLs** — enable logout redirect
4. Purge caches

See [13-supporting-plugins.md](13-supporting-plugins.md).

## Rollback

| Symptom | Action |
|---------|--------|
| White screen after patch | Maintenance; `git checkout pre-mutms-*`; restore DB |
| Broken nginx | `nginx -t` before reload |

## References

- https://docs.mutms.org/
- [12-complete-replication-guide.md](12-complete-replication-guide.md)
