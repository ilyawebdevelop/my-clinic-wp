<section class="intro-vac sect pt-0 border-b-gray position-relative pb-0">
  <div class="container">

    <div class="grid-12">
      <div class="col-lg-7 col-xxl-6">
        <div class="intro-vac-left">
          <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
          <h1 class="h2 mt-4">
            <?php echo carbon_get_the_post_meta('vac_intro_title'); ?>
          </h1>

          <div class="content mt-2 mt-lg-4 mb-3 mb-xl-5 fz-lg-14">
            <?php the_content(); ?>
          </div>

          <div class="introImageBlock d-block d-lg-none mb-4">
            <div class="intro-doctors-image-wrap">
              <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-doctors-image">
            </div>
          </div>

          <div class="vacAdvs mb-3 mb-xl-5">
            <ul>

              <?php
              $count = 0;
              $items = carbon_get_the_post_meta('vac_intro_adv'); ?>
              <?php foreach ($items as $item) :
                $count++;
              ?>
                <li>
                  <div class="vacAdvsIcon">
                    <span>0<?= $count; ?></span>
                    <img src="<?php echo $item['icon']; ?>" alt="icon">
                  </div>
                  <div class="vacAdvsName">
                    <?php echo $item['text']; ?>
                  </div>
                </li>
              <?php endforeach; ?>

            </ul>
          </div>

          <div class="d-flex flex-column flex-lg-row gap-lg-4 intro-vac-btn-wrap">

            <button class="main-btn button button--brand-700 border-hover-bottom pl-16 pr-lg-16 mb-2 flex-row-reverse flex-lg-row h-lg-60" data-fancybox data-src="#modalOrder">
              <div class="icon ml-lg-auto">
                <svg style="fill: var(--brand-200);">
                  <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#star' ?>"></use>
                </svg>
              </div>
              <span class="d-block ml-auto">Отправить резюме</span>
            </button>

            <a href="#find-vac" class="button button--border-strong h-74 pr-16 pl-42 fz-16 text-center max-w-335">
              Посмотреть актуальные вакансии
              <div class="icon">
                <svg>
                  <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                </svg>
              </div>
            </a>

          </div>
        </div>
      </div>
      <div class="col-lg-5 col-xxl-6 d-none d-lg-block">
        <div class="introImageBlock">
          <div class="intro-doctors-image-wrap">
            <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-doctors-image">
          </div>
        </div>
      </div>
    </div>

  </div>
</section>