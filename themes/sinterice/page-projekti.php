<?php
/*
Template Name: Projects Landing
*/
get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));

$args = array(
    'post_type'      => 'project',
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$projects = new WP_Query($args);
?>

<div class="cpt-wrapper">
    <h1 class="cpt-page-title">Projecti</h1>

    <?php if ($projects->have_posts()) : ?>
        <div class="cpt-grid">
            <?php while ($projects->have_posts()) : $projects->the_post(); ?>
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
                'total' => $projects->max_num_pages,
            ));
            ?>
        </div>

    <?php else : ?>
        <p>Projekti nisu prona&#273;eni.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>