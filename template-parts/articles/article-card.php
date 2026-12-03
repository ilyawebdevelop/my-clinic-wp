<div class="article-card border-t-default py-30 py-lg-24">

  <div class="article-card-date-wrap">
    <div class="article-card-date">
      <div class="article-card-date-main h1 text-action">
        <?php echo carbon_get_the_post_meta('single_date_number'); ?>
      </div>
      <div class="article-card-date-second text-action">
        <?php echo carbon_get_the_post_meta('single_date_year_month'); ?>
      </div>
    </div>
    <a href="<?php the_permalink(); ?>" class="article-card-title article-card-title--sm">
      <?php the_title(); ?>
    </a>

  </div>

  <div class="article-card-image-wrap">
    <a href="<?php the_permalink(); ?>" class="article-card-title article-card-title--lg">
      <?php the_title(); ?>
    </a>
    <a href="<?php the_permalink(); ?>" class="article-card-image">
      <img src="<?php echo carbon_get_the_post_meta('single_card_image'); ?>" alt="image">
    </a>
  </div>
  <div class="article-card-content">
    <div class="article-card-cat article-card-cat--lg"><?php echo $args['cat_name']; ?></div>
    <div class="article-card-text text-secondary text--lg">
      <?php
      $excerpt = wp_strip_all_tags(get_the_excerpt());

      // 2. Обрезаем до 25 слов (это как раз примерно 5-6 строк среднего текста)
      echo wp_trim_words($excerpt, 25, '...');
      ?>
    </div>
  </div>

  <div class="article-card-btn-wrap">

    <div class="article-card-cat article-card-cat--sm"><?php echo $args['cat_name']; ?></div>
    <a href="<?php the_permalink(); ?>" class="round-btn w-72 border-strong mt-auto mb-auto">
      <svg>
        <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
      </svg>
    </a>
  </div>

</div>