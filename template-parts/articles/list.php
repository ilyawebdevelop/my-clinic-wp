<section class="sect pt-40 border-b-gray">
  <div class="container">
    <h1 class="h1 mb-4">
      <?php the_title(); ?>
    </h1>

    <div class="wp-tabs">
      <div class="wp-tabs__nav wp-tabs__nav-normal mb-5 gap-80 border-b-strong w-100">
        <button class="wp-tabs__btn active" data-index="1">Все статьи</button>

        <?php
        $categories = get_categories([
          'taxonomy'     => 'articles_cat',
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

          <h2 class="h2 h2--lg pb-3">
            Все статьи
          </h2>

          <div class="archive-list loadmore-grid">
            <?php

            $args = array(
              'posts_per_page'   => 2,
              'post_type'        => 'page',
              'post_status'      => 'publish',
              'post_parent'      => 272,
              'suppress_filters' => true,
            );

            $my_posts_query = new WP_Query($args);

            // 2. Проверяем, есть ли посты
            if ($my_posts_query->have_posts()) :

              // 3. Запускаем стандартный цикл WordPress
              while ($my_posts_query->have_posts()) : $my_posts_query->the_post();
                $post_terms = get_the_terms(get_the_ID(), 'articles_cat');
                $category = (!empty($post_terms) && !is_wp_error($post_terms)) ? $post_terms[0] : null;

                // Аргументы для шаблона
                $template_args = ['cat_name' => $category->name];
                get_template_part('template-parts/articles/article-card', null, $template_args);

              endwhile;

              // 4. Сбрасываем данные
              wp_reset_postdata();

            else :
              echo '<p>В этой категории пока нет статей.</p>';
            endif;
            ?>
          </div>

          <button class="button button--border-strong h-74 pr-16 pl-42 fz-16 w-100 justify-between load-more-btn" data-offset="<?php echo $my_posts_query->post_count; ?>" data-paged="1" data-args='<?php echo json_encode($args); ?>'
            data-template="articles" data-max-pages="<?= $my_posts_query->max_num_pages; ?>">
            Показать ещё Статьи
            <div class="icon">
              <svg>
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
              </svg>
            </div>
          </button>
        </div>

        <?php
        $categories = get_categories([
          'taxonomy'     => 'articles_cat',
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

            <h2 class="h2 h2--lg pb-3">
              <?= $category->name; ?>
            </h2>

            <div class="archive-list loadmore-grid">

              <?php

              $args = array(
                'posts_per_page'   => 2,
                'post_type'        => 'page',
                'post_status'      => 'publish',
                'tax_query'        => array(
                  array(
                    'taxonomy' => 'articles_cat',
                    'field'    => 'term_id',
                    'terms'    => $category->term_id,
                  ),
                ),
                'suppress_filters' => true,
              );

              $my_posts_query = new WP_Query($args);

              if ($my_posts_query->have_posts()) :

                // 3. Запускаем стандартный цикл WordPress
                while ($my_posts_query->have_posts()) : $my_posts_query->the_post();

                  // Аргументы для шаблона (как у вас было)
                  $template_args = ['cat_name' => $category->name];
                  get_template_part('template-parts/articles/article-card', null, $template_args);

                endwhile;

                // 4. Сбрасываем данные
                wp_reset_postdata();

              else :
                echo '<p>В этой категории пока нет статей.</p>';
              endif;
              ?>
            </div>
            <?php
            // Проверяем: если страниц больше 1, значит есть что подгружать (Load More)
            if ($my_posts_query->max_num_pages > 1) :
            ?>
              <button class="button button--border-strong h-74 pr-16 pl-42 fz-16 w-100 justify-between load-more-btn" data-offset="<?php echo $my_posts_query->post_count; ?>" data-paged="1" data-args='<?php echo json_encode($args); ?>'
                data-template="articles" data-max-pages="<?= $my_posts_query->max_num_pages; ?>">
                Показать ещё Статьи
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