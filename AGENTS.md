# CrossFit Harbour Landing Page Handoff

## Project Summary

This workspace contains a static HTML prototype for a one-page landing page for **CrossFit Harbour**, a CrossFit gym in Da Nang, Vietnam. The page is being built as an HTML-first prototype before converting to WordPress.

Primary file:

- `index.html`

Shared static assets/CSS/JS:

- `crossfit-harbour-landing/assets/css/landing.css`
- `crossfit-harbour-landing/assets/js/landing.js`
- `crossfit-harbour-landing/assets/images/*`

There is also an early WordPress theme scaffold in `crossfit-harbour-landing/`, but the current active deliverable is the static HTML prototype.

## Current Product Direction

Goal:

- Direct sales and company introduction for CrossFit Harbour.
- Main conversion action is class booking.
- Audience is young people, mostly mobile users, including locals, expats, and travelers in Da Nang.

Language:

- The page uses an in-page EN/VI language switcher in the header.
- It does **not** show both languages side by side.
- English is the default language.

Visual direction:

- **Harbour Industrial**
- Strong black/off-white contrast.
- Cyan is the main action/accent color.
- Sharp or very small radius corners.
- Bold condensed typography via Barlow Condensed.
- Brutalist hover states: hard shadow, mechanical lift.
- Avoid soft SaaS UI, large rounded cards, generic gradients, or emoji icons.

## Important Links

Booking:

- General booking page:
  `https://crossfitharbour.as.me/schedule/49265179/`
- Specific CrossFit booking:
  `https://crossfitharbour.as.me/schedule/49265179/appointment/49879222/calendar/8640661`

Contact/social:

- WhatsApp/phone: `+84 879 637 132`
- WhatsApp URL: `https://wa.me/84879637132`
- Email: `info@crossfitharbour.com`
- Instagram: `https://www.instagram.com/crossfitharbour/`
- Facebook: `https://www.facebook.com/crossfitharbour`
- Map fallback: `https://maps.app.goo.gl/VNSh9wJPsATaLPGq7`
- Address fallback: `23 Tran Bach Dang, Phuoc My, Ngu Hanh Son, Da Nang 50000`

Notes:

- Address and schedule should be confirmed before launch because older public sources contain historical differences.
- Booking availability/spots should not be hardcoded as real-time truth. The page currently uses demo availability badges and tells users to click a slot for live availability.

## Current Page Sections

The current `index.html` contains:

1. Sticky header
   - Logo
   - Anchor nav
   - EN/VI pill switcher
   - Booking CTA

2. Hero
   - Full-bleed gym facade image.
   - Strong headline.
   - Primary CTA: Book a class, general booking link.
   - Secondary CTA: Chat WhatsApp.

3. About
   - Short intro with `Read more` progressive disclosure.

4. Why Choose Us
   - Four brutalist cards:
     - Expert Coaching
     - Beachside Energy
     - Real Community
     - Proven Results
   - Uses custom inline SVG icons, not emoji.

5. Programs
   - CrossFit
   - Personal Training
   - Open Gym
   - CrossFit card has a direct `Book CrossFit` CTA to the specific appointment link.
   - Other cards link to the general booking page.

6. Team
   - Current preferred layout is the older readable card grid, with one modification:
     - `Pete Tran` owner card spans 2 columns on desktop.
     - 5 coach cards fill the rest of the grid.
     - `New Coach Unlocking Soon` placeholder remains and now uses a CSS-only silhouette/unlocking visual with restrained cyan/amber accents.
   - The user rejected the Owner Spotlight + hover-reveal version because there was not enough space for coach information.

7. Schedule
   - Current preferred version is the redesigned badge schedule.
   - Desktop:
     - 6 columns: Monday through Saturday.
     - Time slots are clickable links to the specific CrossFit booking URL.
     - `CrossFit` appears as a cyan class badge.
     - Demo availability badges: `Available`, `Few spots`, `Filling fast`.
     - `Morning` / `Evening` dividers.
     - JS highlights today’s column.
   - Mobile:
     - Accordion by day.
     - Today’s accordion opens by default and is highlighted.
   - A snapshot of the previous schedule exists in `snapshots/`.

8. Our Community
   - Asymmetric bento grid now uses the newer real community photos from `/Users/vincent/Desktop/gym/codex/`.
   - Mobile uses horizontal scroll-snap.

9. Reviews
   - Three testimonial cards.
   - Mobile horizontal swipe carousel.

10. Sign Up Now
   - Conversion band with booking and WhatsApp CTAs.

11. Footer / Contact
   - Three-column industrial footer on desktop:
     - Brand/services.
     - Contact details with line-art icons and label/value hierarchy.
     - Social links, quick links, and footer booking CTA.
   - Mobile stacks to one column.
   - Includes copyright grounding bar.

12. Mobile sticky CTA
   - Appears after the hero.
   - 70/30 layout: Book a class / WA.
   - Blur background and 56px+ touch target.

## Assets

Source folder from the user:

- `/Users/vincent/Desktop/gym/`

Key copied assets:

- Logo: `crossfit-harbour-landing/assets/images/logo.png`
- Hero facade: `crossfit-harbour-landing/assets/images/gym-facade.jpeg`
- Community/action:
  - `community.png`
  - `crossfit-action.png`
  - `rower.png`
  - `rings.png`
- New community demo photos:
  - `community-box-demo-1.jpg`
    - Source: `/Users/vincent/Desktop/gym/codex/675763908_3293458190824216_4637527565642884370_n.jpg`
  - `community-box-demo-2.jpg`
    - Source: `/Users/vincent/Desktop/gym/codex/678976467_2464079494020708_3385471567810013133_n.jpg`
  - `community-box-demo-3.jpg`
    - Source: `/Users/vincent/Desktop/gym/codex/680004788_1423808262880822_7255775691502708626_n.jpg`
  - `community-box-demo-4.jpg`
    - Source: `/Users/vincent/Desktop/gym/codex/680011702_2142331803221145_6862929416729741066_n.jpg`
- Owner:
  - `owner-demo.jpg`
  - Source: `/Users/vincent/Desktop/gym/677825253_2174761226697378_3646074449360204580_n.jpg`
- Coaches:
  - `coach-demo-1.jpg`
    - Source: `/Users/vincent/Desktop/gym/670372966_947740784901848_4887676219611604455_n.jpg`
  - `coach-demo-2.jpg`
    - Source: `/Users/vincent/Desktop/gym/679412533_997799952679224_6599520793543659720_n.jpg`
  - `coach-demo-3.jpg`
    - Source: `/Users/vincent/Desktop/gym/687691826_1508700584379199_1843111223167770065_n.jpg`
  - `coach-demo-4.jpg`
    - Source: `/Users/vincent/Desktop/gym/687258930_1284410013250542_7842177186379119545_n.jpg`
  - `coach-demo-5.jpg`
    - Source: `/Users/vincent/Desktop/gym/683147166_1725642495512374_7137021665303767590_n.jpg`

Coach names are placeholders until the user provides official names:

- `Harbour Coach 01`
- `Harbour Coach 02`
- `Harbour Coach 03`
- `Harbour Coach 04`
- `Harbour Coach 05`

Do not invent official names.

## Team Section Current Preference

The user prefers the readable card layout for Team because it has space for coach information.

Current intended desktop layout:

- 4-column grid.
- Row 1:
  - Owner card spans 2 columns.
  - Coach 01.
  - Coach 02.
- Row 2:
  - Coach 03.
  - Coach 04.
  - Coach 05.
  - New Coach Unlocking Soon.

Owner card:

- Uses a horizontal image at top.
- Text below follows the same normal card flow as the other cards.
- Owner card should show faces in the image. Current CSS uses:
  - `aspect-ratio: 16 / 9`
  - `object-position: center 14%`

## Schedule Section Current Preference

The user liked the newer schedule badge design.

Before changing schedule again, note that snapshots exist:

- `snapshots/index.before-schedule-badges.html`
- `snapshots/landing.before-schedule-badges.css`

The current schedule intentionally:

- Removes repeated `Live spots on booking page` copy from each cell.
- Uses one global note above the table.
- Makes time slots clickable.
- Adds class and availability badges.
- Adds Morning/Evening grouping.
- Highlights today using JS.

## JavaScript Behavior

File:

- `crossfit-harbour-landing/assets/js/landing.js`

Current behaviors:

- Sticky header scrolled class.
- Mobile CTA visibility after hero.
- About `Read more` toggle.
- Today’s mobile schedule accordion opens by default.
- Today’s desktop schedule column is highlighted.
- EN/VI switcher updates `[data-i18n]` text and stores selected language in `localStorage`.

## Verification Commands

Use these after edits:

```bash
node --check crossfit-harbour-landing/assets/js/landing.js
python3 - <<'PY'
from html.parser import HTMLParser
from pathlib import Path
class Parser(HTMLParser): pass
Parser().feed(Path('index.html').read_text())
print('html parse ok')
PY
```

For local visual testing:

```bash
python3 -m http.server 4173
```

Then open:

- `http://127.0.0.1:4173/`

Headless Chrome screenshots have been used in this project, but may require escalated permission in Codex Desktop.

## Git / Filesystem Notes

- `.gitignore` currently ignores `.DS_Store`.
- The workspace may contain generated `.DS_Store` files, but they should remain ignored.
- Do not remove snapshots unless the user explicitly asks.
- Do not convert to WordPress until the user approves the HTML prototype.

## Current Status

Current accepted design choices:

- Static HTML first, WordPress later.
- Harbour Industrial visual system.
- Team card layout with owner spanning two columns.
- Schedule badge redesign is liked by the user.
- EN/VI switcher stays in header.
- Booking links are separated between general booking and specific CrossFit booking.

Open items likely to come next:

- Replace placeholder coach names with official names.
- Refine coach bios once real information is provided.
- Further visual tuning after reviewing the static HTML in browser.
- Eventually convert the approved HTML prototype into WordPress.
