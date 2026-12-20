<?php
/**
 * Title: Booth notes · Sublevel Audio: blog-post-post
 * Slug: sublevel/blog-post-post
 * Categories: sublevel
 */
?>
<!-- wp:group {"tagName":"article","className":"post"} -->
<article class="wp-block-group post"><!-- wp:html -->
<header class="page-head post-head">
        <div class="glow" aria-hidden="true"></div>
        <div class="wrap">
          <p class="kicker"><span class="dot" aria-hidden="true"></span>Booth notes</p>
          <h1>{theme:post:title}</h1>
          <p class="lead">{theme:post:description}</p>
          <p class="post-meta"><span>Sublevel Audio</span><span>{theme:post:date}</span></p>
        </div>
      </header>

      <div class="wrap post-lead">
        <img src="{theme:post:cover}" alt="{theme:post:alt}" width="800" height="600">
      </div>
<!-- /wp:html -->

<!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:post-content {"className":"post-body"} /-->

<!-- wp:html -->
<a class="link-arrow post-back" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">← Back to the blog</a>
<!-- /wp:html --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
