<?php
/**
 * Template for Activity Year archive
 */
get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));

$args = array(
    'post_type'      => 'activity',
    'paged'          => $paged,
    'tax_query'      => array(
        array(
            'taxonomy' => 'activity_year',
            'field'    => 'slug',
            'terms'    => get_queried_object()->slug,
        )
    ),
    'orderby' => 'date',
    'order'   => 'DESC',
);

$activities = new WP_Query($args);
?>

<div class="cpt-wrapper">
    <h1 class="cpt-page-title"><?php single_term_title(); ?></h1>

    <?php if ($activities->have_posts()) : ?>
        <div class="cpt-grid">
            <?php while ($activities->have_posts()) : $activities->the_post(); ?>
                <div class="cpt-item">
                    <h2 class="cpt-item-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="cpt-item-thumbnail">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('full'); ?></a>
                        </div>
                    <?php endif; ?>
                    <div class="cpt-item-excerpt"><?php the_excerpt(); ?></div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="cpt-pagination">
            <?php
            echo paginate_links(array(
                'total' => $activities->max_num_pages,
            ));
            ?>
        </div>

    <?php else : ?>
        <p>Nisu prona&#273;ene aktivnosti za ovu godinu.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>