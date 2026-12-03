<section class="intro intro--home intro--reviews sect">

  <div class="container">

    <div class="introGrid">
      <img class="introLogoR" src="<?php echo carbon_get_theme_option('intro_vertical_logo_light'); ?>" alt="logo">

      <div class="introL">
        <div class="mb-4">
          <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
        </div>

        <h1 class="h1 title--white mb-2 mb-lg-4">
          <?php echo carbon_get_the_post_meta('reviews_intro_title'); ?>
        </h1>
        <div class="content text-white fz-20 lh-150 mb-2 mb-xl-5 fz-xl-14">
          <?php the_content(); ?>
        </div>
        <div class="d-flex flex-column align-center w-fit">
          <button class="reviews-btn button d-none d-lg-flex button--blue-dark border-hover-bottom pl-16 mb-2" data-fancybox data-src="#modalOrder">
            <div class="icon">
              <svg style="fill: var(--brand-200);">
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#message' ?>"></use>
              </svg>
            </div>
            <span>поделиться своим мнением</span>
          </button>
        </div>

      </div>
      <div class="introR">
        <div class="introImage">
          <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image">
        </div>
        <button class="reviews-btn button d-flex d-lg-none button--blue-dark border-hover-bottom pl-16 h-lg-60 w-100 w-xl-fit" data-fancybox data-src="#modalOrder">
          <div class="icon">
            <svg style="fill: var(--brand-200);">
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#message' ?>"></use>
            </svg>
          </div>
          <span class="d-block mx-auto">поделиться своим мнением</span>
        </button>
      </div>

    </div>

  </div>
</section>