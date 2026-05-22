# Operations and upgrades

## Day-to-day operations file on server

Copy of the runbook lives at:

`/var/www/html/moodle/MUTMS_OPERATIONS.md`

## Future Moodle security updates (MuTMS-aware)

**Do not** run only `git pull` from moodle.org. You must re-apply the MuTMS core patch and upgrade plugins.

### Standard upgrade sequence

```bash
MOODLE=/var/www/html/moodle

# 1. Maintenance + backup
sudo -u www-data php $MOODLE/admin/cli/maintenance.php --enable
/usr/local/bin/moodle_backup.sh   # or manual pg_dump

# 2. Update Moodle core
cd $MOODLE
sudo git fetch origin MOODLE_501_STABLE
sudo git merge origin/MOODLE_501_STABLE

# 3. Re-apply MuTMS patch branch
sudo git fetch mutms-patches patch/mutenancy/MOODLE_501_STABLE:mutms-501-patch
sudo git merge mutms-501-patch -m "Re-merge MuTMS patch after Moodle update"

# 4. Update MuTMS plugins from https://github.com/mutms/mutms/releases
#    (replace each plugin directory or git pull per component)

# 5. Re-apply local customisations
#    - public/login/index.php tenant selector patch (see artifacts/patches/)
#    - public/redpanda/*.php
#    - /etc/nginx/snippets/moodle-tenant-redirects.conf

# 6. Upgrade + caches
sudo -u www-data php $MOODLE/admin/cli/upgrade.php --non-interactive
sudo -u www-data php $MOODLE/admin/cli/purge_caches.php

# 7. Smoke tests (see docs/11-verification-checklist.md)
sudo -u www-data php $MOODLE/admin/cli/maintenance.php --disable
```

Moodle upgrade documentation: https://docs.moodle.org/501/en/Upgrading

MuTMS patch docs: https://docs.mutms.org/mutenancy/git-installation/

## Backups

### Automated script

`/usr/local/bin/moodle_backup.sh` — uses credentials in `/etc/moodle/backup.env` (mode `640`, owner `root:www-data`).

**Never commit** `backup.env` to git.

### Pre-MuTMS backup location

`/var/backups/moodle/pre-mutms-2026-05-22_09-44-04/`

## Git rollback tag

```bash
sudo git -C /var/www/html/moodle checkout pre-mutms-20260522
```

Use only with matching database restore.

## Cache purge

After theme/logo/tenant appearance changes:

```bash
sudo -u www-data php /var/www/html/moodle/admin/cli/purge_caches.php
```

## CLI commands reference

| Task | Command |
|------|---------|
| Maintenance on | `php admin/cli/maintenance.php --enable` |
| Maintenance off | `php admin/cli/maintenance.php --disable` |
| Upgrade | `php admin/cli/upgrade.php --non-interactive` |
| Purge caches | `php admin/cli/purge_caches.php` |
| Schema check | `php admin/cli/check_database_schema.php` |
| Health checks | `php admin/cli/checks.php` |

All as `www-data`, from `/var/www/html/moodle`.

Moodle CLI overview: https://docs.moodle.org/501/en/Administration_via_command_line
