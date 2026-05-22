# Overview and timeline (2026-05-22)

## Executive summary

**learn.datacouch.io** runs Moodle **5.1.4** with **MuTMS** multi-tenancy. The **Redpanda** organisation tenant has:

- Private login (`loginshow = 0`)
- Branded appearance (logo, **Redpanda Learning**, `#E65235`)
- One **tool_muhome** page (**Redpanda Home**) for guests (public) and members (post-login)
- Public URL **`/redpanda`** (muhome content, URL does not change for guests)
- Dedicated login **`/redpanda/login`** (no “Select Course” switcher)
- Logout redirect to **`/redpanda/`** via `auth_tenantlogout`
- Main site **`/`** stays Datacouch via `local_tenantentry`

## Architecture

```mermaid
flowchart TB
    subgraph internet [Internet]
        User[User browser]
    end

    subgraph edge [Cloudflare + Nginx]
        NGX[Nginx learn.datacouch.io]
    end

    subgraph entry [Entry scripts]
        RP["/redpanda → index.php"]
        RPL["/redpanda/login → login wrapper"]
    end

    subgraph moodle [Moodle + MuTMS]
        MU[tool_muhome Redpanda Home]
        ML[login/index.php]
        MT[tool_mutenancy]
        LT[local_tenantentry]
        AT[auth_tenantlogout]
    end

    User --> NGX --> RP
    User --> NGX --> RPL
    RP --> MT
    RP --> MU
    RPL --> MT
    RPL --> ML
    ML --> MU
    ML --> AT
    AT --> RP
    NGX --> LT
```

## Work phases

| Phase | Description | Doc |
|-------|-------------|-----|
| 1 | Discovery, backup, MuTMS patch + plugins | [02](02-mutms-installation.md) |
| 2 | Redpanda tenant + appearance | [04](04-redpanda-tenant-configuration.md) |
| 3 | MuTMS Home (single page, category context) | [09](09-editing-landing-and-home-pages.md) |
| 4 | Nginx `/redpanda` URLs | [06](06-nginx-configuration.md) |
| 5 | Custom PHP entry points | [07](07-custom-php-entry-points.md) |
| 6 | Login selector hide | [08](08-login-customisation.md) |
| 7 | Main site + logout plugins | [13](13-supporting-plugins.md) |
| 8 | Documentation (this repo) | [12](12-complete-replication-guide.md) |

### Fixes applied during implementation

| Issue | Resolution |
|-------|------------|
| Guest muhome blocks empty / redirect to main login | Include muhome in same request; `force_current_tenantid` |
| Main site showed Redpanda home | Move page off system context; `local_tenantentry` resets tenant on `/` only |
| “Tenant members cannot switch tenant” on login | Restrict tenant reset to `/index.php` only |
| Tenant menu “No pages found” | Move home page to **category context** |
| Logout → main `/` | `auth_tenantlogout` + `logoutpage_hook` |
| Three duplicate home pages | Deleted extras; kept **Redpanda Home** (id 2) |

## Outcomes

| Goal | Status |
|------|--------|
| MuTMS multi-tenancy | ✅ |
| Redpanda public `/redpanda` | ✅ |
| Dedicated login `/redpanda/login` | ✅ |
| Edit content in Moodle (tenant home pages admin) | ✅ |
| Main site not hijacked by Redpanda | ✅ |
| Logout → tenant public page | ✅ |
| Full replication docs | ✅ [12](12-complete-replication-guide.md) |

## Not in this repository

- Full Moodle tree (use upstream + MuTMS patches)
- PostgreSQL / moodledata backups
- `config.php`, TLS keys, Cloudflare credentials
