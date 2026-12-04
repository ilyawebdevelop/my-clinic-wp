<section class="sect border-b-gray">
  <div class="container wp-tabs__panel d-block">
    <div class="reviews-grid grid-12 gap-2 gap-lg-3 loadmore-grid  mb-4">

      <?php

      $args = array(
        'posts_per_page'   => 4,
        'post_type'        => 'reviews',
        'post_status'      => 'publish',
        'suppress_filters' => true,
      );

      $my_posts_query = new WP_Query($args);

      if ($my_posts_query->have_posts()) :
        $count_post = 0;
        // 3. Запускаем стандартный цикл WordPress
        while ($my_posts_query->have_posts()) : $my_posts_query->the_post();
          $count_post++;
          $type_card = carbon_get_the_post_meta('reviews_type');

      ?>
          <div class="col-lg-6">
            <?php
            if ($type_card == 'text') {
              get_template_part('template-parts/reviews/card');
            } elseif ($type_card == 'video') {
              get_template_part('template-parts/reviews/card-video');
            }
            ?>
          </div>
      <?php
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
      <button class="button button--border-strong h-74 pr-16 pl-42 fz-16 w-100 justify-between load-more-btn" data-paged="1" data-args='<?php echo json_encode($args); ?>'
        data-template="reviews" data-max-pages="<?= $my_posts_query->max_num_pages; ?>">
        <span class="d-block mx-sm-auto">Показать ещё отзывы</span>
        <div class="icon">
          <svg>
            <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
          </svg>
        </div>
      </button>
    <?php endif; ?>

  </div>
</section>