<?php get_header(); ?>

<h1 class="search-macke-heading"><?php _e( 'Rezultat pretrage' ); ?></h1>

<div class="separator-macke">
  <span class="separator-macke-line"></span>
    <svg class="separator-macke-paw " viewBox="0 0 512 512">
    <path d="M256 224c-79.37 0-191.1 122.7-191.1 200.2C64.02 459.1 90.76 480 135.8 480C184.6 480 216.9 454.9 256 454.9C295.5 454.9 327.9 480 376.2 480c44.1 0 71.74-20.88 71.74-55.75C447.1 346.8 335.4 224 256 224zM108.8 211.4c-10.37-34.62-42.5-57.12-71.62-50.12S-7.104 202 3.27 236.6C13.64 271.3 45.77 293.8 74.89 286.8S119.1 246 108.8 211.4zM193.5 190.6c30.87-8.125 46.37-49.1 34.5-93.37s-46.5-71.1-77.49-63.87c-30.87 8.125-46.37 49.1-34.5 93.37C127.9 170.1 162.5 198.8 193.5 190.6zM474.9 161.3c-29.12-6.1-61.25 15.5-71.62 50.12c-10.37 34.63 4.75 68.37 33.87 75.37c29.12 6.1 61.12-15.5 71.62-50.12C519.1 202 503.1 168.3 474.9 161.3zM318.5 190.6c30.1 8.125 65.62-20.5 77.49-63.87c11.87-43.37-3.625-85.25-34.5-93.37c-30.1-8.125-65.62 20.5-77.49 63.87C272.1 140.6 287.6 182.5 318.5 190.6z"></path>
  </svg>
  <span class="separator-macke-line"></span>
</div>


<?php if ( have_posts() ) : ?>
  <!-- Updated container for plugin detection -->
  <div id="macke-posts-container" class="macke-archive">
    <ul class="macke-posts-list">
      <?php while ( have_posts() ) : the_post(); 

        $spol  = get_post_meta( get_the_ID(), 'spol', true );
        $datum = get_post_meta( get_the_ID(), 'datum', true );

        $dob = '';
        if ( $datum ) {
            try {
                $birthDate = new DateTime($datum);
                $today = new DateTime();
                $interval = $today->diff($birthDate);
                $god = $interval->y;
                $mj = $interval->m;
                if ($god > 0 && $mj > 0) {
                    $dob = $god . ' god i ' . $mj . ' mj';
                } elseif ($god > 0) {
                    $dob = $god . ' god';
                } elseif ($mj > 0) {
                    $dob = $mj . ' mj';
                } else {
                    $dob = '1 mj';
                }
            } catch (Exception $e) {
                $dob = '';
            }
        }

      ?>
        <li class="macka-item">
          <a href="<?php the_permalink(); ?>" class="macka-item-link">
            <?php if ( has_post_thumbnail() ) : ?>
              <div class="thumbnail-link">
                <?php the_post_thumbnail('medium'); ?>
              </div>
            <?php endif; ?>

            <div class="ime"><?php the_title(); ?></div>

            <?php if ($dob) : ?>
                <div class="dob"><?php echo esc_html($dob); ?></div>
            <?php endif; ?>

            <?php if ($spol) : ?>
                <div class="spol"><?php echo esc_html($spol); ?></div>
            <?php endif; ?>

            <div class="macka-button">Upoznaj me</div>
          </a>
        </li>
      <?php endwhile; ?>
    </ul>
  </div>

  <div class="pagination">
    <?php
    global $wp_query;
    echo paginate_links( array(
        'total'   => $wp_query->max_num_pages,
        'current' => max( 1, get_query_var('paged') ),
        'prev_text' => __('« Prev'),
        'next_text' => __('Next »'),
    ) );
    ?>
  </div>

<?php else : ?>
  <div class="nothing-found"><p><?php _e( 'Nema pronađenih mački.' ); ?></p></div>
<?php endif; ?>

<div class="macke-archive-link search-macke-template">
    <a href="<?php echo esc_url(get_post_type_archive_link('macke')); ?>">Povratak na listu mačaka</a>
</div>

<?php get_footer(); ?>