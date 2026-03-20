# Nanma Branding — WordPress Theme

> Custom WordPress theme developed as part of the **Web Developer position application** at Nanma Branding

---

## 🌐 Live Preview

**[WebPreview](https://nanmabranding.com/)**

---

## Overview

A fully custom WordPress theme built from scratch to match Nanma Branding's visual identity — dark navy palette, bold typography, red accent system, and smooth scroll-triggered animations. The theme covers the agency's core sections: hero, about, services, portfolio, and contact — all on a performant single-page layout.

---

## Features

- **SCSS architecture** with variables, partials, and component-scoped keyframes
- **Scroll-triggered animations** via Intersection Observer — staggered card reveals, line sweeps, float effects
- **Contact Form 7** — contact form with every submission permanently stored in the WordPress database (accessible via **Dashboard → Contact Forms**)
- **Google Sheets integration** — all CF7 submissions are also mirrored in real time to a connected Google Sheet via **Settings → CF7 → Google Sheets**
- **Rank Math SEO** — meta titles, descriptions, Open Graph, schema markup, and sitemap configured
- **Lighthouse performance tested** — see scores below
- **Fully responsive** — mobile-first development
- **WordPress search page** — custom `search.php` with results grid, filter pills (All / Blog / Pages), and no-results state

---

## Contact Form

The contact form is built with **Contact Form 7** and has two persistence layers:

### 1 · WordPress Database (CF7 DB )

Every submission is saved permanently to the WP database via the [CF7 DB](https://wordpress.org/plugins/contact-form-cfdb7/) companion plugin.

```
WordPress Dashboard → Contact Forms
```

No submission is ever lost — even if the Google Sheets sync fails.

### 2 · Google Sheets Sync

Submissions are mirrored to a connected Google Sheet in real time.

```
WordPress Dashboard → Settings → CF7 → Google Sheets
```

## Performance — Lighthouse

Tests run on the live URL in an incognito window (Chrome DevTools → Lighthouse → Mobile & Desktop).

### Desktop

| Metric | Score |
|---|---|
| Performance | 100 |
| Accessibility | 91 |
| Best Practices | 100 |
| SEO | 100 |

> 📷 _Screenshot placeholder — replace with your Lighthouse report image_
> ```
> ![Lighthouse Desktop](./screenshots/lighthouse-desktop.png)
> ```

### Mobile

| Metric | Score |
|---|---|
| Performance | 95 |
| Accessibility | 94 |
| Best Practices | 92 |
| SEO | 100 |

## Tech Stack

| Layer | Technology |
|---|---|
| CMS | WordPress 6.9.4 |
| Templating | PHP (custom theme, no page builder) |
| Styling | SCSS → compiled CSS -> Minified CSS |
| Forms | Contact Form 7 + CF7 DB |
| Sheet Sync | CF7 Google Sheets Connector |
| SEO | Rank Math |
| Fonts | Google Fonts — Syne, DM Sans |

---


## Local Setup

```bash
# Clone into your wp-content/themes directory
# Activate the theme
# WordPress Dashboard → Appearance → Themes → Nanma Branding → Activate

# Install required plugins
# - Contact Form 7
# - CF 7 DB
# - WP SMTP
# - Rank Math SEO
```

---

## Plugin Dependencies

| Plugin | Purpose | Required |
|--------|--------|----------|
| [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) | Contact form rendering | Yes |
| [CF7 DB](https://wordpress.org/plugins/contact-form-cfdb7/) | Mirrors submissions to Google Sheets | Yes |
| [Rank Math SEO](https://rankmath.com/) | SEO, schema, sitemap | Yes |
| [WP SMTP](https://wordpress.org/plugins/wp-smtp/) | SMTP email sending | Yes |
---

## Author

Developed by **[Rahul Thomas]**

---

*Submitted as part of the Web Developer position application at Nanma Branding.*