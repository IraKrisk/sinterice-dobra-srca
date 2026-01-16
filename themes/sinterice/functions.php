<?php

// enqueue scripts
add_action( 'wp_enqueue_scripts', 'sds_style' );
				function sds_style() {
					wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
					wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') ); 
				}

function sds_script() {
    wp_enqueue_script( 'script', get_stylesheet_directory_uri() . '/script.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'sds_script' );



// update CSS for admin dashboard
function sds_admin_style() {
    wp_enqueue_style('admin-styles', get_bloginfo( 'stylesheet_directory' ) . '/admin.css');
}
add_action('admin_enqueue_scripts', 'sds_admin_style');	



// Update header custom tablet breakpoint (mobile menu breakpoint) - return 1049;
add_filter( 'astra_tablet_breakpoint', function() {
    return 1080;
});



// enable SVG upload
add_filter( 'wp_check_filetype_and_ext', function($data, $file, $filename, $mimes) {

  global $wp_version;
  if ( $wp_version !== '4.7.1' ) {
     return $data;
  }

  $filetype = wp_check_filetype( $filename, $mimes );

  return [
      'ext'             => $filetype['ext'],
      'type'            => $filetype['type'],
      'proper_filename' => $data['proper_filename']
  ];

}, 10, 4 );

function cc_mime_types( $mimes ){
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter( 'upload_mimes', 'cc_mime_types' );

function fix_svg() {
  echo '<style type="text/css">
        .attachment-266x266, .thumbnail img {
             width: 100% !important;
             height: auto !important;
        }
        </style>';
}
add_action( 'admin_head', 'fix_svg' );



/* image size for macke post type - featured and gallery images */

add_action('after_setup_theme', function(){
    add_theme_support('post-thumbnails'); 
    add_image_size('macke-img-slider', 840, 630, true); // hard crop
}, 999);



/* redirect macke search resutls to search-macke template */

function macke_search_template( $template ){
    global $wp_query;   
    $post_type = get_query_var('post_type');   
    if( $wp_query->is_search && $post_type == 'macke' ){
        return locate_template('search-macke.php');  //  redirect to search-macke.php
    }   
    return $template;   
}
add_filter( 'template_include', 'macke_search_template' );   




/*_ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ 

    Novosti Custom Post Type setup
  _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _  */


function add_archive_link_to_novosti( $content ) {
    if ( is_singular( 'novosti' ) && in_the_loop() && is_main_query() ) {
        $archive_link = esc_url( get_post_type_archive_link( 'novosti' ) );
        $content .= '<div class="archive-link"><a href="' . $archive_link . '">Novosti</a></div>';
    }
    return $content;
}
add_filter( 'the_content', 'add_archive_link_to_novosti' );



/*_ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ 

    Projects & Activities Custom Post Type setup
  _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _  */


/**
 * Loads SDS Post Types plugin functionality from mu-plugins.
 * Keeps functions.php clean and compatible with Astra.
 */

// Enqueue child theme styles
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'child-theme-css',
        get_stylesheet_directory_uri() . '/style.css',
        array('astra-theme-css'),
        wp_get_theme()->get('Version')
    );
});



// Brise odredeni kolacic posjetiteljima
function my_clear_cookie() {
    if ( isset($_COOKIE['ime_kolacica']) ) {
        setcookie('ime_kolacica', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN);
        setcookie('ime_kolacica', '', time() - 3600, SITECOOKIEPATH, COOKIE_DOMAIN);
    }
}
add_action('init', 'my_clear_cookie');