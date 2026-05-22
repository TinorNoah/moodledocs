# Complete replication guide (step-by-step)

Use this document as the **single checklist** to reproduce the full **learn.datacouch.io** MuTMS + Redpanda setup on a fresh Moodle 5.1 server. Work through every section in order; do not skip prerequisites.

**Estimated time:** 4–8 hours (first time), excluding DNS/TLS.

## Prerequisites

| Requirement | Notes |
|-------------|--------|
| Moodle **5.1.x** installed | Branch `501`, web root `public/` |
| SSH access | Example alias: `dcmoodle` |
| MuTMS license / access | Patches + plugins from https://github.com/mutms/ |
| PostgreSQL + PHP 8.3 + Nginx | See [01-server-environment.md](01-server-environment.md) |
| Git on server | For patch merge and rollback tag |

## Phase 0 — Backup and tag

```bash
ssh dcmoodle
cd /var/www/html/moodle
sudo -u www-data git tag pre-mutms-$(date +%Y%m%d)
# Optional: DB + moodledata backup — see 03-operations-and-upgrades.md
sudo -u www-data php admin/cli/maintenance.php --enable
```

- [ ] Git tag created  
- [ ] Maintenance mode on  

## Phase 1 — MuTMS core patch and plugins

Follow [02-mutms-installation.md](02-mutms-installation.md) in full:

1. Add remote `mutms-patches`, merge `patch/mutenancy/MOODLE_501_STABLE`
2. Verify `patch/mutenancy.php` shows **`mutenancy-5.1.4-01`**
3. Clone/install full MuTMS plugin suite + dependencies (`enrol_muprog`, blocks, `customfield_mutrain`, …)
4. Run `sudo -u www-data php admin/cli/upgrade.php --non-interactive`
5. Purge caches; smoke-test `/` and `/login/index.php`

- [ ] Upgrade completes with no errors  
- [ ] `tool_mutenancy` active in admin  

## Phase 2 — Redpanda tenant (Moodle UI)

Follow [04-redpanda-tenant-configuration.md](04-redpanda-tenant-configuration.md):

1. **Site administration → Multi-tenancy → Add tenant**
2. **Name:** Redpanda | **idnumber:** `redpanda` (lowercase, no spaces)
3. **loginshow:** `0` (private — dedicated URLs only)
4. **Appearance:** site name **Redpanda Learning**, brand colour `#E65235`, upload logo
5. Create test member user in tenant cohort (e.g. `testuser`)

- [ ] Tenant idnumber is exactly `redpanda`  
- [ ] `loginshow = 0`  
- [ ] Appearance saved  

## Phase 3 — MuTMS Home page (one page only)

Follow [09-editing-landing-and-home-pages.md](09-editing-landing-and-home-pages.md):

1. **Site administration → Plugins → Custom home pages** — enable **tool_muhome**, enable **Replace Home menu**
2. Create **one** home page named **Redpanda Home** scoped to the **Redpanda course category** (not system context, not tenant context)
3. Settings:
   - **Guest visible:** Yes (public `/redpanda` for anonymous users)
   - **Visible to all users:** No
   - **Cohort visibility:** Redpanda tenant cohort(s)
   - **Replace Home menu:** Yes
   - **Priority:** 100
4. Delete any duplicate pages (`Redpanda Landing`, extra `home` copies)
5. Add HTML block in **content** region; link Sign in to `/redpanda/login`

**Verify tenant menu:** **Tenant management → Redpanda → Home pages management** must list **Redpanda Home** (not “No pages found”). If empty, page is in wrong context — move to **category context** (see troubleshooting).

- [ ] Exactly **one** home page: **Redpanda Home**  
- [ ] Page visible under **Tenant management → Redpanda → Home pages management**  
- [ ] Guest visible enabled  

## Phase 4 — Nginx pretty URLs

Follow [06-nginx-configuration.md](06-nginx-configuration.md):

```bash
scp artifacts/nginx/moodle-tenant-redirects.conf dcmoodle:/tmp/
ssh dcmoodle 'sudo cp /tmp/moodle-tenant-redirects.conf /etc/nginx/snippets/moodle-tenant-redirects.conf'
# Ensure server block includes: include snippets/moodle-tenant-redirects.conf;
ssh dcmoodle 'sudo nginx -t && sudo systemctl reload nginx'
```

- [ ] `/redpanda` → `/redpanda/`  
- [ ] `/redpanda/login` → `/redpanda/login/` (separate from landing)  

## Phase 5 — Custom PHP entry points

Deploy Redpanda scripts:

```bash
ssh dcmoodle 'sudo mkdir -p /var/www/html/moodle/public/redpanda/login'
scp artifacts/php/redpanda/index.php dcmoodle:/tmp/redpanda-index.php
scp artifacts/php/redpanda/login/index.php dcmoodle:/tmp/redpanda-login-index.php
ssh dcmoodle 'sudo cp /tmp/redpanda-index.php /var/www/html/moodle/public/redpanda/index.php'
ssh dcmoodle 'sudo cp /tmp/redpanda-login-index.php /var/www/html/moodle/public/redpanda/login/index.php'
ssh dcmoodle 'sudo chown -R www-data:www-data /var/www/html/moodle/public/redpanda'
ssh dcmoodle 'php -l /var/www/html/moodle/public/redpanda/index.php && php -l /var/www/html/moodle/public/redpanda/login/index.php'
```

Behaviour summary ([07-custom-php-entry-points.md](07-custom-php-entry-points.md)):

| URL | Behaviour |
|-----|-----------|
| `/redpanda/` | Switch tenant; guests **include** muhome in same request; logged-in → redirect muhome |
| `/redpanda/login/` | Switch tenant; hide selector; default wantsurl → Redpanda Home |

- [ ] PHP syntax OK  
- [ ] Guest `/redpanda/` shows **Redpanda Learning** (not main login)  

## Phase 6 — Login selector patch

Follow [08-login-customisation.md](08-login-customisation.md):

```bash
cd /var/www/html/moodle
sudo patch -p1 < /path/to/moodledocs/artifacts/patches/login-index-tenant-selector.patch
sudo -u www-data php admin/cli/purge_caches.php
```

- [ ] No “Select Course” on `/redpanda/login/`  
- [ ] No “Select Course” on `/login/index.php?tenant=redpanda`  

## Phase 7 — Supporting plugins (main site + logout)

Follow [13-supporting-plugins.md](13-supporting-plugins.md):

### 7a — `local_tenantentry`

```bash
scp -r artifacts/php/local/tenantentry dcmoodle:/tmp/
ssh dcmoodle 'sudo cp -r /tmp/tenantentry /var/www/html/moodle/public/local/ && sudo chown -R www-data:www-data /var/www/html/moodle/public/local/tenantentry'
```

### 7b — `auth_tenantlogout`

```bash
scp -r artifacts/php/auth/tenantlogout dcmoodle:/tmp/
ssh dcmoodle 'sudo cp -r /tmp/tenantlogout /var/www/html/moodle/public/auth/ && sudo chown -R www-data:www-data /var/www/html/moodle/public/auth/tenantlogout'
```

### 7c — Upgrade and enable auth

```bash
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/upgrade.php --non-interactive'
ssh dcmoodle 'sudo -u www-data php -r "
define(\"CLI_SCRIPT\", true);
require(\"/var/www/html/moodle/config.php\");
set_config(\"auth\", \"email,tenantlogout\");
echo get_config(\"core\", \"auth\");
"'
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/purge_caches.php'
```

**Site administration → Plugins → Local plugins → Tenant entry URLs**

- Enable **Redirect to tenant public page after logout**

- [ ] `auth` config includes `tenantlogout`  
- [ ] Logout from Redpanda user → `https://learn.datacouch.io/redpanda/`  

## Phase 8 — Disable maintenance and verify

```bash
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/maintenance.php --disable'
```

Run full [11-verification-checklist.md](11-verification-checklist.md).

- [ ] All checklist items pass  
- [ ] Sign-off recorded  

## Phase 9 — Server-side cheat sheets (optional)

Copy to Moodle root for on-server operators:

```bash
scp docs/12-complete-replication-guide.md dcmoodle:/tmp/  # or maintain TENANT_ENTRY_POINTS.md on server
```

## Artifact deploy map (quick reference)

| Repo path | Server path |
|-----------|-------------|
| `artifacts/nginx/moodle-tenant-redirects.conf` | `/etc/nginx/snippets/moodle-tenant-redirects.conf` |
| `artifacts/php/redpanda/index.php` | `public/redpanda/index.php` |
| `artifacts/php/redpanda/login/index.php` | `public/redpanda/login/index.php` |
| `artifacts/php/local/tenantentry/` | `public/local/tenantentry/` |
| `artifacts/php/auth/tenantlogout/` | `public/auth/tenantlogout/` |
| `artifacts/patches/login-index-tenant-selector.patch` | Apply to `public/login/index.php` |

## Adding a second tenant (e.g. `acme`)

1. Create tenant idnumber `acme` in MuTMS UI  
2. One muhome page in **acme category context**  
3. Copy `public/redpanda/` → `public/acme/`, replace strings  
4. Duplicate nginx locations in snippet  
5. Logout redirect uses `/acme/` automatically via idnumber  

## Rollback

```bash
cd /var/www/html/moodle
sudo -u www-data git checkout pre-mutms-YYYYMMDD
# Restore DB from backup if schema changed
sudo -u www-data php admin/cli/upgrade.php --non-interactive
```

See [03-operations-and-upgrades.md](03-operations-and-upgrades.md) and [10-troubleshooting.md](10-troubleshooting.md).
