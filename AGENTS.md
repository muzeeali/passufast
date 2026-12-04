# Pass U Fast Driving School — Agent Context

## Project
Static PHP website for a driving school. All business data is in `includes/config.php`.

## Tech Stack
- PHP (plain, no framework)
- Vanilla CSS (`css/style.css`)
- Vanilla JS (`js/main.js`)
- ImageMagick (for image processing tasks)

## Structure
```
├── includes/          # header.php, footer.php, config.php
├── css/style.css      # all styles (single file)
├── js/main.js         # all JS (single file)
├── assets/images/     # .webp images only
├── about.php
├── contact.php        # has contact form + mail handler
├── courses.php
├── index.php          # homepage with hero carousel
├── results.php
├── services.php
└── design.md          # full design system reference
```

## Key Conventions
- All business data lives in `includes/config.php` — edit there, reflects everywhere
- Images must be `.webp` format only
- SVG icons in `$icons` array in `config.php`, rendered via `icon('name')`
- Hero carousel on `index.php` and `contact.php` (controlled by `data-carousel` attribute)
- Design tokens (colors, spacing, fonts) are CSS custom properties in `:root` in `style.css`

## Reference
See `design.md` for full design system: colors, typography, spacing, components, responsive breakpoints.
