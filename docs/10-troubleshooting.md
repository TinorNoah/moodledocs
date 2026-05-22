# Troubleshooting

## MuTMS patch / upgrade

### `tool_mutenancy requires patch mutenancy-5.1.4-01`

**Cause:** Plugin v5.1.4 installed but core patch still at 5.1.3 level.

**Fix:** Merge `mutms-patches` branch `patch/mutenancy/MOODLE_501_STABLE`. Verify `patch/mutenancy.php` shows `mutenancy-5.1.4-01`.

### Upgrade stops: missing dependencies (`enrol_muprog`, blocks, `customfield_mutrain`)

**Cause:** Full MuTMS suite requires dependency plugins.

**Fix:** Install repos listed in [02-mutms-installation.md](02-mutms-installation.md) §4c, then re-run `upgrade.php`.

### `detected dubious ownership in repository`

```bash
sudo git config --global --add safe.directory /var/www/html/moodle
```

## Nginx / PHP

### `/redpanda` returns PHP source or download

**Cause:** PHP not passed to FPM for custom path.

**Fix:** Use explicit `location = /redpanda/index.php` with `fastcgi_pass` (see [06-nginx-configuration.md](06-nginx-configuration.md)).

### `/redpanda/login` shows landing page instead of login

**Cause:** Over-broad `location ^~ /redpanda/` rewriting all paths to landing `index.php`.

**Fix:** Separate locations for `/redpanda/` and `/redpanda/login/` (current snippet in artifacts).

### Cloudflare shows old page but origin is correct

```bash
ssh dcmoodle 'curl -skI https://127.0.0.1/redpanda/ -H "Host: learn.datacouch.io"'
```

Purge Cloudflare cache for `/redpanda` and `/redpanda/login` if needed.

## Redpanda login wrapper

### `Failed opening required '../config.php'`

**Cause:** Including `login/index.php` without changing working directory.

**Fix:** Use `chdir($logindir)` before `require`, as in [artifacts/php/redpanda/login/index.php](../artifacts/php/redpanda/login/index.php).

### `Call to undefined method ...::css_code()`

**Cause:** Attempted inline CSS via non-existent API.

**Fix:** Use `$CFG->tool_mutenancy_hide_login_selector` patch, not CSS hack.

## Tenant selector (“Select Course”)

### Visible on `/login/index.php` but not `/redpanda/login`

**Cause:** Hide flag only set on dedicated wrapper; user has `TENANT` cookie.

**Fix:** Ensure [login-index-tenant-selector.patch](../artifacts/patches/login-index-tenant-selector.patch) is applied for `loginshow=0` tenants.

### Selector broke after Moodle update

**Cause:** `login/index.php` overwritten by upstream.

**Fix:** Re-apply patch from `artifacts/patches/`.

## Tenant / content

### `invalidtenant` on `/redpanda`

**Cause:** No tenant with idnumber `redpanda` or tenant archived.

**Fix:** Recreate tenant in MuTMS admin; match idnumber in PHP files.

### Guest muhome landing empty

**Cause:** HTML blocks not visible to guest role in content region.

**Workaround:** Use PHP landing (`public/redpanda/index.php`) — current production approach.

## Database / backup

### `pg_dump` permission denied during backup

Run backup as user with DB access; store credentials only in `/etc/moodle/backup.env` (mode 640).

## Rollback

| Symptom | Action |
|---------|--------|
| Site white screen after patch | Maintenance on; checkout `pre-mutms-20260522`; restore DB |
| MuTMS plugins incompatible | Pin plugin tags from known-good release on GitHub |
| Partial nginx break | `sudo nginx -t` before reload; keep backup of snippet |

## Getting help

| Resource | Link |
|----------|------|
| MuTMS docs | https://docs.mutms.org/ |
| MuTMS GitHub issues | https://github.com/mutms/mutms/issues |
| Moodle docs | https://docs.moodle.org/501/en/ |
| This deployment | Open issue on moodledocs GitHub repo |
