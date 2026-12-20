<?php
/**
 * Title: Blog · Sublevel Audio: Latest posts
 * Slug: sublevel/blog-posts
 * Categories: sublevel
 */
?>
<!-- wp:group {"tagName":"section","className":"section section\u002d\u002dflush","ariaLabel":"Latest posts"} -->
<section class="wp-block-group section section--flush" aria-label="Latest posts"><!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"wrap"} -->
<div class="wp-block-query wrap"><!-- wp:heading {"className":"sr-only"} -->
<h2 class="wp-block-heading sr-only" id="posts-title">Latest posts</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"posts"} -->
<!-- wp:html -->
<article class="post-card reveal">
              <div class="cover"><img src="{theme:post:cover}" alt="{theme:post:alt}" width="800" height="600" loading="lazy"></div>
              <div class="post-card__body">
                <p class="post-card__tag">Booth notes</p>
                <h2 class="post-card__title"><a href="{theme:post:url}">{theme:post:title}</a></h2>
                <p class="post-card__excerpt">{theme:post:description}</p>
                <p class="post-card__meta"><span>Sublevel Audio</span><span class="post-card__date">{theme:post:date}</span></p>
              </div>
            </article>
<!-- /wp:html -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"pagination"} -->
<!-- wp:query-pagination-previous {"label":"← Newer","className":"pagination__step"} /-->

<!-- wp:query-pagination-next {"label":"Older →","className":"pagination__step pagination__step\u002d\u002dolder"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
