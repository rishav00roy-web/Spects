# spects.in

Official website of SPECTS (Sardar Patel Events cum Talent Search), Patna.

Whatever is on `main` goes live on Hostinger in about a minute (Git auto-deploy into `public_html`).

## How it fits together

- **Pages** are PHP files with plain HTML inside: `home.php`, `upl.php`, `rules.php`, `gallery.php`, `sponsors.php`, `talent.php`, `volunteer.php`, `pay.php`, `privacy.php`, `404.php`. Shared header and footer: `inc/layout.php`. Clean addresses (`/upl`, `/rules` …) come from `.htaccess`.
- **`index.php`** shows the launch banner (`index.html`, with a countdown) until the launch time set in the admin, then the full site. `/?preview=1` shows the full site early.
- **Styles and scripts**: `styles.css`, `js/site.js` (menu, Hindi/English switch, forms, live score strip, visitor count), `main.js` (home page motion with GSAP), one small script per page in `js/`.
- **Hindi**: any element with `data-hi="…"` switches to that text when a visitor picks हिंदी.
- **Data** lives in Hostinger MySQL. `api/public.php` serves it, `api/submit.php` takes form entries, `api/t.php` counts visitors without cookies, `api/media.php` serves uploaded photos. Tables are created on first use (`api/_lib.php`).
- **Admin** for phones at `/admin/`: team entries, fees, enquiries, live score, fixtures, teams, news, gallery, sponsors, FAQ, downloads, fan vote, QR codes, settings and visitor dashboard.
- **Secrets** are not in git. The database login and admin password hash are in `domains/spects.in/spects-config.php` on the server, outside `public_html`. Uploaded photos are in `domains/spects.in/spects-data/`.

## Local preview

PHP 8 and MySQL/MariaDB. Put a `spects-config.php` one folder above the repo (same keys as on the server: `db_host`, `db_name`, `db_user`, `db_pass`, `admin_hash`), then `php -S 127.0.0.1:8080` with a router that maps the clean addresses, or open the `.php` files directly.
