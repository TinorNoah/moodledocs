# Changelog

## 2026-05-22 — Redpanda home page design

- Guest landing at `/redpanda/`: hero, feature cards, Sign in / Datacouch links (`guest_landing.php`)
- Logged-in muhome: “Welcome back” HTML block with My courses / Dashboard links
- Documented guest vs member editing paths in doc 09

## 2026-05-22 — Final production state (documentation v2)

### Added

- **Complete replication guide** ([docs/12-complete-replication-guide.md](docs/12-complete-replication-guide.md)) — ordered checklist for full reinstall
- **Supporting plugins** ([docs/13-supporting-plugins.md](docs/13-supporting-plugins.md)):
  - `local_tenantentry` — main site `/` tenant reset; logout redirect setting
  - `auth_tenantlogout` — post-logout redirect to `/{tenant idnumber}/`
- Artifact trees for `local/tenantentry` and `auth/tenantlogout`

### Changed (behaviour documented)

- **`/redpanda/`** — guests see muhome in same request (URL stays `/redpanda/`); no redirect that drops tenant context
- **Single muhome page** — **Redpanda Home** in **category context** (visible under Tenant management → Home pages management)
- **Logout** — Redpanda users redirect to `https://learn.datacouch.io/redpanda/` (not main `/`)
- **`local_tenantentry`** — main-site reset only on `SCRIPT_NAME === /index.php` (fixes “Tenant members cannot switch tenant” on login)

### Updated docs

- README, overview, custom PHP, editing content, entry URLs, troubleshooting, verification checklist, Redpanda tenant config

---

## 2026-05-22 — Initial documentation release

- MuTMS patch `mutenancy-5.1.4-01` and full plugin suite
- Redpanda tenant (`idnumber: redpanda`, private login)
- Public URLs `/redpanda` and `/redpanda/login`
- Nginx snippet, custom PHP entry points, login tenant-selector patch
- Operations runbook and verification checklist
