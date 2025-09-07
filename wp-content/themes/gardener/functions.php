<?php

function add_css()

{

   wp_register_style ('first', get_template_directory_uri() .'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css', false,'1.1','all');

   wp_enqueue_style( 'first');


   wp_register_style('second', get_template_directory_uri() .'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css', false,'1.1','all');

   wp_enqueue_style( 'second');


   wp_register_style('third', get_template_directory_uri() .'/assets/lib/animate/animate.min.css', false,'1.1','all');

   wp_enqueue_style( 'third');


   wp_register_style('fourth', get_template_directory_uri() .'/assets/lib/owlcarousel/assets/owl.carousel.min.css', false,'1.1','all');

   wp_enqueue_style( 'fourth');


   wp_register_style('fifth', get_template_directory_uri() .'/assets/lib/lightbox/css/lightbox.min.css', false,'1.1','all');

   wp_enqueue_style( 'fifth');


   wp_register_style('sixth', get_template_directory_uri() .'/assets/css/bootstrap.min.css', false,'1.1','all');

   wp_enqueue_style( 'sixth');


   wp_register_style('seven', get_template_directory_uri() .'/assets/css/style.css', false,'1.1','all');

   wp_enqueue_style( 'seven');


}

add_action('wp_enqueue_scripts', 'add_css');

function add_script()

{

wp_register_script('jquery', get_template_directory_uri() .'https://code.jquery.com/jquery-3.4.1.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'jquery');



wp_register_script('wow', get_template_directory_uri() .'/assets/lib/wow/wow.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'wow');


wp_register_script('easing', get_template_directory_uri() .'/assets/lib/easing/easing.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'easing');


wp_register_script('waypoints', get_template_directory_uri() .'/assets/lib/waypoints/waypoints.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'waypoints');


wp_register_script('owlcarousel', get_template_directory_uri() .'/assets/lib/owlcarousel/owl.carousel.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'owlcarousel');


wp_register_script('counterup', get_template_directory_uri() .'/assets/lib/counterup/counterup.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'counterup');


wp_register_script('parallax', get_template_directory_uri() .'/assets/lib/parallax/parallax.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'parallax');


wp_register_script('isotope', get_template_directory_uri() .'/assets/lib/isotope/isotope.pkgd.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'isotope');


wp_register_script('lightbox', get_template_directory_uri() .'/assets/lib/lightbox/js/lightbox.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'lightbox');


wp_register_script('main', get_template_directory_uri() .'/assets/js/main.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'main');

}
add_action('wp_enqueue_scripts', 'add_script');


function my_primary_menu() {
    register_nav_menu('my-primary-menu',__( 'My Primary Menu' ));
 }
 add_action( 'init', 'my_primary_menu' );

 require get_template_directory() . '/inc/post-type/service.php';
 require get_template_directory() . '/inc/post-type/project.php';
 require get_template_directory() . '/inc/taxonomy/project.php';



 function test_theme_setup()
 {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    // This theme uses wp_nav_menu() in one location.
    add_theme_support(
       'html5',
       array(
          'search-form',
          'comment-form',
          'comment-list',
          'gallery',
          'caption',
          'style',
          'script',
       )
    );
    add_theme_support(
       'custom-logo',
       array(
          'height'      => 250,
          'width'       => 250,
          'flex-width'  => true,
          'flex-height' => true,
       )
    );
 
 
 }
 add_action('after_setup_theme', 'test_theme_setup');


 function my_acf_op_init() {

   // Check function exists.
   if( function_exists('acf_add_options_page') ) {

       // Register options page.
       $option_page = acf_add_options_page(array(
           'page_title'    => __('Theme General Settings'),
           'menu_title'    => __('Theme Settings'),
           'menu_slug'     => 'theme-general-settings',
           'capability'    => 'edit_posts',
           'redirect'      => false
       ));
       acf_add_options_sub_page(array(
           'page_title' 	=> 'Theme Header Settings',
           'menu_title'	=> 'Header',
           'parent_slug'	=> 'theme-general-settings',
       ));
       
       acf_add_options_sub_page(array(
           'page_title' 	=> 'Theme Footer Settings',
           'menu_title'	=> 'Footer',
           'parent_slug'	=> 'theme-general-settings',
       ));
     
   }
}
add_action('acf/init', 'my_acf_op_init');


if ( function_exists( 'acf_add_options_page' ) ) {

  acf_add_options_page( array(
     'page_title'	=> 'Project Custom Field',
     'menu_title'	=> 'Project Custom Field',
     'menu_slug' 	=> 'Project Custom Field',
     'capability'	=> 'edit_posts',
     'redirect'		=> false,
     'parent_slug'    => 'edit.php?post_type=projects',
  ));
  
  acf_add_options_page( array(
     'page_title'	=> 'Service Custom Field',
     'menu_title'	=> 'Service Custom Field',
     'menu_slug' 	=> 'Service Custom Field',
     'capability'	=> 'edit_posts',
     'redirect'		=> false,
     'parent_slug'    => 'edit.php?post_type=services',
  ));

}
add_action('acf/init', 'my_acf_op_init');