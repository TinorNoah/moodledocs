# Overview and timeline (2026-05-22)

## Executive summary

On **22 May 2026**, the production Moodle site **learn.datacouch.io** was upgraded from a single-tenant Moodle **5.1.1+** installation to a **multi-tenant** platform using the commercial/open **MuTMS** (Multi-Tenant Moodle Suite) stack. After the platform work, a dedicated **Redpanda** organisation tenant was configured with:

- Private login (`loginshow = 0`) — not listed on the global tenant picker
- Branded appearance (logo, site name, accent colour)
- Post-login home via **tool_muhome** (“Redpanda Home”)
- Public marketing-style landing at **`/redpanda`**
- Dedicated login URL at **`/redpanda/login`** (tenant locked, no “Select Course” switcher)

## Architecture (high level)

```mermaid
flowchart TB
    subgraph internet [Internet]
        User[User browser]
    end

    subgraph edge [Cloudflare + Nginx]
        CF[Cloudflare TLS]
        NGX[Nginx learn.datacouch.io]
    end

    subgraph app [Application]
        LP["/redpanda → index.php landing"]
        LL["/redpanda/login → login wrapper"]
        ML["/login/index.php Moodle login"]
        MU[tool_muhome post-login home]
    end

    subgraph core [Moodle + MuTMS]
        MT[tool_mutenancy tenant context]
        DB[(PostgreSQL)]
        MD[moodledata files]
    end

    User --> CF --> NGX
    NGX --> LP
    NGX --> LL
    NGX --> ML
    LP --> MT
    LL --> MT
    LL --> ML
    ML --> MT
    MT --> DB
    MT --> MD
    ML --> MU
```

## Work phases (chronological)

### Phase 1 — Discovery and planning

- Confirmed server access via SSH alias `dcmoodle` (Oracle Cloud Ubuntu 24.04)
- Recorded Moodle version **5.1.1+**, branch `501`, path `/var/www/html/moodle`
- Reviewed MuTMS official docs and GitHub releases for Moodle 5.1 compatibility
- Produced an implementation plan: core patch + full plugin suite + upgrade validation

**References:**

- https://docs.mutms.org/mutenancy/git-installation/
- https://github.com/mutms/patches/tree/patch/mutenancy/MOODLE_501_STABLE
- https://github.com/mutms/mutms/releases

### Phase 2 — Backup and maintenance

- Created git tag `pre-mutms-20260522` on the Moodle tree
- Created backup directory `/var/backups/moodle/pre-mutms-2026-05-22_09-44-04/`
- Enabled Moodle maintenance mode during code changes
- Moved database credentials for automated backups to `/etc/moodle/backup.env` (not stored in this repo)

### Phase 3 — Core multi-tenancy patch

- Added git remote `mutms-patches` → https://github.com/mutms/patches.git
- Merged patch branch `patch/mutenancy/MOODLE_501_STABLE` (release **`mutenancy-5.1.4-01`**)
- Resolved initial mismatch: plugin `tool_mutenancy` v5.1.4 required patch **5.1.4-01**, not 5.1.3-02

**Patch marker file on server:** `/var/www/html/moodle/patch/mutenancy.php`

### Phase 4 — Full MuTMS plugin suite

Installed admin tools, mod, enrol, blocks, and customfield components from https://github.com/mutms/ at release tags aligned with Moodle 5.1 / MuTMS 5.1.4.

**Dependency plugins** (required before `upgrade.php` would succeed):

- `enrol_muprog`
- `block_muprog_my`, `block_muprogmyoverview`, `block_mucertify_my`
- `customfield_mutrain`

### Phase 5 — Database upgrade

- Ran `php admin/cli/upgrade.php --non-interactive` as `www-data`
- Purged caches
- Disabled maintenance mode
- HTTP smoke tests on `/` and `/login/index.php`

### Phase 6 — Redpanda tenant

- Removed incorrect tenant (`idnumber` `RP`)
- Created tenant **Redpanda** with `idnumber` **`redpanda`**
- Set `loginshow = 0` (private — dedicated URLs only)
- Configured appearance: site name **Redpanda Learning**, brand colour **#E65235**, logo
- Created **tool_muhome** pages: “Redpanda Home” (authenticated), attempted “Redpanda Landing” for guests

### Phase 7 — Per-tenant public URLs (nginx + PHP)

Because **tool_muhome** HTML blocks did not render reliably for **guest** users, the public landing was implemented as custom PHP:

- `public/redpanda/index.php` — guest landing + redirect logged-in users to muhome
- Nginx snippet routes `/redpanda` and `/redpanda/login` to those scripts

### Phase 8 — Dedicated login and selector removal

- `public/redpanda/login/index.php` — switches tenant, sets `wantsurl`, includes Moodle login
- Hides MuTMS login tenant switcher (labelled **“Select Course”**) via:
  - `$CFG->tool_mutenancy_hide_login_selector` on dedicated URL
  - Auto-hide when active tenant has `loginshow = 0` in `login/index.php`

### Phase 9 — Documentation on server

- `/var/www/html/moodle/MUTMS_OPERATIONS.md` — upgrade runbook
- `/var/www/html/moodle/TENANT_ENTRY_POINTS.md` — URL cheat sheet

This GitHub repository supersedes and expands those files for full replication.

## Outcomes

| Goal | Status |
|------|--------|
| MuTMS multi-tenancy on production | ✅ |
| Full plugin suite installed | ✅ |
| Redpanda tenant isolated | ✅ Verified (11/11 CLI checks in session) |
| Public landing `/redpanda` | ✅ |
| Dedicated login `/redpanda/login` | ✅ |
| No tenant switcher on Redpanda login flows | ✅ |
| Operations runbook | ✅ (this repo + server copies) |

## What is intentionally not in git

- Full `/var/www/html/moodle` tree (use upstream Moodle + MuTMS patches)
- PostgreSQL dumps / `moodledata` archives
- `config.php`, `/etc/moodle/backup.env`, TLS private keys
- Cloudflare or Oracle Cloud credentials
