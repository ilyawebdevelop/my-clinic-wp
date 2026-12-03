<?php
$title = !empty(carbon_get_the_post_meta('stocks_intro_title')) ? carbon_get_the_post_meta('stocks_intro_title') : get_the_title();
$price_old = carbon_get_the_post_meta('stocks_intro_price_old');
$price_cur = carbon_get_the_post_meta('stocks_intro_price_current');
$price_descr = carbon_get_the_post_meta('stocks_intro_price_descr');
?>
<section class="intro-stock-sect sect pt-0 border-b-gray position-relative">
  <div class="container">

    <div class="grid-12">
      <div class="col-lg-7">
        <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
        <h1 class="h1 mt-3 mt-lg-4">
          <?= $title; ?>
        </h1>

        <div class="content mt-2 mt-lg-4 mb-2 mb-lg-5 text-secondary text--lg" style="max-width: 685px;">
          <?php the_content(); ?>
        </div>

        <div class="d-none d-lg-flex align-center gap-lg-5">

          <button class="button button--brand-700 pl-42 pr-16" data-fancybox data-src="#modalOrder">
            <span>Записаться онлайн</span>
            <div class="icon">
              <svg>
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
              </svg>
            </div>
          </button>

          <div class="d-flex flex-column">
            <div class="d-flex align-start gap-4 mb-1">
              <?php
              if (!empty($price_cur)) {
              ?>
                <div class="d-flex gap-2 align-center">
                  <span class="stocksCardPrice text-action text-nowrap"><?= $price_cur; ?></span>
                  <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
                </div>
              <?php
              }
              if (empty($price_cur)) {
              ?>
                <div class="d-flex gap-2 align-center">
                  <span class="stocksCardPrice text-action text-nowrap">По запросу</span>
                </div>
              <?php
              }
              if (!empty($price_old)) {
              ?>
                <div class="d-flex gap-1">
                  <span class="stocksCardPriceOld fz-20 line-trough text-secondary"><?= $price_old; ?></span>
                  <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
                </div>
              <?php
              }
              ?>
            </div>
            <?php
            if (!empty($price_descr)) {
            ?>
              <div class="fz-10 text-uppercase ls-15 text-secondary"><?= $price_descr; ?></div>
            <?php
            }
            ?>
          </div>

        </div>

      </div>
      <div class="col-lg-5">
        <div class="introImageBlock">
          <div class="intro-doctors-image-wrap h-auto">
            <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-doctors-image">
          </div>
        </div>
          <div class="d-flex flex-column-reverse d-lg-none align-left gap-4 mt-4">

          <button class="button button--brand-700 pl-42 pl-sm-24 pr-16 w-100 w-sm-fit h-lg-60" data-fancybox data-src="#modalOrder">
            <span class="d-block mx-auto">Записаться онлайн</span>
            <div class="icon">
              <svg>
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
              </svg>
            </div>
          </button>

          <div class="d-flex flex-column">
            <div class="d-flex align-start gap-3">
              <?php
              if (!empty($price_cur)) {
              ?>
                <div class="d-flex gap-1 align-center">
                  <span class="stocksCardPrice text-action text-nowrap"><?= $price_cur; ?></span>
                  <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
                </div>
              <?php
              }
              if (empty($price_cur)) {
              ?>
                <div class="d-flex gap-1 align-center">
                  <span class="stocksCardPrice text-action text-nowrap">По запросу</span>
                </div>
              <?php
              }
              if (!empty($price_old)) {
              ?>
                <div class="d-flex gap-1">
                  <span class="stocksCardPriceOld fz-20 line-trough text-secondary"><?= $price_old; ?></span>
                  <img src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
                </div>
              <?php
              }
              ?>
            </div>
            <?php
            if (!empty($price_descr)) {
            ?>
              <div class="fz-10 text-uppercase ls-15 text-secondary"><?= $price_descr; ?></div>
            <?php
            }
            ?>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>