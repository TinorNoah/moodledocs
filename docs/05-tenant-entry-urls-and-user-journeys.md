# Tenant entry URLs and user journeys

## Redpanda URL map

| Purpose | URL | Notes |
|---------|-----|-------|
| **Public landing (share)** | https://learn.datacouch.io/redpanda | Guests see marketing copy; logged-in users redirect to Home |
| **Login (share)** | https://learn.datacouch.io/redpanda/login | Tenant locked; no “Select Course” switcher |
| Legacy short link | https://learn.datacouch.io/t/redpanda | 302 → `/redpanda/` |
| Standard Moodle login | https://learn.datacouch.io/login/index.php | Main site (Datacouch) when no tenant cookie |
| Tenant query login | https://learn.datacouch.io/login/index.php?tenant=redpanda | Works; selector hidden for private tenant |
| After login home | https://learn.datacouch.io/admin/tool/muhome/?pageid=1 | **Redpanda Home** (page id may vary) |

## User journey (guest → learner)

```mermaid
sequenceDiagram
    participant U as User
    participant L as /redpanda landing
    participant Lg as /redpanda/login
    participant M as Moodle auth
    participant H as Redpanda Home

    U->>L: Open public URL
    L->>U: Branded landing + Sign in
    U->>Lg: Click Sign in
    Lg->>Lg: tenancy::switch(redpanda)
    Lg->>M: Include login/index.php
    U->>M: Submit credentials
    M->>H: Redirect wantsurl
```

## User journey (returning logged-in user)

1. Opens `/redpanda`
2. Script detects session → redirect to **Redpanda Home** (`tool_muhome`)

## TENANT cookie

MuTMS sets a `TENANT` cookie (name may include site prefix from `$CFG->sessioncookie`).

- Value `0` = main site
- Value `2` = Redpanda tenant id (production)

If a user previously logged into Redpanda, visiting `/login/index.php` **without** query params may still show Redpanda branding because of the cookie. The tenant switcher is **hidden** when `loginshow = 0`.

## What to send clients

**Recommended pair:**

```
Landing:  https://learn.datacouch.io/redpanda
Login:    https://learn.datacouch.io/redpanda/login
```

Avoid sharing only `/login/index.php` — it exposes the generic Moodle path and may confuse users with the main Datacouch branding when cookies are cleared.

## Adding another tenant’s URLs

For tenant idnumber `acme`:

1. Copy `artifacts/php/redpanda/` → `public/acme/`
2. Replace `redpanda` / `Redpanda Home` strings in PHP
3. Duplicate nginx locations in `moodle-tenant-redirects.conf` (see [06-nginx-configuration.md](06-nginx-configuration.md))
4. `sudo nginx -t && sudo systemctl reload nginx`

Server cheat sheet copy: `/var/www/html/moodle/TENANT_ENTRY_POINTS.md`
