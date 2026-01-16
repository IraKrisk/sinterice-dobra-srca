<?php
/*
Template Name: Activities Landing
*/
get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));

$args = array(
    'post_type'      => 'activity',
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$activities = new WP_Query($args);
?>

<div class="cpt-wrapper">
    <h1 class="cpt-page-title">Akcije</h1>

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
                'current' => max( 1, get_query_var('paged') ),
                'prev_text' => __('« Prev'),
                'next_text' => __('Next »'),
            ));
            ?>
        </div>

    <?php else : ?>
        <p>Aktivnosti nisu prona&#273;ene.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>