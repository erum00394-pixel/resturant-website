<?php
declare(strict_types=1);

$activePage = $activePage ?? 'home';
$loggedIn = is_logged_in();
$loggedInUsername = current_username();
$contactHref = ($activePage === 'home') ? '#contact' : 'form.php';

$desktopInactive = 'font-label text-label-lg text-dark-on-surface-variant hover:text-golden-yellow transition-colors duration-state-change ease-state-change';
$desktopActive = 'font-label text-label-lg text-golden-yellow transition-colors duration-state-change ease-state-change';
$mobileInactive = 'py-2 px-3 rounded text-dark-on-surface hover:bg-dark-surface-container font-label text-label-lg';
$mobileActive = 'py-2 px-3 rounded bg-dark-surface-container text-golden-yellow font-label text-label-lg';
?>
    <!-- Top Navbar -->
    <header class="sticky top-0 z-40 bg-dark-surface-container-lowest border-b border-dark-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin h-20 flex items-center justify-between gap-gutter-md">
        <!-- Logo on left -->
        <a href="index.php#top" class="flex items-center gap-gutter-sm shrink-0 group">
          <span class="w-10 h-10 rounded-full bg-brand-red text-on-brand-red flex items-center justify-center">
            <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">local_fire_department</span>
          </span>
          <span class="font-display text-headline-md text-golden-yellow tracking-tight" data-design-text-token="headline-md">Hot N Tasty</span>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-gutter-xl">
          <a href="index.php#top" <?php echo $activePage === 'home' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'home' ? $desktopActive : $desktopInactive; ?>" data-design-text-token="label-lg">Home</a>
          <a href="index.php#all-deals" class="<?php echo $desktopInactive; ?>" data-design-text-token="label-lg">Menu</a>
          <a href="index.php#deals" class="<?php echo $desktopInactive; ?>" data-design-text-token="label-lg">Deals</a>
          <a href="index.php#about" class="<?php echo $desktopInactive; ?>" data-design-text-token="label-lg">About</a>
          <a href="<?php echo $contactHref; ?>" <?php echo $activePage === 'contact' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'contact' ? $desktopActive : $desktopInactive; ?>" data-design-text-token="label-lg">Contact Us</a>
          <a href="queries.php" <?php echo $activePage === 'queries' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'queries' ? $desktopActive : $desktopInactive; ?>" data-design-text-token="label-lg">Queries</a>
          <a href="singup.php" <?php echo $activePage === 'singup' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'singup' ? $desktopActive : $desktopInactive; ?>" data-design-text-token="label-lg">Sign Up</a>
        </nav>

        <!-- Right Actions -->
        <div class="flex items-center gap-gutter-sm">
          <?php if ($loggedIn): ?>
            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-dark-surface-container border border-dark-outline-variant font-label text-label-md text-dark-on-surface-variant" data-design-text-token="label-md">
              <span class="material-symbols-outlined text-title-md text-golden-yellow" aria-hidden="true">person</span>
              <span><?php echo htmlspecialchars((string)$loggedInUsername, ENT_QUOTES, 'UTF-8'); ?></span>
            </span>
            <a href="logout.php" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
              <span data-design-text-token="label-lg">Logout</span>
            </a>
          <?php else: ?>
            <!-- COMPONENT: button-primary -->
            <a href="login.php" <?php echo $activePage === 'login' ? 'aria-current="page"' : ''; ?> data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-brand-red text-on-brand-red font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-dark-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-golden-yellow active:scale-95">
              <span data-design-text-token="label-lg">Login</span>
            </a>
          <?php endif; ?>

          <!-- Mobile Menu Toggle -->
          <button id="mobile-menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-nav" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-dark-surface-container text-dark-on-surface border border-dark-outline-variant hover:border-golden-yellow">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>

      <!-- Mobile Navigation Drawer -->
      <nav id="mobile-nav" aria-label="Mobile Navigation" class="hidden lg:hidden border-t border-dark-outline-variant bg-dark-surface-container-low px-gutter-md py-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
          <a href="index.php#top" <?php echo $activePage === 'home' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'home' ? $mobileActive : $mobileInactive; ?>" data-design-text-token="label-lg">Home</a>
          <a href="index.php#all-deals" class="<?php echo $mobileInactive; ?>" data-design-text-token="label-lg">Menu</a>
          <a href="index.php#deals" class="<?php echo $mobileInactive; ?>" data-design-text-token="label-lg">Deals</a>
          <a href="index.php#about" class="<?php echo $mobileInactive; ?>" data-design-text-token="label-lg">About</a>
          <a href="<?php echo $contactHref; ?>" <?php echo $activePage === 'contact' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'contact' ? $mobileActive : $mobileInactive; ?>" data-design-text-token="label-lg">Contact Us</a>
          <a href="queries.php" <?php echo $activePage === 'queries' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'queries' ? $mobileActive : $mobileInactive; ?>" data-design-text-token="label-lg">Queries</a>
          <a href="singup.php" <?php echo $activePage === 'singup' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'singup' ? $mobileActive : $mobileInactive; ?>" data-design-text-token="label-lg">Sign Up</a>
          <?php if ($loggedIn): ?>
            <a href="logout.php" class="<?php echo $mobileInactive; ?>" data-design-text-token="label-lg">Logout (<?php echo htmlspecialchars((string)$loggedInUsername, ENT_QUOTES, 'UTF-8'); ?>)</a>
          <?php else: ?>
            <a href="login.php" <?php echo $activePage === 'login' ? 'aria-current="page"' : ''; ?> class="<?php echo $activePage === 'login' ? $mobileActive : $mobileInactive; ?>" data-design-text-token="label-lg">Login</a>
          <?php endif; ?>
        </div>
      </nav>
    </header>
