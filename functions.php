<?php

function learn_wp_styles()
{
    wp_enqueue_style('learnwp-style', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_style('tailwindcss', get_template_directory_uri() . '/src/output.css', [], time());


}

add_action('wp_enqueue_scripts', 'learn_wp_styles');
add_theme_support('post-thumbnails'); 



//    =====================================
 //           REGISTER POSTTYPE
 //   =====================================
 
function register_project_post_type(){

$args = array(
    'labels' => array(
            'name'          => 'Projects',
            'singular_name' => 'Project',
            
            'add_new'       => 'Add New Project',
            'add_new_item'  => 'Add New Project',
            'new_item'      => 'New Project',
            'edit_item'     => 'Edit Project',
            'view_item'     => 'View Project',,
            'all_items'     => 'All Project',
    ),
    'public' => true,
    'has_archive' => true,
   
    'supports' => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
    'menu_icon' => 'dashicons-post-status',
   );

  register_post_type( 'Project', $args );

}
add_action('init', 'register_project_post_type');



 
               // -----------GALLERY POST TYPE-----------------



function register_gallery_post_type() {

    $args = array(
        'labels' => array(
            'name'               => 'Galleries',
            'singular_name'      => 'Gallery',
            'add_new'            => 'Add New Gallery',
            'add_new_item'       => 'Add New Gallery',
            'edit_item'          => 'Edit Gallery',
            'new_item'           => 'New Gallery',
            'view_item'          => 'View Gallery',
            'all_items'          => 'All Galleries',
        ),

        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-format-gallery',

        'supports' => array('thumbnail'),
        
    );

    register_post_type('gallery', $args); 
}
add_action('init', 'register_gallery_post_type');  


?>

