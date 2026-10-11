# Deploying Lamma on a Google Compute Engine VM

This lists what differs from the Hetzner/nginx guide (`docs/deployment.md`). Everything not mentioned here is the same.
The install this was written from: Ubuntu 24.04, e2-medium (2 vCPU, 3.9 GB), **shared with other Apache sites**.

## Web server: Apache instead of nginx
The VM already served other sites with Apache on 80/443, so nginx could not be used. `deploy/nginx/lamma.conf` was translated to
`/etc/apache2/sites-available/lamma.conf` (HTTP to HTTPS redirect, `proxy_fcgi` to the Lamma PHP-FPM socket, only `index.php` runs PHP,
dotfiles denied, long cache headers on `/build`, `/brand`, `/sounds`, security headers, gzip, 10M body limit).
Reverb stays on 127.0.0.1:8080; Apache exposes `/app/` (WebSocket via `RewriteRule ... ws://` with `[P]`) and `/apps/` (HTTP).
Modules needed: `proxy proxy_fcgi proxy_http proxy_wstunnel rewrite headers ssl deflate`.
The certificate was issued with `certbot certonly --webroot -w /var/www/certbot` (renewal: `certbot.timer`; reload Apache after renewal if needed).

## PHP 8.4, own FPM pool
The VM uses PHP 8.4 (the app needs ^8.3). `deploy/php-fpm/lamma-pool.conf` was installed as `/etc/php/8.4/fpm/pool.d/lamma.conf`
with `8.3` replaced by `8.4`, `pm.max_children = 12` (shared RAM), and `opcache.validate_timestamps=0` for this pool only.
Because opcache no longer checks files, `deploy/deploy.sh` now runs `sudo -n systemctl reload php8.4-fpm` (it is skipped if sudo is not
allowed). The sudoers rule `/etc/sudoers.d/lamma-fpm` allows only that one command for user `lamma`. Set `FPM_SERVICE` for another version.

## GCP specifics
- **Firewall:** the instance needs the network tags `http-server` and `https-server` (or a VPC rule for tcp:80,443). Never open 8080, 3306 or 6379.
- **Cert renewal:** webroot certs need `/etc/letsencrypt/renewal-hooks/deploy/reload-apache.sh` (`systemctl reload apache2`).
- **Static IP:** an ephemeral external IP changes on stop/start, which breaks DNS and an sslip.io name.
  `gcloud compute addresses create <name> --region=<region> --addresses=<current-ip>` promotes it.
- **OS Login:** off on this VM (`enable-oslogin` unset). If enabled, `~/.ssh/authorized_keys` is ignored for OS Login users: add the CI key
  through `gcloud compute os-login ssh-keys add` for a service account, or use project/instance metadata SSH keys.
- **Port 25 is blocked outbound.** Use SMTP on 587/465 or an HTTP mail API.
- **sslip.io:** `<ip-with-dashes>.sslip.io` works but Let's Encrypt limits certificates per registered domain each week; do not re-issue repeatedly.
- **Swap:** a 2 GB `/swapfile` with `vm.swappiness=10` keeps Composer and the Vite build from running out of memory on 4 GB.
- **cron** was not installed on the image; `apt install cron` is required for `/etc/cron.d/lamma` (scheduler and nightly backup).
- **Node:** NodeSource Node 22 in `/usr/bin` so the `lamma` user and CI (non-interactive SSH) find `node`/`npm`.

## Redis and Supervisor
Redis: bind 127.0.0.1 and ::1, `protected-mode yes`, `supervised systemd`, `maxmemory 384mb`, `noeviction`.
Supervisor: `minfds=10000` in `/etc/supervisor/supervisord.conf`; the two kit programs are installed unchanged (`/usr/bin/php` is 8.4 here).
