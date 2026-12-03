<?php
$content_blocks =  carbon_get_the_post_meta('content_blocks');
$id_cur_post = get_the_ID();
if (!empty($content_blocks)) {
?>
  <section class="sect pb-lg-0 overflow-hidden">
    <div class="container">
      <div class="grid-12">
        <div class="col-lg-9">
          <div class="article-content">
            <?php
            $count = 0;
            foreach ($content_blocks as $item) :
              $count++;
              $args = [
                'count' => $count,
                'item' => $item,
                'id_cur_post' => $id_cur_post,
              ];
              switch ($item['_type']):

                case 'type_1':
                  get_template_part('template-parts/article/block_1', null, $args);
                  break;

                case 'type_2':
                  get_template_part('template-parts/article/block_2', null, $args);
                  break;

                case 'type_3':
                  get_template_part('template-parts/article/block_3', null, $args);
                  break;

              endswitch;
            endforeach;
            ?>

          </div>
        </div>
        <?php
        if (!empty($content_blocks)) {
        ?>
          <div class="col-lg-3 d-none d-lg-block">
            <div class="article-sidebar-wrap">
              <div class="article-sidebar mb-4">
                <div class="article-sidebar-name text--lg text-secondary text-uppercase ls-12">
                  В этой статье
                </div>
                <ul>
                  <?php
                  $count = 0;
                  foreach ($content_blocks as $item) :
                    $count++;
                  ?>
                    <li>
                      <a href="#block_<?= $count; ?>" rel="m_PageScroll2id"> <?php echo $item['title']; ?></a>
                    </li>
                  <?php
                  endforeach;
                  ?>

                </ul>
              </div>

              <?php
              if (!empty(carbon_get_the_post_meta('article_order_title'))) {
              ?>
                <div class="bg-white p-30">
                  <h3 class="fz-32 mb-2 text-no-uppercase">
                    <?php echo carbon_get_the_post_meta('article_order_title'); ?>
                  </h3>
                  <div class="text--lg mb-2">
                    <?php echo carbon_get_the_post_meta('article_order_text'); ?>
                  </div>
                  <button class="button button--brand-700 pl-24 pr-16 fz-15 gap-1" data-fancybox data-src="#modalOrder">
                    <span>Записаться на прием</span>
                    <div class="icon">
                      <svg>
                        <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                      </svg>
                    </div>
                  </button>
                </div>
              <?php
              }
              ?>

            </div>

          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section>
<?php
}
?>
<section class="sect overflow-hidden border-t-brand-200 border-b-brand-200 py-30 py-lg-20">
  <div class="container">
    <div class="swiper article-tags-slider">
      <div class="swiper-wrapper">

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
          $link = get_category_link($category->term_id);

        ?>
          <div class="swiper-slide article-tags-slide">
            <a href="<?= $link; ?>"><?php echo $category->name; ?></a>
          </div>
        <?php
        }
        ?>

      </div>
    </div>
  </div>
</section>