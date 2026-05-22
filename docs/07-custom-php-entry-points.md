# Custom PHP entry points

## Why custom PHP?

**tool_muhome** pages with HTML blocks were created for guest-visible “Redpanda Landing”, but blocks in the `content` region did not render for anonymous users. Rather than block debugging in production, a **thin PHP landing** was added that:

- Switches MuTMS context to `redpanda`
- Pulls logo and site name from tenant appearance API
- Renders static HTML with a Sign in button
- Redirects authenticated users to **Redpanda Home**

## File layout

```
public/
  redpanda/
    index.php          ← public landing (/redpanda/)
    login/
      index.php        ← dedicated login (/redpanda/login/)
```

Canonical copies in this repo: [artifacts/php/redpanda/](../artifacts/php/redpanda/)

## Landing script behaviour (`index.php`)

| Step | Action |
|------|--------|
| 1 | Load Moodle `config.php` |
| 2 | `tenant::fetch_by_idnumber('redpanda')` — fail if missing/archived |
| 3 | `tenancy::switch()` if MuTMS active |
| 4 | If logged in → redirect `/admin/tool/muhome/?pageid={Redpanda Home}` |
| 5 | Build `$signinurl` → `/redpanda/login/` |
| 6 | Load logo via `appearance::get_logo_url()` |
| 7 | Output header + HTML + footer |

Full source: [artifacts/php/redpanda/index.php](../artifacts/php/redpanda/index.php)

## Login wrapper behaviour (`login/index.php`)

| Step | Action |
|------|--------|
| 1 | Load config + mutenancy lib |
| 2 | Switch to Redpanda tenant |
| 3 | If logged in → redirect to Redpanda Home |
| 4 | Force `$_GET['tenant']` / `$_REQUEST['tenant']` = `redpanda` |
| 5 | Default `wantsurl` to muhome if not provided |
| 6 | Set `$CFG->tool_mutenancy_hide_login_selector = true` |
| 7 | `chdir()` to `public/login/` and `require login/index.php` |

The `chdir()` is **required**. Without it, Moodle’s `require('../config.php')` inside `login/index.php` resolves incorrectly and throws “Failed opening required '../config.php'”.

Full source: [artifacts/php/redpanda/login/index.php](../artifacts/php/redpanda/login/index.php)

## Deploy to server

From a clone of this repository on your workstation:

```bash
cd moodledocs
ssh dcmoodle 'sudo mkdir -p /var/www/html/moodle/public/redpanda/login'
scp artifacts/php/redpanda/index.php dcmoodle:/tmp/redpanda-index.php
scp artifacts/php/redpanda/login/index.php dcmoodle:/tmp/redpanda-login-index.php
ssh dcmoodle 'sudo cp /tmp/redpanda-index.php /var/www/html/moodle/public/redpanda/index.php'
ssh dcmoodle 'sudo cp /tmp/redpanda-login-index.php /var/www/html/moodle/public/redpanda/login/index.php'
ssh dcmoodle 'sudo chown -R www-data:www-data /var/www/html/moodle/public/redpanda'
ssh dcmoodle 'php -l /var/www/html/moodle/public/redpanda/index.php && php -l /var/www/html/moodle/public/redpanda/login/index.php'
```

## Editing guidelines

- Prefer **tenant appearance** for logo and site name (see [09-editing-landing-and-home-pages.md](09-editing-landing-and-home-pages.md))
- Edit inline HTML in `index.php` for marketing copy
- Keep `idnumber` in sync with MuTMS tenant record
- After PHP changes, no upgrade needed; optional `purge_caches` if theme assets look stale

## Security

- Scripts use Moodle bootstrap (`config.php`) and capability checks inherited from login flow
- Do not bypass auth in these files
- `format_string()` / `s()` used for output escaping on user-facing strings
