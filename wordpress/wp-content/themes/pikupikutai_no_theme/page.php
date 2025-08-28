<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @package ‚Ò‚­‚Ò‚­‘à
 */

 get_header();
 if ( have_posts() ) :
     while ( have_posts() ) : the_post();
         the_content();
     endwhile;
 endif;
 get_footer();

?>