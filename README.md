# Litter Pickup Service — WordPress Theme

Custom WordPress theme for **litterpickupserviceatsuperninetyfour.com**, matching the Super Ninety Four Litter Pickup Service product page. No plugins required.

## Install

1. Upload this repo folder to `wp-content/themes/litter-pickup-service/` (or let GitHub Actions deploy it).
2. In WP Admin → Appearance → Themes, activate **Litter Pickup Service**.
3. Settings → Reading → ensure a static front page is selected (the theme creates a Home page on activation).
4. Set the site URL to `https://litterpickupserviceatsuperninetyfour.com`.

## Features

- Front page recreates the litter pickup landing (hero, can/cannot lists, pricing card, quote form)
- Built-in quote form emails `admin_email` via `wp_mail` (no contact plugin)
- Auto-creates Privacy, Terms, Cookie, and Refund pages on activation
- League Gothic + Open Sans typography, mauve-to-charcoal gradient, dark pricing card, red CTA

## GitHub deploy

On every push to `main`, `.github/workflows/deploy.yml` syncs the theme over SSH/rsync (DreamHost VPS has SSH on 22; FTP is not exposed).

Add these repository secrets:

| Secret | Example |
|--------|---------|
| `SSH_HOST` | `vps72256.dreamhostps.com` |
| `SSH_USERNAME` | VPS SSH user |
| `SSH_PRIVATE_KEY` | Deploy key private key (ed25519/RSA) |
| `SSH_TARGET` | `/home/USER/litterpickupserviceatsuperninetyfour.com/wp-content/themes/litter-pickup-service/` |

Install the matching public key in `~/.ssh/authorized_keys` on the VPS.

## Local structure

```
style.css          Theme header
functions.php      Setup, assets, quote handler, activation
front-page.php     Landing page
header.php / footer.php / page.php / index.php
assets/css/main.css
assets/js/main.js
assets/images/
.github/workflows/deploy.yml
```
