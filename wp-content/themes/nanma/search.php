<?php
/**
 * Template Name: Search Results
 * The search results page template.
 */
get_header();
?>

<main class="search-page" id="search-page">

  <div class="srch-glow srch-glow--a" aria-hidden="true"></div>
  <div class="srch-glow srch-glow--b" aria-hidden="true"></div>
  <div class="srch-grain" aria-hidden="true"></div>

  <div class="srch-hero">
    <div class="srch-hero__inner container">

      <div class="srch-hero__meta">
        <span class="srch-tag">
          <span class="srch-tag__line"></span>
          SEARCH RESULTS
        </span>
      </div>

      <?php if ( get_search_query() ) : ?>
        <h1 class="srch-hero__title">
          Results for
          <span class="srch-hero__query">"<?php echo esc_html( get_search_query() ); ?>"</span>
        </h1>
        <?php if ( have_posts() ) : ?>
          <p class="srch-hero__count">
            <?php
              global $wp_query;
              printf(
                _n(
                  '%s result found',
                  '%s results found',
                  $wp_query->found_posts,
                  'nanma'
                ),
                '<strong>' . number_format_i18n( $wp_query->found_posts ) . '</strong>'
              );
            ?>
          </p>
        <?php endif; ?>
      <?php else : ?>
        <h1 class="srch-hero__title">Search <span class="srch-hero__query">Everything</span></h1>
      <?php endif; ?>

      <form class="srch-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <div class="srch-form__wrap">
          <svg class="srch-form__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
            <path d="M16.5 16.5L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <input
            class="srch-form__input"
            type="search"
            name="s"
            placeholder="Search posts, pages&hellip;"
            value="<?php echo esc_attr( get_search_query() ); ?>"
            autocomplete="off"
            aria-label="Search"
          />
          <button class="srch-form__btn" type="submit" aria-label="Submit search">
            <span>Search</span>
            <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M4 10h12M11 5l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>

        <?php
          $active_type = isset( $_GET['post_type_filter'] ) ? sanitize_text_field( $_GET['post_type_filter'] ) : 'all';
        ?>
        <div class="srch-filters" role="group" aria-label="Filter by type">
          <?php
            $filters = [
              'all'  => 'All',
              'post' => 'Blog Posts',
              'page' => 'Pages',
            ];
            foreach ( $filters as $value => $label ) :
              $is_active = ( $active_type === $value );
          ?>
            <a
              href="<?php echo esc_url( add_query_arg( [ 's' => get_search_query(), 'post_type_filter' => $value ], home_url( '/' ) ) ); ?>"
              class="srch-pill<?php echo $is_active ? ' srch-pill--active' : ''; ?>"
              aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>"
            ><?php echo esc_html( $label ); ?></a>
          <?php endforeach; ?>
        </div>
      </form>

    </div>
  </div>
  
  <div class="srch-body container">

    <?php if ( have_posts() ) : ?>

      <div class="srch-grid">
        <?php
          $delay = 0;
          while ( have_posts() ) :
            the_post();
            $type       = get_post_type();
            $type_label = $type === 'post' ? 'Blog' : ucfirst( $type );
            $excerpt    = has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 22, '&hellip;' );
        ?>

        <article class="srch-card" style="--delay: <?php echo $delay; ?>s" id="post-<?php the_ID(); ?>">

          <span class="srch-card__type"><?php echo esc_html( $type_label ); ?></span>

          <div class="srch-card__body">
            <h2 class="srch-card__title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
            <p class="srch-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
          </div>

          <div class="srch-card__footer">
            <div class="srch-card__meta">
              <?php if ( $type === 'post' ) : ?>
                <span class="srch-card__date">
                  <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="2" y="3" width="12" height="11" rx="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M2 7h12" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M5 2v2M11 2v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                  </svg>
                  <?php echo get_the_date( 'M j, Y' ); ?>
                </span>
                <?php
                  $cats = get_the_category();
                  if ( $cats ) :
                ?>
                <span class="srch-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
                <?php endif; ?>
              <?php endif; ?>
            </div>
            <a class="srch-card__link" href="<?php the_permalink(); ?>" aria-label="Read <?php the_title_attribute(); ?>">
              Read More
              <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M4 10h12M11 5l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>

          <div class="srch-card__hover-line"></div>
        </article>

        <?php
            $delay = round( $delay + 0.08, 2 );
          endwhile;
        ?>
      </div>
  
      <?php if ( get_the_posts_pagination() ) : ?>
      <nav class="srch-pagination" aria-label="Search results pages">
        <?php
          echo paginate_links( [
            'prev_text' => '<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 5l-5 5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Prev',
            'next_text' => 'Next <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 5l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
          ] );
        ?>
      </nav>
      <?php endif; ?>

    <?php else : ?>

      <div class="srch-empty">
        <div class="srch-empty__icon" aria-hidden="true">
          <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="36" cy="36" r="24" stroke="currentColor" stroke-width="2.5"/>
            <path d="M54 54L68 68" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M29 29l14 14M43 29L29 43" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>
        <h2 class="srch-empty__title">No results found</h2>
        <p class="srch-empty__text">
          We couldn't find anything matching
          <?php if ( get_search_query() ) : ?>
            <strong>"<?php echo esc_html( get_search_query() ); ?>"</strong>.
          <?php else : ?>
            your search.
          <?php endif; ?>
          <br>Try different keywords or browse our services below.
        </p>
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="srch-empty__cta">
          Explore Our Services
          <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M4 10h12M11 5l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>

    <?php endif; ?>

  </div>

</main>

<?php get_footer(); ?>