<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package my-clinic
 */

get_header('standart');
?>

<section class="error-intro pt-40 sect">
	<img class="error-btn-image error-btn-image--lg" src="<?php echo carbon_get_theme_option('error_image'); ?>" alt="image">
	<img class="error-btn-image error-btn-image--sm" src="<?php echo carbon_get_theme_option('error_image_sm'); ?>" alt="image">
	<div class="container">
		<div class="breadcrumbs-intro">
			<?php get_template_part('template-parts/breadcrumbs-inner'); ?>
		</div>

		<div class="error-intro-wrap">
			<h1 class="h1 mb-2 mt-4 text-center">
				<?php echo carbon_get_theme_option('error_title'); ?>
			</h1>
			<p class="text-center mb-4">
				<?php echo carbon_get_theme_option('error_descr'); ?>
			</p>
			<div class="d-flex flex-column flex-md-row justify-center gap-1 gap-lg-4 align-items-center">

				<a href="/" class="button button--brand-700 h-74 pr-16 pl-42 fz-16 mx-md-auto w-100 w-sm-fit">
					вернуться на главную
					<div class="icon">
						<svg>
							<use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
						</svg>
					</div>
				</a>

				<a href="/uslugi" class="button button--border-strong h-74 pr-16 pl-42 fz-16 bg--surface-page mx-md-auto w-100 w-sm-fit">
					перейти к услугам
					<div class="icon">
						<svg>
							<use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
						</svg>
					</div>
				</a>

			</div>
		</div>
	</div>
</section>

<?php
get_footer();
