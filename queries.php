<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_login();

require_once __DIR__ . '/db.php';

$queries = [];
$dbError = '';

try {
    $queries = get_all_user_inputs();
} catch (Throwable $e) {
    $dbError = 'Failed to load queries from database: ' . $e->getMessage();
}

$loggedInUser = current_username() ?? 'Admin';
$csrfToken = get_csrf_token();
$activePage = 'queries';
?>
<!DOCTYPE html><html lang="en" class="dark scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hot N Tasty — Customer Queries | Karachi</title>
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
  </style>
</head>
<body class="bg-dark-background text-dark-on-surface font-body antialiased selection:bg-brand-red selection:text-on-brand-red">
  <div class="min-h-screen flex flex-col bg-dark-background">

<?php include __DIR__ . '/navbar.php'; ?>

    <main class="flex-1 py-16 md:py-section bg-dark-background">
      <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin flex flex-col gap-gutter-xl">

        <!-- Header Row -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase tracking-widest text-dark-on-primary-container" data-design-text-token="label-md">Database Records</span>
            <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-golden-yellow hero-heading-glow" data-design-text-token="headline-lg">Customer Queries &amp; Registrations</h1>
            <p class="font-body text-body-md text-dark-on-surface-variant" data-design-text-token="body-md">All entries retrieved from <code class="text-golden-yellow">resturant_db.user_input</code>.</p>
          </div>

          <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-dark-surface-container border border-dark-outline-variant font-label text-label-md text-dark-on-surface tabular-nums" data-design-text-token="label-md">
              <span class="material-symbols-outlined text-title-md text-golden-yellow" aria-hidden="true">database</span>
              <span><?php echo count($queries); ?> Total Records</span>
            </span>
            <a href="queries.php" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-dark-surface-container-high text-dark-on-surface border border-dark-outline-variant font-label text-label-md transition-colors duration-state-change ease-state-change hover:border-golden-yellow hover:text-golden-yellow" data-design-text-token="label-md">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
              <span>Refresh</span>
            </a>
          </div>
        </div>

        <?php if ($dbError !== ''): ?>
          <div role="alert" class="rounded-lg bg-dark-surface-container border border-dark-error p-gutter-lg flex items-center gap-gutter-sm text-dark-error">
            <span class="material-symbols-outlined text-headline-md shrink-0" aria-hidden="true">error</span>
            <p class="font-body text-body-md" data-design-text-token="body-md"><?php echo htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        <?php elseif ($queries === []): ?>
          <div class="rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-full bg-dark-surface-container-high border border-golden-yellow/40 text-golden-yellow flex items-center justify-center">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">inbox</span>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <h2 class="font-headline text-headline-md text-golden-yellow" data-design-text-token="headline-md">No Queries Submitted Yet</h2>
              <p class="font-body text-body-md text-dark-on-surface-variant" data-design-text-token="body-md">New customer messages submitted from the Contact Us form will appear here automatically.</p>
            </div>
            <a href="form.php" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container" data-design-text-token="label-lg">
              <span>Open Contact Form</span>
            </a>
          </div>
        <?php else: ?>
          <!-- Data Table Card -->
          <div class="rounded-lg bg-dark-surface-container border border-dark-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-dark-surface-container-high border-b border-dark-outline-variant">
                  <tr>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow whitespace-nowrap" data-design-text-token="label-md">ID</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow whitespace-nowrap" data-design-text-token="label-md">Name</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow whitespace-nowrap" data-design-text-token="label-md">Email</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow whitespace-nowrap" data-design-text-token="label-md">Phone</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow whitespace-nowrap" data-design-text-token="label-md">Inquiry Type</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow" data-design-text-token="label-md">Message</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md uppercase tracking-wider text-golden-yellow whitespace-nowrap text-right" data-design-text-token="label-md">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline-variant">
                  <?php foreach ($queries as $row): ?>
                    <tr class="hover:bg-dark-surface-container-low transition-colors duration-state-change ease-state-change align-top">
                      <td class="px-gutter-md py-gutter-md font-label text-label-md text-dark-on-surface-variant tabular-nums whitespace-nowrap" data-design-text-token="label-md">#<?php echo (int)$row['id']; ?></td>
                      <td class="px-gutter-md py-gutter-md font-body text-body-md text-dark-on-surface whitespace-nowrap" data-design-text-token="body-md"><?php echo htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td class="px-gutter-md py-gutter-md font-body text-body-md text-dark-on-surface whitespace-nowrap" data-design-text-token="body-md">
                        <a href="mailto:<?php echo htmlspecialchars((string)$row['email'], ENT_QUOTES, 'UTF-8'); ?>" class="hover:text-golden-yellow transition-colors duration-state-change ease-state-change"><?php echo htmlspecialchars((string)$row['email'], ENT_QUOTES, 'UTF-8'); ?></a>
                      </td>
                      <td class="px-gutter-md py-gutter-md font-body text-body-md text-dark-on-surface tabular-nums whitespace-nowrap" data-design-text-token="body-md"><?php echo htmlspecialchars((string)$row['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-dark-surface-container-high border border-dark-outline-variant font-label text-label-sm text-golden-yellow" data-design-text-token="label-sm"><?php echo htmlspecialchars((string)$row['inqariy'], ENT_QUOTES, 'UTF-8'); ?></span>
                      </td>
                      <td class="px-gutter-md py-gutter-md font-body text-body-md text-dark-on-surface-variant min-w-[240px] max-w-md whitespace-pre-line" data-design-text-token="body-md"><?php echo htmlspecialchars((string)$row['masg'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td class="px-gutter-md py-gutter-md whitespace-nowrap text-right">
                        <button type="button" onclick="deleteQuery(<?php echo (int)$row['id']; ?>, this)" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded bg-brand-red text-on-brand-red font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                          <span>Delete</span>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-dark-outline-variant bg-dark-surface-container-lowest py-gutter-xl">
      <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin flex flex-col sm:flex-row items-center justify-between gap-gutter-md text-center sm:text-left">
        <div class="flex flex-col gap-1">
          <span class="font-display text-title-lg text-golden-yellow" data-design-text-token="title-lg">Hot N Tasty Karachi</span>
          <p class="font-body text-body-sm text-dark-on-surface-variant" data-design-text-token="body-sm">Clifton Block 4 &amp; Gulshan-e-Iqbal · Open Daily 12:00 PM – 2:00 AM</p>
        </div>
        <p class="font-body text-body-sm text-dark-on-surface-variant" data-design-text-token="body-sm">© 2026 Hot N Tasty. All rights reserved.</p>
      </div>
    </footer>

  </div>

  <script>
    (function () {
      var menuToggle = document.getElementById('mobile-menu-toggle');
      var mobileNav = document.getElementById('mobile-nav');
      if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function () {
          var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
          menuToggle.setAttribute('aria-expanded', String(!expanded));
          mobileNav.classList.toggle('hidden');
        });
      }

      var csrfToken = <?php echo json_encode($csrfToken); ?>;

      window.deleteQuery = function (id, btn) {
        if (!confirm('Are you sure you want to delete record #' + id + '?')) {
          return;
        }
        if (btn) btn.disabled = true;

        fetch('delete_query.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            id: id,
            csrf_token: csrfToken
          })
        })
          .then(function (res) {
            return res.json().then(function (data) {
              return { ok: res.ok, data: data };
            });
          })
          .then(function (result) {
            if (!result.ok || !result.data || !result.data.success) {
              alert((result.data && result.data.error) ? result.data.error : 'Failed to delete record.');
              if (btn) btn.disabled = false;
              return;
            }
            alert(result.data.message || ('Record #' + id + ' deleted successfully!'));
            window.location.reload();
          })
          .catch(function () {
            alert('Could not reach delete_query.php. Please make sure the server is running.');
            if (btn) btn.disabled = false;
          });
      };
    })();
  </script>
</body></html>
