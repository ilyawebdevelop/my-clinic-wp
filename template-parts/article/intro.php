<?php
$post_terms = get_the_terms(get_the_ID(), 'articles_cat');
$category = (!empty($post_terms) && !is_wp_error($post_terms)) ? $post_terms[0] : null;
?>
<section class="article-intro sect pt-0 pb-0 border-b-gray">
  <div class="container position-relative">

    <div class="mb-40">
      <?php get_template_part('template-parts/breadcrumbs-inner'); ?>
    </div>

    <div class="sect-name sect-name-article">
      <span>Статья</span>
      <span class="sep"></span>
    </div>

    <div class="article-intro-mobile">
      <div class="article-intro-descr text-uppercase text-brand-600 mb-0">
        <?= $category->name; ?>
      </div>
      <span class="text--md"><?php echo carbon_get_the_post_meta('single_date_normal'); ?></span>
    </div>

    <div class="article-intro-wrap">
      <div class="article-intro-left">
        <h1 class="h1 fz-62">
          <?php the_title(); ?>
        </h1>
        <?php
        if (!empty(carbon_get_the_post_meta('single_intro_subtitle'))) {
        ?>
          <div class="article-intro-descr">
            <?php echo carbon_get_the_post_meta('single_intro_subtitle'); ?>
          </div>
        <?php
        }
        if (!empty(carbon_get_the_post_meta('single_intro_descr'))) {
        ?>
          <div class="text--lg mb-3 mb-lg-5">
            <?php echo carbon_get_the_post_meta('single_intro_descr'); ?>
          </div>
        <?php
        }
        ?>
        <button class="button button--brand-700 pl-42 pr-16 fz-15 d-none d-lg-flex" data-fancybox data-src="#modalOrder">
          <span>Записаться на прием</span>
          <div class="icon">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
            </svg>
          </div>
        </button>
      </div>
      <div class="article-intro-center">
        <div class="introImageBlock pb-0">
          <div class="intro-doctors-image-wrap h-580" style="background-color: var(--brand-700);">
            <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image" class="intro-doctors-image">
          </div>
        </div>
      </div>
      <div class="article-intro-right d-flex flex-column">
        <?php

        if (!empty($category)) {
        ?>
          <div class="article-intro-descr text-uppercase text-brand-600 mb-4 d-none d-lg-block">
            <?= $category->name; ?>
          </div>
        <?php
        }
        ?>
        <span class="d-none d-lg-block mb-auto"><?php echo carbon_get_the_post_meta('single_date_normal'); ?></span>

        <?php
        if (!empty($related = carbon_get_post_meta(get_the_ID(), 'single_intro_doctor'))) {
          $post_ids = array_column($related, 'id');
          $my_posts = get_posts(array(
            'numberposts' => -1,
            'post_type' => 'page',
            'include' => $post_ids,
          ));
          if (!empty($my_posts)) { ?>
            <?php
            global $post;
            foreach ($my_posts as $post) {
              setup_postdata($post);
            ?>
              <div class="d-flex flex-column mt-auto article-intro-person">
                <div class="article-intro-person-head">
                  <div class="article-intro-person-image">
                    <?php
                    if (!empty(carbon_get_the_post_meta('doctor_arcticle_intro_img'))) {
                    ?>
                      <img src="<?php echo carbon_get_the_post_meta('doctor_arcticle_intro_img'); ?>" alt="image">
                    <?php
                    } else {
                    ?>
                      <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image">
                    <?php
                    }
                    ?>

                  </div>
                  <div class="h3 fz-42 fz-xxl-24 text-no-uppercase mb-1">
                    <?php the_title(); ?>
                  </div>
                </div>

                <div class="article-intro-person-cat d-flex flex-wrap gap-3px lh-125 text-secondary fz-lg-14">
                  <!-- <span>Главный врач</span> -->
                  <span><?php echo carbon_get_the_post_meta('doctor_specs'); ?></span>
                </div>
              </div>
        <?php
            }
            wp_reset_postdata(); // сброс
          }
        }
        ?>

        <button class="button button--brand-700 pl-42 pr-16 fz-15 d-flex d-lg-none mt-3 w-100 w-sm-fit h-lg-60" data-fancybox data-src="#modalOrder">
          <span class="d-block mx-auto">Записаться на прием</span>
          <div class="icon ml-auto">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
            </svg>
          </div>
        </button>

      </div>
    </div>
  </div>
</section>