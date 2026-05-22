# learn.datacouch.io — MuTMS & Redpanda Documentation

Complete, reproducible documentation for the **2026-05-22** work on [https://learn.datacouch.io](https://learn.datacouch.io): patching Moodle 5.1 with **MuTMS multi-tenancy**, installing the full MuTMS plugin suite, configuring the **Redpanda** tenant, and publishing dedicated public URLs (`/redpanda`, `/redpanda/login`).

This repository is **documentation and deployment artifacts only**. It does not contain the full Moodle codebase, database dumps, or secrets.

## Who this is for

- Engineers replicating the same setup on another server
- Operators maintaining learn.datacouch.io after Moodle or MuTMS upgrades
- Client-facing teams who need the correct Redpanda URLs and admin paths

## Quick links (live site)

| Resource | URL |
|----------|-----|
| Main site | https://learn.datacouch.io |
| Redpanda public landing | https://learn.datacouch.io/redpanda |
| Redpanda login (share with users) | https://learn.datacouch.io/redpanda/login |
| Redpanda tenant appearance (admin) | https://learn.datacouch.io/admin/tool/mutenancy/tenant_appearance.php?id=2 |
| MuTMS tenants admin | https://learn.datacouch.io/admin/tool/mutenancy/index.php |

## Documentation index

| # | Document | Description |
|---|----------|-------------|
| 00 | [Overview & timeline](docs/00-overview-and-timeline.md) | What was done today, outcomes, architecture |
| 01 | [Server environment](docs/01-server-environment.md) | Host, SSH, stack, paths, access |
| 02 | [MuTMS installation](docs/02-mutms-installation.md) | Core patch, plugins, upgrade, errors fixed |
| 03 | [Operations & upgrades](docs/03-operations-and-upgrades.md) | Backups, maintenance, future Moodle updates |
| 04 | [Redpanda tenant](docs/04-redpanda-tenant-configuration.md) | Tenant record, branding, home pages, isolation |
| 05 | [Tenant entry URLs](docs/05-tenant-entry-urls-and-user-journeys.md) | URL map, cookies, journeys |
| 06 | [Nginx configuration](docs/06-nginx-configuration.md) | Pretty URLs, fastcgi, includes |
| 07 | [Custom PHP entry points](docs/07-custom-php-entry-points.md) | `public/redpanda/` scripts (full source) |
| 08 | [Login customisation](docs/08-login-customisation.md) | Hiding “Select Course” tenant switcher |
| 09 | [Editing content](docs/09-editing-landing-and-home-pages.md) | What to edit in PHP vs Moodle UI |
| 10 | [Troubleshooting](docs/10-troubleshooting.md) | Common failures and fixes |
| 11 | [Verification checklist](docs/11-verification-checklist.md) | Step-by-step validation after changes |

## Artifacts (copy to server)

| File | Deploy to |
|------|-----------|
| [artifacts/nginx/moodle-tenant-redirects.conf](artifacts/nginx/moodle-tenant-redirects.conf) | `/etc/nginx/snippets/moodle-tenant-redirects.conf` |
| [artifacts/php/redpanda/index.php](artifacts/php/redpanda/index.php) | `/var/www/html/moodle/public/redpanda/index.php` |
| [artifacts/php/redpanda/login/index.php](artifacts/php/redpanda/login/index.php) | `/var/www/html/moodle/public/redpanda/login/index.php` |
| [artifacts/patches/login-index-tenant-selector.patch](artifacts/patches/login-index-tenant-selector.patch) | Apply to `public/login/index.php` after Moodle core upgrades |

## External references (MuTMS & Moodle)

- MuTMS documentation: https://docs.mutms.org/
- MuTMS multi-tenancy git installation: https://docs.mutms.org/mutenancy/git-installation/
- MuTMS patches repository: https://github.com/mutms/patches
- MuTMS plugins releases: https://github.com/mutms/mutms/releases
- Moodle 5.1 docs: https://docs.moodle.org/501/en/
- Moodle upgrade CLI: https://docs.moodle.org/501/en/Upgrading_via_command_line

## Current production state (snapshot)

| Item | Value |
|------|--------|
| Date of work | 2026-05-22 |
| Moodle | 5.1.4 with patch `mutenancy-5.1.4-01` |
| Code root | `/var/www/html/moodle` |
| Web root | `/var/www/html/moodle/public` |
| Git rollback tag | `pre-mutms-20260522` |
| Pre-change backup dir | `/var/backups/moodle/pre-mutms-2026-05-22_09-44-04/` |
| Redpanda tenant id | `2` |
| Redpanda idnumber | `redpanda` |

## License

Documentation: © DataCouch — internal operations use.  
MuTMS and Moodle are GPL; follow their respective licenses when deploying code.
