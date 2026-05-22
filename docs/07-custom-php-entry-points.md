# Custom PHP entry points

## Why custom PHP?

**tool_muhome** manages landing and home content in Moodle. Custom scripts under `public/redpanda/`:

- Switch MuTMS context to tenant `redpanda`
- Keep **guests** on the public URL `/redpanda/` (include muhome in the same request — avoids losing tenant on redirect)
- Send **logged-in** users to the muhome dashboard
- Provide a dedicated login URL with tenant locked and selector hidden

## File layout

```
public/
  redpanda/
    index.php                        ← public entry (/redpanda/)
    guest_landing.php                ← guest hero + cards (HTML)
    update_member_welcome_block.php  ← CLI: refresh logged-in HTML block
    login/
      index.php                      ← dedicated login (/redpanda/login/)
```

Canonical copies: [artifacts/php/redpanda/](../artifacts/php/redpanda/)

## Landing script (`index.php`)

| Step | Action |
|------|--------|
| 1 | Load `config.php`, mutenancy + muhome + appearance libs |
| 2 | `tenant::fetch_by_idnumber('redpanda')` — fail if missing/archived |
| 3 | `tenancy::switch()` + `force_current_tenantid()` |
| 4 | Resolve page **Redpanda Home** for logged-in redirect |
| 5 | If logged in → redirect `/admin/tool/muhome/?pageid={id}` |
| 6 | If guest → Moodle `header`, render `guest_landing.php`, `footer` |

Guests see a designed landing at `/redpanda/` (not empty muhome blocks).

Full source: [artifacts/php/redpanda/index.php](../artifacts/php/redpanda/index.php)

## Login wrapper (`login/index.php`)

| Step | Action |
|------|--------|
| 1 | Load config + mutenancy lib |
| 2 | Switch to Redpanda tenant |
| 3 | If logged in → redirect to Redpanda Home muhome |
| 4 | Set `$_GET['tenant']` / `$_REQUEST['tenant']` = `redpanda` |
| 5 | Default `wantsurl` to muhome if not provided |
| 6 | `$CFG->tool_mutenancy_hide_login_selector = true` |
| 7 | `chdir()` to `public/login/` and `require login/index.php` |

**`chdir()` is required** — without it, `require '../config.php'` in core login fails.

Full source: [artifacts/php/redpanda/login/index.php](../artifacts/php/redpanda/login/index.php)

## Deploy to server

```bash
ssh dcmoodle 'sudo mkdir -p /var/www/html/moodle/public/redpanda/login'
scp artifacts/php/redpanda/index.php dcmoodle:/tmp/redpanda-index.php
scp artifacts/php/redpanda/login/index.php dcmoodle:/tmp/redpanda-login-index.php
ssh dcmoodle 'sudo cp /tmp/redpanda-index.php /var/www/html/moodle/public/redpanda/index.php'
ssh dcmoodle 'sudo cp /tmp/redpanda-login-index.php /var/www/html/moodle/public/redpanda/login/index.php'
ssh dcmoodle 'sudo chown -R www-data:www-data /var/www/html/moodle/public/redpanda'
ssh dcmoodle 'php -l /var/www/html/moodle/public/redpanda/index.php && php -l /var/www/html/moodle/public/redpanda/login/index.php'
```

## Editing guidelines

- **Marketing copy / blocks:** Moodle → **Tenant management → Redpanda → Home pages management** (or global Home pages admin)
- **Logo / site name:** Tenant Appearance
- **idnumber** in PHP must match MuTMS tenant record (`redpanda`)
- After PHP changes: optional `purge_caches.php`

## Security

- Uses Moodle bootstrap; no auth bypass
- Use `format_string()` / `s()` for user-facing output
