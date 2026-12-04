<?php

/**
 * my-clinic functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package my-clinic
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

add_action('after_setup_theme', 'crb_load');
function crb_load()
{
	load_template(get_template_directory() . '/inc/carbon-fields/vendor/autoload.php');
	\Carbon_Fields\Carbon_Fields::boot();
}

add_action('carbon_fields_register_fields', 'ast_register_custom_fields');
function ast_register_custom_fields()
{
	require get_template_directory() . '/inc/custom-field-options/metabox.php';
	require get_template_directory() . '/inc/custom-field-options/theme-options.php';
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function my_clinic_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on my-clinic, use a find and replace
		* to change 'my-clinic' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('my-clinic', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	register_nav_menus(array(
		'header_main' => 'Навигация основная',
		'footer_1' => 'Подвал 1',
		'footer_2' => 'Подвал 2',
		'header_menu_main_nav' => 'Меню осн. в выпадашке',
	));

	function my_clinic_header_main_menu()
	{
		wp_nav_menu(
			array(
				'theme_location' => 'header_main',
				'container'       => 'ul',
				'menu_class'      => '',
			)
		);
	}

	function my_clinic_footer_1_menu()
	{
		wp_nav_menu(
			array(
				'theme_location' => 'footer_1',
				'container'       => 'ul',
				'menu_class'      => 'action-content',
			)
		);
	}

	function my_clinic_footer_2_menu()
	{
		wp_nav_menu(
			array(
				'theme_location' => 'footer_2',
				'container'       => 'ul',
				'menu_class'      => 'action-content',
			)
		);
	}

	function my_clinic_header_menu_nav_main()
	{
		wp_nav_menu(
			array(
				'theme_location' => 'header_menu_main_nav',
				'container'       => 'ul',
				'menu_class'      => '',
			)
		);
	}

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'my_clinic_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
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
add_action('after_setup_theme', 'my_clinic_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function my_clinic_content_width()
{
	$GLOBALS['content_width'] = apply_filters('my_clinic_content_width', 640);
}
add_action('after_setup_theme', 'my_clinic_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function my_clinic_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'my-clinic'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'my-clinic'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'my_clinic_widgets_init');

add_filter('upload_mimes', 'svg_upload_allow');

# Добавляет SVG в список разрешенных для загрузки файлов.
function svg_upload_allow($mimes)
{
	$mimes['svg']  = 'image/svg+xml';
	return $mimes;
}

add_filter('wpcf7_autop_or_not', '__return_false');

## Удаляет "Рубрика: ", "Метка: " и т.д. из заголовка архива
add_filter('get_the_archive_title', function ($title) {
	return preg_replace('~^[^:]+: ~', '', $title);
});

add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/*
* Подключение скриптов и стилей
*/
require get_template_directory() . '/inc/enqueue-script-style.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}



add_action('wp_ajax_universal_load_more', 'universal_load_more_callback');
add_action('wp_ajax_nopriv_universal_load_more', 'universal_load_more_callback');

function universal_load_more_callback()
{
	$args = json_decode(stripslashes($_POST['args']), true);
	$paged = intval($_POST['paged']);
	$offset = intval($_POST['offset']);
	$template = sanitize_text_field($_POST['template']);

	$args['paged'] = $paged;
	$query = new WP_Query($args);

	if ($query->have_posts()) {
		$count_post = $offset;

		while ($query->have_posts()) {
			$query->the_post();
			$count_post++;

			// --- ПОЛУЧЕНИЕ КАТЕГОРИИ (Универсальное) ---
			// Пытаемся получить категорию stocks_cat, если пусто - articles_cat
			$post_terms = get_the_terms(get_the_ID(), 'stocks_cat');
			if (empty($post_terms) || is_wp_error($post_terms)) {
				$post_terms = get_the_terms(get_the_ID(), 'articles_cat');
			}
			$category = (!empty($post_terms) && !is_wp_error($post_terms)) ? $post_terms[0] : null;
			$template_args = ['cat_name' => $category ? $category->name : ''];

			// --- ЛОГИКА ВЫВОДА В ЗАВИСИМОСТИ ОТ ШАБЛОНА ---
			if ($template === 'stocks') {

				// Логика для стоков (3 разных карточки)
				if ($count_post == 1) {
					echo '<div class="col-xl-8">';
					get_template_part('template-parts/stocks/card-lg', null, $template_args);
					echo '</div>';
				} elseif ($count_post == 2) {
					echo '<div class="col-xl-4">';
					get_template_part('template-parts/stocks/card-vert', null, $template_args);
					echo '</div>';
				} else {
					echo '<div class="col-xl-6">';
					get_template_part('template-parts/stocks/card-hor', null, $template_args);
					echo '</div>';
				}
			} elseif ($template === 'articles') {

				// Логика для статей (одна и та же карточка для всех)
				// Оборачиваем в col-lg-6, чтобы они стояли по две в ряд
				echo '<div class="col-lg-6">';
				get_template_part('template-parts/articles/article-card', null, $template_args);
				echo '</div>';
			} elseif ($template === 'reviews') {
				$type_card = carbon_get_the_post_meta('reviews_type');
?>
				<div class="col-lg-6">
					<?php
					if ($type_card == 'text') {
						get_template_part('template-parts/reviews/card');
					} elseif ($type_card == 'video') {
						get_template_part('template-parts/reviews/card-video');
					}
					?>
				</div>
<?php
			} else {
				// Если шаблон не передан (на всякий случай)
				echo '<div class="col-lg-6">';
				get_template_part('template-parts/articles/article-card', null, $template_args);
				echo '</div>';
			}
		}
		wp_reset_postdata();
	}
	wp_die();
}
