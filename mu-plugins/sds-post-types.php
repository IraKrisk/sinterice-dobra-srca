<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/*_ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ 

    Macke Post Type + Age & Lokacija + Dynamic Datepicker + Godina rodenja
  _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _  */


// 1. Register Macke CPT
function macke_register_post_type() {
    $labels = array(
        'name' => _x('Macke', 'post type general name'),
        'singular_name' => _x('Macka', 'post type singular name'),
        'add_new' => _x('Add New', 'macka'),
        'add_new_item' => __('Add New Macka'),
        'edit_item' => __('Edit Macka'),
        'new_item' => __('New Macka'),
        'view_item' => __('View Macka'),
        'search_items' => __('Search Macke'),
        'not_found' => __('No Macke found'),
        'not_found_in_trash' => __('No Macke found in Trash'),
        'all_items' => __('All Macke'),
        'archives' => __('Macke Archive'),
        'menu_name' => __('Macke')
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_nav_menus' => true,
        'has_archive' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'macke'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => null,
        'menu_icon' => 'dashicons-pets',
        'supports' => array('title','editor','thumbnail','custom-fields'),
        'show_in_rest' => true,
        'taxonomies' => array('spol','birth_year'), // keep taxonomies registered so WP provides native metaboxes
    );

    register_post_type('macke', $args);
}
add_action('init', 'macke_register_post_type');

// 2. Register Taxonomies for Spol and Birth Year
function macke_register_taxonomies() {
    // Spol
    $labels_spol = array(
        'name' => 'Spol',
        'singular_name' => 'Spol',
        'search_items' => 'Search Spol',
        'all_items' => 'All Spol',
        'edit_item' => 'Edit Spol',
        'update_item' => 'Update Spol',
        'add_new_item' => 'Add New Spol',
        'new_item_name' => 'New Spol Name',
        'menu_name' => 'Spol',
    );

    register_taxonomy('spol', 'macke', array(
        'hierarchical' => true,
        'labels' => $labels_spol,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'spol'),
        'show_in_rest' => true,
    ));

    // Birth Year
    $labels_year = array(
        'name' => 'Birth Year',
        'singular_name' => 'Birth Year',
        'search_items' => 'Search Birth Year',
        'all_items' => 'All Birth Years',
        'edit_item' => 'Edit Birth Year',
        'update_item' => 'Update Birth Year',
        'add_new_item' => 'Add New Birth Year',
        'new_item_name' => 'New Birth Year',
        'menu_name' => 'Birth Year',
    );

    register_taxonomy('birth_year', 'macke', array(
        'hierarchical' => true,
        'labels' => $labels_year,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'birth_year'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'macke_register_taxonomies');

// 3. Add Meta Boxes
function macke_add_meta_boxes(){
    add_meta_box('macke_detalji','Detalji Macke','macke_detalji_meta','macke','side','low');
    add_meta_box('macke_gallery','Gallery','macke_gallery_meta','macke','normal','high');
}
add_action('add_meta_boxes','macke_add_meta_boxes');

// Details Meta Box
function macke_detalji_meta($post){
    $lokacija = get_post_meta($post->ID,'lokacija',true);
    $kum = get_post_meta($post->ID,'kum',true);
    $datum = get_post_meta($post->ID,'datum',true);

    // Get current taxonomy terms for display (read-only here)
    $spol_terms = get_the_terms($post->ID, 'spol');
    $birth_year_terms = get_the_terms($post->ID, 'birth_year');
    ?>

    <p><strong>Spol:</strong><br/>
        <?php
        if (!empty($spol_terms) && !is_wp_error($spol_terms)) {
            $names = wp_list_pluck($spol_terms, 'name');
            echo esc_html( implode(', ', $names) );
        } else {
            echo '&#45;';
        }
        ?>
    </p>

    <p><strong>Godina ro&#273;enja (taxonomy):</strong><br/>
        <?php
        if (!empty($birth_year_terms) && !is_wp_error($birth_year_terms)) {
            $names = wp_list_pluck($birth_year_terms, 'name');
            echo esc_html( implode(', ', $names) );
        } else {
            echo '&#45;';
        }
        ?>
    </p>

    <p><strong>Datum ro&#273;enja (field):</strong><br/>
        <input type="text" id="datum" name="datum" value="<?php echo esc_attr($datum); ?>" class="datepicker" placeholder="dd.mm.yyyy" />
    </p>
    <p><strong>Lokacija:</strong><br/>
        <input type="text" name="lokacija" value="<?php echo esc_attr($lokacija); ?>"/>
    </p>
    <p><strong>Kum/a:</strong><br/>
        <input type="text" name="kum" autocomplete="off" value="<?php echo esc_attr($kum); ?>"/>
    </p>

    <script>
    jQuery(document).ready(function($){
        if($.ui && $.ui.datepicker){
            $('#datum').datepicker({
                dateFormat:'dd.mm.yy',
                changeMonth:true,
                changeYear:true,
                yearRange:"-20:+0"
            });
        }
    });
    </script>

    <?php
}

// Gallery Meta Box
function macke_gallery_meta($post){
    $gallery = get_post_meta($post->ID,'macke_gallery_ids',true);
    $ids = $gallery ? explode(',',$gallery) : [];
    ?>
    <div id="macke-gallery-container">
        <input type="hidden" name="macke_gallery_ids" id="macke_gallery_ids" value="<?php echo esc_attr($gallery); ?>"/>
        <button type="button" class="button" id="upload-gallery-button">Select Images</button>
        <ul id="gallery-preview">
            <?php foreach($ids as $id): ?>
                <li data-id="<?php echo esc_attr($id); ?>">
                    <?php echo wp_get_attachment_image($id,'thumbnail'); ?>
                    <span class="remove-image">&times;</span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <script>
    jQuery(document).ready(function($){
        var frame;
        $('#upload-gallery-button').on('click',function(e){
            e.preventDefault();
            if(frame) frame.open();
            frame = wp.media({
                title:'Select Images',
                multiple:true,
                library:{type:'image'},
                button:{text:'Add to gallery'}
            });
            frame.on('select',function(){
                var attachments = frame.state().get('selection').toJSON();
                attachments.forEach(function(att){
                    if($('#gallery-preview li[data-id="'+att.id+'"]').length===0){
                        $('#gallery-preview').append('<li data-id="'+att.id+'"><img src="'+att.sizes.thumbnail.url+'"/><span class="remove-image">&times;</span></li>');
                    }
                });
                updateGalleryIds();
            });
            frame.open();
        });

        $('#gallery-preview').on('click','.remove-image',function(){
            $(this).parent('li').remove();
            updateGalleryIds();
        });

        function updateGalleryIds(){
            var ids = [];
            $('#gallery-preview li').each(function(){ ids.push($(this).data('id')); });
            $('#macke_gallery_ids').val(ids.join(','));
        }
    });
    </script>
    <?php
}

// Admin scripts
function macke_enqueue_admin($hook){
    if($hook!='post.php' && $hook!='post-new.php') return;
    wp_enqueue_script('jquery-ui-datepicker');
    wp_enqueue_style('jquery-ui-css','https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css');
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts','macke_enqueue_admin');

// Save meta
function macke_save_details($post_id){
    if(get_post_type($post_id)!=='macke') return;

    // Note: taxonomy selection is handled by WP's native taxonomy metabox (we removed custom taxonomy checkboxes),
    // so do not call wp_set_post_terms here.

    // Save other meta fields
    if(isset($_POST['datum'])){
        $datum = sanitize_text_field($_POST['datum']);
        update_post_meta($post_id,'datum',$datum);
        $birth = DateTime::createFromFormat('d.m.Y',$datum);
        if($birth) update_post_meta($post_id,'dob_years',(new DateTime())->diff($birth)->y);
    }
    if(isset($_POST['lokacija'])) update_post_meta($post_id,'lokacija',sanitize_text_field($_POST['lokacija']));
    if(isset($_POST['kum'])) update_post_meta($post_id,'kum',sanitize_text_field($_POST['kum']));
    if(isset($_POST['macke_gallery_ids'])) update_post_meta($post_id,'macke_gallery_ids',sanitize_text_field($_POST['macke_gallery_ids']));
}
add_action('save_post','macke_save_details');


// Register 720x500 hard-crop size for slider
add_action('after_setup_theme', function(){
    remove_image_size('macke-slider'); // clear any earlier registration
    add_image_size('macke-slider', 840, 630, true);
}, 999);

add_action('save_post','macke_save_details');



/*_ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ 

    Novosti Custom Post Type + Dynamic Menu + Year Archives
  _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _  */

/**
 * Register the Novosti post type.
 */
function npt_register_novosti_post_type() {
    $labels = array(
        'name'                  => _x( 'Novosti', 'Post Type General Name', 'novosti-post-type' ),
        'singular_name'         => _x( 'Novost', 'Post Type Singular Name', 'novosti-post-type' ),
        'menu_name'             => _x( 'Novosti', 'Admin Menu text', 'novosti-post-type' ),
        'name_admin_bar'        => _x( 'Novost', 'Add New on Toolbar', 'novosti-post-type' ),
        'add_new'               => __( 'Add New', 'novosti-post-type' ),
        'add_new_item'          => __( 'Add New Novost', 'novosti-post-type' ),
        'new_item'              => __( 'New Novost', 'novosti-post-type' ),
        'edit_item'             => __( 'Edit Novost', 'novosti-post-type' ),
        'view_item'             => __( 'View Novost', 'novosti-post-type' ),
        'all_items'             => __( 'All Novosti', 'novosti-post-type' ),
        'search_items'          => __( 'Search Novosti', 'novosti-post-type' ),
        'parent_item_colon'     => __( 'Parent Novosti:', 'novosti-post-type' ),
        'not_found'             => __( 'No novosti found.', 'novosti-post-type' ),
        'not_found_in_trash'    => __( 'No novosti found in Trash.', 'novosti-post-type' ),
        'archives'              => __( 'Novosti archives', 'novosti-post-type' ),
        'insert_into_item'      => __( 'Insert into novost', 'novosti-post-type' ),
        'uploaded_to_this_item' => __( 'Uploaded to this novost', 'novosti-post-type' ),
        'filter_items_list'     => __( 'Filter novosti list', 'novosti-post-type' ),
        'items_list_navigation' => __( 'Novosti list navigation', 'novosti-post-type' ),
        'items_list'            => __( 'Novosti list', 'novosti-post-type' ),
    );

    $supports = array(
        'title',
        'editor',
        'author',
        'thumbnail',
        'excerpt',
        'trackbacks',
        'custom-fields',
        'revisions',
        'post-formats',
        'sticky',
    );

    $args = array(
        'labels'                => $labels,
        'public'                => true,
        'publicly_queryable'    => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'query_var'             => true,
        'rewrite'               => array( 'slug' => 'novosti' ),
        'capability_type'       => 'post',
        'map_meta_cap'          => true,
        'has_archive'           => true,
        'hierarchical'          => false,
        'menu_position'         => 5,
        'supports'              => $supports,
        'menu_icon'             => 'dashicons-list-view',
        'taxonomies'            => array( 'category', 'post_tag' ),
        'show_in_rest'          => true, // Gutenberg & REST API
        'show_in_nav_menus'     => true,
        'show_in_admin_bar'     => true,
        'can_export'            => true,
        'show_in_feed'          => true,
    );

    register_post_type( 'novosti', $args );
}
add_action( 'init', 'npt_register_novosti_post_type' );


/**
 * Add sticy post to the Novosti post type.
 */

// 1. Add sticky checkbox to novosti
add_action( 'add_meta_boxes', function() {
    add_meta_box(
        'novosti_sticky_box',
        'Sticky Post',
        function( $post ) {
            $is_sticky = get_post_meta( $post->ID, '_novosti_sticky', true );
            echo '<label><input type="checkbox" name="novosti_sticky" value="1" ' . checked( 1, $is_sticky, false ) . '> Stick this post to top</label>';
        },
        'novosti',
        'side',
        'high'
    );
});

// 2. Save sticky meta
add_action( 'save_post_novosti', function( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;

    if ( isset( $_POST['novosti_sticky'] ) ) {
        update_post_meta( $post_id, '_novosti_sticky', 1 );
    } else {
        delete_post_meta( $post_id, '_novosti_sticky' );
    }
});

// 3. Reorder novosti archive: sticky posts first
add_filter( 'posts_clauses', function( $clauses, $query ) {
    if ( ! is_admin() && $query->is_main_query() && is_post_type_archive( 'novosti' ) ) {
        global $wpdb;
        // Left join to include posts with or without _novosti_sticky
        $clauses['join'] .= " LEFT JOIN $wpdb->postmeta AS sticky_meta ON $wpdb->posts.ID = sticky_meta.post_id AND sticky_meta.meta_key = '_novosti_sticky'";
        // Order sticky posts first (1 = sticky), then by date
        $clauses['orderby'] = "CAST(sticky_meta.meta_value AS UNSIGNED) DESC, $wpdb->posts.post_date DESC";
    }
    return $clauses;
}, 10, 2 );

// 4. Add class
add_filter( 'post_class', function( $classes, $class, $post_id ) {
    if ( get_post_type( $post_id ) === 'novosti' && get_post_meta( $post_id, '_novosti_sticky', true ) ) {
        $classes[] = 'novosti-sticky';
    }
    return $classes;
}, 10, 3 );




/*_ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ 

    Projects & Activities Custom Post Types + Dynamic Menu + Year Archives
  _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _  */


/**
 * Plugin Name: SDS Post Types
 * Description: Registers Projects and Activities CPTs with Year taxonomies + custom menu walker.
 * Author: You
 */

add_action('init', function() {

    // -----------------------
    // Projects CPT
    // -----------------------
    register_post_type('project', array(
        'labels' => array(
            'name'          => 'Projekti',
            'singular_name' => 'Projekt',
        ),
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'projekti_archive'),
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'          => 'dashicons-portfolio',
        'show_in_rest'       => true,
        'taxonomies'         => array('project_year'), // attach year taxonomy explicitly
        'publicly_queryable' => true,
    ));

    register_taxonomy('project_year', 'project', array(
        'labels'        => array(
            'name'          => 'Godine (Projects)',
            'singular_name' => 'Godina',
        ),
        'public'        => true,
        'rewrite'       => array('slug' => 'project_year'),
        'hierarchical'  => true,
        'show_in_rest'  => true,
    ));

    // -----------------------
    // Activities CPT
    // -----------------------
    register_post_type('activity', array(
        'labels' => array(
            'name'          => 'Akcije',
            'singular_name' => 'Akcija',
        ),
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'akcije_archive'),
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'          => 'dashicons-excerpt-view',
        'show_in_rest'       => true,
        'taxonomies'         => array('activity_year'), // attach year taxonomy explicitly
        'publicly_queryable' => true,
    ));

    register_taxonomy('activity_year', 'activity', array(
        'labels'        => array(
            'name'          => 'Godine (Activities)',
            'singular_name' => 'Godina',
        ),
        'public'        => true,
        'rewrite'       => array('slug' => 'activity_year'),
        'hierarchical'  => true,
        'show_in_rest'  => true,
    ));

}, 10); 




/**
 * Custom Walker to display Projects and Activities in nav menus with years and posts
 */


class Walker_Project_Menu extends Walker_Nav_Menu {

    public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item));

        $output .= '<li class="' . esc_attr($class_names) . '">';

        $atts = array(
            'title'  => ! empty($item->attr_title) ? $item->attr_title : '',
            'target' => ! empty($item->target)     ? $item->target     : '',
            'rel'    => ! empty($item->xfn)        ? $item->xfn        : '',
            'href'   => ! empty($item->url)        ? $item->url        : '',
        );

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (! empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $output .= '<a' . $attributes . '>' . $title . '</a>';

        // Projects submenu
        if ($depth === 0 && $item->title === 'Projecti') {
            $this->add_taxonomy_terms($output, 'project_year', 'project');
        }

        // Activities submenu
        if ($depth === 0 && $item->title === 'Akcije') {
            $this->add_taxonomy_terms($output, 'activity_year', 'activity');
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = array()) {
        $output .= "</li>";
    }

    private function add_taxonomy_terms(&$output, $taxonomy, $post_type) {
        $terms = get_terms(array(
            'taxonomy'   => $taxonomy,
            'hide_empty' => true, // default behavior from your working version
            'orderby'    => 'name',
            'order'      => 'DESC',
        ));

        if (! empty($terms) && ! is_wp_error($terms)) {
            $output .= '<ul class="sub-menu">';

            foreach ($terms as $term) {
                $term_link = get_term_link($term);

                $output .= '<li class="menu-item menu-item-type-taxonomy">';
                $output .= '<a href="' . esc_url($term_link) . '">' . esc_html($term->name) . '</a>';

                // Sub-submenu with posts
                $posts = get_posts(array(
                    'post_type'      => $post_type,
                    'posts_per_page' => -1,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => $taxonomy,
                            'field'    => 'term_id',
                            'terms'    => $term->term_id,
                        )
                    ),
                    'orderby' => 'date',
                    'order'   => 'DESC',
                ));

                if ($posts) {
                    $output .= '<ul class="sub-menu">';
                    foreach ($posts as $p) {
                        $output .= '<li class="menu-item menu-item-type-post_type">';
                        $output .= '<a href="' . get_permalink($p) . '">' . esc_html(get_the_title($p)) . '</a>';
                        $output .= '</li>';
                    }
                    $output .= '</ul>';
                }

                $output .= '</li>';
            }

            $output .= '</ul>';
        }
    }
}



/**
 * Hook into Astra menu
 */
add_action('wp', function() {
    remove_all_actions('astra_header_menu');
    add_action('astra_header_menu', function() {
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => 'nav',
            'menu_class'     => 'main-navigation',
            'walker'         => new Walker_Project_Menu(),
        ));
    });
});