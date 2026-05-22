# Verification checklist

Use after install, tenant changes, plugin deploy, nginx updates, or Moodle upgrades.

## 1. Core health

```bash
ssh dcmoodle 'sudo -u www-data php /var/www/html/moodle/admin/cli/checks.php'
ssh dcmoodle 'cat /var/www/html/moodle/patch/mutenancy.php'
```

- [ ] Patch `mutenancy-5.1.4-01` (or current target)  
- [ ] No upgrade notifications  

## 2. Plugins

```bash
ssh dcmoodle 'ls /var/www/html/moodle/public/admin/tool/ | grep ^mu'
ssh dcmoodle 'test -d /var/www/html/moodle/public/local/tenantentry && test -d /var/www/html/moodle/public/auth/tenantlogout && echo plugins_ok'
```

- [ ] MuTMS tools present  
- [ ] `local_tenantentry` and `auth_tenantlogout` installed  
- [ ] `get_config core auth` → includes `tenantlogout`  

## 3. Main site

```bash
curl -sL https://learn.datacouch.io/ | grep -o '<title>[^<]*</title>' | head -1
```

- [ ] Title references **Datacouch** (not Redpanda)  

## 4. Redpanda public URL

```bash
curl -sI https://learn.datacouch.io/redpanda | grep -i location
curl -sL https://learn.datacouch.io/redpanda/ | grep -o '<title>[^<]*</title>'
curl -sL https://learn.datacouch.io/redpanda/ | grep -i 'login/index.php' | head -1
```

- [ ] `/redpanda` → `/redpanda/`  
- [ ] Title **Redpanda Learning** (not main login form)  
- [ ] Not forced to `/login/index.php` for guests  

## 5. Redpanda login

```bash
curl -sL https://learn.datacouch.io/redpanda/login/ | grep -o '<title>[^<]*</title>'
curl -sL https://learn.datacouch.io/redpanda/login/ | grep -i 'Select Course'
```

- [ ] Login form present  
- [ ] **No** “Select Course”  

## 6. Logout redirect (automated)

```bash
# Login then logout — see 13-supporting-plugins.md for full curl script
```

- [ ] After logout, final URL is `https://learn.datacouch.io/redpanda/`  

## 7. Manual (testuser)

- [ ] Log in at https://learn.datacouch.io/redpanda/login/  
- [ ] Lands on Redpanda Home  
- [ ] Log out → lands on `/redpanda/` public page  

## 8. Moodle admin

- [ ] Tenant idnumber `redpanda`, `loginshow = 0`  
- [ ] **Tenant management → Redpanda → Home pages management** shows **Redpanda Home**  
- [ ] Exactly one home page (no duplicates)  

## 9. Files on server

```bash
ssh dcmoodle 'ls -la /var/www/html/moodle/public/redpanda/index.php /var/www/html/moodle/public/redpanda/login/index.php'
ssh dcmoodle 'grep tool_mutenancy_hide_login_selector /var/www/html/moodle/public/login/index.php | head -2'
ssh dcmoodle 'test -f /etc/nginx/snippets/moodle-tenant-redirects.conf && echo nginx_ok'
```

- [ ] All artifact paths present  

## 10. Post-upgrade

- [ ] Maintenance disabled  
- [ ] Caches purged  
- [ ] Login patch re-applied if `login/index.php` changed  
- [ ] Custom PHP + local/auth plugins still present  

## Sign-off

```
Date: ___________
Operator: ___________
Moodle / patch: ___________
Result: PASS / FAIL
Notes: ___________
```
