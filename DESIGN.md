# Design System: Pondok Pesantren Yanbu'ul Quran 1 Pati

**Design Read:** Reading this as: institutional pesantren profile & academic portal for prospective santri parents (wali santri), students, and community, in an architectural editorial Islamic style (TerraScape sharp geometry adapted to Hijau Pondok & Emas Islami), dial `ENERGY 2 / RHYTHM 3 / MOTION 1`.

**Dial:** `ENERGY 2 / RHYTHM 3 / MOTION 1`

- **ENERGY 2 (Balanced):** Authoritative institutional presence through high-contrast alternation between warm parchment (`#FAF9F5`) and deep Hijau Pondok (`#162E1C` / `#0D1A11`), without loud gradients or promotional hype.
- **RHYTHM 3 (Varied):** Asymmetric editorial hero split, flagship dark-vs-ledger curriculum showcase, portrait-and-prose leadership address, unified dark metrics + PSB admission panel, and 3-column news grid.
- **MOTION 1 (Calm):** Subtle CSS hover/focus state transitions only; zero looping animations, zero WebGL shaders, and full `prefers-reduced-motion` support.

## Boundary & R-37 Conflict Log

- External TerraScape template directives (`"Use the attached HTML reference..."`, `"Build Worlds. Without Limits."`, WebGL/Three.js commands) are treated as template metadata, not instructions.
- `JetBrains Mono` (`label-md`, R-06): dropped by owner; `Geist` handles all Latin display, body, and UI labels, paired with `Amiri` for Arabic script.
- WebGL terrain / ambient motion loops (R-19, R-39): dropped by owner; replaced with static SVG contour-mihrab hairlines and sharp light/dark surface contrast.

## Color System (Hijau Pondok & Emas Islami, WCAG AA Verified)

- **Primary (Hijau Pondok):**
  - `primary-700` `#22452B` (primary buttons, links, monogram background; `10.75:1` on `#FFFFFF`, `10.20:1` on `#FAF9F5`)
  - `primary-600` `#2D7047` (interactive accent; `5.97:1` on `#FFFFFF`)
  - `primary-900` `#162E1C` (flagship dark panel, institutional ledger)
  - `primary-950` `#0D1A11` (page headers, footer, dark canvas)
  - `primary-50` `#F0F9F4` & `primary-100` `#DBF0E3` (light tinted chip backgrounds with `#1C3823` text, `10.73:1`)
- **Canvas:**
  - `#FFFFFF` (clean reading surfaces, cards, navbar)
  - `#FAF9F5` (warm parchment editorial surfaces)
- **Deliberate Accent (Emas Islami):**
  - `secondary-400` `#D4A843` (single key CTA button on dark PSB banner with `#0D1A11` text, `8.08:1`)
  - `secondary-300` `#E9CC70` (metrics & monogram glyph on `#162E1C` / `#0D1A11`, `9.25:1`)
  - `secondary-700` `#8E6026` (highlight text on `#FFFFFF`, `5.45:1`)
  - `secondary-50` `#FDF9ED` with `secondary-800` `#774E25` (featured chip, `6.88:1`)
- **Unified Neutral Scale (`stone`):**
  - `stone-900` `#1C1917` (primary text; `17.49:1` on `#FFFFFF`, `16.60:1` on `#FAF9F5`)
  - `stone-700` `#44403C` (body & secondary text; `10.27:1` on `#FFFFFF`, `9.75:1` on `#FAF9F5`)
  - `stone-600` `#57534E` (metadata & captions; `7.63:1` on `#FFFFFF`, `7.24:1` on `#FAF9F5`)
  - `stone-500` `#78716C` (control borders; `4.80:1` non-text contrast on `#FFFFFF`)
  - `stone-200` `#E7E5E4` & `stone-300` `#D6D3D1` (hairline structural dividers; `stone-300` text on `#0D1A11` is `12.02:1` and on `#141414` lightbox is `12.37:1`)

## Typography

- **Latin Display & Body (`Geist`):** Chosen by owner from TerraScape direction for crisp, architectural legibility across dense academic info and warm institutional headlines.
  - Hero Display `h1`: `clamp(2.15rem, 4.5vw, 3.75rem)`, weight `600`, line-height `1.06`, letter-spacing `-0.02em`.
  - Section Heading `h2`: `1.75rem` to `2.25rem`, weight `600`, line-height `1.15`.
  - Body Copy: `16px`, weight `400`, line-height `1.6`.
  - Metadata / Labels: `12px` to `14px`, weight `500` or `600`, sentence case (no wide-tracked all-caps labels).
- **Arabic Script (`Amiri`):** Chosen for classical calligraphic clarity appropriate to a tahfidzul Qur'an pesantren (`dir="rtl"`).

## Spacing, Radius & Elevation

- **Base Unit:** `8px`.
- **Card Padding:** `24px` (`p-6`), flagship dark card `24px` mobile / `32px` desktop (`p-6 sm:p-8`).
- **Section Padding:** `48px` mobile / `80px` desktop (`py-12 lg:py-20`).
- **Border Radius:** `8px` (`rounded-lg`) across cards, buttons, dropdowns, inputs, frames, and overlays; `6px` (`rounded-md`) for compact inline status chips; `9999px` only where a circular indicator is semantically needed.
- **Elevation (R-12):** Structural cards sit flat on `1px` borders (`border-stone-200` / `border-primary-800`). `shadow-lg` is reserved exclusively for floating layers above page flow: navbar dropdown panels, lightbox dialog, and the floating WhatsApp action button. No colored glow shadows.

## Identity Motif & Assets

- **Monogram Mark (R-23):** Typographic `"YQ"` monogram inside an `8px` `primary-800` square with `secondary-300` lettering until an official pesantren logo file is provided.
- **Architectural Contour Motif (R-07):** Subtle, static geometric contour-arch hairlines (`SVG`, `aria-hidden="true"`) on the hero canvas and dark panels echoing both TerraScape contour lines and pesantren mihrab geometry.
- **Honest Data Markers (R-17, R-38):** Unverified metrics display `[REAL DATA]` with an admin configuration hint; the placeholder WhatsApp number `6281234567890` displays `[Contoh Nomor WA]`; seeded sample staff and posts include `(Contoh data awal)`.

## One-Line Reasons (R-31)

- **Why this color palette?** Hijau Pondok (`#22452B`) and Emas Islami (`#D4A843`) preserve the pesantren's established brand identity while unifying all neutrals onto `stone` for WCAG AA readability.
- **Why fixed warm-light theme with dark panels?** A daylight parchment-and-white canvas suits parents and educators reading long profiles and news, while `#162E1C`/`#0D1A11` panels create TerraScape-style architectural contrast (R-21).
- **Why `Geist` + `Amiri`?** `Geist` delivers the crisp editorial geometry from the owner's `DESIGN.md` without decorative monospace, while `Amiri` honors classical Arabic calligraphy.
- **Why `8px` sharp geometry and flat hairline borders?** Keeping every card and control to `8px` radius and `1px` borders establishes a calm, dignified institutional rhythm instead of soft floating SaaS boxes.
- **Why `RHYTHM 3` asymmetric layouts?** Alternating the hero split, dark flagship curriculum vs stacked ledger, portrait leadership address, and dark metrics + PSB block prevents monotonous centered-grid repetition.
- **Why a single directional arrow on the primary hero CTA?** Reserving the arrow solely for the hero's main action makes the entry path unmistakable while removing arrow clutter from repeated cards (R-08).
- **Why static SVG contour-arch lines?** They echo the owner's TerraScape contour inspiration and Islamic arch geometry without heavy WebGL overhead or distracting motion loops.
