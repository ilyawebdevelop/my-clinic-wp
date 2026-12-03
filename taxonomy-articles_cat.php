<?php

/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package my-clinic
 */

$category = get_queried_object();
$term_id = isset($category->term_id) ? $category->term_id : 0;
get_header('standart');
get_template_part('template-parts/breadcrumbs');
?>


<section class="sect pt-40 border-b-gray">
	<div class="container">


		<h2 class="h2 h2--lg pb-3">
			<?= $category->name; ?>
		</h2>

		<div class="archive-list">

			<?php

			// параметры по умолчанию
			$my_posts_query = new WP_Query(array(
				'posts_per_page'   => 2, // Или укажите число (например, 3), если делаете пагинацию
				'post_type'        => 'page', // У вас тут 'page'
				'tax_query'        => array(
					array(
						'taxonomy' => 'articles_cat',
						'field'    => 'term_id',
						'terms'    => $term_id,
					),
				),
				'post_status'      => 'publish', // Хорошая практика — явно указывать статус
				'suppress_filters' => true,
			));
			// 2. Проверяем, есть ли посты
			if ($my_posts_query->have_posts()) :

				// 3. Запускаем стандартный цикл WordPress
				while ($my_posts_query->have_posts()) : $my_posts_query->the_post();

					// Аргументы для шаблона (как у вас было)
					$args = ['cat_name' => $category->name];
					get_template_part('template-parts/articles/article-card', null, $args);

				endwhile;

				// 4. Сбрасываем данные
				wp_reset_postdata();

			else :
				echo '<p>В этой категории пока нет статей.</p>';
			endif;
			?>
		</div>
		<a href="/stati" class="button button--border-strong h-74 pr-16 pl-42 fz-16 w-100 justify-between">
			Показать все Статьи
			<div class="icon">
				<svg>
					<use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
				</svg>
			</div>
		</a>

	</div>
</section>


<?php

get_template_part('template-parts/consult');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();
