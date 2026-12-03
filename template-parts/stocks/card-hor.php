<div class="stocksCard stocksCardRow">
  <a href="<?php the_permalink(); ?>" class="stocksCardImgW">
    <img class="stocksCardImg h-420 w-335" src="<?php echo carbon_get_the_post_meta('stocks_card_image'); ?>" alt="image">
    <?php
    if (!empty(carbon_get_the_post_meta('stocks_card_before_date'))) {
    ?>
      <div class="stocksCardTag stocksCardTag--light mb-0 mb-xl-4 d-flex d-xl-none">
        <span>Только до</span>
        <span><?php echo carbon_get_the_post_meta('stocks_card_before_date'); ?></span>
      </div>
    <?php
    }
    ?>
  </a>
  <div class="stocksCardContent bg-white p-30 p-lg-24 d-flex flex-column">
    <?php
    if (!empty(carbon_get_the_post_meta('stocks_card_before_date'))) {
    ?>
      <div class="stocksCardTag stocksCardTag--light mb-0 mb-xl-4 d-none d-xl-flex">
        <span>Только до</span>
        <span><?php echo carbon_get_the_post_meta('stocks_card_before_date'); ?></span>
      </div>
    <?php
    }
    ?>
    <div class="text-uppercase fz-10 mb-2 ls-4 text-brand-600">
      <?php echo $args['cat_name']; ?>
    </div>
    <h2 class="h2 fz-24 mb-2 stocksCardTitle">
      <?php the_title(); ?>
    </h2>
    <?php
    if (!empty(carbon_get_the_post_meta('stocks_card_descr'))) {
    ?>
      <div class="lh-150 mb-2 text-secondary fz-xl-14">
        <?php echo carbon_get_the_post_meta('stocks_card_descr'); ?>
      </div>
    <?php
    }
    ?>
    <div class="d-flex gap-2 gap-xl-4 mb-2 align-start flex-wrap">

      <?php
      if (!empty(carbon_get_the_post_meta('stocks_intro_price_current'))) {
      ?>
        <div class="d-flex gap-1 gap-xl-2">
          <span class="stocksCardPrice text-nowrap text-action"><?php echo carbon_get_the_post_meta('stocks_intro_price_current'); ?></span>
          <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
        </div>
      <?php
      }
      if (empty(carbon_get_the_post_meta('stocks_intro_price_current'))) {
      ?>
        <div class="d-flex gap-1 gap-xl-2">
          <span class="stocksCardPrice text-nowrap text-action">По запросу</span>
        </div>
      <?php
      }
      if (!empty(carbon_get_the_post_meta('stocks_intro_price_old'))) {
      ?>
        <div class="d-flex gap-1">
          <span class="stocksCardPriceOld fz-20 fz-xl-14 line-trough text-action"><?php echo carbon_get_the_post_meta('stocks_intro_price_old'); ?></span>
          <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
        </div>
      <?php
      }
      ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="stocksCardBtn mt-auto">
      Подробнее
      <svg>
        <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
      </svg>
    </a>
  </div>
</div>