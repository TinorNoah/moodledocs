# Redpanda tenant configuration

## Tenant record (production)

| Field | Value |
|-------|--------|
| Database id | `2` |
| Name | Redpanda |
| idnumber | `redpanda` |
| loginshow | `0` (private) |
| sitefullname | Redpanda Learning |
| Brand colour | `#E65235` |
| Category context id | `64` (course category for tenant) |
| Tenant context id | `65` |

The incorrect tenant with idnumber `RP` was deleted; production uses **`redpanda`** only.

## Admin UI paths

| Task | Location |
|------|----------|
| List tenants | **Site administration → Multi-tenancy → Tenants** |
| Appearance | https://learn.datacouch.io/admin/tool/mutenancy/tenant_appearance.php?id=2 |
| **Home pages (tenant menu)** | **Tenant management → Redpanda → Home pages management** |
| Global home pages | **Site administration → Plugins → Custom home pages** |

## tool_muhome — Redpanda Home (single page)

| Setting | Production value |
|---------|------------------|
| Page name | **Redpanda Home** |
| Page id | `2` |
| Context | Redpanda **course category** (not system, not tenant-only) |
| Guest visible | Yes |
| Visible to all users | No |
| Cohort visibility | Redpanda cohort(s) |
| Replace Home menu | Yes |
| Priority | 100 |

**Do not** create separate “Landing” + “Home” duplicates unless you know the routing — production uses **one** page for both public and authenticated experiences (guests via `/redpanda/` include; members via redirect).

### Create / replicate

1. Enable **tool_muhome** and **Replace Home menu** (plugin settings)
2. Add page under **Redpanda category** context
3. Configure table above
4. Confirm **Tenant management → Redpanda → Home pages management** lists the page

If “No pages found”, page is in wrong context — see [09-editing-landing-and-home-pages.md](09-editing-landing-and-home-pages.md).

## Creating another tenant

1. Add tenant; idnumber = lowercase slug (`acme`)
2. `loginshow = 0` for dedicated URLs
3. Appearance + one muhome page in **that tenant’s category context**
4. Copy `public/redpanda/` → `public/acme/`, update strings
5. Extend nginx snippet
6. Logout redirect uses `/acme/` automatically when plugins installed

## Isolation

Re-test when adding courses or cohort rules:

- Tenant member cannot access other tenants’ courses
- `?tenant=redpanda` applies Redpanda branding

## References

- https://docs.mutms.org/mutenancy/management/
- https://docs.mutms.org/muhome/
