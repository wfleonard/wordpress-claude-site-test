# saxonwordpress.com

Custom WordPress theme and tooling for saxonwordpress.com.

Author: William Leonard, CTI Global, bill.leonard@cticorp.com

## Layout

```
wp-content/themes/saxon/                Custom "Saxon" theme (copy this folder to the server)
wp-content/plugins/saxon-contact-form/  Contact form plugin
wp-content/plugins/saxon-seo-basics/    SEO basics plugin (meta, social tags, schema)
wp-content/plugins/saxon-social-login/ Sign in with Google or Microsoft on the login screen
wp-content/mu-plugins/saxon-smtp.php    Sends all WordPress email through Google Workspace
wp-content/mu-plugins/saxon-emails.php  Saxon Enterprises branded account emails
wp-content/mu-plugins/saxon-admin-only.php  Only administrators can sign in; registration is off
wp-content/mu-plugins/saxon-main-site.php  Ties this site to saxonenterprises.net (schema, canonicals, banner)
content/home.html                       Block content of the home page (portfolio, services, process)
content/pricing.html                    Block content of the Pricing page (sample packages)
tools/seed-content.php                  Creates the starter pages, menus and reading settings
tools/router.php                        Router for PHP's built in server (local testing only)
tools/dev-mail-log.php                  Must use plugin that logs wp_mail() to a file (local testing only)
```

## Saxon theme

A classic PHP theme built from scratch: no page builder, no jQuery, no third party libraries.
Markup lives in PHP templates, styles in `assets/css/main.css`, behavior in `assets/js/navigation.js`.

* Responsive layout with a fluid type scale and a collapsible small screen menu (works without JavaScript too).
* Accessibility: skip link, visible focus, landmark labels, `aria-expanded` menu toggle with Escape to close, 44px touch targets, AA colour contrast, reduced motion support.
* Page templates: **About**, **Services** (lists child pages as cards), **Contact** (content column plus contact details) and **Wide** (a wide content area for card grids, columns and pricing tables).
* Block styles: **Card** and **Pricing card** for Group and Column blocks. Add the class `is-featured` to highlight one pricing card, `pricing-badge` to a paragraph for its label, `pricing-price` and `pricing-period` for the price line. `work-card`, `eyebrow`, `steps` and `step-number` style the home page portfolio and process sections.
* Static home page (`front-page.php`) with an editable hero, the Home page content and the latest posts.
* Header: a **Log in** button for visitors (plus **Register** when the site allows registration), and **My account** and **Log out** for signed in users, each returning to the current page.
* Login, registration and password screens show the Saxon Enterprises logo (the Customizer logo, or `assets/images/saxon-enterprises-logo.png`) in the brand red. `assets/images/saxon-icon.png` is the 512px site icon to set under Appearance, Customize, Site Identity.
* Customizer: **Home page hero** (heading, text, two buttons) and **Contact details** (phone, email, address, hours) shown in the footer and on the Contact page.
* `theme.json` supplies the editor colour palette and font sizes; a **Card** block style is registered for Group and Column blocks.

## Plugins

Both plugins are written from scratch: plain PHP, separate CSS and JavaScript files, no jQuery, no build step. Each has a `readme.txt` with the full detail.

**Saxon Contact Form** (`[saxon_contact_form]` shortcode or the **Contact form** block, already placed on the seeded Contact page)

* Nonce check, every field sanitized and length checked, all output escaped, Reply-To built only from validated values.
* Spam: honeypot field, a signed single use form token (3 second minimum, 1 day maximum, no replays), atomic rate limits per visitor, per email address and for the whole form, disposable and dead email domains refused, content checks (links in the name, link markup, shorteners, non Latin text, spam phrases) and Akismet when it is active. Bots get a fake success; suspected spam is kept as Pending under Messages instead of being emailed. Email addresses in page content are encoded against scrapers.
* Email through `wp_mail()` to the addresses under Settings, Contact form (admin email by default). Use an SMTP plugin or the host's mail service so delivery is reliable.
* Optional copy of each message under **Messages** (admins only), wired into the WordPress personal data export and erase tools.
* Works without JavaScript; with it, inline validation and submit without reload.

**Saxon SEO Basics** covers only what core does not: meta descriptions, Open Graph and Twitter tags, JSON-LD (Organization, WebSite, WebPage, BreadcrumbList, BlogPosting), a per page SEO title, description and noindex box, and lastmod dates in the core sitemap. Core keeps the title tag, canonical links, robots meta and `/wp-sitemap.xml`. It switches itself off if Yoast, Rank Math, All in One SEO, SEOPress or The SEO Framework is active. Set the home page description and default share image under Settings, SEO basics.

**Saxon Social Login** adds "Sign in with Google" and "Sign in with Microsoft" under the normal login form. When Settings, General, "Anyone can register" is on, a first time Google or Microsoft sign in creates a Subscriber account (and the email and password registration form gets a spam trap); otherwise only existing users can sign in. A verified Google address that matches a user's email works straight away; a Microsoft account is connected once from the user's profile. Client ids and secrets go in `wp-config.php` and the redirect URI is `/wp-json/saxon-sso/v1/callback`; `readme.txt` has the Google and Microsoft setup steps.

## Main site link (Saxon Main Site)

`wp-content/mu-plugins/saxon-main-site.php` presents this site as the WordPress workshop of Saxon Enterprises, Inc. rather than a separate business, so search engines and AI assistants credit saxonenterprises.net:

* The Saxon SEO Basics graph names the same organization as saxonenterprises.net (`https://saxonenterprises.net/#org`, Tinton Falls, NJ, (732) 673-4260) instead of a local one.
* The home, Work, Services, Pricing, About and Contact pages repeat the main site, so their canonical points to the matching saxonenterprises.net page. Blog posts keep their own.
* A banner under `wp_body_open` links to the main site; the theme footer credits Saxon Enterprises, Inc.

Keep the organization details identical to saxonenterprises.net (`scripts/build.mjs`, `ORG`).

## Account emails (Saxon Emails)

`wp-content/mu-plugins/saxon-emails.php` replaces the WordPress welcome, new user notice, password reset, password changed and password set notices with Saxon Enterprises branded HTML emails (logo from the Customizer, plain text version included). People who signed up with Google or Microsoft are told they can keep using that button and that a password is optional.

## Email (Saxon SMTP)

`wp-content/mu-plugins/saxon-smtp.php` is a must use plugin (no settings screen, nothing to activate) that routes every `wp_mail()` through Google Workspace. It does nothing until `SAXON_SMTP_FROM` is defined in `wp-config.php`:

```
define( 'SAXON_SMTP_FROM', 'you@yourdomain.com' );
define( 'SAXON_SMTP_FROM_NAME', 'Saxon Enterprises' ); // optional
```

By default it uses Google's SMTP relay (`smtp-relay.gmail.com:587`, TLS, no password). In admin.google.com, under Apps, Google Workspace, Gmail, Routing, SMTP relay service, allow only addresses in your domains, accept mail only from the server's IP address and require TLS. The plugin connects over IPv4 so it matches an IPv4 allowlist. Defining `SAXON_SMTP_PASS` (a Google App Password) switches it to `smtp.gmail.com` with login instead. Failures are written to the PHP error log.

## Local development

```
# WordPress root with the SQLite Database Integration plugin as the db.php drop in
ln -s "$PWD/wp-content/themes/saxon" /path/to/wordpress/wp-content/themes/saxon
php -S localhost:8080 -t /path/to/wordpress tools/router.php
ln -s "$PWD/wp-content/plugins/saxon-contact-form" /path/to/wordpress/wp-content/plugins/
ln -s "$PWD/wp-content/plugins/saxon-seo-basics" /path/to/wordpress/wp-content/plugins/
mkdir -p /path/to/wordpress/wp-content/mu-plugins && ln -s "$PWD/tools/dev-mail-log.php" /path/to/wordpress/wp-content/mu-plugins/
php tools/seed-content.php /path/to/wordpress --demo-contact
```

Activate both plugins under Plugins. With `dev-mail-log.php` installed, contact form emails land in `wp-content/dev-mail.log` instead of being sent.

`--demo-contact` fills the contact details with obvious placeholders; leave it off on a real site and set them in the Customizer instead.

## Deploying

Upload `wp-content/themes/saxon` to the server's `wp-content/themes/` and both folders under `wp-content/plugins/` to the server's `wp-content/plugins/` (never `tools/dev-mail-log.php`), upload `wp-content/mu-plugins/saxon-smtp.php`, `saxon-emails.php` and `saxon-main-site.php` to the server's `wp-content/mu-plugins/` and add its `wp-config.php` lines, activate the theme under Appearance, Themes and the plugins under Plugins, then assign page templates and menus (or run `wp eval-file tools/seed-content.php` after a database backup).
