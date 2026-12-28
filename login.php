<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$redirect = (string)($_GET['redirect'] ?? $_POST['redirect'] ?? 'queries.php');
if (!in_array($redirect, ['queries.php', 'quires.php', 'index.php', 'form.php'], true)) {
    $redirect = 'queries.php';
}
$activePage = 'login';

if (is_logged_in()) {
    header('Location: ' . $redirect);
    exit;
}

$error = trim((string)($_GET['google_error'] ?? ''));
$usernameValue = '';
$registeredBanner = isset($_GET['registered']) && $_GET['registered'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameValue = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($usernameValue === '' || $password === '') {
        $error = 'Please enter both email/username and password.';
    } else {
        try {
            $authenticated = false;
            $user = find_user_by_username($usernameValue);
            if ($user !== null && password_verify($password, (string)$user['password_hash'])) {
                login_user((int)$user['id'], (string)$user['username']);
                $authenticated = true;
            } else {
                $singupUser = find_singup_user_by_email($usernameValue);
                if ($singupUser !== null && password_verify($password, (string)$singupUser['password'])) {
                    $displayName = trim((string)$singupUser['first_name'] . ' ' . (string)$singupUser['last_name']);
                    login_user((int)$singupUser['id'], $displayName !== '' ? $displayName : (string)$singupUser['email']);
                    $authenticated = true;
                }
            }

            if ($authenticated) {
                header('Location: ' . $redirect);
                exit;
            }
            $error = 'Invalid email/username or password.';
        } catch (Throwable $e) {
            $error = 'Unable to verify login right now. Check database connection.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en" class="dark scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hot N Tasty — Login | Karachi</title>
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

    <main class="flex-1 flex items-center py-16 md:py-section bg-dark-background">
      <div class="max-w-md w-full mx-auto px-gutter-md">
        <div class="rounded-lg bg-dark-surface-container border border-dark-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs text-center">
            <div class="mx-auto w-12 h-12 rounded-full bg-dark-surface-container-high border border-golden-yellow/40 text-golden-yellow flex items-center justify-center mb-1">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock</span>
            </div>
            <span class="font-label text-label-md uppercase tracking-widest text-dark-on-primary-container" data-design-text-token="label-md">Protected Access</span>
            <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-golden-yellow hero-heading-glow" data-design-text-token="headline-lg">Account Login</h1>
            <p class="font-body text-body-md text-dark-on-surface-variant" data-design-text-token="body-md">Sign in to view customer inquiries stored in <code class="text-golden-yellow">resturant_db</code>.</p>
          </div>

          <?php if ($registeredBanner): ?>
            <div role="status" class="rounded bg-dark-surface-container-high border border-success px-gutter-md py-gutter-sm flex items-center gap-gutter-sm text-success">
              <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
              <span class="font-body text-body-sm" data-design-text-token="body-sm">Account registered successfully! Please log in below.</span>
            </div>
          <?php endif; ?>

          <?php if ($error !== ''): ?>
            <div role="alert" class="rounded bg-dark-surface-container-high border border-dark-error px-gutter-md py-gutter-sm flex items-center gap-gutter-sm text-dark-error">
              <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
              <span class="font-body text-body-sm" data-design-text-token="body-sm"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
          <?php endif; ?>

          <form action="login.php" method="POST" class="flex flex-col gap-gutter-md">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="flex flex-col gap-gutter-xs">
              <label for="username" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Email or Username <span class="text-brand-red" aria-hidden="true">*</span></label>
              <input id="username" name="username" type="text" required autocomplete="username" value="<?php echo htmlspecialchars($usernameValue, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter email or username" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
            </div>

            <div class="flex flex-col gap-gutter-xs">
              <label for="password" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Password <span class="text-brand-red" aria-hidden="true">*</span></label>
              <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter password" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
            </div>

            <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
              <span data-design-text-token="label-lg">Login</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">login</span>
            </button>

            <div class="text-center">
              <a href="forget_password.php" class="font-body text-body-sm text-golden-yellow hover:underline">Forgot Password?</a>
            </div>

            <button id="google-login-btn" type="button" class="w-full inline-flex items-center justify-center gap-3 px-6 py-3 rounded bg-dark-surface-container-high text-dark-on-surface border border-dark-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:border-golden-yellow hover:text-golden-yellow focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
              <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.2-.9 2.3-2 3l3.2 2.5c1.9-1.7 3-4.3 3-7.3 0-.7-.1-1.4-.2-2.1H12z"/>
                <path fill="#34A853" d="M12 22c2.7 0 5-.9 6.6-2.4l-3.2-2.5c-.9.6-2 .9-3.4.9-2.6 0-4.8-1.8-5.6-4.1H3.1v2.6C4.7 19.7 8.1 22 12 22z"/>
                <path fill="#FBBC05" d="M6.4 13.9c-.2-.6-.3-1.2-.3-1.9s.1-1.3.3-1.9V7.5H3.1C2.4 8.9 2 10.4 2 12s.4 3.1 1.1 4.5l3.3-2.6z"/>
                <path fill="#4285F4" d="M12 5.9c1.5 0 2.8.5 3.8 1.5l2.8-2.8C16.9 3 14.7 2 12 2 8.1 2 4.7 4.3 3.1 7.5l3.3 2.6C7.2 7.7 9.4 5.9 12 5.9z"/>
              </svg>
              <span data-design-text-token="label-lg">Login with Google</span>
            </button>

            <p class="text-center font-body text-body-sm text-dark-on-surface-variant" data-design-text-token="body-sm">
              New to Hot N Tasty? <a href="singup.php" class="text-golden-yellow hover:underline">Create an account</a>
            </p>
          </form>
        </div>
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

      var googleLoginBtn = document.getElementById('google-login-btn');
      if (googleLoginBtn) {
        googleLoginBtn.addEventListener('click', function () {
          window.location.href = 'google_fallback.php?action=login&redirect=' + encodeURIComponent(<?php echo json_encode($redirect); ?>);
        });
      }
    })();
  </script>
</body></html>
