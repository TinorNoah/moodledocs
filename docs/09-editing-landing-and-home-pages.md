# Editing landing and home pages

## Quick answer

| What you want to change | Where to edit |
|-------------------------|----------------|
| Public `/redpanda` text, layout, bullet list, button label | **Server file** `public/redpanda/index.php` |
| Logo, site name, login branding | **Moodle admin** → Tenant Appearance |
| Page after login (dashboard) | **Moodle admin** → MuTMS Home → **Redpanda Home** |

---

## 1. Public landing page (`/redpanda`)

### File location

| Environment | Path |
|-------------|------|
| Server | `/var/www/html/moodle/public/redpanda/index.php` |
| This repo | [artifacts/php/redpanda/index.php](../artifacts/php/redpanda/index.php) |

### What is hardcoded in PHP

These lines are plain HTML `echo` statements you can edit freely:

- Headline colour (`#E65235`)
- Subtitle: *“Your dedicated space for courses…”*
- Feature bullet list (three `<li>` items)
- Footer: *“Bookmark this page…”*
- Button text: *“Sign in to Redpanda”*

### What comes from Moodle automatically

| Element | Source |
|---------|--------|
| Page `<title>` | Tenant `sitefullname` (e.g. Redpanda Learning) |
| Logo image | `tool_mutenancy\local\appearance::get_logo_url()` |
| Sign in link target | `/redpanda/login/` (hardcoded in PHP) |

### How to edit safely

```bash
ssh dcmoodle
sudo cp /var/www/html/moodle/public/redpanda/index.php{,.bak}
sudo nano /var/www/html/moodle/public/redpanda/index.php
# Save, then verify:
curl -sk https://learn.datacouch.io/redpanda/ | grep -E '<h1|Sign in'
```

No Moodle upgrade required for text-only edits.

---

## 2. Tenant appearance (logo & name)

### Admin URL

https://learn.datacouch.io/admin/tool/mutenancy/tenant_appearance.php?id=2

(Navigation: **Site administration → Multi-tenancy → Tenants → Redpanda → Appearance**)

### Typical settings

- **Site full name** — shown on login and landing title
- **Logo** — uploaded image used on login and landing
- **Theme / brand colour** — `#E65235` for Redpanda

After saving:

```bash
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/purge_caches.php'
```

MuTMS appearance docs: https://docs.mutms.org/mutenancy/management/

---

## 3. Post-login home (Redpanda Home)

### Admin

**Site administration → Multi-tenancy → Home pages** (tool_muhome)

Edit page: **Redpanda Home**

| Setting | Recommendation |
|---------|----------------|
| Audience / cohort | Redpanda tenant cohort only |
| Replace Home menu | **Yes** — users land here after login |
| Blocks | Add course lists, HTML, program blocks per MuTMS Home docs |

MuTMS Home installation: https://docs.mutms.org/muhome/installation/

### wantsurl after login

`public/redpanda/login/index.php` redirects to:

`/admin/tool/muhome/?pageid={id of Redpanda Home}`

If you recreate the home page, update the page name lookup or hardcode the new `pageid` in both:

- `public/redpanda/index.php` (logged-in redirect)
- `public/redpanda/login/index.php` (`$defaultwantsurl`)

---

## 4. “Redpanda Landing” muhome page (not used)

A guest muhome page **Redpanda Landing** exists in the database but is **not** used for the live public URL because guest HTML blocks did not display correctly in the content region.

**Do not** point clients to a muhome URL for public marketing unless you fix block configuration for guest role.

---

## 5. Moving landing content into Moodle later (optional project)

To make the landing CMS-editable:

1. Fix guest access to muhome HTML blocks, **or**
2. Use a dedicated **static page** / **custom front page** in tenant context, **or**
3. Keep PHP landing (simplest, current production approach)

Current approach trades CMS editing for reliability and full control of guest experience.
