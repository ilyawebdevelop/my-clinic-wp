<section class="equipment sect border-b-gray pb-0">
  <div class="container">
    <div class="grid-12 mb-2 mb-xl-5">
      <div class="col-xl-8">
        <h2 class="h2">
          <?php echo carbon_get_the_post_meta('about_eq_title'); ?>
        </h2>
      </div>
      <div class="col-xl-4">
        <p class="text-secondary lh-150 fz-xl-14">
          <?php echo carbon_get_the_post_meta('about_eq_descr'); ?>
        </p>
      </div>
    </div>

    <div class="equipment__inner swiperW">

      <!-- 1. Слайдер Миниатюр (Левая колонка) -->
      <div class="swiper equipment-thumbs">
        <div class="swiper-wrapper">

          <?php
          if (!empty($related = carbon_get_the_post_meta('about_eq_posts'))) {
            foreach ($related as $related_item) {
              if ($related_item['type'] == 'post') {
                // получаем данные поста по его ID
                global $post;
                $post = get_post($related_item['id']);
                setup_postdata($post);
          ?>
                <!-- Каждый слайд - это кнопка с названием -->
                <div class="swiper-slide equipment-thumbs__slide">
                  <div class="equipment__tab-changed">выбрано</div>
                  <div class="equipment__tab-name"><?php the_title(); ?></div>
                  <div class="equipment__tab-desc"><?php echo carbon_get_the_post_meta('eq_btn_descr'); ?></div>
                </div>
          <?php
              }
            }
            wp_reset_postdata(); // сброс
          }
          ?>

          <!-- и т.д. -->
        </div>
        <div class="swiper-scrollbar"></div>
      </div>

      <!-- 2. Основной Слайдер (Фото + Описание) -->
      <div class="swiper equipment-main">
        <div class="swiper-wrapper">

          <?php
          if (!empty($related = carbon_get_the_post_meta('about_eq_posts'))) {
            foreach ($related as $related_item) {
              if ($related_item['type'] == 'post') {
                // получаем данные поста по его ID
                global $post;
                $post = get_post($related_item['id']);
                setup_postdata($post);
          ?>
                <div class="swiper-slide equipment-main__slide">
                  <div class="equipment__media">
                    <img src="<?= get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                  </div>
                  <div class="equipment__info">
                    <h3><?php echo carbon_get_the_post_meta('eq_title_block'); ?></h3>
                    <div class="content">
                      <?php the_content(); ?>
                    </div>
                    <div class="equipment__params">
                      <ul>

                        <?php $items = carbon_get_the_post_meta('eq_params'); ?>
                        <?php foreach ($items as $item) : ?>
                          <li>
                            <span><?php echo $item['title']; ?></span>
                            <span><?php echo $item['text']; ?></span>
                          </li>
                        <?php endforeach; ?>

                      </ul>
                    </div>
                    <img src="<?php echo carbon_get_the_post_meta('image_sm'); ?>" alt="image" class="equipment__image-sm">
                  </div>
                </div>
          <?php
              }
            }
            wp_reset_postdata(); // сброс
          }
          ?>


        </div>
        <div class="sliderNav d-flex">
          <button type="button" class="navArrow w-76 navArrow--brand-100 navArrowPrev">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-prev' ?>"></use>
            </svg>
          </button>
          <button type="button" class="navArrow w-76 navArrow--brand-100 navArrowNext">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-next' ?>"></use>
            </svg>
          </button>
        </div>
      </div>

    </div>

  </div>
</section>