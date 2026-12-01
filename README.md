# Water Damage Inbound Call Lander

A single-page PHP landing page that drives inbound phone calls for emergency water damage restoration. It has no forms and no database. Every call-to-action is a `tel:` link.

## Requirements

- PHP 7.4 or newer (tested on PHP 8.5)
- Any host that runs PHP (Apache, Nginx + PHP-FPM, shared hosting)

## Quick start

```bash
php -S localhost:8000
```

Then open http://localhost:8000.

## Configuration

All settings live in [config.php](config.php):

| Key | Purpose |
| --- | --- |
| `phone_tel` | Number that gets dialed, in E.164 format (e.g. `+18885551234`) |
| `phone_display` | Number as users see it (e.g. `(888) 555-1234`) |
| `site_name`, `page_title`, `meta_description` | SEO and Open Graph tags |
| `meta_pixel_id` | Meta (Facebook) Pixel ID. Leave empty to disable |
| `ga4_id` | Google Analytics (`G-…`) or Google Ads (`AW-…`) ID. Leave empty to disable |
| `tiktok_pixel_id` | TikTok Pixel ID. Leave empty to disable |
| `allow_phone_override` | When `true`, the number can be changed from the URL (see below) |

> **Before going live:** `phone_tel` ships as the placeholder `+10000000000`. Replace it, or the call buttons will dial nowhere.

### Per-source phone numbers

With `allow_phone_override` set to `true`, you can give each traffic source its own number in the URL:

```
https://yourdomain.com/?phone=+18885551234&display=(888)%20555-1234
```

The number is checked first: it must be 10 to 15 digits, with an optional leading `+`. If it fails the check, the page uses the number from `config.php`.

## Tracking

Each tracking tag loads only if its ID is set in `config.php`. Every call button fires a conversion event:

- **Meta:** `fbq('track', 'Contact')`
- **Google:** `gtag('event', 'click_to_call')`
- **TikTok:** `ttq.track('Contact')`

**NewsBreak:** if the URL has a `newsbreak_cid` parameter, its value is saved in a `newsbreak_cid` cookie for 30 days. This snippet always runs, whatever is set in `config.php`.

## Project structure

```
├── index.php                  # The landing page
├── config.php                 # Phone number, SEO, tracking IDs
├── includes/
│   ├── bootstrap.php          # Loads config, escaping helper, phone override
│   └── tracking-head.php      # Conditional Meta / Google / TikTok tags
└── assets/
    ├── css/style.css          # Page styles
    └── img/favicon.svg        # Favicon
```

## Editing content

- **Text:** the list items for the two info cards and the photo strip are arrays at the top of [index.php](index.php). Edit them there. The rest of the text is in the HTML below them.
- **Images:** the photos and the hero background load from Unsplash. To use your own, put them in `assets/img/` and update the `$photos` array in `index.php` and the hero `background` in `assets/css/style.css`.
- **Colors:** the red call-button color is `#e10600` in `style.css`. The `theme-color` meta tag in `index.php` uses the same red.
