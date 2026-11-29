<?php
$service_intro_subtitle = carbon_get_the_post_meta('service_intro_subtitle');
$service_intro_title = carbon_get_the_post_meta('service_intro_title');
$service_intro_descr_bg = carbon_get_the_post_meta('service_intro_descr_bg');
$service_intro_descr = carbon_get_the_post_meta('service_intro_descr');
$service_intro_params = carbon_get_the_post_meta('service_intro_params');
$service_intro_video_link = carbon_get_the_post_meta('service_intro_video_link');
$service_intro_video_btn = carbon_get_the_post_meta('service_intro_video_btn');
$service_price = carbon_get_the_post_meta('service_price');
$service_intro_tags_list = carbon_get_the_post_meta('service_intro_tags_list');
?>
<section class="intro-service sect pt-0 border-b-gray border-b-lg-none position-relative pb-0">
  <div class="container position-relative">

    <div class="intro-subtitle-sidebar"><span>современный метод</span></div>

    <div class="grid-12 gap-4 gap-lg-6">
      <div class="col-lg-6">

        <div class="mb-2">
          <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
        </div>

        <h1 class="h1 text-action">
          <?= $service_intro_title; ?>
        </h1>
        <div class="intro-service-cat h3 fz-40 fz-lg-20">
          <?= $service_intro_subtitle; ?>
        </div>
      </div>

      <?php
      if (!empty($service_intro_params)) {
      ?>
        <div class="col-lg-6">
          <div class="intro-service-stat">
            <ul>

              <?php foreach ($service_intro_params as $item) : ?>
                <li>
                  <div class="intro-service-stat-count"><?php echo $item['number']; ?></div>
                  <div class="intro-service-stat-text"><?php echo $item['text']; ?></div>
                </li>
              <?php endforeach; ?>

            </ul>
          </div>
        </div>
      <?php
      }
      ?>

    </div>

    <div class="intro-service-center">
      <div class="intro-service-descr-main text-white text--lg fz-lg-12 lh-160">
        <?= $service_intro_descr_bg; ?>
      </div>
      <div class="intro-service-image-wrap">
        <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-service-image">
      </div>
      <div class="spin-button-wrapper">
        <!-- Внутренний металлический круг с кастомной стрелкой Play -->
        <a data-fancybox href="<?= $service_intro_video_link; ?>" class="play-btn w-105">
          <!-- Иконка кастомной стрелочки, похожей на вашу птичку/Play -->
          <svg style="fill: #29415f;">
            <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#play' ?>"></use>
          </svg>
        </a>

        <!-- Крутящийся текст вокруг -->
        <svg class="button-spin-text" viewBox="0 0 200 200" width="200" height="200">
          <defs>
            <!-- Идеальный круг радиусом 72px, ориентированный для правильного чтения текста -->
            <path id="circlePath" d="M 100, 100 m -72, 0 a 72,72 0 1,1 144,0 a 72,72 0 1,1 -144,0" />
          </defs>
          <text>
            <!-- Метод startOffset центрирует текст на круге -->
            <textPath href="#circlePath" startOffset="0%">
              <?= $service_intro_video_btn; ?>
            </textPath>
          </text>
        </svg>
      </div>
    </div>

    <div class="intro-service-footer">
      <div class="intro-service-descr-sec text-secondary text--lg">
        <?= $service_intro_descr; ?>
      </div>
      <div class="intro-service-action d-flex flex-column align-center gap-3">

        <div class="d-flex align-center gap-2">
          <span class="intro-service-price"><?= $service_price; ?></span>
          <img class="val" src="<?= get_template_directory_uri() . '/assets/img/icons/rub-blue.svg' ?>" alt="icon">
        </div>

        <button class="main-btn button button--brand-700 border-hover-bottom pl-16" data-fancybox data-src="#modalOrder">
          <div class="icon">
            <svg style="fill: var(--brand-200);">
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#star' ?>"></use>
            </svg>
          </div>
          <span>записаться онлайн</span>
        </button>
      </div>
    </div>

    <?php
    if (!empty($service_intro_tags_list)) {
    ?>
      <div class="intro-service-tags">
        <ul>

          <?php
          $count = 0;
          foreach ($service_intro_tags_list as $item) :
            $count++;
            if ($count == 1) {
          ?>
              <li>
                <a href="<?php echo $item['link']; ?>"><?php echo $item['text']; ?></a>
              </li>
            <?php
            } else {
            ?>
              <li class="line"></li>
              <li>
                <a href="<?php echo $item['link']; ?>"><?php echo $item['text']; ?></a>
              </li>
            <?php
            }
            ?>

          <?php endforeach; ?>

        </ul>
      </div>
    <?php
    }
    ?>

  </div>
  <img src="<?php echo carbon_get_theme_option('intro_vertical_logo_light'); ?>" alt="logo" class="intro-logo-clinic intro-logo-clinic--top">
</section>