<section class="comfort sect pb-0 swiperW">
  <div class="container">
    <div class="grid-12 gap-4">
      <div class="col-lg-6 pr-50 pr-lg-0">
        <h2 class="h2 h2--lg mb-2">
          <?php echo carbon_get_the_post_meta('about_dir_title'); ?>
        </h2>
        <h3 class="fz-40 fz-lg-24 text-action mb-3 mb-lg-5">
          <?php echo carbon_get_the_post_meta('about_dir_descr'); ?>
        </h3>

        <div class="swiper comfortSlider">
          <div class="swiper-wrapper">

            <?php $items = carbon_get_the_post_meta('about_dir_cards'); ?>
            <?php foreach ($items as $item) : ?>
              <div class="swiper-slide">
                <div class="comfortItem">
                  <div class="comfortItemIcon">
                    <img src="<?php echo $item['image']; ?>" alt="icon">
                  </div>
                  <div class="comfortItemContent">
                    <h4 class="text-action"><?php echo $item['title']; ?></h4>
                    <div class="comfortItemDescr">
                      <?php echo $item['text']; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

          </div>
          <div class="swiper-scrollbar"></div>
        </div>

      </div>
      <div class="col-lg-6 mt-2 mt-lg-0">
        <div class="dirVideo pb-40">
          <a href="<?php echo carbon_get_the_post_meta('about_dir_video_link'); ?>" class="dirVideoImgW" data-fancybox>
            <img src="<?php echo carbon_get_the_post_meta('about_dir_video_poster'); ?>" alt="image" class="dirVideoImg h-650">
            <button class="video-play">
              <svg>
                <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#play' ?>"></use>
              </svg>
            </button>
            <div class="dirVideoFooter dirVideoFooter--absolute">
              <span><?php echo carbon_get_the_post_meta('about_dir_video_text_1'); ?></span>
              <span><?php echo carbon_get_the_post_meta('about_dir_video_text_2'); ?></span>
            </div>
          </a>
          <div class="text-center text-white text-no-uppercase h3 fz-40 fz-lg-24 mb-1 ls-4"><?php echo carbon_get_the_post_meta('about_dir_fio'); ?></div>
          <div class="text--md text-white">
            <ul class="d-flex justify-center flex-wrap gap-1 dirVideoVork">

              <?php $items = carbon_get_the_post_meta('about_dir_list'); ?>
              <?php foreach ($items as $item) : ?>
                <li><?php echo $item['text']; ?></li>
              <?php endforeach; ?>

            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="comfortAdvs pt-50 mt-5 border-t-gray">
    <div class="container">
      <div class="rateList mb-5">

        <?php $items = carbon_get_the_post_meta('about_adv_repeat'); ?>
        <?php foreach ($items as $item) : ?>
          <div class="rateItem justify-start">
            <div class="flex-column flex-sm-row d-flex align-start align-sm-end gap-1 gap-sm-3 mb-1 mb-md-0">
              <div class="h1 text-action">
                <?php echo $item['count']; ?>
              </div>
              <h3 class="fz-24 fz-lg-18 text-action">
                <?php echo $item['title']; ?>
              </h3>
            </div>
            <p class="text-secondary lh-150 fz-lg-12">
              <?php echo $item['descr']; ?>
            </p>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </div>
</section>