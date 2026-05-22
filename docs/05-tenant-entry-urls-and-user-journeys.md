# Tenant entry URLs and user journeys

## Redpanda URL map

| Purpose | URL | Notes |
|---------|-----|-------|
| **Public page (share)** | https://learn.datacouch.io/redpanda | Guests: muhome content, URL stays `/redpanda/` |
| **Login (share)** | https://learn.datacouch.io/redpanda/login | Tenant locked; no “Select Course” |
| After login (members) | https://learn.datacouch.io/admin/tool/muhome/?pageid=2 | **Redpanda Home** |
| Main site | https://learn.datacouch.io/ | Datacouch (tenant reset on front page) |
| After logout (members) | https://learn.datacouch.io/redpanda/ | Via `auth_tenantlogout` |
| Legacy short link | https://learn.datacouch.io/t/redpanda | 302 → `/redpanda/` |
| Query login | https://learn.datacouch.io/login/index.php?tenant=redpanda | Selector hidden (`loginshow=0`) |

## Guest journey

```mermaid
sequenceDiagram
    participant U as User
    participant R as /redpanda/
    participant M as muhome page
    participant L as /redpanda/login

    U->>R: Open /redpanda/
    R->>M: switch tenant + include muhome
    M->>U: Redpanda Home content
    U->>L: Sign in
    L->>U: Branded login form
```

## Member journey

1. Open `/redpanda/login/` → log in  
2. Redirect to **Redpanda Home** (muhome)  
3. Log out → redirect to **`/redpanda/`** (public page), not main `/`

## TENANT cookie

MuTMS sets `TENANT` cookie (may be prefixed by `$CFG->sessioncookie`).

| Value | Meaning |
|-------|---------|
| `0` | Main site |
| `2` | Redpanda (production tenant id) |

`local_tenantentry` clears active tenant when visiting `/` without `?tenant=`.

## What to send clients

```
Public:  https://learn.datacouch.io/redpanda
Login:   https://learn.datacouch.io/redpanda/login
```

## Adding tenant `acme`

1. Copy `artifacts/php/redpanda/` → `public/acme/`  
2. Replace `redpanda` / page names in PHP  
3. Duplicate nginx locations ([06-nginx-configuration.md](06-nginx-configuration.md))  
4. MuTMS tenant idnumber `acme` → logout redirect `/acme/` automatically  

Server cheat sheet (optional): `/var/www/html/moodle/TENANT_ENTRY_POINTS.md`
