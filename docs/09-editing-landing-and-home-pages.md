# Editing landing and home pages

## Quick answer

| What you want to change | Where to edit |
|-------------------------|----------------|
| Public `/redpanda` hero, cards, copy | Server file **`guest_landing.php`** |
| Logo, site name, login branding | **Tenant appearance** |
| Logged-in dashboard welcome + blocks | **Redpanda Home** muhome (edit mode) |
| Sign-in URL on landing | `guest_landing.php` (default `/redpanda/login/`) |

---

## 1. Public page (`/redpanda`)

### How it works

| Visitor | Experience |
|---------|------------|
| Guest | Branded landing at **`/redpanda/`** (hero, cards, Sign in) |
| Logged in | **Redpanda Home** dashboard at `/admin/tool/muhome/?pageid=2` |

MuTMS HTML blocks do **not** render for guests in category context, so the public page uses [guest_landing.php](../artifacts/php/redpanda/guest_landing.php).

### Edit guest landing (public)

Edit on server: `/var/www/html/moodle/public/redpanda/guest_landing.php`

Or from repo: [artifacts/php/redpanda/guest_landing.php](../artifacts/php/redpanda/guest_landing.php)

Logo and site name come from **Tenant appearance** automatically.

### Edit logged-in home (members)

1. Log in → https://learn.datacouch.io/admin/tool/muhome/?pageid=2  
2. Turn **Edit mode** on  
3. Edit the **HTML** welcome block; add **Timeline**, **Calendar**, course blocks as needed  

CLI to reset welcome HTML: `sudo -u www-data php .../redpanda/update_member_welcome_block.php`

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
