# Login customisation — hiding “Select Course”

## What users see

On Moodle login with an active tenant, MuTMS renders an **action menu** labelled **“Select Course”** (language string `login_tenant_select`). It is a **tenant switcher**, not a course picker:

- Link back to main site (`?tenant=0`)
- Links to other tenants with `loginshow = 1`

Source: `admin/tool/mutenancy/classes/output/logintenantselector.php`  
Docs: https://docs.mutms.org/mutenancy/management/

## Why hide it for Redpanda?

Redpanda is a **private tenant** (`loginshow = 0`) with dedicated URLs. Users should not switch to the main site or other orgs from the login screen.

## Implementation (two mechanisms)

### 1. Dedicated URL flag

`public/redpanda/login/index.php` sets:

```php
$CFG->tool_mutenancy_hide_login_selector = true;
```

before including core `login/index.php`.

### 2. Private tenant auto-hide (all login URLs)

`public/login/index.php` was patched so that when the current tenant has `loginshow = 0`, the flag is set automatically:

```php
if (mutenancy_is_active() && empty($CFG->tool_mutenancy_hide_login_selector)) {
    $currenttenantid = \tool_mutenancy\local\tenancy::get_current_tenantid();
    if ($currenttenantid) {
        $currenttenant = \tool_mutenancy\local\tenant::fetch($currenttenantid);
        if ($currenttenant && empty($currenttenant->loginshow)) {
            $CFG->tool_mutenancy_hide_login_selector = true;
        }
    }
}
if (mutenancy_is_active() && empty($CFG->tool_mutenancy_hide_login_selector)) {
    // render logintenantselector ...
}
```

**Patch file:** [artifacts/patches/login-index-tenant-selector.patch](../artifacts/patches/login-index-tenant-selector.patch)

### Apply patch after Moodle core upgrade

```bash
cd /var/www/html/moodle
sudo patch -p1 < /path/to/login-index-tenant-selector.patch
# Or manually merge — see patch file
sudo -u www-data php admin/cli/purge_caches.php
```

**Important:** Do **not** wrap the `callback_login_page()` call at the top of `login/index.php` — only the selector **render** block near the bottom should be guarded.

## URL behaviour matrix

| URL | Selector visible? |
|-----|-------------------|
| `/redpanda/login/` | Hidden (explicit flag) |
| `/login/index.php?tenant=redpanda` | Hidden (`loginshow=0`) |
| `/login/index.php` with `TENANT` cookie = Redpanda | Hidden (`loginshow=0`) |
| `/login/index.php` main site (no tenant) | Shown if other `loginshow=1` tenants exist |
| Public tenants with `loginshow=1` | Shown (by design) |

## Login form POST URL

The login form still posts to `https://learn.datacouch.io/login/index.php` (Moodle default). That is normal; only the **entry** URL stays pretty.

## Failed approaches (for maintainers)

| Approach | Result |
|----------|--------|
| `include login/index.php` without `chdir` | Fatal error on `../config.php` |
| CSS-only hide via `css_code()` | Method does not exist in Moodle 5.1 requirements manager |
| Patching `callback_login_page` with hide flag | Broke tenant parameter handling |
