<section class="sect pt-40 border-b-gray prices-page wp-tabs pb-0">
  <div class="container">
    <h1 class="h1 mb-2">
      <?php echo carbon_get_the_post_meta('prices_intro_title'); ?>
    </h1>
    <div class="d-flex stocksHead gap-3">
      <div class="fz-20 text-secondary fz-xl-14">
        <?php echo carbon_get_the_post_meta('prices_intro_descr'); ?>
      </div>
      <img class="stockHeadLogo ml-auto d-none d-lg-block" src="<?php echo carbon_get_theme_option('intro_horizont_logo_light'); ?>" alt="logo">
    </div>

    <div class="pricesTabs">
      <div class="wp-tabs__nav wp-tabs__nav-normal gap-80 border-b-strong w-100">

        <?php
        if (!empty($related = carbon_get_the_post_meta('prices_posts'))) {
          $count = 0;
          foreach ($related as $related_item) {
            $count++;
            $active  = ($count == 1) ? 'active' : '';
            if ($related_item['type'] == 'post') {
              // получаем данные поста по его ID
              global $post;
              $post = get_post($related_item['id']);
              setup_postdata($post);
        ?>
              <button class="wp-tabs__btn <?= $active; ?>" data-index="<?= $count; ?>"><?php the_title(); ?></button>
        <?php
            }
          }
          wp_reset_postdata(); // сброс
        }
        ?>

      </div>
    </div>
  </div>


  <div class="wp-tabs-body prices-tabs-body">
    <div class="container">

      <?php
      if (!empty($related = carbon_get_the_post_meta('prices_posts'))) {
        $count = 0;
        foreach ($related as $related_item) {
          $count++;
          $active  = ($count == 1) ? 'active' : '';
          if ($related_item['type'] == 'post') {
            // получаем данные поста по его ID
            global $post;
            $post = get_post($related_item['id']);
            setup_postdata($post);
      ?>
            <div class="wp-tabs__panel <?= $active; ?>" data-index="<?= $count; ?>">

              <?php $items = carbon_get_the_post_meta('prices_repeat'); ?>
              <?php foreach ($items as $item) : ?>
                <div class="mb-4 mb-lg-5">
                  <h3 class="fz-32 mb-3 mb-lg-5 fz-lg-24">
                    <?php echo $item['title_block']; ?>
                  </h3>
                  <div class="priceTable">

                    <?php $prices_row = $item['prices_row']; ?>
                    <?php foreach ($prices_row as $prices_col) : ?>
                      <div class="priceTableRow">
                        <a href="<?php echo $prices_col['prices_row_link']; ?>" class="priceTableName"><?php echo $prices_col['prices_row_title']; ?></a>
                        <div class="priceTableSumW d-flex gap-2 gap-lg-4">
                          <div class="priceTableSum"><?php echo $prices_col['prices_row_price']; ?></div>
                          <a href="<?php echo $prices_col['prices_row_link']; ?>" class="icon">
                            <svg>
                              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                            </svg>
                          </a>
                        </div>
                      </div>
                    <?php endforeach; ?>

                  </div>
                </div>
              <?php endforeach; ?>

            </div>
      <?php
          }
        }
        wp_reset_postdata(); // сброс
      }
      ?>

      <div class="d-flex gap-2 gap-md-5 align-center justify-between flex-column-reverse flex-md-row">
        <div class="text--sm pricesAfterTableDescr">
          <?php echo carbon_get_the_post_meta('prices_list_descr'); ?>
        </div>
        <a href="<?php echo carbon_get_the_post_meta('prices_link_download'); ?>" class="button button--border-strong h-74 pr-16 pl-42 fz-16 text-center max-w-335" download>
          Скачать прайс-лист
          <div class="icon">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
            </svg>
          </div>
        </a>
      </div>

    </div>

  </div>
</section>