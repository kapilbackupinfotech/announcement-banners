# Announcement Banners

A WordPress plugin for creating configurable announcement and hero banners with scheduling, placement controls, responsive media, CTA buttons, close behavior, and import/export support.

## Features

- Custom **Announcement Banners** post type in the WordPress admin.
- Enable or disable each banner individually.
- Priority-based display so the highest-priority active banner is shown first.
- Automatic placement at the top of `<body>`, after the site header, or manual shortcode-only rendering.
- CSS position options: relative, static, absolute, fixed, sticky, and fixed footer banner.
- Custom z-index control.
- Close button with browser storage and optional expiration.
- Background images, mobile background image override, gradients, text color, font size, max width, and aspect ratio settings.
- Multiple logo or center images with sortable admin controls.
- Heading and description typography controls.
- Multiple CTA buttons with URL, colors, hover colors, icons, and new-tab support.
- Start date, end date, and day-of-week scheduling.
- Display rules for disabling banners on selected pages, all posts, or matching URL paths.
- Custom CSS and JavaScript per banner.
- JSON import/export for moving banners between sites.
- SVG upload support.

## Requirements

- WordPress 5.8 or newer recommended.
- PHP 7.4 or newer recommended.
- A theme that supports `wp_body_open` is recommended for automatic top-of-body placement.

## Installation

1. Download or clone this repository into your WordPress plugins directory:

   ```bash
   wp-content/plugins/announcement-banners
   ```

2. Activate **Announcement Banners** from **Plugins** in the WordPress admin.
3. Go to **Announcement Banners > Add New** to create your first banner.

## Usage

### Automatic Display

Create a banner, enable it, publish it, and choose a placement:

- **Insert at top of `<body>`**: renders on `wp_body_open`.
- **Insert after site header**: renders on `wp_body_open`, then moves after the first `<header>` element with a frontend script.
- **Manual shortcode only**: does not render automatically.

Only the highest-priority active banner is displayed automatically.

### Shortcode

Use the shortcode shown in the banner editor:

```text
[hero_banner id="123"]
```

Replace `123` with the banner post ID.

## Banner Settings

### General

- Visibility toggle
- Display priority
- Close button
- Close expiration
- Placement

### Style And Layout

- Background image
- Mobile background image
- Text color
- Gradient colors and direction
- Font size
- Max width
- Z-index
- CSS position
- Aspect ratio

### Content

- Heading
- Description
- Logo or image list
- CTA buttons
- Global banner link

### Scheduling And Conditions

- Start date
- End date
- Active days of the week
- Disable on selected pages
- Disable on all posts
- Disable by URL path, including `*` wildcards

## Import And Export

Use **Announcement Banners > Import / Export** to:

- Export all banners to a JSON file.
- Import banners from a previously exported JSON file.

Imported banners are created as new posts and do not overwrite existing banners.

## Development

Main files:

- `announcement-banners.php`: plugin bootstrap and asset loading.
- `includes/class-banner-post-type.php`: custom post type and admin assets.
- `includes/class-banner-meta.php`: banner settings UI and post meta saving.
- `includes/class-banner-render.php`: frontend rendering, shortcode, scheduling, and display conditions.
- `includes/class-banner-import-export.php`: JSON import/export.
- `includes/class-banner-svg.php`: SVG upload support.
- `includes/assets/css/admin.css`: admin UI styles.
- `includes/assets/css/frontend.css`: frontend banner styles.
- `includes/assets/js/admin.js`: admin media, color, date, sortable, and button controls.
- `includes/assets/js/frontend.js`: close button and expiration behavior.

## Security Notes

The plugin uses WordPress nonces for banner saving and import/export actions, sanitizes saved meta fields, escapes frontend output, and checks administrator capabilities for import/export.

## License

Add your preferred license here before publishing the repository.
