# SurajX GST Invoice SaaS Bundle

Custom WordPress theme + plugin combo for a GST invoice SaaS experience.

## Requirements

- WordPress 6.0+
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+

## Contents

- `surajx-gii-theme` — public marketing site & customer dashboard UI
- `gst-invoice-inventory-saas` — core SaaS engine with REST API, CPTs, and OAuth helpers

## Quick Start

1. Copy the theme and plugin folders into your WordPress install:

   ```bash
   wp-content/themes/surajx-gii-theme
   wp-content/plugins/gst-invoice-inventory-saas
   ```

2. Activate the **GST Invoice Inventory SaaS** plugin.
3. Activate the **SurajX GII Theme** theme.
4. Visit **Settings → GII SaaS** to paste Google OAuth credentials.
5. Create pages using the included templates (`Front Page`, `Pricing`, `Account`, `Login`, `Register`, `Forgot Password`).

## REST Endpoints

| Endpoint | Method | Description |
| --- | --- | --- |
| `/wp-json/gii/v1/products` | GET / POST | List or create products |
| `/wp-json/gii/v1/invoices` | GET / POST | List invoices or create new GST invoice |
| `/wp-json/gii/v1/account` | GET | Returns subscription metadata for logged-in user |

All endpoints require authentication (`X-WP-Nonce`) except `/oauth/google/url`.

## Shortcodes

- `[gii_customer_dashboard]` — renders the interactive 3-tab dashboard
- `[gii_invoice_builder]` — displays the invoice builder UI

## Localization

Theme and plugin ship with `.pot` files under their respective `languages/` directories (English + Hindi ready).

## Security Notes

- Nonce validation on registration form submissions.
- REST endpoints enforce `is_user_logged_in`.
- Data sanitization and escaping applied to all dynamic output.

## Packaging

Create distributable zips from the project root:

```bash
zip -r theme.zip surajx-gii-theme
zip -r plugin.zip gst-invoice-inventory-saas
```

Upload both archives to your WordPress environment via Appearance → Themes and Plugins → Add New.
