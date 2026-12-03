<section class="sect pt-40 border-b-gray">
  <div class="container">
    <h1 class="h1 mb-2">
      Акции
    </h1>
    <div class="d-flex stocksHead gap-3">
      <div class="fz-20 text-secondary fz-xl-14">
        <?php echo carbon_get_the_post_meta('stocks_intro_descr'); ?>
      </div>
      <img class="stockHeadLogo d-none d-xl-flex" src="<?php echo carbon_get_theme_option('intro_horizont_logo_light'); ?>" alt="logo">
    </div>

    <div class="wp-tabs mt-3 mt-xl-0">
      <div class="wp-tabs__nav wp-tabs__nav-normal mb-5 gap-80 border-b-strong w-100">

        <button class="wp-tabs__btn active" data-index="1">Все акции</button>

        <?php
        $categories = get_categories([
          'taxonomy'     => 'stocks_cat',
          'type'         => 'post',
          // 'child_of'     => 0,       
          'hide_empty'   => 0,
          'pad_counts'   => false,
          // полный список параметров смотрите в описании функции http://wp-kama.ru/function/get_terms
        ]);
        $count_cat = 1;
        foreach ($categories as $category) {
          $count_cat++;
        ?>
          <button class="wp-tabs__btn" data-index="<?= $count_cat; ?>"><?php echo $category->name; ?></button>
        <?php
        }
        ?>

      </div>
      <div class="wp-tabs-body">

        <div class="wp-tabs__panel active" data-index="1">
          <div class="grid-12 mb-4 loadmore-grid gap-3 gap-lg-4">

            <?php

            $args = array(
              'posts_per_page'   => 4,
              'post_type'        => 'page',
              'post_status'      => 'publish',
              'post_parent'      => 19,
              'suppress_filters' => true,
            );

            $my_posts_query = new WP_Query($args);

            if ($my_posts_query->have_posts()) :
              $count_post = 0;
              // 3. Запускаем стандартный цикл WordPress
              while ($my_posts_query->have_posts()) : $my_posts_query->the_post();
                $count_post++;

                $post_terms = get_the_terms(get_the_ID(), 'stocks_cat');
                $category = (!empty($post_terms) && !is_wp_error($post_terms)) ? $post_terms[0] : null;

                // Аргументы для шаблона
                $template_args = ['cat_name' => $category->name];

                if ($count_post == 1) {
            ?>
                  <div class="col-xl-8">
                    <?php get_template_part('template-parts/stocks/card-lg', null, $template_args); ?>
                  </div>
                <?php
                } elseif ($count_post == 2) {
                ?>
                  <div class="col-xl-4">
                    <?php get_template_part('template-parts/stocks/card-vert', null, $template_args); ?>
                  </div>
                <?php
                } else {
                ?>
                  <div class="col-xl-6">
                    <?php get_template_part('template-parts/stocks/card-hor', null, $template_args); ?>
                  </div>
            <?php
                }

              endwhile;

              // 4. Сбрасываем данные
              wp_reset_postdata();

            else :
              echo '<p>В этой категории пока нет акций.</p>';
            endif;
            ?>

          </div>
          <?php
          if ($my_posts_query->max_num_pages > 1) :
          ?>
            <button class="button button--border-strong h-74 pr-16 pl-42 fz-16 w-100 justify-between load-more-btn" data-offset="<?php echo $my_posts_query->post_count; ?>" data-paged="1" data-args='<?php echo json_encode($args); ?>'
              data-template="stocks" data-max-pages="<?= $my_posts_query->max_num_pages; ?>">
              Показать ещё акции
              <div class="icon">
                <svg>
                  <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                </svg>
              </div>
            </button>
          <?php endif; ?>
        </div>

        <?php
        $categories = get_categories([
          'taxonomy'     => 'stocks_cat',
          'type'         => 'post',
          // 'child_of'     => 0,       
          'hide_empty'   => 0,
          'pad_counts'   => false,
          // полный список параметров смотрите в описании функции http://wp-kama.ru/function/get_terms
        ]);
        $count_cat = 1;
        foreach ($categories as $category) {
          $count_cat++;
        ?>
          <div class="wp-tabs__panel" data-index="<?= $count_cat; ?>">
            <div class="grid-12 mb-4 gap-3 gap-lg-4 loadmore-grid">

              <?php

              $args = array(
                'posts_per_page'   => 4,
                'post_type'        => 'page',
                'post_status'      => 'publish',
                'tax_query'        => array(
                  array(
                    'taxonomy' => 'stocks_cat',
                    'field'    => 'term_id',
                    'terms'    => $category->term_id,
                  ),
                ),
                'suppress_filters' => true,
              );

              $my_posts_query = new WP_Query($args);

              if ($my_posts_query->have_posts()) :
                $count_post = 0;
                // 3. Запускаем стандартный цикл WordPress
                while ($my_posts_query->have_posts()) : $my_posts_query->the_post();
                  $count_post++;

                  $post_terms = get_the_terms(get_the_ID(), 'stocks_cat');
                  $category = (!empty($post_terms) && !is_wp_error($post_terms)) ? $post_terms[0] : null;

                  // Аргументы для шаблона
                  $template_args = ['cat_name' => $category->name];

                  if ($count_post == 1) {
              ?>
                    <div class="col-xl-8">
                      <?php get_template_part('template-parts/stocks/card-lg', null, $template_args); ?>
                    </div>
                  <?php
                  } elseif ($count_post == 2) {
                  ?>
                    <div class="col-xl-4">
                      <?php get_template_part('template-parts/stocks/card-vert', null, $template_args); ?>
                    </div>
                  <?php
                  } else {
                  ?>
                    <div class="col-xl-6">
                      <?php get_template_part('template-parts/stocks/card-hor', null, $template_args); ?>
                    </div>
              <?php
                  }

                endwhile;

                // 4. Сбрасываем данные
                wp_reset_postdata();

              else :
                echo '<p>В этой категории пока нет акций.</p>';
              endif;
              ?>

            </div>
            <?php
            if ($my_posts_query->max_num_pages > 1) :
            ?>
              <button class="button button--border-strong h-74 pr-16 pl-42 fz-16 w-100 justify-between load-more-btn" data-offset="<?php echo $my_posts_query->post_count; ?>" data-paged="1" data-args='<?php echo json_encode($args); ?>'
                data-template="stocks" data-max-pages="<?= $my_posts_query->max_num_pages; ?>">
                Показать ещё акции
                <div class="icon">
                  <svg>
                    <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                  </svg>
                </div>
              </button>
            <?php endif; ?>

          </div>
        <?php
        }
        ?>

      </div>
    </div>

  </div>
</section>