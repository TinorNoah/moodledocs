# MuTMS installation (complete procedure)

This document reproduces the **2026-05-22** installation on learn.datacouch.io. Read [01-server-environment.md](01-server-environment.md) first.

## Prerequisites

| Requirement | Detail |
|-------------|--------|
| Moodle version | 5.1.x stable (`MOODLE_501_STABLE`) |
| PHP | 8.1+ (server uses 8.3) |
| Database | PostgreSQL or MariaDB (production uses PostgreSQL) |
| Shell access | sudo on app server |
| Maintenance window | Site will be in maintenance mode during upgrade |

Official MuTMS install guide: https://docs.mutms.org/mutenancy/git-installation/

## Step 1 — Pre-flight checks

```bash
ssh dcmoodle
cd /var/www/html/moodle
sudo git config --global --add safe.directory /var/www/html/moodle
sudo git -C /var/www/html/moodle status -sb
sudo -u www-data php admin/cli/checks.php
grep -E 'release|version' /var/www/html/moodle/version.php | head -5
```

Record the current commit hash for rollback.

## Step 2 — Backup and maintenance

### 2a. Git tag (code rollback point)

```bash
cd /var/www/html/moodle
sudo git tag -f pre-mutms-$(date +%Y%m%d)
sudo git rev-parse pre-mutms-$(date +%Y%m%d)
```

### 2b. Database and moodledata backup

Use your existing backup script or manual `pg_dump`. A backup folder was created at:

`/var/backups/moodle/pre-mutms-2026-05-22_09-44-04/`

Example manual PostgreSQL backup (adjust credentials from `config.php` — **do not store passwords in git**):

```bash
MOODLE=/var/www/html/moodle
DBNAME=$(sudo grep dbname $MOODLE/config.php | head -1 | sed "s/.*'\([^']*\)'.*/\1/")
DBUSER=$(sudo grep dbuser $MOODLE/config.php | head -1 | sed "s/.*'\([^']*\)'.*/\1/")
BACKUP_DIR="/var/backups/moodle/pre-mutms-$(date +%F_%H-%M-%S)"
sudo mkdir -p "$BACKUP_DIR"
sudo pg_dump -h localhost -U "$DBUSER" -Fc "$DBNAME" -f "$BACKUP_DIR/moodle-db.dump"
# moodledata: tar archive of $CFG->dataroot
```

Moodle backup docs: https://docs.moodle.org/501/en/Site_backup

### 2c. Enable maintenance mode

```bash
sudo -u www-data php /var/www/html/moodle/admin/cli/maintenance.php --enable
```

## Step 3 — Add MuTMS patches remote and merge core patch

```bash
cd /var/www/html/moodle

# Add remote once
if ! sudo git remote | grep -q mutms-patches; then
  sudo git remote add mutms-patches https://github.com/mutms/patches.git
fi

sudo git fetch mutms-patches patch/mutenancy/MOODLE_501_STABLE:mutms-501-patch

# Merge patch branch (expect merge commit)
sudo git merge mutms-501-patch -m "Merge MuTMS patch MOODLE_501_STABLE (mutenancy-5.1.4-01)"
```

Verify patch metadata:

```bash
cat /var/www/html/moodle/patch/mutenancy.php
# Should show release => mutenancy-5.1.4-01
```

Verify core files exist:

```bash
test -f /var/www/html/moodle/public/lib/mutenancylib.php && echo OK
test -f /var/www/html/moodle/public/lib/classes/context/tenant.php && echo OK
```

Patches repository: https://github.com/mutms/patches

### Version mismatch error (troubleshooting)

If `upgrade.php` reports that `tool_mutenancy` requires a newer patch:

> Plugin tool_mutenancy requires patch mutenancy-5.1.4-01

**Fix:** merge `patch/mutenancy/MOODLE_501_STABLE` (not only `mutenancy-5.1.3-02`). See [10-troubleshooting.md](10-troubleshooting.md).

## Step 4 — Install MuTMS plugins

Plugins are published at https://github.com/mutms/mutms/releases (release family **MuTMS-5.1.4-01** / tags like **v5.1.4.01** on individual repos).

### 4a. Admin tools (`public/admin/tool/`)

Clone each repo at the correct tag, remove `.git`, set ownership to `www-data`:

| GitHub repo | Install path | Tag used (2026-05-22) |
|-------------|--------------|------------------------|
| moodle-tool_mulib | `public/admin/tool/mulib` | v5.1.4.01 |
| moodle-tool_mutenancy | `public/admin/tool/mutenancy` | v5.1.4.01 |
| moodle-tool_muprog | `public/admin/tool/muprog` | v5.1.4.01 |
| moodle-tool_mucertify | `public/admin/tool/mucertify` | v5.1.4.01 |
| moodle-tool_mutrain | `public/admin/tool/mutrain` | v5.1.4.01 |
| moodle-tool_murelation | `public/admin/tool/murelation` | v5.1.4.01 |
| moodle-tool_muhome | `public/admin/tool/muhome` | v5.1.4.01 |
| moodle-tool_mupwned | `public/admin/tool/mupwned` | v5.1.4.01 |
| moodle-tool_musudo | `public/admin/tool/musudo` | v5.1.4.01 |
| moodle-tool_muloginas | `public/admin/tool/muloginas` | v5.1.4.01 |
| moodle-tool_multilangupgrade | `public/admin/tool/multilangupgrade` | v5.1.4.01 |

Example clone helper:

```bash
MOODLE=/var/www/html/moodle
TAG=v5.1.4.01
REPO=moodle-tool_mutenancy
DEST=public/admin/tool/mutenancy

sudo git clone --depth 1 -b "$TAG" "https://github.com/mutms/${REPO}.git" "$MOODLE/$DEST"
sudo rm -rf "$MOODLE/$DEST/.git"
sudo chown -R www-data:www-data "$MOODLE/$DEST"
```

### 4b. Activity module

| Repo | Path |
|------|------|
| moodle-mod_mubook | `public/mod/mubook` |

### 4c. Required dependencies (install **before** upgrade)

These were missing on first upgrade attempt and blocked `tool_muprog` / `tool_mucertify`:

| Repo | Path | Tag used |
|------|------|----------|
| moodle-enrol_muprog | `public/enrol/muprog` | v5.0.7.01 |
| moodle-block_muprog_my | `public/blocks/muprog_my` | v5.0.7.01 |
| moodle-block_muprogmyoverview | `public/blocks/muprogmyoverview` | v5.0.7.01 |
| moodle-block_mucertify_my | `public/blocks/mucertify_my` | v5.0.7.01 |
| moodle-customfield_mutrain | `public/customfield/field/mutrain` | v5.0.7.01 |

```bash
# Example batch on server
TAG=v5.0.7.01
clone_plugin() {
  local repo=$1 dest=$2
  sudo git clone --depth 1 -b "$TAG" "https://github.com/mutms/${repo}.git" "/var/www/html/moodle/${dest}"
  sudo rm -rf "/var/www/html/moodle/${dest}/.git"
  sudo chown -R www-data:www-data "/var/www/html/moodle/${dest}"
}
clone_plugin moodle-enrol_muprog public/enrol/muprog
clone_plugin moodle-block_muprog_my public/blocks/muprog_my
clone_plugin moodle-block_muprogmyoverview public/blocks/muprogmyoverview
clone_plugin moodle-block_mucertify_my public/blocks/mucertify_my
clone_plugin moodle-customfield_mutrain public/customfield/field/mutrain
```

## Step 5 — Run Moodle upgrade

```bash
sudo -u www-data php /var/www/html/moodle/admin/cli/upgrade.php --non-interactive
sudo -u www-data php /var/www/html/moodle/admin/cli/purge_caches.php
sudo -u www-data php /var/www/html/moodle/admin/cli/check_database_schema.php
sudo -u www-data php /var/www/html/moodle/admin/cli/maintenance.php --disable
```

Upgrade CLI documentation: https://docs.moodle.org/501/en/Upgrading_via_command_line

## Step 6 — Post-install verification

```bash
cat /var/www/html/moodle/patch/mutenancy.php
ls /var/www/html/moodle/public/admin/tool/ | grep '^mu'
curl -sI https://learn.datacouch.io/ | head -5
```

In the browser (site admin):

1. **Site administration → Plugins → Plugins overview** — confirm no MuTMS plugins show as “missing dependencies”
2. **Site administration → Multi-tenancy** (tool_mutenancy) — UI loads
3. Create a test tenant, confirm login URL `?tenant=test` works

MuTMS management docs: https://docs.mutms.org/mutenancy/management/

## Installed plugin list (production snapshot)

**Admin tools:** mulib, mutenancy, muprog, mucertify, mutrain, murelation, muhome, mupwned, musudo, muloginas, multilangupgrade  

**Enrol:** muprog  

**Blocks:** muprog_my, muprogmyoverview, mucertify_my  

**Custom field:** mutrain  

**Module:** mubook  

## Rollback procedure (emergency)

1. Enable maintenance mode  
2. Restore database + moodledata from backup  
3. Reset code: `sudo git checkout pre-mutms-20260522` (or your tag)  
4. Remove `public/admin/tool/mu*` plugins if needed  
5. `sudo -u www-data php admin/cli/upgrade.php`  
6. Disable maintenance  

Only perform rollback with a verified DB dump.
