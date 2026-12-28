<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$activePage = 'home';
?>
<!DOCTYPE html><html lang="en" class="dark scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hot N Tasty — Hot Deals &amp; Offers | Karachi</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'brand-red': '#D92323',
        'on-brand-red': '#FFFFFF',
        'golden-yellow': '#FFC640',
        'on-golden-yellow': '#261A00',
        'whatsapp-green': '#25D366',
        'on-whatsapp-green': '#062110',
        'success': '#22C55E',
        'on-success': '#052E16',
        'dark-primary': '#D92323',
        'dark-on-primary': '#FFFFFF',
        'dark-primary-container': '#93000B',
        'dark-on-primary-container': '#FFDAD6',
        'dark-secondary': '#FFC640',
        'dark-on-secondary': '#261A00',
        'dark-secondary-container': '#5C4300',
        'dark-on-secondary-container': '#FFDF9F',
        'dark-error': '#FF5449',
        'dark-on-error': '#410002',
        'dark-background': '#0B0B0E',
        'dark-on-background': '#F5F2F0',
        'dark-surface': '#0B0B0E',
        'dark-surface-dim': '#08080A',
        'dark-surface-bright': '#26262D',
        'dark-surface-container-lowest': '#070709',
        'dark-surface-container-low': '#131318',
        'dark-surface-container': '#1A1A20',
        'dark-surface-container-high': '#22222A',
        'dark-surface-container-highest': '#2C2C36',
        'dark-on-surface': '#F5F2F0',
        'dark-on-surface-variant': '#C2B9B6',
        'dark-outline': '#716865',
        'dark-outline-variant': '#2E2E38',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Jost"', 'sans-serif'],
        'headline': ['"Jost"', 'sans-serif'],
        'title': ['"Commissioner"', 'sans-serif'],
        'body': ['"Commissioner"', 'sans-serif'],
        'label': ['"Commissioner"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['56px', { lineHeight: '64px', letterSpacing: '-1px', fontWeight: '800' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '800' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '0px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.4px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.8px', fontWeight: '700' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '240ms',
        'surface-exit': '160ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@600;700;800&amp;family=Commissioner:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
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
  </style>
</head>
<body class="bg-dark-background text-dark-on-surface font-body antialiased selection:bg-brand-red selection:text-on-brand-red">
  <div class="min-h-[1024px] flex flex-col bg-dark-background pb-24" data-stitch-vh="min-h-[1024px]===min-h-screen">

<?php include __DIR__ . '/navbar.php'; ?>

    <main id="top" class="flex-1">

      <!-- 1. Hero Section (40% overlay, bright appetizing food photo, soft glow behind heading) -->
      <section class="relative overflow-hidden bg-dark-surface-container-lowest">
        <img src="https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=1600&q=80" alt="Juicy double smash burger with melted cheddar and crispy golden fries" class="absolute inset-0 w-full h-full object-cover object-center brightness-110 contrast-105 saturate-110">
        <!-- 40% Dark Overlay -->
        <div class="absolute inset-0 bg-dark-background/40"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-gutter-md md:px-page-margin py-24 md:py-36 flex flex-col items-center text-center gap-gutter-md">
          <!-- Soft Warm Glow Behind Heading -->
          <div class="relative flex flex-col items-center gap-gutter-sm rounded-xl bg-dark-background/65 px-gutter-lg py-gutter-lg md:px-12 md:py-gutter-xl">
            <div class="pointer-events-none absolute -inset-x-6 -inset-y-4 rounded-full bg-golden-yellow/15 blur-2xl" aria-hidden="true"></div>

            <!-- COMPONENT: typography-display -->
            <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="relative font-display text-display-lg-mobile md:text-display-lg text-golden-yellow text-balance max-w-3xl hero-heading-glow">Hot Deals &amp; Offers</h1>

            <!-- COMPONENT: typography-body -->
            <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-lg" class="relative font-body text-body-lg text-dark-on-surface text-pretty max-w-xl hero-sub-shadow">Limited time discounts - don&#39;t miss out</p>
          </div>
        </div>
      </section>

      <!-- 2. Karachi Signature Deals (Deal 01, Deal 02, Deal 03) -->
      <section id="deals" class="py-16 md:py-section bg-dark-background">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-golden-yellow text-balance" data-design-text-token="headline-lg">Karachi Signature Deals</h2>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty" data-design-text-token="body-md">Freshly flame-grilled combos ready for pickup or hot delivery across Karachi.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

            <!-- Deal 01 -->
            <!-- COMPONENT: card-action -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Deal 01" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1625813506062-0aeb1d7a094b?auto=format&fit=crop&w=800&q=80" alt="Crispy Zinger Burger from Deal 01" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Deal 01</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 650</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 950</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">1 Crispy Zinger Burger</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Regular Masala Fries</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Chilled Soft Drink (345ml)</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Deal 01&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Deal 02 -->
            <!-- COMPONENT: card-action -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Deal 02" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80" alt="Double Beef Smash Burger from Deal 02" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Deal 02</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 890</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 1,250</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">1 Double Beef Smash Burger</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Loaded Garlic Cheese Fries</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Chilled Soft Drink (345ml)</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Deal 02&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Deal 03 -->
            <!-- COMPONENT: card-action -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Deal 03" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=800&q=80" alt="Flame-Grilled Peri-Peri Burger from Deal 03" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Deal 03</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 1,150</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 1,550</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">1 Flame Peri-Peri Melt Burger</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">4 Crispy Hot Wings + Fries</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">2 Chilled Soft Drinks (345ml)</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Deal 03&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

          </div>
        </div>
      </section>

      <!-- 3. All Hot Deals & BBQ Platters -->
      <section id="all-deals" class="py-16 md:py-section bg-dark-surface-container-lowest border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-golden-yellow text-balance" data-design-text-token="headline-lg">All Hot Deals &amp; BBQ Platters</h2>
              <p class="font-body text-body-md text-dark-on-surface-variant text-pretty max-w-2xl" data-design-text-token="body-md">Save big on burger combos, family BBQ feasts, and charcoal malai boti rolls.</p>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter deals by category">
              <button type="button" onclick="filterDeals(&#39;all&#39;, this)" class="filter-pill px-4 py-2 rounded-full bg-brand-red text-on-brand-red font-label text-label-md transition-colors duration-state-change ease-state-change" data-design-text-token="label-md">All Deals</button>
              <button type="button" onclick="filterDeals(&#39;burgers&#39;, this)" class="filter-pill px-4 py-2 rounded-full bg-dark-surface-container text-dark-on-surface-variant border border-dark-outline-variant hover:border-golden-yellow font-label text-label-md transition-colors duration-state-change ease-state-change" data-design-text-token="label-md">Burger Combos</button>
              <button type="button" onclick="filterDeals(&#39;bbq&#39;, this)" class="filter-pill px-4 py-2 rounded-full bg-dark-surface-container text-dark-on-surface-variant border border-dark-outline-variant hover:border-golden-yellow font-label text-label-md transition-colors duration-state-change ease-state-change" data-design-text-token="label-md">BBQ &amp; Rolls</button>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

            <!-- Deal 04 -->
            <!-- COMPONENT: card-action -->
            <article data-category="burgers" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="deal-card relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Deal 04" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?auto=format&fit=crop&w=800&q=80" alt="Smoky Swiss Beef Burger from Deal 04" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Deal 04</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 790</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 1,100</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">1 Smoky Swiss Beef Burger</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Crispy Masala Fries</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Chilled Soft Drink (345ml)</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Deal 04&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Deal 05 -->
            <!-- COMPONENT: card-action -->
            <article data-category="burgers" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="deal-card relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Deal 05" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1502998070258-dc1338445ac2?auto=format&fit=crop&w=800&q=80" alt="Crispy Club Stack Burger from Deal 05" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Deal 05</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 980</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 1,350</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">1 Crispy Club Stack Burger</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">4 Pc Spicy Hot Shots + Fries</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Chilled Soft Drink (345ml)</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Deal 05&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Deal 06 -->
            <!-- COMPONENT: card-action -->
            <article data-category="burgers" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="deal-card relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Deal 06" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1775522746189-fda804befa9f?auto=format&fit=crop&w=800&q=80" alt="Golden Crispy Tender Burgers from Deal 06" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Deal 06</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 1,290</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 1,690</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">2 Golden Tender Burgers</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Large Loaded Cheese Fries</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">2 Chilled Soft Drinks (345ml)</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Deal 06&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Family Deal 01 BBQ -->
            <!-- COMPONENT: card-action -->
            <article data-category="bbq" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="deal-card relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Family Deal 01 BBQ" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1529557050046-60c5f1d35ea4?auto=format&fit=crop&w=800&q=80" alt="Family Deal 01 BBQ Feast" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Family Deal 01 BBQ</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 2,850</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 3,450</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">4 Charcoal Chicken Tikka</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">4 Beef Seekh Kebabs + 4 Naan</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">1.5L Soft Drink + Raita</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Family Deal 01 BBQ&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Special BBQ Platter -->
            <!-- COMPONENT: card-action -->
            <article data-category="bbq" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="deal-card relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Special BBQ Platter" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1542367592-8849eb950fd8?auto=format&fit=crop&w=800&q=80" alt="Special BBQ Platter" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Special BBQ Platter</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 2,380</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 2,800</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Malai Boti &amp; Bihari Boti</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">2 Reshmi Seekh Kebabs</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">3 Garlic Naan + Mint Chutney</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Special BBQ Platter&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

            <!-- Chicken Malai Boti Roll -->
            <!-- COMPONENT: card-action -->
            <article data-category="bbq" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="deal-card relative h-full rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md transition-transform duration-state-change ease-state-change hover:-translate-y-1 hover:border-golden-yellow">
              <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Favourite Chicken Malai Boti Roll" aria-pressed="false" onclick="toggleFavourite(this)" class="fav-btn absolute top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:text-brand-red hover:border-brand-red focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
              </button>

              <div class="flex justify-center pt-2">
                <div class="w-40 h-40 rounded-full p-1 bg-dark-surface-container-high border-2 border-golden-yellow/40 overflow-hidden shrink-0">
                  <img src="https://images.unsplash.com/photo-1719282431565-3b30bb7d2658?auto=format&fit=crop&w=800&q=80" alt="Chicken Malai Boti Paratha Roll" class="w-full h-full object-cover rounded-full">
                </div>
              </div>

              <header class="flex flex-col items-center text-center gap-gutter-xs">
                <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Chicken Malai Boti Roll</h3>
                <div class="flex items-center gap-1 text-golden-yellow" aria-label="Rated 5 out of 5 stars">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </div>
                <div class="flex items-baseline gap-gutter-sm pt-1">
                  <span class="font-headline text-headline-md text-brand-red tabular-nums" data-design-text-token="headline-md">Rs. 300</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant line-through tabular-nums" data-design-text-token="body-md">Rs. 420</span>
                </div>
              </header>

              <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">WHAT&#39;S INCLUDED</span>
                <ul class="flex flex-col gap-gutter-xs">
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Charcoal Malai Boti Filling</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Flaky Golden Paratha</span>
                  </li>
                  <li class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md text-golden-yellow shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">House Garlic &amp; Mint Sauce</span>
                  </li>
                </ul>
              </div>

              <footer class="mt-auto pt-gutter-sm">
                <button type="button" onclick="addToCollection(&#39;Chicken Malai Boti Roll&#39;)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                  <span data-design-text-token="label-lg">Add to Collection</span>
                </button>
              </footer>
            </article>

          </div>
        </div>
      </section>

      <!-- 4. Our Story Section ("Where Flavor Meets Passion") -->
      <section id="about" class="py-16 md:py-section bg-dark-background border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin">
          <div class="bg-dark-surface-container-low border border-dark-outline-variant rounded-lg p-gutter-lg md:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">

              <!-- Story Copy & CTA -->
              <div class="lg:col-span-6 flex flex-col items-start gap-gutter-md">
                <span class="font-label text-label-md uppercase tracking-widest text-dark-on-primary-container" data-design-text-token="label-md">Our Story</span>

                <h2 class="font-display text-headline-lg-mobile md:text-headline-lg text-golden-yellow text-balance" data-design-text-token="headline-lg">Where Flavor Meets Passion</h2>

                <p class="font-body text-body-lg text-dark-on-surface text-pretty max-w-prose" data-design-text-token="body-lg">Born in the heart of Karachi, Hot N Tasty has become the city&#39;s beloved destination for late-night cravings, smoky charcoal BBQ, and crisp gourmet burgers. Every skewer, wing, and patty is marinated fresh daily with bold local spices and grilled over live embers for unforgettable taste.</p>

                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-md">Whether you are gathering with family in Clifton or grabbing a quick roll in Gulshan, our kitchen serves every order piping hot.</p>

                <div class="pt-gutter-sm">
                  <!-- COMPONENT: button-with-icon -->
                  <a href="#deals" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                    <span data-design-text-token="label-lg">Start Your Exploration</span>
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </div>

              <!-- Grilled BBQ & Wings Images -->
              <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
                <figure class="rounded-lg overflow-hidden bg-dark-surface-container border border-dark-outline-variant flex flex-col">
                  <img src="https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?auto=format&fit=crop&w=800&q=80" alt="Charcoal grilled Pakistani BBQ skewers and seekh kebabs" class="w-full h-64 object-cover">
                  <figcaption class="px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-sm">
                    <span class="font-headline text-title-md text-golden-yellow" data-design-text-token="title-md">Live Charcoal BBQ</span>
                    <span class="material-symbols-outlined text-title-md text-brand-red" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">local_fire_department</span>
                  </figcaption>
                </figure>

                <figure class="rounded-lg overflow-hidden bg-dark-surface-container border border-dark-outline-variant flex flex-col">
                  <img src="https://images.unsplash.com/photo-1549759594-0d842f402b4d?auto=format&fit=crop&w=800&q=80" alt="Spicy glazed crispy chicken wings with sesame seeds" class="w-full h-64 object-cover">
                  <figcaption class="px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-sm">
                    <span class="font-headline text-title-md text-golden-yellow" data-design-text-token="title-md">Signature Glazed Wings</span>
                    <span class="material-symbols-outlined text-title-md text-brand-red" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">restaurant</span>
                  </figcaption>
                </figure>
              </div>

            </div>
          </div>
        </div>
      </section>

      <!-- 5. Contact Us & VIP Registration Section (Embedded from form.html) -->
      <section id="contact" class="py-16 md:py-section bg-dark-surface-container-lowest border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin flex flex-col gap-gutter-xl">

          <!-- Section Heading -->
          <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <span class="font-label text-label-md uppercase tracking-widest text-dark-on-primary-container" data-design-text-token="label-md">Get In Touch</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-golden-yellow text-balance" data-design-text-token="headline-lg">Contact Us &amp; VIP Registration</h2>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty" data-design-text-token="body-md">Order sizzling charcoal rolls and platters directly, book catering for your next event, or register with Hot and Tasty Roll for weekly Karachi deals.</p>
          </div>

          <!-- Two-Column Grid -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            <!-- Left Column: Address, Direct Order Buttons, Email, Hours & Map Placeholder -->
            <aside class="lg:col-span-5 flex flex-col gap-gutter-lg">
              <div class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                  <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Hot and Tasty Roll — Karachi</h3>
                  <p class="font-body text-body-md text-dark-on-surface-variant" data-design-text-token="body-md">Flame-grilled rolls, smash burgers, and live charcoal BBQ served piping hot every day.</p>
                </div>

                <!-- Direct Click-to-Order Actions -->
                <div class="flex flex-col sm:flex-row lg:flex-col gap-gutter-sm">
                  <a href="tel:+923001234567" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">call</span>
                    <span data-design-text-token="label-lg">Call to Order: +92 300 1234567</span>
                  </a>

                  <a href="https://wa.me/923001234567" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-whatsapp-green text-on-whatsapp-green font-label text-label-lg transition-transform duration-state-change ease-state-change hover:scale-[1.01] focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                    <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                      <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.344-5.141-4.547-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.141.172-.313.391-.438.516-.141.141-.297.297-.125.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.141.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.141.281.094 1.75.828 2.047.984.297.141.5.219.578.344.078.125.078.719-.172 1.422z"></path>
                    </svg>
                    <span data-design-text-token="label-lg">Order on WhatsApp</span>
                  </a>
                </div>

                <!-- Details List -->
                <div class="border-t border-dark-outline-variant pt-gutter-md flex flex-col gap-gutter-md">
                  <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-golden-yellow shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                    <div class="flex flex-col gap-gutter-xs">
                      <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">Branches</span>
                      <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Plot 14-C, Clifton Block 4 &amp; Block 13-D, Gulshan-e-Iqbal, Karachi</span>
                    </div>
                  </div>

                  <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-golden-yellow shrink-0 mt-0.5" aria-hidden="true">mail</span>
                    <div class="flex flex-col gap-gutter-xs">
                      <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">Email</span>
                      <a href="mailto:orders@hotntasty.pk" class="font-body text-body-md text-dark-on-surface hover:text-golden-yellow transition-colors duration-state-change ease-state-change" data-design-text-token="body-md">orders@hotntasty.pk</a>
                    </div>
                  </div>

                  <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-golden-yellow shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                    <div class="flex flex-col gap-gutter-xs">
                      <span class="font-label text-label-md uppercase tracking-wider text-dark-on-surface-variant" data-design-text-token="label-md">Opening Hours</span>
                      <span class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Open Daily: 12:00 PM – 2:00 AM</span>
                    </div>
                  </div>
                </div>

                <!-- Map Placeholder -->
                <div class="rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[220px]">
                  <div class="w-12 h-12 rounded-full bg-dark-surface-container-high border border-golden-yellow/40 text-brand-red flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">map</span>
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <span class="font-headline text-title-md text-golden-yellow" data-design-text-token="title-md">Karachi Kitchen Map</span>
                    <p class="font-body text-body-sm text-dark-on-surface-variant max-w-xs" data-design-text-token="body-sm">Serving Clifton Block 4, DHA, and Gulshan-e-Iqbal with hot express delivery &amp; takeaway.</p>
                  </div>
                  <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-surface-container-high border border-dark-outline-variant font-label text-label-sm uppercase text-golden-yellow" data-design-text-token="label-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">local_shipping</span>
                    <span>30–45 Min Delivery Zone</span>
                  </span>
                </div>
              </div>
            </aside>

            <!-- Right Column: Contact & Customer Registration Form -->
            <div class="lg:col-span-7">
              <div class="rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                  <h3 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">Send a Message or Register</h3>
                  <p class="font-body text-body-md text-dark-on-surface-variant" data-design-text-token="body-md">Fill out the form below for quick support, catering quotes, or VIP weekly combo alerts.</p>
                </div>

                <!-- Confirmation Panel (Hidden until valid submit) -->
                <div id="form-confirmation" role="status" aria-live="polite" class="hidden rounded-lg bg-dark-surface-container-high border border-success p-gutter-lg flex flex-col gap-gutter-md">
                  <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-headline-md text-success shrink-0" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">check_circle</span>
                    <div class="flex flex-col gap-gutter-xs">
                      <h4 class="font-headline text-title-lg text-golden-yellow" data-design-text-token="title-lg">Thank You! Your Details Are Registered</h4>
                      <p class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md">Our Hot and Tasty Roll team has received your submission and saved your registration details below.</p>
                    </div>
                  </div>

                  <dl class="border-t border-dark-outline-variant pt-gutter-md grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-sm uppercase text-dark-on-surface-variant" data-design-text-token="label-sm">Full Name</dt>
                      <dd id="confirm-name" class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md"></dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-sm uppercase text-dark-on-surface-variant" data-design-text-token="label-sm">Email Address</dt>
                      <dd id="confirm-email" class="font-body text-body-md text-dark-on-surface break-all" data-design-text-token="body-md"></dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-sm uppercase text-dark-on-surface-variant" data-design-text-token="label-sm">Phone / WhatsApp</dt>
                      <dd id="confirm-phone" class="font-body text-body-md text-dark-on-surface tabular-nums" data-design-text-token="body-md"></dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-sm uppercase text-dark-on-surface-variant" data-design-text-token="label-sm">Inquiry Type</dt>
                      <dd id="confirm-inquiry" class="font-body text-body-md text-golden-yellow" data-design-text-token="body-md"></dd>
                    </div>
                    <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-sm uppercase text-dark-on-surface-variant" data-design-text-token="label-sm">Weekly Deals Opt-In</dt>
                      <dd id="confirm-deals" class="font-body text-body-md text-dark-on-surface" data-design-text-token="body-md"></dd>
                    </div>
                    <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-sm uppercase text-dark-on-surface-variant" data-design-text-token="label-sm">Message</dt>
                      <dd id="confirm-message" class="font-body text-body-md text-dark-on-surface-variant whitespace-pre-line" data-design-text-token="body-md"></dd>
                    </div>
                  </dl>

                  <div class="pt-gutter-xs">
                    <button id="reset-form-btn" type="button" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-dark-surface-container text-dark-on-surface border border-dark-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:border-golden-yellow hover:text-golden-yellow focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
                      <span data-design-text-token="label-lg">Submit Another Inquiry</span>
                    </button>
                  </div>
                </div>

                <!-- Interactive Contact & Registration Form -->
                <form id="contact-form" action="submit_contact.php" method="POST" novalidate class="flex flex-col gap-gutter-md">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                    <!-- Full Name -->
                    <div class="flex flex-col gap-gutter-xs">
                      <label for="full-name" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Full Name <span class="text-brand-red" aria-hidden="true">*</span></label>
                      <input id="full-name" name="fullName" type="text" required autocomplete="name" placeholder="e.g. Ayesha Khan" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
                      <p id="error-full-name" class="hidden font-body text-body-sm text-dark-error" data-design-text-token="body-sm"></p>
                    </div>

                    <!-- Email Address -->
                    <div class="flex flex-col gap-gutter-xs">
                      <label for="email" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Email Address <span class="text-brand-red" aria-hidden="true">*</span></label>
                      <input id="email" name="email" type="email" required autocomplete="email" placeholder="e.g. ayesha@example.com" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
                      <p id="error-email" class="hidden font-body text-body-sm text-dark-error" data-design-text-token="body-sm"></p>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                    <!-- Phone / WhatsApp Number -->
                    <div class="flex flex-col gap-gutter-xs">
                      <label for="phone" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Phone / WhatsApp Number <span class="text-brand-red" aria-hidden="true">*</span></label>
                      <input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="e.g. +92 300 1234567" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
                      <p id="error-phone" class="hidden font-body text-body-sm text-dark-error" data-design-text-token="body-sm"></p>
                    </div>

                    <!-- Inquiry Type -->
                    <div class="flex flex-col gap-gutter-xs">
                      <label for="inquiry-type" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Inquiry Type <span class="text-brand-red" aria-hidden="true">*</span></label>
                      <select id="inquiry-type" name="inquiryType" required class="w-full rounded bg-dark-surface-container-low text-dark-on-surface border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
                        <option value="General Message">General Message</option>
                        <option value="Catering / Event Order">Catering / Event Order</option>
                        <option value="Feedback">Feedback</option>
                        <option value="VIP Deals Registration">VIP Deals Registration</option>
                      </select>
                      <p id="error-inquiry-type" class="hidden font-body text-body-sm text-dark-error" data-design-text-token="body-sm"></p>
                    </div>
                  </div>

                  <!-- Message -->
                  <div class="flex flex-col gap-gutter-xs">
                    <label for="message" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Message <span class="text-brand-red" aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" rows="4" required placeholder="Tell us about your order, event guest count, or feedback..." class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none"></textarea>
                    <p id="error-message" class="hidden font-body text-body-sm text-dark-error" data-design-text-token="body-sm"></p>
                  </div>

                  <!-- Weekly Deals Registration Checkbox -->
                  <div class="flex items-start gap-gutter-sm pt-gutter-xs">
                    <input id="weekly-deals" name="weeklyDeals" type="checkbox" checked class="mt-1 h-4 w-4 rounded-sm bg-dark-surface-container-low border-dark-outline text-brand-red focus:ring-golden-yellow focus:ring-offset-dark-background">
                    <label for="weekly-deals" class="font-body text-body-md text-dark-on-surface-variant cursor-pointer" data-design-text-token="body-md">Register my email and WhatsApp number for exclusive weekly deals &amp; VIP roll offers.</label>
                  </div>

                  <!-- Submit Button -->
                  <div class="pt-gutter-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
                    <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                      <span data-design-text-token="label-lg">Submit &amp; Register</span>
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>

          </div>
        </div>
      </section>

    </main>

    <!-- 6. Footer -->
    <footer class="border-t border-dark-outline-variant bg-dark-surface-container-lowest py-gutter-xl">
      <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin flex flex-col sm:flex-row items-center justify-between gap-gutter-md text-center sm:text-left">
        <div class="flex flex-col gap-1">
          <span class="font-display text-title-lg text-golden-yellow" data-design-text-token="title-lg">Hot N Tasty Karachi</span>
          <p class="font-body text-body-sm text-dark-on-surface-variant" data-design-text-token="body-sm">Clifton Block 4 &amp; Gulshan-e-Iqbal · Open Daily 12:00 PM – 2:00 AM</p>
        </div>
        <p class="font-body text-body-sm text-dark-on-surface-variant" data-design-text-token="body-sm">© 2026 Hot N Tasty. All rights reserved.</p>
      </div>
    </footer>

    <!-- Floating Bottom Actions: Cart & WhatsApp -->
    <div class="fixed bottom-6 right-6 z-50 flex items-center gap-gutter-sm">
      <button id="cart-fab" type="button" aria-label="Open Cart" class="relative inline-flex items-center justify-center w-14 h-14 rounded-full bg-brand-red text-on-brand-red shadow-lg border border-dark-outline-variant transition-transform duration-state-change ease-state-change hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">shopping_cart</span>
        <span id="cart-badge" class="absolute -top-1 -right-1 min-w-6 h-6 px-1 rounded-full bg-golden-yellow text-on-golden-yellow font-label text-label-sm flex items-center justify-center tabular-nums" data-design-text-token="label-sm">0</span>
      </button>

      <a href="https://wa.me/923001234567" target="_blank" rel="noopener noreferrer" aria-label="Order on WhatsApp" class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-whatsapp-green text-on-whatsapp-green shadow-lg transition-transform duration-state-change ease-state-change hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.344-5.141-4.547-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.141.172-.313.391-.438.516-.141.141-.297.297-.125.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.141.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.141.281.094 1.75.828 2.047.984.297.141.5.219.578.344.078.125.078.719-.172 1.422z"></path>
        </svg>
      </a>
    </div>

    <!-- Subtle Toast Feedback -->
    <div id="collection-toast" role="status" aria-live="polite" class="hidden fixed bottom-24 right-6 z-50 px-4 py-3 rounded bg-dark-surface-container-highest text-dark-on-surface border border-golden-yellow shadow-lg font-label text-label-md" data-design-text-token="label-md"></div>

  </div>

  <script>
    (function () {
      var cartCount = 0;
      var cartBadge = document.getElementById('cart-badge');
      var toast = document.getElementById('collection-toast');
      var toastTimer = null;

      window.addToCollection = function (dealName) {
        cartCount += 1;
        if (cartBadge) {
          cartBadge.textContent = String(cartCount);
        }
        if (toast) {
          toast.textContent = dealName + ' added to My Collection';
          toast.classList.remove('hidden');
          if (toastTimer) clearTimeout(toastTimer);
          toastTimer = setTimeout(function () {
            toast.classList.add('hidden');
          }, 2200);
        }
      };

      window.toggleFavourite = function (btn) {
        var isPressed = btn.getAttribute('aria-pressed') === 'true';
        var next = !isPressed;
        btn.setAttribute('aria-pressed', String(next));
        var icon = btn.querySelector('.material-symbols-outlined');
        if (next) {
          btn.classList.remove('text-dark-on-surface-variant', 'border-dark-outline-variant');
          btn.classList.add('bg-brand-red', 'text-on-brand-red', 'border-brand-red');
          if (icon) icon.style.fontVariationSettings = "'FILL' 1";
        } else {
          btn.classList.remove('bg-brand-red', 'text-on-brand-red', 'border-brand-red');
          btn.classList.add('text-dark-on-surface-variant', 'border-dark-outline-variant');
          if (icon) icon.style.fontVariationSettings = "'FILL' 0";
        }
      };

      window.filterDeals = function (category, clickedBtn) {
        var pills = document.querySelectorAll('.filter-pill');
        pills.forEach(function (pill) {
          pill.classList.remove('bg-brand-red', 'text-on-brand-red');
          pill.classList.add('bg-dark-surface-container', 'text-dark-on-surface-variant', 'border', 'border-dark-outline-variant');
        });
        clickedBtn.classList.remove('bg-dark-surface-container', 'text-dark-on-surface-variant', 'border', 'border-dark-outline-variant');
        clickedBtn.classList.add('bg-brand-red', 'text-on-brand-red');

        var cards = document.querySelectorAll('.deal-card');
        cards.forEach(function (card) {
          if (category === 'all' || card.getAttribute('data-category') === category) {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        });
      };

      var menuToggle = document.getElementById('mobile-menu-toggle');
      var mobileNav = document.getElementById('mobile-nav');
      if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function () {
          var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
          menuToggle.setAttribute('aria-expanded', String(!expanded));
          mobileNav.classList.toggle('hidden');
        });
      }

      var form = document.getElementById('contact-form');
      var confirmation = document.getElementById('form-confirmation');
      var resetBtn = document.getElementById('reset-form-btn');

      var fields = [
        {
          input: document.getElementById('full-name'),
          error: document.getElementById('error-full-name'),
          validate: function (val) {
            if (!val) return 'Please enter your full name.';
            if (val.length < 2) return 'Name must be at least 2 characters.';
            return '';
          }
        },
        {
          input: document.getElementById('email'),
          error: document.getElementById('error-email'),
          validate: function (val) {
            if (!val) return 'Please enter your email address.';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) return 'Please enter a valid email address.';
            return '';
          }
        },
        {
          input: document.getElementById('phone'),
          error: document.getElementById('error-phone'),
          validate: function (val) {
            if (!val) return 'Please enter your phone or WhatsApp number.';
            var digits = val.replace(/\D/g, '');
            if (digits.length < 7 || digits.length > 15) return 'Please enter a valid phone number (7–15 digits).';
            return '';
          }
        },
        {
          input: document.getElementById('inquiry-type'),
          error: document.getElementById('error-inquiry-type'),
          validate: function (val) {
            if (!val) return 'Please select an inquiry type.';
            return '';
          }
        },
        {
          input: document.getElementById('message'),
          error: document.getElementById('error-message'),
          validate: function (val) {
            if (!val) return 'Please enter your message.';
            if (val.length < 5) return 'Message must be at least 5 characters.';
            return '';
          }
        }
      ];

      function setFieldError(field, message) {
        if (!field.input || !field.error) return;
        if (message) {
          field.error.textContent = message;
          field.error.classList.remove('hidden');
          field.input.setAttribute('aria-invalid', 'true');
          field.input.classList.remove('border-dark-outline-variant', 'focus:border-golden-yellow', 'focus:ring-golden-yellow');
          field.input.classList.add('border-dark-error', 'focus:border-dark-error', 'focus:ring-dark-error');
        } else {
          field.error.textContent = '';
          field.error.classList.add('hidden');
          field.input.removeAttribute('aria-invalid');
          field.input.classList.remove('border-dark-error', 'focus:border-dark-error', 'focus:ring-dark-error');
          field.input.classList.add('border-dark-outline-variant', 'focus:border-golden-yellow', 'focus:ring-golden-yellow');
        }
      }

      fields.forEach(function (field) {
        if (!field.input) return;
        var eventName = field.input.tagName === 'SELECT' ? 'change' : 'input';
        field.input.addEventListener(eventName, function () {
          if (field.input.getAttribute('aria-invalid') === 'true') {
            var err = field.validate(field.input.value.trim());
            setFieldError(field, err);
          }
        });
      });

      if (form && confirmation) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          var firstInvalid = null;

          fields.forEach(function (field) {
            var value = field.input ? field.input.value.trim() : '';
            var err = field.validate(value);
            setFieldError(field, err);
            if (err && !firstInvalid && field.input) {
              firstInvalid = field.input;
            }
          });

          if (firstInvalid) {
            firstInvalid.focus();
            return;
          }

          var fullNameVal = document.getElementById('full-name').value.trim();
          var emailVal = document.getElementById('email').value.trim();
          var phoneVal = document.getElementById('phone').value.trim();
          var inquiryVal = document.getElementById('inquiry-type').value;
          var messageVal = document.getElementById('message').value.trim();
          var weeklyDealsChecked = document.getElementById('weekly-deals').checked;
          var submitBtn = form.querySelector('button[type="submit"]');
          if (submitBtn) submitBtn.disabled = true;

          fetch('submit_contact.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            },
            body: JSON.stringify({
              fullName: fullNameVal,
              email: emailVal,
              phone: phoneVal,
              inquiryType: inquiryVal,
              message: messageVal,
              weeklyDeals: weeklyDealsChecked
            })
          })
            .then(function (res) {
              return res.json().then(function (data) {
                return { ok: res.ok, data: data };
              });
            })
            .then(function (result) {
              if (!result.ok || !result.data || !result.data.success) {
                var msgErr = (result.data && result.data.error) ? result.data.error : 'Unable to save submission. Please try again.';
                setFieldError(fields[4], msgErr);
                return;
              }
              document.getElementById('confirm-name').textContent = fullNameVal;
              document.getElementById('confirm-email').textContent = emailVal;
              document.getElementById('confirm-phone').textContent = phoneVal;
              document.getElementById('confirm-inquiry').textContent = inquiryVal;
              document.getElementById('confirm-deals').textContent = weeklyDealsChecked
                ? 'Subscribed — You will receive weekly Karachi deals & VIP offers.'
                : 'Not subscribed to weekly deals.';
              document.getElementById('confirm-message').textContent = messageVal;

              form.classList.add('hidden');
              confirmation.classList.remove('hidden');
              confirmation.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            })
            .catch(function () {
              setFieldError(fields[4], 'Could not reach submit_contact.php. Make sure the PHP server is running.');
            })
            .finally(function () {
              if (submitBtn) submitBtn.disabled = false;
            });
        });
      }

      if (resetBtn && form && confirmation) {
        resetBtn.addEventListener('click', function () {
          form.reset();
          fields.forEach(function (field) {
            setFieldError(field, '');
          });
          confirmation.classList.add('hidden');
          form.classList.remove('hidden');
          document.getElementById('full-name').focus();
        });
      }
    })();
  </script>

</body></html>