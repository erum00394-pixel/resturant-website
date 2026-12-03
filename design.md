# Hot and Tasty Roll — Design System Specification

> **Source of Truth:** Extracted directly from `index.html` (`Hot N Tasty — Hot Deals & Offers | Karachi`) and its embedded Tailwind CSS v3 configuration (`#tailwind-config` with `?plugins=forms,container-queries`, `darkMode: 'class'`).

---

## 1. Foundation & Setup

Every page in the **Hot and Tasty Roll** web application operates in **dark-first mode** with smooth anchor scrolling, `Jost` display headings, `Commissioner` UI/body typography, and `Material Symbols Outlined` iconography.

### Required `<head>` Dependencies
- **Tailwind CSS CDN:** `https://cdn.tailwindcss.com?plugins=forms,container-queries`
- **Google Fonts:**
  - `Jost` (`600;700;800`)
  - `Commissioner` (`400;500;600;700`)
  - `Material Symbols Outlined` (`wght,FILL@100..700,0..1`)
- **Root Elements:**
  - `<html lang="en" class="dark scroll-smooth">`
  - `<body class="bg-dark-background text-dark-on-surface font-body antialiased selection:bg-brand-red selection:text-on-brand-red">`

### Custom Utility Classes (Inline `<style>`)
```css
.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
  display: inline-block;
  width: 1em;
  height: 1em;
  line-height: 1 !important;
  box-sizing: content-box;
  overflow: hidden;
  white-space: nowrap;
  direction: ltr;
  vertical-align: middle;
}
.hero-heading-glow {
  text-shadow: 0 0 32px rgba(255, 198, 64, 0.45), 0 4px 18px rgba(0, 0, 0, 0.85);
}
.hero-sub-shadow {
  text-shadow: 0 2px 12px rgba(0, 0, 0, 0.9);
}
```

---

## 2. Color Palette & Tokens

All colors are configured in `tailwind.config.theme.extend.colors`. Always pair surface/accent fills with their matching `on-*` foreground token to maintain contrast.

### 2.1 Brand & Accent Colors

| Token | Hex | Utility Classes | Usage Rules |
| :--- | :--- | :--- | :--- |
| `brand-red` | `#D92323` | `bg-brand-red`, `text-brand-red`, `border-brand-red`, `selection:bg-brand-red` | Primary CTA buttons, active filter pills, discounted sale prices, brand icon badge, cart FAB, active favourite toggle, fire/accent icons. |
| `on-brand-red` | `#FFFFFF` | `text-on-brand-red`, `selection:text-on-brand-red` | Text and icons placed directly on `bg-brand-red`. |
| `golden-yellow` | `#FFC640` | `text-golden-yellow`, `bg-golden-yellow`, `border-golden-yellow`, `outline-golden-yellow`, `bg-golden-yellow/15`, `border-golden-yellow/40` | Display/section/card headings, brand wordmark, active nav link, star ratings, checklist icons, card hover borders, focus-visible rings, cart counter badge, toast border, hero ambient glow. |
| `on-golden-yellow` | `#261A00` | `text-on-golden-yellow` | High-contrast dark ink placed on `bg-golden-yellow` (e.g. cart badge count). |
| `whatsapp-green` | `#25D366` | `bg-whatsapp-green` | Dedicated WhatsApp floating order CTA only. |
| `on-whatsapp-green` | `#062110` | `text-on-whatsapp-green` | Icon/text placed on `bg-whatsapp-green`. |
| `success` | `#22C55E` | `bg-success`, `text-success`, `border-success` | Semantic confirmation/valid state token. |
| `on-success` | `#052E16` | `text-on-success` | Foreground text/icons placed on `bg-success`. |

### 2.2 Dark Semantic Role Tokens

| Token | Hex | Utility Classes | Usage Rules |
| :--- | :--- | :--- | :--- |
| `dark-primary` | `#D92323` | `bg-dark-primary`, `text-dark-primary` | Semantic alias for primary fiery red accent. |
| `dark-on-primary` | `#FFFFFF` | `text-dark-on-primary` | Foreground on `dark-primary`. |
| `dark-primary-container` | `#93000B` | `hover:bg-dark-primary-container`, `bg-dark-primary-container` | Hover/pressed container fill for `bg-brand-red` primary buttons; dark crimson container tone. |
| `dark-on-primary-container` | `#FFDAD6` | `text-dark-on-primary-container` | Soft warm blush-red text used for eyebrow labels (e.g., `"Our Story"`). |
| `dark-secondary` | `#FFC640` | `bg-dark-secondary`, `text-dark-secondary` | Semantic alias for amber/golden-yellow accent. |
| `dark-on-secondary` | `#261A00` | `text-dark-on-secondary` | Foreground on `dark-secondary`. |
| `dark-secondary-container` | `#5C4300` | `bg-dark-secondary-container` | Tinted amber container background for secondary highlights/badges. |
| `dark-on-secondary-container` | `#FFDF9F` | `text-dark-on-secondary-container` | Warm light amber text on `dark-secondary-container`. |
| `dark-error` | `#FF5449` | `text-dark-error`, `border-dark-error`, `bg-dark-error` | Validation error messages, invalid field borders, destructive alerts. |
| `dark-on-error` | `#410002` | `text-dark-on-error` | Foreground on `bg-dark-error`. |

### 2.3 Background, Surface Elevation & Text Hierarchy

Surfaces step upward in luminance from `#070709` to `#2C2C36` to create depth without heavy drop shadows.

| Token | Hex | Role & Observed Usage |
| :--- | :--- | :--- |
| `dark-background` | `#0B0B0E` | Page canvas (`<body>`, root wrapper), primary sections (`#deals`, `#about`), hero scrim (`bg-dark-background/40`), hero text backdrop (`bg-dark-background/65`). |
| `dark-on-background` | `#F5F2F0` | Primary text on `dark-background`. |
| `dark-surface` | `#0B0B0E` | Base surface alias matching `dark-background`. |
| `dark-surface-dim` | `#08080A` | Dimmed backdrop or recessed surface layer. |
| `dark-surface-bright` | `#26262D` | Highlighted interactive surface state. |
| `dark-surface-container-lowest` | `#070709` | Sticky `<header>`, hero base backdrop, alternating section (`#all-deals`), `<footer>`. |
| `dark-surface-container-low` | `#131318` | Mobile navigation drawer (`#mobile-nav`), large feature panel in `"Our Story"`. |
| `dark-surface-container` | `#1A1A20` | Menu/deal cards (`<article>`), feature figure cards, inactive filter pills, mobile menu toggle button. |
| `dark-surface-container-high` | `#22222A` | Circular image ring container inside deal cards, floating icon button (`button-icon`) fill. |
| `dark-surface-container-highest` | `#2C2C36` | Elevated overlays such as toast feedback (`#collection-toast`) and dropdown/input focus surfaces. |
| `dark-on-surface` | `#F5F2F0` | Primary body copy, checklist items, hero subtitle, mobile nav links, toast text. |
| `dark-on-surface-variant` | `#C2B9B6` | Secondary/muted text, inactive desktop nav links, strikethrough original prices, `WHAT'S INCLUDED` labels, footer metadata, default icon button color. |
| `dark-outline` | `#716865` | Stronger structural borders (e.g. interactive form controls). |
| `dark-outline-variant` | `#2E2E38` | Default 1px structural borders (`border-dark-outline-variant`) on header, cards, dividers, footer, inactive filter pills, and icon buttons. |

---

## 3. Typography & Text Tokens

### 3.1 Font Families

| Tailwind Class | Stack | Purpose |
| :--- | :--- | :--- |
| `font-display` | `"Jost", sans-serif` | Brand wordmark, hero `<h1>`, major display headlines. |
| `font-headline` | `"Jost", sans-serif` | Section headings (`<h2>`), card titles (`<h3>`), deal pricing, figure captions. |
| `font-title` | `"Commissioner", sans-serif` | Subheadings and component titles. |
| `font-body` | `"Commissioner", sans-serif` | Default `<body>` font, descriptions, checklist items, strikethrough prices, footer text. |
| `font-label` | `"Commissioner", sans-serif` | Navigation links, buttons, filter pills, section eyebrows, uppercase sub-labels, badges, toasts. |

### 3.2 Type Scale & `data-design-text-token` Mapping

Every text element in HTML should declare `data-design-text-token="<token>"` matching its `text-<token>` utility class:

| Token (`text-*` & `data-design-text-token`) | Size | Line Height | Letter Spacing | Weight | Observed Usage |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | `56px` | `64px` | `-1px` | `800` | Desktop Hero `<h1>` (`md:text-display-lg`). |
| `display-lg-mobile` | `32px` | `38px` | `-0.5px` | `800` | Mobile Hero `<h1>` (`text-display-lg-mobile`). |
| `headline-lg` | `36px` | `44px` | `-0.5px` | `700` | Desktop section `<h2>` (`md:text-headline-lg`). |
| `headline-lg-mobile` | `28px` | `34px` | `-0.25px` | `700` | Mobile section `<h2>` (`text-headline-lg-mobile`). |
| `headline-md` | `24px` | `30px` | `0px` | `700` | Brand wordmark, deal card `<h3>`, sale price (`Rs. 650`), cart FAB icon size. |
| `title-lg` | `20px` | `28px` | `0px` | `600` | Footer brand title, icon sizing inside 40px buttons (`text-title-lg`). |
| `title-md` | `16px` | `24px` | `0px` | `600` | Feature caption titles, star/check/inline icon sizing (`text-title-md`). |
| `body-lg` | `18px` | `28px` | `0px` | `400` | Hero subtitle, lead story paragraph. |
| `body-md` | `15px` | `22px` | `0px` | `400` | Section descriptions, included item list, strikethrough price, secondary story copy. |
| `body-sm` | `13px` | `18px` | `0px` | `400` | Footer branch hours and copyright text. |
| `label-lg` | `15px` | `20px` | `0.2px` | `600` | Desktop/mobile nav links, primary CTA button labels. |
| `label-md` | `13px` | `18px` | `0.4px` | `600` | Filter pills, uppercase `WHAT'S INCLUDED`, `"Our Story"` eyebrow, toast notifications. |
| `label-sm` | `11px` | `16px` | `0.8px` | `700` | Cart counter badge (`#cart-badge`) and micro-labels. |

### 3.3 Typographic Rules
- Use `tabular-nums` on all prices (`Rs. 650`, `Rs. 1,250`) and numeric counters (`#cart-badge`).
- Use `text-balance` on display/headline headings and `text-pretty` on multi-line `<p>` copy (constrained with `max-w-prose` or `max-w-xl`/`max-w-2xl`).
- Uppercase micro-labels use `uppercase tracking-wider` (`WHAT'S INCLUDED`) or `uppercase tracking-widest` (`Our Story`).

---

## 4. Spacing, Layout & Grid Rules

### 4.1 Spacing & Radius Tokens

| Spacing Token | Value | Observed Usage |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Compact vertical stacks (card header items, checklist `gap-gutter-xs`, section title + subtitle). |
| `gutter-sm` | `8px` | Icon-text pairs, price row, filter pills, nav action group, floating button gap. |
| `gutter-md` | `16px` | Mobile horizontal page padding (`px-gutter-md`), card internal spacing (`gap-gutter-md`), story image grid gap. |
| `gutter-lg` | `24px` | Card internal padding (`p-gutter-lg`), deal grid gap (`gap-gutter-lg`), hero box padding. |
| `gutter-xl` | `32px` | Desktop nav link spacing (`gap-gutter-xl`), section header-to-grid gap, footer vertical padding (`py-gutter-xl`). |
| `section` | `64px` | Desktop section vertical padding (`py-16 md:py-section`). |
| `page-margin` | `24px` | Tablet/desktop container horizontal padding (`md:px-page-margin`). |

| Radius Token | Value | Observed Usage |
| :--- | :--- | :--- |
| `rounded-sm` | `4px` | Compact badges/controls. |
| `rounded` (`DEFAULT`) | `8px` | Primary CTA buttons, filter/drawer links, mobile toggle, toast notification. |
| `rounded-md` | `12px` | Medium panels/inputs. |
| `rounded-lg` | `16px` | Deal cards, Story container card, captioned `<figure>` cards. |
| `rounded-xl` | `24px` | Hero text backdrop container. |
| `rounded-full` | `9999px` | Circular food thumbnails, filter pills, icon/favourite buttons, FABs, logo badge. |

### 4.2 Layout & Responsive Grid Structure
- **Page Shell:** `<div class="min-h-[1024px] flex flex-col bg-dark-background pb-24">` with `<main class="flex-1">`.
- **Standard Content Container:** `max-w-7xl mx-auto px-gutter-md md:px-page-margin`.
- **Section Alternation:** Alternate `bg-dark-background` and `bg-dark-surface-container-lowest` separated by `border-t border-dark-outline-variant` (`py-16 md:py-section`).
- **Breakpoints:**
  - `sm` (`640px`): Story image sub-grid switches to 2 columns (`grid-cols-1 sm:grid-cols-2`); footer switches from stacked to horizontal (`sm:flex-row`).
  - `md` (`768px`): Deal card grid switches to 3 equal-height columns (`grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch`); display/headline tokens upgrade from `-mobile` to desktop sizes; horizontal padding switches to `md:px-page-margin`.
  - `lg` (`1024px`): Desktop nav (`hidden lg:flex`) replaces mobile hamburger (`lg:hidden`); Story section splits into 2 halves (`grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center` with `lg:col-span-6` each).

---

## 5. Motion & Transition Tokens

| Token | Value | Usage |
| :--- | :--- | :--- |
| `duration-state-change` / `ease-state-change` | `120ms` / `ease-out` | Hover, active, color, border, and card-lift transitions (`transition-colors duration-state-change ease-state-change`, `transition-transform duration-state-change ease-state-change`). |
| `duration-surface-enter` / `ease-surface-enter` | `240ms` / `cubic-bezier(0.2, 0, 0, 1)` | Entering drawers, modals, and toasts. |
| `duration-surface-exit` / `ease-surface-exit` | `160ms` / `cubic-bezier(0.3, 0, 1, 1)` | Exiting drawers, modals, and toasts. |

---

## 6. Component Patterns

### 6.1 Sticky Navigation Bar & Links
- **Header Wrapper:** `sticky top-0 z-40 bg-dark-surface-container-lowest border-b border-dark-outline-variant`
- **Inner Bar:** `max-w-7xl mx-auto px-gutter-md md:px-page-margin h-20 flex items-center justify-between gap-gutter-md`
- **Brand Lockup:**
  - Icon badge: `w-10 h-10 rounded-full bg-brand-red text-on-brand-red flex items-center justify-center`
  - Wordmark: `font-display text-headline-md text-golden-yellow tracking-tight` (`data-design-text-token="headline-md"`)
- **Desktop Nav (`hidden lg:flex items-center gap-gutter-xl`):**
  - Active link: `font-label text-label-lg text-golden-yellow transition-colors duration-state-change ease-state-change` (`data-design-text-token="label-lg"`)
  - Inactive link: `font-label text-label-lg text-dark-on-surface-variant hover:text-golden-yellow transition-colors duration-state-change ease-state-change` (`data-design-text-token="label-lg"`)
- **Mobile Toggle (`lg:hidden`):**
  - `inline-flex items-center justify-center w-10 h-10 rounded bg-dark-surface-container text-dark-on-surface border border-dark-outline-variant hover:border-golden-yellow`
- **Mobile Drawer (`#mobile-nav`):**
  - Container: `hidden lg:hidden border-t border-dark-outline-variant bg-dark-surface-container-low px-gutter-md py-gutter-md`
  - Active link: `py-2 px-3 rounded bg-dark-surface-container text-golden-yellow font-label text-label-lg`
  - Inactive link: `py-2 px-3 rounded text-dark-on-surface hover:bg-dark-surface-container font-label text-label-lg`

### 6.2 Primary & Secondary CTA Buttons
- **Primary CTA (`data-component-id="button-primary"`, `data-component-variant="primary"`):**
  - Base (header/inline): `inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95`
  - Full-width card CTA: replace `px-6 py-2.5` with `w-full ... px-6 py-3`
  - Primary CTA with icon (`data-component-id="button-with-icon"`): `px-6 py-3.5` + trailing `material-symbols-outlined text-title-lg`
- **Secondary / Filter Pill Buttons:**
  - Active state: `px-4 py-2 rounded-full bg-brand-red text-on-brand-red font-label text-label-md transition-colors duration-state-change ease-state-change`
  - Inactive state: `px-4 py-2 rounded-full bg-dark-surface-container text-dark-on-surface-variant border border-dark-outline-variant hover:border-golden-yellow font-label text-label-md transition-colors duration-state-change ease-state-change`
- **Icon / Favourite Toggle (`data-component-id="button-icon"`):**
  - Default: `inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow`
  - Pressed (`aria-pressed="true"`): swaps `text-dark-on-surface-variant border-dark-outline-variant` for `bg-brand-red text-on-brand-red border-brand-red` and sets icon `font-variation-settings: 'FILL' 1`.
- **Floating Action Buttons (`fixed bottom-6 right-6 z-50 flex items-center gap-gutter-sm`):**
  - Cart FAB: `relative inline-flex items-center justify-center w-14 h-14 rounded-full bg-brand-red text-on-brand-red shadow-lg border border-dark-outline-variant transition-transform duration-state-change ease-state-change hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow`
  - WhatsApp FAB: `inline-flex items-center justify-center w-14 h-14 rounded-full bg-whatsapp-green text-on-whatsapp-green shadow-lg transition-transform duration-state-change ease-state-change hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow`

### 6.3 Menu & Feature Cards
- **Deal / Menu Action Card (`data-component-id="card-action"`, `data-component-type="card"`, `data-component-variant="action"`):**
  - Card container: `relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow`
  - Circular image frame: `w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0` (`img`: `w-full h-full object-cover rounded-full`)
  - Card header: `flex flex-col items-center text-center gap-gutter-xs` (Title `font-headline text-headline-md text-golden-yellow`, 5 filled `text-golden-yellow` stars, sale price `text-headline-md text-brand-red tabular-nums`, strikethrough price `text-body-md text-dark-on-surface-variant line-through tabular-nums`).
  - Included list block: `border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm` with `label-md uppercase tracking-wider text-dark-on-surface-variant` header and `check_circle` (`text-title-md text-golden-yellow shrink-0`) + `font-body text-body-md text-dark-on-surface` rows.
  - Card footer: `mt-auto pt-gutter-sm` housing the full-width primary CTA button.
- **Feature Container & Media Figure Cards (Story Section):**
  - Outer panel: `bg-dark-surface-container-low border border-dark-outline-variant rounded-lg p-gutter-lg md:p-12`
  - Captioned image card (`<figure>`): `rounded-lg overflow-hidden bg-dark-surface-container border border-dark-outline-variant flex flex-col` with `w-full h-64 object-cover` image and `px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-sm` caption (`font-headline text-title-md text-golden-yellow` + filled `text-brand-red` icon).

### 6.4 Form Inputs, Labels & Submit Buttons
*(Standardized from the `index.html` Tailwind `@tailwindcss/forms` setup, surface/outline tokens, and `button-primary` classes for use in `form.html` and future interactive flows.)*
- **Form Container Card:** `bg-dark-surface-container border border-dark-outline-variant rounded-lg p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md`
- **Field Group:** `flex flex-col gap-gutter-xs`
- **Field Label (`<label>`):** `font-label text-label-md text-dark-on-surface` (`data-design-text-token="label-md"`); append `<span class="text-brand-red">*</span>` for required fields.
- **Text / Email / Tel / Number Inputs, `<select>`, `<textarea>`:**
  - `w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none`
- **Checkbox / Radio Controls:**
  - `h-4 w-4 rounded-sm bg-dark-surface-container-low border-dark-outline text-brand-red focus:ring-golden-yellow focus:ring-offset-dark-background` (use `rounded-full` for radio buttons).
- **Helper & Validation Error Text:**
  - Helper text: `font-body text-body-sm text-dark-on-surface-variant` (`data-design-text-token="body-sm"`)
  - Invalid input border: `border-dark-error focus:border-dark-error focus:ring-dark-error`
  - Error message: `font-body text-body-sm text-dark-error` (`data-design-text-token="body-sm"`)
- **Submit Button:** Must use the exact **Primary CTA** (`data-component-id="button-primary"`) classes:
  - `w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95`
- **Secondary / Cancel Action Link or Button:**
  - `inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-dark-surface-container-high text-dark-on-surface border border-dark-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:border-golden-yellow hover:text-golden-yellow focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow`

---

## 7. Consistency Rule (Mandatory for All Pages)

1. **Strict Token Reuse:** All future pages and components—including `form.html`, checkout/order pages, branch locators, and modals—**must** copy the exact `#tailwind-config` block, Google Fonts (`Jost`, `Commissioner`, `Material Symbols Outlined`), `<html class="dark scroll-smooth">`, and `<body>` base classes from `index.html`.
2. **No Ad-Hoc Styling:** Never introduce raw hex colors, light-mode page backgrounds, arbitrary font families, or unconfigured spacing/transition values outside the tokens documented in this specification.
3. **Component & Attribute Parity:** Reuse the exact class strings, `data-component-*` identifiers, and `data-design-text-token` attributes defined above so typography, surface elevation (`#070709` → `#0B0B0E` → `#131318` → `#1A1A20` → `#22222A` → `#2C2C36`), hover transitions (`duration-state-change ease-state-change`), and fiery red/golden-yellow accents remain 100% consistent across the entire **Hot and Tasty Roll** website.




