# Nginx configuration

## Overview

Pretty URLs for Redpanda are implemented in a **snippet** included by the main Moodle vhost. PHP files live under the Moodle web root (`public/redpanda/`), but users never see `index.php` in the browser.

## Snippet file

**Repository copy:** [artifacts/nginx/moodle-tenant-redirects.conf](../artifacts/nginx/moodle-tenant-redirects.conf)  

**Server path:** `/etc/nginx/snippets/moodle-tenant-redirects.conf`

## Main vhost include

File: `/etc/nginx/sites-enabled/moodle`

Inside the `server { ... }` block for `learn.datacouch.io`:

```nginx
root /var/www/html/moodle/public;
include /etc/nginx/snippets/moodle-tenant-redirects.conf;
```

The include must appear **before** the generic `location /` block so exact-match locations take precedence.

## Location map

| Browser URL | Nginx behaviour | PHP script |
|-------------|-----------------|------------|
| `/redpanda` | 302 → `/redpanda/` | — |
| `/redpanda/` | rewrite → `/redpanda/index.php` | `public/redpanda/index.php` |
| `/redpanda/login` | 302 → `/redpanda/login/` | — |
| `/redpanda/login/` | rewrite → `/redpanda/login/index.php` | `public/redpanda/login/index.php` |
| `/t/redpanda` | 302 → `/redpanda/` | legacy alias |

## Why dedicated `location = .../index.php` blocks?

Early implementation used `location ^~ /redpanda/` rewriting **everything** to the landing `index.php`, which broke `/redpanda/login`.  

**Fix:** separate exact locations for landing and login PHP files with explicit `fastcgi_pass`.

Nginx + PHP-FPM reference: https://docs.moodle.org/501/en/Nginx

## Deploy or update snippet

```bash
# From your workstation (after cloning moodledocs)
scp artifacts/nginx/moodle-tenant-redirects.conf dcmoodle:/tmp/
ssh dcmoodle 'sudo cp /tmp/moodle-tenant-redirects.conf /etc/nginx/snippets/moodle-tenant-redirects.conf'
ssh dcmoodle 'sudo nginx -t && sudo systemctl reload nginx'
```

## Verify

```bash
# Redirects
curl -sI https://learn.datacouch.io/redpanda | grep -i location
curl -sI https://learn.datacouch.io/redpanda/login | grep -i location

# Origin (bypass Cloudflare)
ssh dcmoodle 'curl -skI https://127.0.0.1/redpanda/ -H "Host: learn.datacouch.io"'
ssh dcmoodle 'curl -sk https://127.0.0.1/redpanda/login/ -H "Host: learn.datacouch.io" | grep -E "<title>|loginform"'
```

## Adding tenant `acme`

Append to the snippet (adjust hostname if not learn.datacouch.io):

```nginx
location = /acme { return 302 https://learn.datacouch.io/acme/; }
location = /acme/ { rewrite ^ /acme/index.php last; }
location = /acme/index.php { include snippets/fastcgi-php.conf; fastcgi_pass unix:/run/php/php8.3-fpm.sock; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; include fastcgi_params; }
location = /acme/login { return 302 https://learn.datacouch.io/acme/login/; }
location = /acme/login/ { rewrite ^ /acme/login/index.php last; }
location = /acme/login/index.php { include snippets/fastcgi-php.conf; fastcgi_pass unix:/run/php/php8.3-fpm.sock; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; include fastcgi_params; }
```

Copy PHP from `artifacts/php/redpanda/` to `public/acme/` and replace tenant idnumber strings.
