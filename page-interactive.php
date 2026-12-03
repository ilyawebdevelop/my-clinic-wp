<?php
/*
* Template name: Контент с бол.цифрами (шаблон страницы)
*/

get_header('standart');
?>

<section class="sect border-b-gray pt-40">
	<div class="container">
		<div class="sectHead mb-3 mb-xl-5">
			<h1 class="h1">
				<?php the_title(); ?>
			</h1>
		</div>

		<div class="content-interactive content-page pt-50 pt-xl-30 border-t-gray">

			<?php $items = carbon_get_the_post_meta('content_block'); ?>
			<?php foreach ($items as $item) :
				$standart = $item['standart'];
				$count_large = $item['count_large'];

				if (!empty($count_large)) {
			?>
					<ol>
						<?php
						foreach ($count_large as $count_large_item) :
						?>
							<li>
								<h3><?php echo $count_large_item['count_large_title']; ?></h3>
								<?php
								echo wpautop($count_large_item['count_large_text']);
								?>
							</li>
						<?php
						endforeach;
						?>
					</ol>
				<?php
				}
				if (!empty($standart)) {
					echo wpautop($standart);
				}
				?>

			<?php endforeach; ?>

		</div>

	</div>
</section>

<?php
get_footer();
