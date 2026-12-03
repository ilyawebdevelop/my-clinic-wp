<?php
$doctor_specs = carbon_get_the_post_meta('doctor_specs');
$doctor_intro_title = carbon_get_the_post_meta('doctor_intro_title');
$doctor_page_intro_img = !empty(carbon_get_the_post_meta('doctor_page_intro_img')) ? carbon_get_the_post_meta('doctor_page_intro_img') : get_the_post_thumbnail_url(get_the_ID(), 'full');

$doctor_stazh = carbon_get_the_post_meta('doctor_stazh');
$doctor_video_link = carbon_get_the_post_meta('doctor_video_link');
$doctor_rating = carbon_get_the_post_meta('doctor_rating');
$doctor_rating_text = carbon_get_the_post_meta('doctor_rating_text');
?>
<section class="intro-doctors sect pt-4 border-b-gray position-relative pb-0">
  <div class="container position-relative">

    <div class="intro-subtitle-sidebar"><span>специалисты клиники</span></div>

    <div class="grid-12 gap-2 gap-lg-6">

      <div class="col-lg-6">

        <div class="intro-doctor-left">
          <div class="intro-doctor-image-text">
            <div class="text--lg text-uppercase text-brand-300 fz-sm-10" style="max-width: 111px;">
              <?php echo carbon_get_theme_option('doctor_intro_image_left'); ?>
            </div>
            <span class="line"></span>
            <div class="text--lg text-uppercase text-brand-300 fz-sm-10" style="max-width: 111px;">
              my clinic
            </div>
          </div>
          <div class="intro-doctor-image-wrap">
            <img src="<?= $doctor_page_intro_img; ?>" alt="image" class="intro-doctor-image">
          </div>
        </div>

      </div>

      <div class="col-lg-6 intro-doctors-content">
        <div class="tag-linear fz-20 fz-xl-14 text-uppercase mb-3 mb-xl-4 text-brand-900">
          <?= $doctor_specs; ?>
        </div>
        <h1 class="h2 mb-3">
          <?= $doctor_intro_title; ?>
        </h1>
        <div class="content text-secondary fz-20 fz-xl-12 lh-150 mb-4 mb-xl-5">
          <?php the_content(); ?>
        </div>

        <div class="intro-doctor-adv mb-4 mb-xl-5">
          <ul>
            <?php
            if (!empty($doctor_stazh)) {
            ?>
              <li>
                <div class="d-flex flex-column gap-3px">
                  <div class="h3 fz-32 fz-xl-24 text-action text-nowrap">
                    <?= $doctor_stazh; ?>
                  </div>
                  <div class="text-md text-secondary text-uppercase fz-xl-12">
                    стаж
                  </div>
                </div>

              </li>
            <?php
            }
            if (!empty($doctor_stazh)) {
            ?>
              <li>
                <div class="d-flex flex-column gap-3px">
                  <div class="h3 fz-32 fz-xl-24 text-action">
                    <?php
                    // 1. Получаем ID текущей страницы/поста
                    $current_id = get_the_ID();

                    // 2. Получаем массив терминов таксономии doctors_cat для этой страницы
                    $terms = get_the_terms($current_id, 'doctors_cat');

                    // 3. Проверяем, что термины существуют и это не ошибка
                    if (! empty($terms) && ! is_wp_error($terms)) {
                      // 4. Выводим название первого выбранного термина
                      echo esc_html($terms[0]->name);

                      // Если нужно вывести ВСЕ выбранные категории через запятую, используйте цикл:
                      /*
            $term_names = array();
            foreach ( $terms as $term ) {
                $term_names[] = $term->name;
            }
            echo esc_html( implode( ', ', $term_names ) );
            */
                    }
                    ?>
                  </div>
                  <div class="text-md text-secondary text-uppercase fz-xl-12">
                    специализация
                  </div>
                </div>

              </li>
            <?php
            }
            if (!empty($doctor_rating)) {
            ?>
              <li>
                <div class="d-flex flex-column gap-3px">
                  <div class="d-flex align-end gap-1">
                    <div class="h3 fz-32 fz-xl-24 text-action">
                      <?= $doctor_rating; ?>
                    </div>
                    <div class="text-secondary">
                      рейтинг
                    </div>
                  </div>
                  <div class="text-md text-secondary text-uppercase fz-xl-12">
                    <?= $doctor_rating_text; ?>
                  </div>
                </div>
              </li>
            <?php
            }
            ?>
          </ul>
        </div>

        <div class="intro-doctors-btn-wrap d-flex gap-lg-3">

          <button class="main-btn button button--brand-700 border-hover-bottom pl-16 w-100 w-sm-fit" data-fancybox data-src="#modalOrder">
            <div class="icon">
              <svg style="fill: var(--brand-200);">
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#star' ?>"></use>
              </svg>
            </div>
            <span class="d-block mx-auto">записаться на консультацию</span>
          </button>

          <?php
          if (!empty($doctor_video_link)) {
          ?>
            <a href="<?= $doctor_video_link; ?>" class="button button--border-strong h-74 pr-16 pl-42 fz-16 text-center flex-1 gap-1 w-100 w-sm-fit" data-fancybox>
              <span class="text-center d-block mx-auto">Видео о враче</span>
              <div class="icon ml-auto">
                <svg>
                  <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                </svg>
              </div>
            </a>
          <?php
          }
          ?>

        </div>
      </div>

    </div>

  </div>
  <img src="<?php echo carbon_get_theme_option('intro_vertical_logo_light'); ?>" alt="logo" class="intro-logo-clinic">
</section>