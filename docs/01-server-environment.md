# Server environment

## Production host

| Property | Value |
|----------|--------|
| SSH alias | `dcmoodle` (from your `~/.ssh/config`) |
| Public IP | `140.245.8.35` |
| OS | Ubuntu 24.04.3 LTS (noble) |
| SSH user | `ubuntu` |
| SSH key | `~/.ssh/dcmoodle.key` (local machine — **do not commit**) |
| Public URL | https://learn.datacouch.io |
| TLS | Let’s Encrypt via Certbot (nginx plugin) |

### Example `~/.ssh/config` entry

```
Host dcmoodle
    HostName 140.245.8.35
    User ubuntu
    IdentityFile ~/.ssh/dcmoodle.key
    IdentitiesOnly yes
```

Test:

```bash
ssh -o BatchMode=yes dcmoodle 'hostname && lsb_release -ds'
```

Moodle documentation for Ubuntu installs: https://docs.moodle.org/501/en/Step-by-step_Installation_Guide_for_Ubuntu

## Software stack

| Component | Version / path |
|-----------|----------------|
| Web server | nginx 1.24.x |
| PHP | 8.3 FPM (`/run/php/php8.3-fpm.sock`) |
| Database | PostgreSQL (local) |
| Moodle code | `/var/www/html/moodle` |
| Moodle web root | `/var/www/html/moodle/public` |
| Moodle data | Configured in `config.php` as `$CFG->dataroot` (typical: `/var/moodledata`) |
| PHP CLI user for admin | `www-data` |

## Nginx site configuration

Main vhost: `/etc/nginx/sites-enabled/moodle`

Important lines:

- `root /var/www/html/moodle/public;`
- `include /etc/nginx/snippets/moodle-tenant-redirects.conf;` — **tenant pretty URLs**
- Standard Moodle `try_files` + PHP fastcgi

See [06-nginx-configuration.md](06-nginx-configuration.md) for the full tenant snippet.

Moodle nginx docs: https://docs.moodle.org/501/en/Nginx

## Git remotes on server (Moodle tree)

| Remote | URL | Purpose |
|--------|-----|---------|
| `origin` | `git://git.moodle.org/moodle.git` | Upstream Moodle |
| `mutms-patches` | `https://github.com/mutms/patches.git` | Core tenancy patch branches |

Rollback tag created before MuTMS work:

```bash
sudo git -C /var/www/html/moodle tag -l 'pre-mutms*'
# pre-mutms-20260522
```

## File permissions conventions

- Moodle code: owned by deploy user / `www-data` as per your existing practice
- Custom PHP under `public/redpanda/`: `www-data:www-data`
- After copying artifacts from this repo:

```bash
sudo chown www-data:www-data /var/www/html/moodle/public/redpanda/index.php
sudo chown www-data:www-data /var/www/html/moodle/public/redpanda/login/index.php
sudo chmod 644 /var/www/html/moodle/public/redpanda/*.php
```

## Cloudflare

The site is proxied through Cloudflare. Implications:

- DNS / SSL mode affects redirect behaviour
- Cache may briefly serve stale responses for new paths (purge cache if `/redpanda` looks wrong externally while origin is correct)
- Origin tests bypass Cloudflare:

```bash
ssh dcmoodle 'curl -sk https://127.0.0.1/redpanda/ -H "Host: learn.datacouch.io" | head -20'
```

## Security notes

- Never commit `config.php`, database passwords, or `backup.env`
- Use `sudo -u www-data` for all Moodle CLI scripts
- Keep `loginshow = 0` for private tenants so they are not advertised on the global login picker
