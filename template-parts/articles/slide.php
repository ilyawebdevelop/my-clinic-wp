<a href="<?php the_permalink(); ?>" class="articlesSlideImg">
  <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image">
</a>
<div class="d-flex gap-3 articlesSlideDateW mb-2">
  <span class="text--lg"><?php echo carbon_get_the_post_meta('single_date_normal'); ?></span>
  <div class="rect"></div>
  <div class="text-secondary fz-lg-14">
    <?php echo $args['cat_name']; ?>
  </div>
</div>
<a href="<?php the_permalink(); ?>" class="h3 fz-32 fz-xl-24 articlesSlideTitle text-no-uppercase mb-2 mb-lg-3 d-block">
  <?php the_title(); ?>
</a>
<a href="<?php the_permalink(); ?>" class="stocksCardBtn mt-auto">
  Подробнее
  <svg>
    <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
  </svg>
</a>