<?php
/**
 * Title: Footer
 * Slug: sublevel/footer
 * Categories: sublevel
 * Block Types: core/template-part/footer
 * Inserter: no
 */
?>
<!-- wp:html -->
<footer class="site-footer">
    <div class="wrap footer__grid">
      <div class="footer__blurb">
        <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Sublevel Audio, home">
          <svg class="logo__mark" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10.5"/><path d="M12 1.5a10.5 10.5 0 0 1 0 21 6 10.5 0 0 0 0-21z"/></svg>
          <span>sublevel</span>
        </a>
        <p>A label and collective of club producers making royalty-free sample packs and DJ tools. Recorded in Rotterdam and Montréal, after dark.</p>
      </div>
      <div class="footer__col">
        <p class="footer__head">Sounds</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#packs">New packs</a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#packs">Genres</a>
        <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Single packs</a>
      </div>
      <div class="footer__col">
        <p class="footer__head">Booth</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#tools">Camelot wheel</a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#tools">Key finder</a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#tools">Stem splitter</a>
      </div>
      <div class="footer__col">
        <p class="footer__head">Company</p>
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a>
        <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Pricing</a>
        <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>#faq">Licence</a>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
      </div>
    </div>
    <div class="wrap footer__base">
      <p>© {theme:year} Sublevel Audio B.V. All sounds royalty-free.</p>
      <p class="mono">Made after dark · 51.92° N</p>
    </div>
    <p class="theme-credit">Free theme by <a href="https://dreamr-design.github.io/dreamr-web" rel="noopener">Dreamr</a>. Built with <a href="https://chatsy.ai" rel="noopener">Chatsy AI chat</a> and <a href="https://slapform.com" rel="noopener">Slapform forms</a>.</p>
  </footer>
<!-- /wp:html -->
