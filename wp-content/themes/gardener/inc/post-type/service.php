<?php 
// Register Media Post Type
function service_post_type() {

	$labels = array(
		'name'                  => __( 'Service', 'Post Type General Name', 'gardener' ),
		'singular_name'         => __( 'Service', 'Post Type Singular Name', 'gardener' ),
		'menu_name'             => __( 'Service', 'gardener' ),
		'name_admin_bar'        => __( 'Service', 'gardener' ),
		'archives'              => __( 'Item Archives', 'gardener' ),
		'attributes'            => __( 'Item Attributes', 'gardener' ),
		'parent_item_colon'     => __( 'Parent Item:', 'gardener' ),
		'all_items'             => __( 'All Items', 'gardener' ),
		'add_new_item'          => __( 'Add New Item', 'gardener' ),
		'add_new'               => __( 'Add New', 'gardener' ),
		'new_item'              => __( 'New Item', 'gardener' ),
		'edit_item'             => __( 'Edit Item', 'gardener' ),
		'update_item'           => __( 'Update Item', 'gardener' ),
		'view_item'             => __( 'View Item', 'gardener' ),
		'view_items'            => __( 'View Items', 'gardener' ),
		'search_items'          => __( 'Search Item', 'gardener' ),
		'not_found'             => __( 'Not found', 'gardener' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'gardener' ),
		'featured_image'        => __( 'Featured Image', 'gardener' ),
		'set_featured_image'    => __( 'Set featured image', 'gardener' ),
		'remove_featured_image' => __( 'Remove featured image', 'gardener' ),
		'use_featured_image'    => __( 'Use as featured image', 'gardener' ),
		'insert_into_item'      => __( 'Insert into item', 'gardener' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'gardener' ),
		'items_list'            => __( 'Items list', 'gardener' ),
		'items_list_navigation' => __( 'Items list navigation', 'gardener' ),
		'filter_items_list'     => __( 'Filter items list', 'gardener' ),
	);
	$args = array(
		'label'                 => __( 'gardener', 'gardener' ),
		'description'           => __( 'gardener Description', 'gardener' ),
		'labels'                => $labels,
		'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author', 'comments', 'trackbacks', 'page-attributes', 'post-formats', 'custom-fields'),
		'taxonomies'            => array('gardener', ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_icon'   			=> 'dashicons-media-interactive',
		'menu_position'         => 3,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'services', $args );

}
add_action( 'init', 'service_post_type', 0 );

add_theme_support( 'post-thumbnails' );
