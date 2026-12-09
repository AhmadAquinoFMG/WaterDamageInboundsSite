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
| `newsbreak_pixel_id` | NewsBreak Pixel ID (fires `pageload`). Leave empty to disable |
| `callgrid_organization_id`, `callgrid_campaign_source_id` | CallGrid IDs for dynamic number insertion. Leave either empty to disable |
| `allow_phone_override` | When `true`, the number can be changed from the URL (see below) |

> `phone_tel` is set to `+18554639791`. Every page load starts on this number, and it's also the fallback when the CallGrid pool runs out of numbers.

### Per-source phone numbers

With `allow_phone_override` set to `true`, you can give each traffic source its own number in the URL:

```
https://yourdomain.com/?phone=+18885551234&display=(888)%20555-1234
```

The number is checked first: it must be 10 to 15 digits, with an optional leading `+`. If it fails the check, the page uses the number from `config.php`.

## CallGrid number pool

The page loads CallGrid as soon as it opens, using the **Water Damage - 1st Party Traffic** campaign source. Every call button starts on the number from `phone_tel` in `config.php`. When CallGrid assigns a tracking number from the pool, the buttons switch to it. If the pool runs out of numbers, or CallGrid is slow or blocked, no tracking number arrives and the buttons keep the number from `config.php` (`+18554639791`).

Code: [includes/callgrid.php](includes/callgrid.php). To show the number as text anywhere on the page, wrap it in an element with the class `js-phone-display`. CallGrid updates it the same way it updates the buttons.

## Tracking

Each tracking tag loads only if its ID is set in `config.php`. Every call button fires a conversion event:

- **Meta:** `fbq('track', 'Contact')`
- **Google:** `gtag('event', 'click_to_call')`
- **TikTok:** `ttq.track('Contact')`

**NewsBreak:** if the URL has an `nb_cid` or `newsbreak_cid` parameter, the click ID is put on the page URL as both `nb_cid` and `newsbreak_cid` before CallGrid loads, so CallGrid can read either one.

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
