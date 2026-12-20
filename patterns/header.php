<?php
/**
 * Title: Header
 * Slug: sublevel/header
 * Categories: sublevel
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:html -->
<a class="skip" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="wrap header__inner">
      <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Sublevel Audio, home">
        <svg class="logo__mark" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10.5"/><path d="M12 1.5a10.5 10.5 0 0 1 0 21 6 10.5 0 0 0 0-21z"/></svg>
        <span>sublevel</span>
      </a>
      <button class="menu-btn" type="button" aria-controls="nav" aria-expanded="false"><span class="sr-only">Menu</span><span class="menu-btn__bars" aria-hidden="true"></span></button>
      <nav class="nav" id="nav" aria-label="Main">
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"{theme:current:/}>Sounds</a></li>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#tools">DJ tools</a></li>
          <li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"{theme:current:/pricing/}>Pricing</a></li>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"{theme:current:/about/}>About</a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"{theme:current:/blog/}>Blog</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"{theme:current:/contact/}>Contact</a></li>
          <li class="nav__cta"><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"{theme:current:/pricing/}>Start with 100 free credits</a></li>
        </ul>
      </nav>
      <a class="btn btn--primary btn--small header__cta" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Start free</a>
    </div>
  </header>
<!-- /wp:html -->
