<section class="sect border-b-gray">
  <div class="container">
    <div class="wp-tabs">

      <div class="wp-tabs__nav mb-4 mb-lg-5 w-100">

        <button class="wp-tabs__btn fz-16 active" data-index="1">Все</button>

        <?php
        $categories = get_categories([
          'taxonomy'     => 'doctors_cat',
          'type'         => 'post',
          // 'child_of'     => 0,
          'orderby'      => 'name',
          'order'        => 'ASC',
          'hide_empty'   => 0,
          // 'hierarchical' => 1,
          'include'      => '',
          // 'number'       => 0,
          'pad_counts'   => false,
          // полный список параметров смотрите в описании функции http://wp-kama.ru/function/get_terms
        ]);
        $count_cat = 1;
        foreach ($categories as $category) {
          $link = get_category_link($category->term_id);
          $count_cat++;
        ?>
          <button class="wp-tabs__btn fz-16" data-index="<?= $count_cat; ?>"><?= $category->name; ?></button>
        <?php
        }
        ?>
      </div>


      <div class="wp-tabs__panel active" data-index="1">
        <div class="grid-12 doctorGrid">

          <?php
          // параметры по умолчанию
          $my_posts = get_posts(array(
            'numberposts' => -1,
            // 'orderby'     => 'date',
            // 'order'       => 'DESC',             
            'post_type'   => 'page',
            'post_parent' => 33,
            'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
          ));
          global $post;
          foreach ($my_posts as $post) {
            setup_postdata($post);
          ?>
            <div class="col-6 col-lg-4 col-xxl-3">
              <?php get_template_part('template-parts/doctors/card'); ?>
            </div>
          <?php
          }
          wp_reset_postdata(); // сброс
          ?>
        </div>
      </div>

      <?php
      $categories = get_categories([
        'taxonomy'     => 'doctors_cat',
        'type'         => 'post',
        // 'child_of'     => 0,
        'orderby'      => 'name',
        'order'        => 'ASC',
        'hide_empty'   => 0,
        // 'hierarchical' => 1,
        'include'      => '',
        // 'number'       => 0,
        'pad_counts'   => false,
        // полный список параметров смотрите в описании функции http://wp-kama.ru/function/get_terms
      ]);
      $count_cat = 1;
      foreach ($categories as $category) {
        $link = get_category_link($category->term_id);
        $count_cat++;
      ?>
        <div class="wp-tabs__panel" data-index="<?= $count_cat; ?>">
          <div class="grid-12 doctorGrid">

            <?php
            // параметры по умолчанию
            $my_posts = get_posts(array(
              'numberposts' => -1,
              // 'orderby'     => 'date',
              // 'order'       => 'DESC',             
              'post_type'   => 'page',
              'tax_query' => array(
                array(
                  'taxonomy' => 'doctors_cat',
                  'field'    => 'term_id',
                  'terms'    => $category->term_id,
                ),
              ),
              'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
            ));
            global $post;
            foreach ($my_posts as $post) {
              setup_postdata($post);
            ?>
              <div class="col-6 col-lg-4 col-xxl-3">
                <?php get_template_part('template-parts/doctors/card'); ?>
              </div>
            <?php
            }
            wp_reset_postdata(); // сброс
            ?>

          </div>
        </div>
      <?php
      }
      ?>
    </div>

  </div>
  </div>
</section>