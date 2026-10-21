# dang.ovh v9 — portfolio with project media and dark experience timeline

A lightweight bilingual portfolio built using PHP 8+, HTML, CSS and vanilla JavaScript. **No frontend build step, framework, CDN or icon-font dependency.** The technology icons are served from `assets/icons/`.

## Changes in v9

- **Experience**: a dark slate-blue section, compact timeline, different headings for industry roles and independent work, and optional expandable technical details.
- **Projects**: image-first cards on a light background, with a detail dialog. Each project can have **zero or more photographs, diagrams, videos and YouTube links**. An ordinary project detail page still works without JavaScript.
- **Illustrations**: eight local SVG conceptual visuals provide a finished design without pretending to be photos of your hardware. Replace them with actual project imagery whenever available. Each illustration is labelled clearly in English/French.
- **Contact**: the actual email address is no longer displayed as text. Visitors see **Email** or **Courriel**, linked with `mailto:`. (The destination remains available in HTML source and to mail clients, as is standard for links.)
- **Unchanged**: sky-blue centered homepage, bilingual text, local color technology logos, expandable skills, CV profile links, automatic Americas/Europe PDF choice, `PDF/working` files and optional MariaDB/JSONL analytics.

## Installation

Copy the **contents of this ZIP's `dang_ovh_v9/` folder** to your PHP-enabled document root. Preserve the directory structure.

The main pages are:

- `index.php` — main bilingual portfolio
- `project.php?lang=fr&id=chipiecam` — a standalone project detail page
- `privacy.php?lang=en` — privacy statement
- `admin/analytics.php` — private visit analytics

Static styles and scripts use a modification-time cache key; deploy PHP, CSS and JS together. Nothing has been uploaded to your live website.

## Edit project texts (French and English)

Edit the `projects` sections in:

- `data/en.php`
- `data/fr.php`

Each project must have the **same stable `id`** in both files, and can define:

```php
[
    'id'       => 'chipiecam',
    'type'     => 'EMBEDDED / SOFTWARE',
    'title'    => 'ChipieCam',
    'text'     => 'Short project card description.',
    'overview' => 'Longer project overview for its detail dialog/page.',
    'details'  => [
        'One significant design decision.',
        'A second technical feature.',
    ],
    'tags'     => ['Raspberry Pi', 'Linux', 'PHP'],
    // Optional. Leave it out entirely if no external project URL exists.
    'url'      => 'https://chipiecam.dang.ovh/',
]
```

## Add or replace images, diagrams, videos

**File to edit: `data/project_media.php`**. Put your visual files under `assets/projects/`. The layout does not require any media or URL to be present.

### One image (actual project photo)

```php
'chipiecam' => [
    'cover' => 'assets/projects/my-chipiecam.webp',
    'cover_is_concept' => false, // Removes the 'Concept illustration' label
    'items' => [
        ['type' => 'image',
         'src' => 'assets/projects/my-chipiecam.webp',
         'alt' => 'ChipieCam prototype on a workbench',
         'caption_en' => 'The finished prototype',
         'caption_fr' => 'Le prototype terminé'],
    ],
],
```

### Multiple photos / gallery

```php
'boardgamearena' => [
    'cover' => 'assets/projects/bga-menu.webp',
    'cover_is_concept' => false,
    'items' => [
        ['type' => 'image', 'src' => 'assets/projects/bga-menu.webp'],
        ['type' => 'image', 'src' => 'assets/projects/bga-board.webp'],
    ],
],
```

The modal arrows step between items. On the standalone `project.php` page they are displayed together in a responsive grid.

### Local demonstration video

```php
'chipiecam' => [
    'cover' => 'assets/projects/chipiecam-photo.webp',
    'cover_is_concept' => false,
    'items' => [
        ['type' => 'video',
         'src' => 'assets/projects/chipiecam-demo.mp4',
         'poster' => 'assets/projects/chipiecam-photo.webp',
         'caption_en' => 'Streaming and GPIO controls',
         'caption_fr' => 'Streaming et commandes GPIO'],
    ],
],
```

The video only loads when opened. Use optimized MP4 (H.264), WebM or a format supported by your visitors' browsers.

### YouTube video

```php
'pilot-assistance' => [
    'cover' => 'assets/projects/flight-test.webp',
    'cover_is_concept' => false,
    'items' => [
        ['type' => 'youtube', 'youtube_id' => 'XXXXXXXXXXX'], // Exact 11-character video ID
    ],
],
```

YouTube is only embedded in the modal after a user opens the detail view; the standalone page has an external watch link. Use a locally hosted video if you want to avoid third-party content entirely.

### Technical diagram or no media at all

Use `['type' => 'diagram', 'src' => 'assets/projects/architecture.svg']` in `items`, or leave `items` as `[]`. In the latter case the cover illustration remains as the only visual in the modal. To remove even the cover, set `'cover' => ''`.

**Note:** all SVGs in `assets/projects/` shipped with v9 are **concept illustrations**, not accurate images of the actual projects. They contain no text, so the bilingual page copy remains translated.

## Where to edit appearance

- `assets/css/style.css`: Experience colours start at `.experience-section`; Projects cards start at `.project-section`.
- `assets/js/main.js`: mobile navigation, technology-icon fallbacks and project modal/gallery.

Default palette: light sky-blue homepage; experience background `#142d46`, accent `#87d2ff`; project background `#f9fcff` → `#edf6fd`.

## CVs

The 16 latest source PDFs from your `PDF/working/` folder are still included and unchanged. The correct PDF language follows the website language. Americas is the default; positive Europe geolocation selects the Europe version. Clicking a role opens the matching PDF directly in a new tab. This site does not regenerate the PDFs.

**European page size:** the current newer `PDF/working/*_en.pdf` / `*_fr.pdf` files from the archive are US Letter. Update the LaTeX generation workflow to produce A4 for those variants when convenient.

## Analytics and privacy

Tracking remains optional; local JSONL is the default, and a MariaDB schema is in `database/schema.sql`. In production set the `DANG_ANALYTICS_PASSWORD` environment variable, protect `logs/`, `config/`, `includes/` and `database/` from HTTP access, and allow PHP write access to the logs directory when JSONL is enabled. For Nginx, configure access controls separately (Apache `.htaccess` rules do not apply to Nginx).

Location is approximate and based on a visitor IP lookup. Your privacy notice is in `privacy.php`.

## Local quality checks

Syntax validation: run `find . -name '*.php' -print0 | xargs -0 -n1 php -l`.

This is a prototype: review project details, photos, CV contents and analytics security before deploying to a public server.
