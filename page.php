<?php

/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package my-clinic
 */

get_header('standart');

get_template_part('template-parts/breadcrumbs');
?>

<section class="sect border-b-gray pt-40">
	<div class="container">
		<div class="sectHead mb-3 mb-xl-5">
			<h1 class="h1">
				<?php the_title(); ?>
			</h1>
		</div>

		<div class="content content-page py-30 pt-xl-0 border-t-gray">
			<?php the_content(); ?>
		</div>

	</div>
</section>

<?php
get_template_part('template-parts/modal');
get_footer();
