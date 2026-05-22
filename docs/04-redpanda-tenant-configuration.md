# Redpanda tenant configuration

## Tenant record (production)

| Field | Value |
|-------|--------|
| Database id | `2` |
| Name | Redpanda |
| idnumber | `redpanda` (used in URLs: `?tenant=redpanda`) |
| loginshow | `0` — **private** (hidden from global login tenant list) |
| sitefullname | Redpanda Learning |
| Brand colour | `#E65235` (Boost theme override via tenant appearance) |
| Archived | No |

The incorrect tenant with idnumber `RP` was **deleted** and recreated with idnumber `redpanda`.

## Admin UI paths

| Task | Location |
|------|----------|
| List tenants | **Site administration → Multi-tenancy → Tenants** |
| Edit tenant | https://learn.datacouch.io/admin/tool/mutenancy/index.php |
| Appearance (logo, name, colours) | https://learn.datacouch.io/admin/tool/mutenancy/tenant_appearance.php?id=2 |
| Assign users to tenant | Tenant members / cohort mapping (MuTMS UI) |

MuTMS tenant management: https://docs.mutms.org/mutenancy/management/

## Creating a similar tenant (replication)

1. **Site administration → Multi-tenancy → Add tenant**
2. Set **idnumber** to a lowercase slug (e.g. `acme`) — used in `?tenant=acme`
3. Set **loginshow**:
   - `0` = private (dedicated URLs only, recommended for B2B clients)
   - `1` = listed on global login picker
4. Configure **Appearance**: logo, site short name, full name
5. Create cohort / member rules per MuTMS docs
6. Add **tool_muhome** page scoped to tenant cohort (see below)

## tool_muhome pages

| Page name | Audience | Purpose |
|-----------|----------|---------|
| Redpanda Home | Authenticated users in tenant cohort | Post-login dashboard; **Replace Home menu** enabled |
| Redpanda Landing | Guests (attempted) | Not used for live traffic — guest blocks did not render reliably |

MuTMS Home plugin: https://docs.mutms.org/muhome/

Configure **Redpanda Home**:

1. **Site administration → Multi-tenancy → Home pages** (or MuTMS Home admin)
2. Edit **Redpanda Home**
3. Scope to Redpanda cohort
4. Enable **Replace Home menu** so users land here after login

## Tenant isolation verification

These checks were run successfully (11/11) during implementation:

- User in tenant A cannot enrol/view tenant B courses
- Login with `?tenant=redpanda` applies Redpanda branding
- Admin functions remain on main site context

Re-run isolation tests when adding courses or changing cohort rules.

## Courses and programs

Assign courses to the Redpanda cohort / tenant per MuTMS program tools (`tool_muprog`, certifications via `tool_mucertify`):

- https://docs.mutms.org/muprog/
- https://docs.mutms.org/mucertify/

## Theme

Production uses core **Boost** with tenant appearance overrides. Logo file is served via `pluginfile.php` for tenant context.

Example logo URL pattern:

`https://learn.datacouch.io/pluginfile.php/65/core_admin/logo/0x200/1779445851/redpanda.png`

(Context id may change if tenant is recreated.)
