# learn.datacouch.io — MuTMS & Redpanda Documentation

Complete, reproducible documentation for **learn.datacouch.io**: Moodle 5.1 + **MuTMS multi-tenancy**, the **Redpanda** tenant, public URLs (`/redpanda`, `/redpanda/login`), supporting plugins, and operations.

This repository is **documentation and deployment artifacts only** (not the full Moodle tree, DB dumps, or secrets).

## Start here

| Audience | Document |
|----------|----------|
| **Replicate entire setup** | **[12 — Complete replication guide](docs/12-complete-replication-guide.md)** (step-by-step, nothing omitted) |
| Operators / upgrades | [03 — Operations & upgrades](docs/03-operations-and-upgrades.md) |
| After any change | [11 — Verification checklist](docs/11-verification-checklist.md) |

## Quick links (live site)

| Resource | URL |
|----------|-----|
| Main site | https://learn.datacouch.io |
| Redpanda public page | https://learn.datacouch.io/redpanda |
| Redpanda login (share with users) | https://learn.datacouch.io/redpanda/login |
| Redpanda tenant appearance | https://learn.datacouch.io/admin/tool/mutenancy/tenant_appearance.php?id=2 |
| Redpanda home pages (tenant menu) | Tenant management → Redpanda → Home pages management |
| MuTMS tenants admin | https://learn.datacouch.io/admin/tool/mutenancy/index.php |

## Documentation index

| # | Document | Description |
|---|----------|-------------|
| 00 | [Overview & timeline](docs/00-overview-and-timeline.md) | Architecture, phases, outcomes |
| 01 | [Server environment](docs/01-server-environment.md) | Host, SSH, stack, paths |
| 02 | [MuTMS installation](docs/02-mutms-installation.md) | Core patch, plugins, upgrade |
| 03 | [Operations & upgrades](docs/03-operations-and-upgrades.md) | Backups, maintenance, Moodle updates |
| 04 | [Redpanda tenant](docs/04-redpanda-tenant-configuration.md) | Tenant record, branding, home page |
| 05 | [Tenant entry URLs](docs/05-tenant-entry-urls-and-user-journeys.md) | URL map, cookies, journeys, logout |
| 06 | [Nginx configuration](docs/06-nginx-configuration.md) | Pretty URLs, fastcgi |
| 07 | [Custom PHP entry points](docs/07-custom-php-entry-points.md) | `public/redpanda/` scripts |
| 08 | [Login customisation](docs/08-login-customisation.md) | Hide “Select Course” switcher |
| 09 | [Editing content](docs/09-editing-landing-and-home-pages.md) | Muhome, category context, admin paths |
| 10 | [Troubleshooting](docs/10-troubleshooting.md) | Common failures and fixes |
| 11 | [Verification checklist](docs/11-verification-checklist.md) | Validation after changes |
| 12 | **[Complete replication guide](docs/12-complete-replication-guide.md)** | **Full install checklist** |
| 13 | [Supporting plugins](docs/13-supporting-plugins.md) | `local_tenantentry`, `auth_tenantlogout` |

## Artifacts (deploy to server)

| Artifact | Deploy to |
|----------|-----------|
| [artifacts/nginx/moodle-tenant-redirects.conf](artifacts/nginx/moodle-tenant-redirects.conf) | `/etc/nginx/snippets/moodle-tenant-redirects.conf` |
| [artifacts/php/redpanda/index.php](artifacts/php/redpanda/index.php) | `public/redpanda/index.php` |
| [artifacts/php/redpanda/guest_landing.php](artifacts/php/redpanda/guest_landing.php) | `public/redpanda/guest_landing.php` |
| [artifacts/php/redpanda/login/index.php](artifacts/php/redpanda/login/index.php) | `public/redpanda/login/index.php` |
| [artifacts/php/local/tenantentry/](artifacts/php/local/tenantentry/) | `public/local/tenantentry/` |
| [artifacts/php/auth/tenantlogout/](artifacts/php/auth/tenantlogout/) | `public/auth/tenantlogout/` |
| [artifacts/patches/login-index-tenant-selector.patch](artifacts/patches/login-index-tenant-selector.patch) | Apply to `public/login/index.php` after core upgrades |

After deploying plugins: `php admin/cli/upgrade.php --non-interactive`, set `auth` to `email,tenantlogout`, purge caches.

## External references

- MuTMS: https://docs.mutms.org/
- MuTMS git install: https://docs.mutms.org/mutenancy/git-installation/
- Patches: https://github.com/mutms/patches
- Plugins: https://github.com/mutms/mutms/releases
- Moodle 5.1: https://docs.moodle.org/501/en/

## Production snapshot (2026-05-22)

| Item | Value |
|------|--------|
| Moodle | 5.1.4 + patch `mutenancy-5.1.4-01` |
| Code root | `/var/www/html/moodle` |
| Web root | `/var/www/html/moodle/public` |
| Git rollback tag | `pre-mutms-20260522` |
| Redpanda tenant id | `2` |
| Redpanda idnumber | `redpanda` |
| MuTMS Home page | **Redpanda Home** (id 2, category context) |
| Auth stack | `email,tenantlogout` |
| Local plugin | `local_tenantentry` |

## License

Documentation: internal operations use. MuTMS and Moodle are GPL.
