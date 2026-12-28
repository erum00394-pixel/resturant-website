<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$activePage = 'login';
$error = '';
$successMessage = '';
$devOtpNotice = '';
$emailValue = '';
$mode = 'lookup'; // 'lookup' | 'verify_otp' | 'reset' | 'done'

$sessionOtp = $_SESSION['password_otp'] ?? null;
if (is_array($sessionOtp) && isset($sessionOtp['email'], $sessionOtp['expires'])) {
    $emailValue = (string)$sessionOtp['email'];
    if ((int)$sessionOtp['expires'] < time()) {
        unset($_SESSION['password_otp']);
        $sessionOtp = null;
        $error = 'Your 6-digit OTP has expired. Please request a new one.';
    } elseif (!empty($sessionOtp['verified'])) {
        $mode = 'reset';
    } else {
        $mode = 'verify_otp';
    }
}

if (isset($_GET['restart']) && $_GET['restart'] === '1') {
    unset($_SESSION['password_otp']);
    $sessionOtp = null;
    $mode = 'lookup';
    $emailValue = '';
    $error = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? 'lookup');

    if ($action === 'lookup') {
        $emailValue = trim((string)($_POST['email'] ?? ''));
        if ($emailValue === '' || !filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
            $mode = 'lookup';
        } else {
            try {
                if (!email_exists_in_singup_users($emailValue)) {
                    unset($_SESSION['password_otp']);
                    $error = 'user not found';
                    $mode = 'lookup';
                } else {
                    $otp = (string)random_int(100000, 999999);
                    $_SESSION['password_otp'] = [
                        'email' => $emailValue,
                        'otp_hash' => password_hash($otp, PASSWORD_DEFAULT),
                        'expires' => time() + 300, // 5 minutes
                        'verified' => false,
                    ];

                    $subject = 'Hot N Tasty — Password Reset OTP';
                    $body = "Your 6-digit password reset OTP is: {$otp}\nThis code expires in 5 minutes.";
                    $headers = "From: no-reply@hotntasty.local\r\nContent-Type: text/plain; charset=UTF-8\r\n";
                    $mailSent = @mail($emailValue, $subject, $body, $headers);

                    $mode = 'verify_otp';
                    if ($mailSent) {
                        $successMessage = 'A 6-digit OTP has been sent to ' . $emailValue . ' (expires in 5 minutes).';
                    } else {
                        $successMessage = '6-digit OTP generated (expires in 5 minutes).';
                        $devOtpNotice = 'Local SMTP is not configured in XAMPP. Use this OTP to test: ' . $otp;
                    }
                }
            } catch (Throwable $e) {
                $error = 'Unable to check account right now. Check database connection.';
                $mode = 'lookup';
            }
        }
    } elseif ($action === 'verify_otp') {
        $enteredOtp = trim((string)($_POST['otp'] ?? ''));
        $sessionOtp = $_SESSION['password_otp'] ?? null;

        if (!is_array($sessionOtp) || !isset($sessionOtp['otp_hash'], $sessionOtp['expires'], $sessionOtp['email'])) {
            $error = 'No active OTP session. Please enter your email again.';
            $mode = 'lookup';
        } elseif ((int)$sessionOtp['expires'] < time()) {
            unset($_SESSION['password_otp']);
            $error = 'OTP has expired. Please request a new 6-digit OTP.';
            $mode = 'lookup';
        } elseif (!preg_match('/^\d{6}$/', $enteredOtp)) {
            $error = 'Please enter a valid 6-digit OTP.';
            $mode = 'verify_otp';
        } elseif (!password_verify($enteredOtp, (string)$sessionOtp['otp_hash'])) {
            $error = 'Invalid OTP code. Please check and try again.';
            $mode = 'verify_otp';
        } else {
            $_SESSION['password_otp']['verified'] = true;
            $emailValue = (string)$sessionOtp['email'];
            $mode = 'reset';
            $successMessage = 'OTP verified! Choose your new password below.';
        }
    } elseif ($action === 'reset') {
        $sessionOtp = $_SESSION['password_otp'] ?? null;
        if (!is_array($sessionOtp) || empty($sessionOtp['verified']) || (int)($sessionOtp['expires'] ?? 0) < time()) {
            unset($_SESSION['password_otp']);
            $error = 'OTP session expired or unverified. Please start again.';
            $mode = 'lookup';
        } else {
            $emailValue = (string)$sessionOtp['email'];
            $newPassword = (string)($_POST['new_password'] ?? '');
            $confirmPassword = (string)($_POST['confirm_password'] ?? '');

            if ($newPassword === '' || $confirmPassword === '') {
                $error = 'Please enter and confirm your new password.';
                $mode = 'reset';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'New password and confirm password did not match.';
                $mode = 'reset';
            } else {
                try {
                    update_singup_user_password($emailValue, $newPassword);
                    unset($_SESSION['password_otp']);
                    $mode = 'done';
                    $successMessage = 'Password updated successfully! You can now log in with your new password.';
                } catch (Throwable $e) {
                    $error = 'Unable to update password right now. Check database connection.';
                    $mode = 'reset';
                }
            }
        }
    }
}
?>
<!DOCTYPE html><html lang="en" class="dark scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hot N Tasty — Forgot Password | Karachi</title>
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
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock_reset</span>
            </div>
            <span class="font-label text-label-md uppercase tracking-widest text-dark-on-primary-container" data-design-text-token="label-md">Account Recovery</span>
            <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-golden-yellow hero-heading-glow" data-design-text-token="headline-lg">
              <?php
                if ($mode === 'verify_otp') {
                    echo 'Verify 6-Digit OTP';
                } elseif ($mode === 'reset') {
                    echo 'Choose New Password';
                } else {
                    echo 'Forgot Password';
                }
              ?>
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-variant" data-design-text-token="body-md">
              <?php if ($mode === 'verify_otp'): ?>
                Enter the 6-digit OTP sent to <span class="text-golden-yellow"><?php echo htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8'); ?></span>. Expires in 5 minutes.
              <?php elseif ($mode === 'reset'): ?>
                Enter your new password for <span class="text-golden-yellow"><?php echo htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8'); ?></span>.
              <?php else: ?>
                Enter your registered email to receive a 6-digit OTP for resetting your password.
              <?php endif; ?>
            </p>
          </div>

          <?php if ($error !== ''): ?>
            <div role="alert" class="rounded bg-dark-surface-container-high border border-dark-error px-gutter-md py-gutter-sm flex items-center gap-gutter-sm text-dark-error">
              <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
              <span class="font-body text-body-sm" data-design-text-token="body-sm"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
          <?php endif; ?>

          <?php if ($successMessage !== ''): ?>
            <div role="status" class="rounded bg-dark-surface-container-high border border-success px-gutter-md py-gutter-sm flex flex-col gap-2 text-success">
              <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
                <span class="font-body text-body-sm" data-design-text-token="body-sm"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
              <?php if ($devOtpNotice !== ''): ?>
                <div class="rounded bg-dark-surface-container-low border border-golden-yellow/40 px-3 py-2 font-body text-body-sm text-golden-yellow">
                  <?php echo htmlspecialchars($devOtpNotice, ENT_QUOTES, 'UTF-8'); ?>
                </div>
              <?php endif; ?>
              <?php if ($mode === 'done'): ?>
                <a href="login.php" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-brand-red text-on-brand-red font-label text-label-md hover:bg-dark-primary-container transition-colors">
                  <span>Go to Login</span>
                </a>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if ($mode === 'verify_otp'): ?>
            <form action="forget_password.php" method="POST" class="flex flex-col gap-gutter-md">
              <input type="hidden" name="action" value="verify_otp">

              <div class="flex flex-col gap-gutter-xs">
                <label for="otp" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">6-Digit OTP <span class="text-brand-red" aria-hidden="true">*</span></label>
                <input id="otp" name="otp" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required autocomplete="one-time-code" placeholder="Enter 6-digit OTP" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md tracking-widest text-center transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
              </div>

              <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                <span data-design-text-token="label-lg">Verify OTP</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">verified</span>
              </button>

              <p class="text-center font-body text-body-sm text-dark-on-surface-variant">
                <a href="forget_password.php?restart=1" class="text-golden-yellow hover:underline">Use a different email / Resend OTP</a>
              </p>
            </form>
          <?php elseif ($mode === 'reset'): ?>
            <form action="forget_password.php" method="POST" class="flex flex-col gap-gutter-md">
              <input type="hidden" name="action" value="reset">

              <div class="flex flex-col gap-gutter-xs">
                <label for="new_password" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">New Password <span class="text-brand-red" aria-hidden="true">*</span></label>
                <input id="new_password" name="new_password" type="password" required autocomplete="new-password" placeholder="Enter new password" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="confirm_password" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Confirm New Password <span class="text-brand-red" aria-hidden="true">*</span></label>
                <input id="confirm_password" name="confirm_password" type="password" required autocomplete="new-password" placeholder="Re-enter new password" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
              </div>

              <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                <span data-design-text-token="label-lg">Update Password</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check</span>
              </button>
            </form>
          <?php elseif ($mode === 'lookup'): ?>
            <form action="forget_password.php" method="POST" class="flex flex-col gap-gutter-md">
              <input type="hidden" name="action" value="lookup">

              <div class="flex flex-col gap-gutter-xs">
                <label for="email" class="font-label text-label-md text-dark-on-surface" data-design-text-token="label-md">Registered Email <span class="text-brand-red" aria-hidden="true">*</span></label>
                <input id="email" name="email" type="email" required autocomplete="email" value="<?php echo htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8'); ?>" placeholder="you@example.com" class="w-full rounded bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-outline border border-dark-outline-variant px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change hover:border-dark-outline focus:border-golden-yellow focus:ring-1 focus:ring-golden-yellow focus:outline-none">
              </div>

              <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
                <span data-design-text-token="label-lg">Forget Password</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
              </button>
            </form>
          <?php endif; ?>

          <p class="text-center font-body text-body-sm text-dark-on-surface-variant" data-design-text-token="body-sm">
            Remembered your password? <a href="login.php" class="text-golden-yellow hover:underline">Back to Login</a>
          </p>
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
    })();
  </script>
</body></html>
