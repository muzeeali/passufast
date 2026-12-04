# Pass U Fast Driving School — Design System

> **Project:** Pass U Fast Driving School  
> **URL:** Local development — `index.html`  
> **Design Basis:** Analytics Metric Flow template (adapted for driving school)  
> **Primary Goal:** Convert visitors into booked driving lessons

---

## 1. Brand Identity

### Name
**Pass U Fast Driving School**

### Contact
- **Phone:** 07539 930786
- **Email:** passufast_drivingschool@hotmail.com

### Tagline
> Pass your test with **confidence**. Local, trusted, DVSA approved.

---

## 2. Colour Palette

| Token | Hex | Usage |
|---|---|---|
| `--primary` | `#14532D` | Dark green — navigation, hero background, section dark backgrounds, table header, testimonial section, final CTA |
| `--secondary` | `#16A34A` | Vibrant green — accent colour, buttons, badges, emphasis text, checkmark icons, link hover states |
| `--tertiary` | `#F7F8F3` | Off-white/cream — main page background, about section, metric cards, light section backgrounds |
| `--neutral` | `#111827` | Near-black — body text, headings, footer background |
| `--surface` | `#E5E7EB` | Light grey — borders, dividers, scrollbar |
| `--accent` | `#DCFCE7` | Pale green — service card icon backgrounds, table row hover, image placeholder |
| `--table-alt` | `#F3F4F6` | Very light grey — alternating table row backgrounds |
| `--white` | `#FFFFFF` | White — text on dark backgrounds, service card backgrounds, pricing table background |

### Colour Usage Rules
- **CTAs & primary actions** → `--secondary` (green) on white background
- **Dark sections** → `--primary` (dark green) background with white/light text
- **Body text** → `--neutral` (#111827) on light backgrounds, white on dark
- **Accents / decorative** → `--accent` (#DCFCE7) for subtle highlights
- **Borders** → rgba(0,0,0,0.05–0.08) or `--surface`

---

## 3. Typography

### Font Stack

| Role | Family | Fallback |
|---|---|---|
| Display / Headings | `Inter` (700 weight) | `'SF Pro Text'`, `-apple-system`, `sans-serif` |
| Body | `Inter` (400, 500, 600) | `'SF Pro Text'`, `-apple-system`, `sans-serif` |
| Monospace / Metrics | `JetBrains Mono` (400, 500) | `'SF Mono'`, `monospace` |

**Source:** Google Fonts (`Inter` + `JetBrains Mono`)

### Type Scale

| Element | Size | Weight | Line Height | Letter Spacing |
|---|---|---|---|---|
| Hero headline | `clamp(2.5rem, 5vw, 4rem)` | 700 | 1.08 | -0.02em |
| Section title | `clamp(1.75rem, 3.5vw, 2.25rem)` | 700 | 1.2 | -0.01em |
| Section label | `0.75rem` | 500 | — | +0.05em (uppercase) |
| Body text | `1rem` | 400 | 1.6 | normal |
| Small text | `0.875rem` | 400–500 | 1.5–1.7 | normal |
| Card title | `0.9375rem` | 600 | — | normal |
| Card desc | `0.8125rem` | 400 | 1.5 | normal |
| Metric number | `clamp(2rem, 4vw, 3rem)` | 700 | 1.1 | — |
| Price / mono | `var(--font-mono)` | 700 | — | — |

---

## 4. Spacing & Layout

### Grid System
- **Max container width:** 1280px (`--max-width`)
- **Side padding:** 1.5rem (`--side-padding`)
- **Section vertical gap:** `clamp(4rem, 8vw, 8rem)` (`--section-gap`)

### Layout patterns
| Section | Grid Columns |
|---|---|
| Hero | 2 columns (content + visual) |
| Metrics | 3 equal columns |
| Services | 4 columns (→ 2 at 1024px → 1 at 480px) |
| Areas | 2 columns (→ 1 at 768px) |
| About | 2 columns (zig-zag, → 1 at 768px) |
| Testimonials | 3 columns (→ 1 at 768px) |
| Footer | 3 columns (2fr 1fr 1fr → 1 at 768px) |

### Border Radius
| Token | Value | Usage |
|---|---|---|
| `--radius-sm` | 14px | Cards, tables, images, buttons |
| `--radius-md` | 28px | Reserved |
| `--radius-lg` | 42px | Reserved |
| `--radius-full` | 9999px | Pill badges, buttons, toggle indicators |

---

## 5. Component Design

### Navigation
- **Type:** Fixed, glassmorphism (`backdrop-filter: blur(12px)`)
- **Background:** `rgba(247, 248, 243, 0.88)` → `0.96` on scroll
- **Height:** 64px
- **Logo:** Dark green square icon with "P" + text "Pass U Fast"
- **Links:** Results, Services, Courses, About, Book Now (CTA button)
- **Mobile:** Hamburger toggle → full-width dropdown menu
- **Active state:** Underline indicator on current section

### Hero Section
- **Background:** Dark green (`--primary`) with dot pattern overlay
- **Layout:** 2-column split — left content, right visual
- **Badges:** 3 pill badges (DVSA Approved, Intensive Courses, 5-Star Rated)
- **Headline:** Large, bold, with green emphasis on key word
- **Subtext:** 72ch max-width, white at 75% opacity
- **CTAs:** "Book Your First Lesson" button + phone number with icon
- **Visual:** Dot cluster animation (12 floating circles + connecting lines + floating metric labels)

### Metrics Strip
- **Background:** White
- **3 cards:** 85%+ (pass rate), 4.9 (star rating), 500+ (learners)
- **Hover effect:** Subtle lift + shadow

### Services Grid
- **Background:** Off-white (`--tertiary`)
- **Section divided into sub-groups:** "For New Learners" (8 cards), "For Qualified Drivers" (6 cards)
- **Each card contains:** Icon in green accent box, title, description
- **Hover:** TranslateY(-3px) + shadow
- **14 service cards covering:** Beginner, Intensive, Partly Trained, Automatic, Theory Test Support, Nervous Drivers, Disabled/Autistic, Test Preparation, Refresher, Pass Plus, Motorway, Confidence Building, Eco/Night Driving, Flexible Pick-up

### Pricing Table
- **Background:** White
- **8 rows** with course name, duration, details, price, CTA button
- **Pricing tiers:**
  - Standard Lesson (2hr) — £75
  - Saver Pack (10hr) — £360 [Popular]
  - Intensive Pack (20hr) — £710 [Best Value]
  - Complete Package (35hr + test fees) — £1,400
  - Test Day Hire (3hr) — £110
  - Motorway / Refresher — £40/hr
  - Pass Plus (~7hr) — £220
  - Intensive Course — POA
- **Badge pill:** Green/light-green indicator for popular/best-value options
- **Footer note:** Free handouts + progress card + no hidden fees

### About/Instructor Section
- **Background:** Off-white (`--tertiary`)
- **2-column zig-zag layout** (image placeholder + text)
- **Content:** Instructor experience (3+ years), DVSA approved, free handouts, flexible scheduling
- **6 checkmarks** with green icons

### Areas Covered
- **Background:** White
- **2-column grid**
- **Card 1:** Location list (Keswick, Penrith, Greystoke, Wigton, Carlisle, Ambleside)
- **Card 2:** Opening hours (Mon–Fri 9–8:30, Sat closed, Sun 9:30–7:30)
- **Full-width note:** Call to action for uncovered areas

### Testimonials
- **Background:** Dark green (`--primary`)
- **3 dark cards** with gold star ratings, student quotes, author avatar + name
- **Hover:** TranslateY(-3px)

### Final CTA
- **Background:** Dark green with dot pattern
- **Centered layout:** Headline, description, prominent phone CTA button
- **Contact links:** Email + Phone below CTA

### Footer
- **Background:** Near-black (`--neutral`)
- **3-column grid:**
  1. Logo + tagline
  2. Quick links (Results, Services, Courses & Pricing, About, Areas Covered, Contact)
  3. Contact info + opening hours
  
- **Bottom bar:** Copyright notice with divider

---

## 6. Animation & Interaction

### Scroll-Triggered Reveal
- **Library:** IntersectionObserver (vanilla JS)
- **Class:** `.reveal` — single elements fade + translate up
- **Class:** `.reveal-stagger` — children animate sequentially with 80ms delays (up to 8 children)
- **Duration:** 420ms (`--duration-slow`)
- **Easing:** `cubic-bezier(0.22, 1, 0.36, 1)` (`--ease-out`)

### Hover States
- **Buttons:** Background darken, lift (-1px to -3px), shadow increase
- **Cards:** TranslateY(-2px to -3px), box-shadow increase
- **Links:** Colour transition, underline scale animation

### Navigation Effects
- **Scroll:** Nav becomes more opaque, adds shadow
- **Active link:** Underline scales from 0 to full width
- **Mobile:** Hamburger icon animates to X, menu slides down

### Hero Animations
- **Dot cluster:** CSS `@keyframes floatDot` with randomized `--dx`, `--dy` per node
- **Metric floats:** `@keyframes floatMetric` — gentle up-down oscillation with staggered delays
- **Connecting lines:** Static SVG lines between dot nodes

---

## 7. Responsive Breakpoints

| Breakpoint | Changes |
|---|---|
| **1024px** | Services grid: 4 → 2 columns |
| **768px** | Hero: 2 → 1 column, centered text; Metrics: 3 → 1 column; About: 2 → 1 column; Testimonials: 3 → 1 column; Nav: desktop → hamburger; Areas: 2 → 1 column; Footer: 3 → 1 column |
| **640px** | Pricing table: reduced cell padding, smaller font |
| **480px** | Services grid: 2 → 1 column |

---

## 8. CSS Architecture

### File Structure
```
css/
  style.css    ← All styles (single file, ~1000 lines)
```

### Organisation
1. Reset & Base (box-sizing, CSS variables, html/body defaults)
2. Utility (`.container`, `.sr-only`)
3. Reveal Animations (IntersectionObserver classes)
4. Buttons (`.btn`, `.btn-primary`, `.btn-ghost`, `.btn-outline-light`)
5. Navigation (`.nav`, mobile responsive)
6. Hero (`.hero`, dot grid, dot cluster, metric floats)
7. Section Base (`.section`, `.section__title/desc/label`)
8. Metrics (`.metrics__grid`, `.metric-card`)
9. Services (`.services__grid`, `.service-card`)
10. Areas (`.areas__grid`, `.area-card`, `.hours-row`)
11. Courses / Pricing Table (`.course-table`, `.badge-pill`)
12. About (`.about__grid`, `.about__checks`)
13. Testimonials (`.testimonials__grid`, `.testimonial-card`)
14. Final CTA (`.cta-final`)
15. Footer (`.footer`, 3-column grid)
16. Keyframes (`@keyframes floatDot`)
17. Scrollbar styling

### CSS Custom Properties (Design Tokens)
```css
--primary, --secondary, --tertiary, --neutral, --surface, --accent, --table-alt, --white
--font-display, --font-body, --font-mono
--radius-sm, --radius-md, --radius-lg, --radius-full
--max-width, --side-padding, --section-gap
--ease-out, --duration-fast, --duration-normal, --duration-slow
--z-base, --z-nav, --z-overlay, --z-modal, --z-toast
```

---

## 9. JavaScript Behaviour

### File
`js/main.js` — loaded with `defer`

### Features
1. **Mobile nav toggle** — opens/closes hamburger menu, updates `aria-expanded`
2. **Scroll shadow** — adds `.scrolled` class to navbar on scroll
3. **IntersectionObserver** — triggers `.reveal` / `.reveal-stagger` visibility
4. **Active nav link** — highlights current section link based on scroll position
5. **Dot node animation** — assigns random `--dx`, `--dy` CSS custom properties to each `.dot-node` and applies `floatDot` animation

---

## 10. Icons

All icons are **inline SVGs** (no external icon library dependency), sourced from Lucide-style open paths:
- Checkmarks (badges, feature lists)
- Phone, Email
- Star (testimonials)
- Layers, Clock, User, Award, Shield, Map-pin
- Service-specific icons (steering wheel, shield, clock, etc.)
- Navigation hamburger (3-line → X animation)

---

## 11. Performance & Accessibility

- **Images:** Zero external images — everything is SVG or CSS shapes
- **Fonts:** Google Fonts with `preconnect`, `display=swap`
- **Animations:** `prefers-reduced-motion` respected via no forced animations
- **Navigation:** `aria-label`, `aria-expanded` on mobile toggle, `role="navigation"`
- **Semantic HTML:** `<nav>`, `<section>`, `<footer>`, `<table>`, `<h1>`–`<h3>`
- **Smooth scrolling:** `scroll-behavior: smooth` on `<html>`
- **No JavaScript errors:** Verified in-browser, all interactions work
