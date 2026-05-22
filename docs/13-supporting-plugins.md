# Supporting plugins (local_tenantentry + auth_tenantlogout)

MuTMS does not provide admin settings for:

- Resetting the main site home when a user visits `/` after browsing a tenant
- Redirecting to the tenant public page after logout

Two small plugins in this repo implement that behaviour.

## 1. local_tenantentry

**Component:** `local_tenantentry`  
**Artifacts:** [artifacts/php/local/tenantentry/](../artifacts/php/local/tenantentry/)

### What it does

| Feature | When | Behaviour |
|---------|------|-----------|
| Main site home reset | User opens `https://yoursite/` (`SCRIPT_NAME === /index.php`) without `?tenant=` | Calls `tenancy::switch(0)` so main Datacouch home is not replaced by Redpanda muhome |
| Logout tenant capture | User hits `/login/logout.php` | Stores active tenant id (backup path for logout redirect) |

**Important:** The main-site reset runs **only** on `/index.php`, not on `/redpanda/index.php`, muhome, or login scripts. A broader match caused “Tenant members cannot switch tenant” errors for logged-in users.

### Install

```bash
scp -r artifacts/php/local/tenantentry dcmoodle:/tmp/
ssh dcmoodle 'sudo cp -r /tmp/tenantentry /var/www/html/moodle/public/local/ && sudo chown -R www-data:www-data /var/www/html/moodle/public/local/tenantentry'
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/upgrade.php --non-interactive'
```

### Moodle admin settings

**Site administration → Plugins → Local plugins → Tenant entry URLs**

| Setting | Default | Description |
|---------|---------|-------------|
| Redirect to tenant public page after logout | Enabled | Works with `auth_tenantlogout` (required for redirect to take effect) |

### Files

| File | Role |
|------|------|
| `classes/callback/after_config.php` | Main-site reset + logout capture |
| `classes/local/logout_redirect.php` | Tenant → URL helper |
| `classes/observer.php` | `user_loggedout` observer (backup) |
| `db/hooks.php` | Registers `after_config` hook |
| `db/events.php` | Registers logout observer |

---

## 2. auth_tenantlogout

**Component:** `auth_tenantlogout`  
**Artifacts:** [artifacts/php/auth/tenantlogout/](../artifacts/php/auth/tenantlogout/)

### What it does

Implements Moodle’s **`logoutpage_hook()`** (supported API). After logout:

- Reads current tenant (session) or user’s home tenant (`context_user.tenantid`)
- Redirects to `https://yoursite/{idnumber}/` (e.g. `/redpanda/`)

Does **not** authenticate users (`user_login` always returns false).

### Install

```bash
scp -r artifacts/php/auth/tenantlogout dcmoodle:/tmp/
ssh dcmoodle 'sudo cp -r /tmp/tenantlogout /var/www/html/moodle/public/auth/ && sudo chown -R www-data:www-data /var/www/html/moodle/public/auth/tenantlogout'
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/upgrade.php --non-interactive'
```

### Enable in auth stack

**Site administration → Plugins → Authentication → Manage authentication**

Ensure **Tenant logout redirect** is enabled and listed **after** your real auth method (e.g. Email):

```
email,tenantlogout
```

CLI:

```bash
ssh dcmoodle 'sudo -u www-data php -r "
define(\"CLI_SCRIPT\", true);
require(\"/var/www/html/moodle/config.php\");
set_config(\"auth\", \"email,tenantlogout\");
"'
```

### Dependency

Respects `local_tenantentry` setting `logoutredirect`. If disabled, logout goes to main site `/`.

---

## Logout flow (end-to-end)

```mermaid
sequenceDiagram
    participant U as User
    participant L as login/logout.php
    participant A as auth_tenantlogout
    participant M as MuTMS tenancy
    participant P as /redpanda/

    U->>L: Log out (sesskey)
    L->>A: logoutpage_hook()
    A->>M: get_current_tenantid / user tenant
    A->>L: redirect = /redpanda/
    L->>M: require_logout()
    L->>P: HTTP 303 to public page
```

---

## Troubleshooting

| Symptom | Fix |
|---------|-----|
| Logout still goes to `/` | Confirm `auth` includes `tenantlogout`; purge caches; check **Redirect to tenant public page after logout** is enabled |
| “Tenant members cannot switch tenant” on login | `local_tenantentry` must only reset tenant on `/index.php` — redeploy [after_config.php](../artifacts/php/local/tenantentry/classes/callback/after_config.php) |
| Main site shows Redpanda home | Visit `/` once; plugin should `switch(0)`; purge muhome cache |

---

## Uninstall

1. Set `auth` back to `email` only  
2. Remove plugin directories  
3. Run upgrade  
4. Optional: delete `mdl_config_plugins` rows for `local_tenantentry`
