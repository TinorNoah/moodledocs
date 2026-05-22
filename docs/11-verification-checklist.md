# Verification checklist

Use after initial install, tenant changes, nginx updates, or Moodle upgrades.

## 1. Core health

```bash
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/checks.php'
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/check_database_schema.php'
ssh dcmoodle 'cat /var/www/html/moodle/patch/mutenancy.php'
```

- [ ] All `status` checks OK  
- [ ] Patch release is `mutenancy-5.1.4-01` (or current target)  
- [ ] `mutenancylib.php` exists  

## 2. Plugins

```bash
ssh dcmoodle 'ls /var/www/html/moodle/public/admin/tool/ | grep ^mu'
ssh dcmoodle 'test -d /var/www/html/moodle/public/enrol/muprog && echo enrol_ok'
```

- [ ] `tool_mutenancy`, `tool_muhome`, `tool_muprog`, etc. present  
- [ ] `enrol_muprog` and blocks installed  
- [ ] No upgrade errors in **Site administration → Notifications**  

## 3. HTTP — main site

```bash
curl -sI https://learn.datacouch.io/ | head -3
curl -sL https://learn.datacouch.io/login/index.php | grep -o '<title>[^<]*</title>'
```

- [ ] HTTPS 200/302 OK  
- [ ] Main login title references **Datacouch** (no tenant cookie)  

## 4. HTTP — Redpanda URLs

```bash
curl -sI https://learn.datacouch.io/redpanda | grep -i location
curl -sI https://learn.datacouch.io/redpanda/login | grep -i location
curl -sL https://learn.datacouch.io/redpanda/ | grep -E 'Sign in|Redpanda'
curl -sL https://learn.datacouch.io/redpanda/login/ | grep -E 'loginform|Redpanda'
```

- [ ] `/redpanda` → `/redpanda/`  
- [ ] `/redpanda/login` → `/redpanda/login/`  
- [ ] Landing shows Redpanda branding + Sign in button  
- [ ] Login page shows username/password form  
- [ ] **No** “Select Course” in HTML (grep returns empty)  

## 5. Tenant selector regression

```bash
curl -sL 'https://learn.datacouch.io/login/index.php?tenant=redpanda' | grep -i 'Select Course'
ssh dcmoodle 'curl -sk "https://127.0.0.1/login/index.php" -H "Host: learn.datacouch.io" -H "Cookie: TENANT=2" | grep -i "Select Course"'
```

- [ ] Both commands return **no matches**  

## 6. Authenticated flow (manual)

- [ ] Log in via https://learn.datacouch.io/redpanda/login/ with test Redpanda user  
- [ ] Lands on **Redpanda Home** (muhome)  
- [ ] User cannot access another tenant’s course (if second tenant exists)  

## 7. Admin configuration

- [ ] Tenant idnumber = `redpanda`, `loginshow = 0`  
- [ ] Appearance logo displays on login  
- [ ] **Redpanda Home** has Replace Home enabled  

## 8. Files on server

```bash
ssh dcmoodle 'ls -la /var/www/html/moodle/public/redpanda/index.php /var/www/html/moodle/public/redpanda/login/index.php'
ssh dcmoodle 'grep tool_mutenancy_hide_login_selector /var/www/html/moodle/public/login/index.php | head -3'
ssh dcmoodle 'test -f /etc/nginx/snippets/moodle-tenant-redirects.conf && echo nginx_ok'
```

- [ ] PHP files owned by `www-data`  
- [ ] Login patch present  
- [ ] Nginx snippet installed  

## 9. Post-upgrade

- [ ] Maintenance disabled  
- [ ] Caches purged  
- [ ] Re-applied `login-index-tenant-selector.patch` if `login/index.php` changed  
- [ ] Custom `public/redpanda/` files still present  

## Sign-off template

```
Date: ___________
Operator: ___________
Moodle version: ___________
Patch release: ___________
Result: PASS / FAIL
Notes: ___________
```
