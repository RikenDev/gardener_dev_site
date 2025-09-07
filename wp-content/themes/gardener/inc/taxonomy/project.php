<?php
function project_taxonomy_gardener() {
	$args = [
		'label'  => esc_html__( 'Projects', 'gardener' ),
		'labels' => [
			'menu_name'                  => esc_html__( 'Projects', 'gardener' ),
			'all_items'                  => esc_html__( 'All Projects', 'gardener' ),
			'edit_item'                  => esc_html__( 'Edit Project', 'gardener' ),
			'view_item'                  => esc_html__( 'View Project', 'gardener' ),
			'update_item'                => esc_html__( 'Update Project', 'gardener' ),
			'add_new_item'               => esc_html__( 'Add new Project', 'gardener' ),
			'new_item'                   => esc_html__( 'New Project', 'gardener' ),
			'parent_item'                => esc_html__( 'Parent Project', 'gardener' ),
			'parent_item_colon'          => esc_html__( 'Parent Project', 'gardener' ),
			'search_items'               => esc_html__( 'Search Project', 'gardener' ),
			'popular_items'              => esc_html__( 'Popular Project', 'gardener' ),
			'separate_items_with_commas' => esc_html__( 'Separate Blogs with commas', 'gardener' ),
			'add_or_remove_items'        => esc_html__( 'Add or remove Blogs', 'gardener' ),
			'choose_from_most_used'      => esc_html__( 'Choose most used Blogs', 'gardener' ),
			'not_found'                  => esc_html__( 'No Blogs found', 'gardener' ),
			'name'                       => esc_html__( 'Projects', 'gardener' ),
			'singular_name'              => esc_html__( 'Project', 'gardener' ),
		],
		'public'               => true,
		'publicly_queryable'   => true,
		'show_ui'              => true,
		'show_in_menu'         => true,
		'show_in_nav_menus'    => true,
		'show_tagcloud'        => true,
		'show_in_quick_edit'   => true,
		'show_admin_column'    => true,
		'show_in_rest'         => true,
		'hierarchical'         => true,
		'query_var'            => true,
		'sort'                 => false,
		'rewrite_no_front'     => false,
		'rewrite_hierarchical' => false,
		'rewrite' => true
	];
	register_taxonomy( 'project', [ 'projects' ], $args );
}
add_action( 'init', 'project_taxonomy_gardener' );
