<?php
/**
 * The template for displaying pages
 *
 */

get_header(); ?>

<div class="services-details-area default-padding">
  <div class="container">

		<?php
		// Start the loop.
		while ( have_posts() ) :
			the_post();

			the_content();

			// End the loop.
		endwhile;
		?>


</div>
</div>

<?php get_footer(); ?>
