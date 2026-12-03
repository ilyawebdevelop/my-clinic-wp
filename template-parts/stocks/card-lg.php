<div class="stocksCard stocksCard--main p-lg-24 p-30">
  <img class="stocksCard--main-image d-none d-lg-block" src="<?php echo carbon_get_the_post_meta('stocks_card_image'); ?>" alt="image">
  <img class="stocksCard--main-image d-block d-lg-none" src="<?php echo carbon_get_the_post_meta('stocks_card_image_sm'); ?>" alt="image">
  <div class="stocksCardContent max-w-380 ml-auto d-flex flex-column">
    <?php
    if (!empty(carbon_get_the_post_meta('stocks_card_before_date'))) {
    ?>
      <div class="stocksCardTag stocksCardTag--light mb-3 mb-lg-4">
        <span>Только до</span>
        <span><?php echo carbon_get_the_post_meta('stocks_card_before_date'); ?></span>
      </div>
    <?php
    }
    ?>
    <div class="text-white text-uppercase fz-10 mb-2 mb-lg-4 ls-4">
      <?php echo $args['cat_name']; ?>
    </div>
    <h2 class="h2 fz-32 fz-xl-20 text-white mb-2 mb-lg-4">
      <?php the_title(); ?>
    </h2>
    <div class="text-white lh-150 mb-2 mb-lg-4 fz-lg-14">
      <?php echo carbon_get_the_post_meta('stocks_card_descr'); ?>
    </div>
    <div class="d-flex align-start gap-2 gap-xl-4 mb-1">
      <?php
      if (!empty(carbon_get_the_post_meta('stocks_intro_price_current'))) {
      ?>
        <div class="d-flex gap-1 gap-xl-2">
          <span class="stocksCardPrice text-white text-nowrap"><?php echo carbon_get_the_post_meta('stocks_intro_price_current'); ?></span>
          <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub.svg' ?>" alt="icon">
        </div>
      <?php
      }
      if (empty(carbon_get_the_post_meta('stocks_intro_price_current'))) {
      ?>
        <div class="d-flex gap-2">
          <span class="stocksCardPrice text-white text-nowrap">По запросу</span>
        </div>
      <?php
      }
      if (!empty(carbon_get_the_post_meta('stocks_intro_price_old'))) {
      ?>
        <div class="d-flex gap-1">
          <span class="stocksCardPriceOld fz-20 fz-xl-14 line-trough text-white"><?php echo carbon_get_the_post_meta('stocks_intro_price_old'); ?></span>
          <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub.svg' ?>" alt="icon">
        </div>
      <?php
      }
      ?>
    </div>
    <?php
    if (!empty(carbon_get_the_post_meta('stocks_intro_price_descr'))) {
    ?>
      <div class="text-white fz-10 text-uppercase ls-15 mb-0 mb-lg-3"><?php echo carbon_get_the_post_meta('stocks_intro_price_descr'); ?></div>
    <?php
    }
    ?>
    <a href="<?php the_permalink(); ?>" class="stocksCardBtn mt-auto d-none d-lg-flex">
      Подробнее
      <svg>
        <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
      </svg>
    </a>
  </div>
  <a class="stocksCardLink" href="<?php the_permalink(); ?>"></a>
</div>