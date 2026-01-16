<?php get_header(); ?>

<div class="single-macka-container">

    <div class="macka-top-block">

        <div class="macka-thumbnail">
            <?php
            $gallery_meta = get_post_meta(get_the_ID(),'macke_gallery_ids',true);
            $uploaded_gallery_ids = $gallery_meta ? array_map('absint',explode(',',$gallery_meta)) : [];
            $slider_ids = $uploaded_gallery_ids;

            if(has_post_thumbnail(get_the_ID())){
                $featured_id = get_post_thumbnail_id(get_the_ID());
                if(!in_array($featured_id,$slider_ids)) array_unshift($slider_ids,$featured_id);
            }

            $show_nav = count($slider_ids) > 1;
            $has_gallery_images = !empty($uploaded_gallery_ids);
            ?>
            <?php if(!empty($slider_ids)): ?>
                
            <div class="macka-gallery-slider">
                <?php if($show_nav): ?>
                    <button class="prev">&#10094;</button>
                    <button class="next">&#10095;</button>
                <?php endif; ?>

                <div class="slider-wrapper">
                    <?php foreach($slider_ids as $id): ?>
                        <div class="slide"><?php echo wp_get_attachment_image($id,'macke-img-slider'); ?></div>
                    <?php endforeach; ?>
                </div>

                <?php if($has_gallery_images): ?>
                    <div class="slider-dots"></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="macka-details">
            <div class="macka-info">
                <h1>Ime: <?php the_title(); ?></h1>

                <?php 
                $spol = get_post_meta(get_the_ID(),'spol',true);
                $datum = get_post_meta(get_the_ID(),'datum',true);
                $lokacija = get_post_meta(get_the_ID(),'lokacija',true);
                $kum = get_post_meta(get_the_ID(),'kum',true);
                $formatted_date = '';
                if($datum){
                    try{ $dateObj = new DateTime($datum); $formatted_date=$dateObj->format('d. m. Y.'); } catch(Exception $e){ $formatted_date=$datum; }
                }
                ?>
                <?php if($spol): ?><div class="spol"><strong>Spol:</strong> <?php echo esc_html($spol); ?></div><?php endif; ?>
                <?php if($formatted_date): ?><div class="datum"><strong>Datum rođenja:</strong> <?php echo esc_html($formatted_date); ?></div><?php endif; ?>
                <?php if($lokacija): ?><div class="lokacija"><strong>Lokacija:</strong> <?php echo esc_html($lokacija); ?></div><?php endif; ?>
                <?php if($kum): ?><div class="kum"><strong>Kum/a:</strong> <?php echo esc_html($kum); ?></div><?php endif; ?>

            </div> <!-- macka-info -->

            <div class="social-share">
                <strong>Podijeli moj profil</strong>
                <?php echo do_shortcode('[SSB]'); ?>
            </div>

            <div class="obrazac-link">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('obrazac-za-udomitelje'))); ?>">Udomi me</a>
            </div>

        </div> <!-- macka-details -->

    </div>

    <div class="macka-content-block"><?php the_content(); ?></div>

    <div class="archive-link">
        <a href="<?php echo esc_url(get_post_type_archive_link('macke')); ?>">Povratak na listu mačaka</a>
    </div>

</div>

<script>
jQuery(document).ready(function($){
    $('.macka-gallery-slider').each(function(){
        var $slider=$(this),
            $wrapper=$slider.find('.slider-wrapper'),
            $slides=$wrapper.children('.slide'),
            index=0,
            $dots=$slider.find('.slider-dots');

        function showSlide(i){
            $wrapper.css('transform','translateX(-'+i*100+'%)');
            if($dots.length) $dots.find('span').removeClass('active').eq(i).addClass('active');
        }

        if($slides.length>1){
            $slider.find('.next').click(function(){ index=(index+1)%$slides.length; showSlide(index); });
            $slider.find('.prev').click(function(){ index=(index-1+$slides.length)%$slides.length; showSlide(index); });
        }

        if($dots.length){
            var dots_html='';
            for(var d=0; d<$slides.length; d++) dots_html+='<span'+(d===0?' class="active"':'')+'></span>';
            $dots.html(dots_html);
            $dots.find('span').click(function(){ index=$(this).index(); showSlide(index); });
        }
    });
});
</script>

<?php get_footer(); ?>