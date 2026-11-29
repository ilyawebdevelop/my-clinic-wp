<?php
$doctors_intro_title = carbon_get_the_post_meta('doctors_intro_title');
$doctors_intro_descr = carbon_get_the_post_meta('doctors_intro_descr');
$doctors_intro_work = carbon_get_the_post_meta('doctors_intro_work');
?>
<section class="intro-doctors sect pt-0 border-b-gray position-relative pb-0">
  <div class="container position-relative">

    <div class="intro-subtitle-sidebar"><span>специалисты клиники</span></div>

    <div class="grid-12">
      <div class="col-lg-5">
        <div class="introL">
          <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
          <h1 class="h1 mt-4">
            <?= $doctors_intro_title; ?>
          </h1>
          <div class="h3 text-no-uppercase fz-lg-24">
            <?= $doctors_intro_descr; ?>
          </div>
          <div class="introImageBlock d-block d-lg-none mt-3">
            <div class="intro-doctors-image-wrap">
              <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-doctors-image">
            </div>
          </div>
          <div class="content mt-3 mt-lg-4 fz-lg-14">
            <?php the_content(); ?>
          </div>
          <button class="main-btn button button--brand-700 border-hover-bottom pl-16 mb-2 h-74 mt-40 mt-lg-20 w-100 w-sm-fit" data-fancybox data-src="#modalOrder">
            <div class="icon mx-sm-auto">
              <svg style="fill: var(--brand-200);">
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#star' ?>"></use>
              </svg>
            </div>
            <span>записаться на прием</span>
          </button>
          <span class="text-secondary d-block text-center text-sm-left"><?= $doctors_intro_work; ?></span>
        </div>
      </div>
      <div class="col-lg-7 d-none d-lg-block">
        <div class="introImageBlock">
          <div class="intro-doctors-image-wrap">
            <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-doctors-image">
          </div>
        </div>
      </div>
    </div>

  </div>
  <img src="<?php echo carbon_get_theme_option('intro_vertical_logo_light'); ?>" alt="logo" class="intro-logo-clinic">
</section>