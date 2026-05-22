# Editing landing and home pages

## Quick answer

| What you want to change | Where to edit |
|-------------------------|----------------|
| Public `/redpanda` content (blocks, HTML) | **Tenant management → Redpanda → Home pages management** |
| Logo, site name, login branding | **Tenant appearance** |
| Same page after login | Same **Redpanda Home** page (cohort-restricted) |
| Sign-in link on landing | HTML block → `https://learn.datacouch.io/redpanda/login` |

---

## 1. Public page (`/redpanda`)

### How it works

| Visitor | Experience |
|---------|------------|
| Guest | URL stays **`/redpanda/`**; PHP includes muhome page **Redpanda Home** in the same request |
| Logged in | Redirect to `/admin/tool/muhome/?pageid=2` (or current page id) |

Entry script: [artifacts/php/redpanda/index.php](../artifacts/php/redpanda/index.php)

### Edit content in Moodle

**Preferred path (tenant-scoped):**

1. **Tenant management → Redpanda → Home pages management**
2. Open **Redpanda Home**
3. Turn editing on → edit blocks in **content** region

**Alternative (global admin):**

**Site administration → Plugins → Custom home pages → Home pages management**

Both edit the **same** page if it is scoped to the Redpanda category.

Direct URL (admins): https://learn.datacouch.io/admin/tool/muhome/?pageid=2

### Page context (critical)

The home page must use the **Redpanda course category context** (management category “Redpanda”), **not**:

- System context (would hijack main Datacouch home for guests)
- Tenant context only (shows “No pages found” under Tenant management menu)

Production snapshot: page id **2**, context id **64**, name **Redpanda Home**.

### Sign-in button

In your HTML block, link to:

`https://learn.datacouch.io/redpanda/login`

---

## 2. Tenant appearance (logo & name)

**URL:** https://learn.datacouch.io/admin/tool/mutenancy/tenant_appearance.php?id=2

(Navigation: **Site administration → Multi-tenancy → Tenants → Redpanda → Appearance**)

Typical settings:

- **Site full name** — Redpanda Learning  
- **Logo** — tenant logo  
- **Brand colour** — `#E65235`  

After saving:

```bash
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/purge_caches.php'
```

---

## 3. Single home page for guests and members

Production uses **one** page: **Redpanda Home**

| Setting | Value |
|---------|--------|
| Guest visible | Yes |
| Visible to all users | No |
| Cohort visibility | Redpanda cohort(s) |
| Replace Home menu | Yes |
| Priority | 100 |
| Context | Redpanda **category** |

Delete duplicate pages (old “Redpanda Landing”, extra “home” copies) to avoid confusion.

### wantsurl after login

`public/redpanda/login/index.php` sets default wantsurl to **Redpanda Home** by name. If you recreate the page, keep the name or update both PHP files.

---

## 4. “No pages found” under Tenant management

**Cause:** Page stored in **tenant context** instead of **category context**.

**Fix:** Move page to Redpanda category via **Move** in Home pages management, or CLI:

```bash
# Use tool_muhome page::move() — see 12-complete-replication-guide.md Phase 3
```

After move, **Tenant management → Redpanda → Home pages management** lists the page.

---

## 5. Logout lands on main site

**Cause:** Logout redirect plugin not enabled.

**Fix:** Install [13-supporting-plugins.md](13-supporting-plugins.md) (`auth_tenantlogout` + `local_tenantentry`).

---

## References

- MuTMS Home: https://docs.mutms.org/muhome/
- MuTMS appearance: https://docs.mutms.org/mutenancy/management/
