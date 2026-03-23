<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default. Please note that
 * this is the WordPress construct of pages: specifically, posts with a post
 * type of `page`.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package gruszovica
 */

get_header();
?>

	<?php
/**
 * Template for displaying page content with flexible sections
 */

// Check if flexible content exists
if (have_rows('sections')):
    while (have_rows('sections')): the_row();
        
        $layout = get_row_layout();
        
        // Include the appropriate layout template
        get_template_part('template-parts/blocks/' . $layout);
        
    endwhile;
endif;
?>

<?php
get_footer();
