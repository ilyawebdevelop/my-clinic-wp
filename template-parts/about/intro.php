<section class="intro intro--about sect">

  <div class="container">
    <img class="introLogoR" src="<?php echo carbon_get_theme_option('intro_vertical_logo_light'); ?>" alt="logo">
    <div class="mb-4">
      <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
    </div>

    <h1 class="h1 title--white mb-3 mb-lg-4">
      <?php echo carbon_get_the_post_meta('about_intro_title'); ?>
    </h1>

    <div class="grid-12 gap-0">
      <div class="col-lg-8">
        <div class="introAboutL">
          <div class="grid-12 gap-1">
            <div class="col-8">
              <img src="<?php echo carbon_get_the_post_meta('about_intro_image_1'); ?>" alt="image" class="introAboutImageL">
            </div>
            <div class="col-4">
              <img src="<?php echo carbon_get_the_post_meta('about_intro_image_2'); ?>" alt="image" class="introAboutImageR">
            </div>
          </div>
        </div>

      </div>
      <div class="col-lg-4">
        <div class="introAboutR">
          <div class="introAboutDescr">
            <?php echo carbon_get_the_post_meta('about_intro_descr_lg'); ?>
          </div>
          <div class="introAboutDescrSec mb-3 pb-3 mb-xl-5 pb-xl-5 introAboutDescrSecBord">
            <?php echo carbon_get_the_post_meta('about_intro_descr_sm'); ?>
          </div>
          <button class="reviews-btn button h-lg-60 justify-between button--blue-dark border-hover-bottom flex-row-reverse flex-sm-row pl-16 pr-lg-14 mb-2 w-100 w-sm-fit" data-fancybox
            data-src="#modalOrder">
            <div class="icon">
              <svg style="fill: var(--brand-200);">
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#star' ?>"></use>
              </svg>
            </div>
            <span class="d-block mx-auto">записаться на консультацию</span>
          </button>
          <div class="text-brand-400 text-center text-sm-left"><?php echo carbon_get_the_post_meta('about_intro_work'); ?></div>
        </div>

      </div>
    </div>

  </div>
</section>