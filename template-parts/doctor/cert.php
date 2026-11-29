<?php
$doctor_doc_title = carbon_get_the_post_meta('doctor_doc_title');
$doctor_doc_slider = carbon_get_the_post_meta('doctor_doc_slider');
if (!empty($doctor_doc_slider)) {
?>
  <section class="cert sect bg-white">
    <div class="container">

      <div class="mb-4 mb-lg-6">
        <h2 class="h2">
          <?= $doctor_doc_title; ?>
        </h2>
      </div>

      <div class="grid-12">
        <div class="col-xl-7 pr-50 pr-xl-0">
          <div class="swiper certSlider mb-3 mb-lg-0">
            <div class="swiper-wrapper">

              <?php foreach ($doctor_doc_slider as $item) : ?>
                <a href="<?php echo $item['image']; ?>" class="swiper-slide certSlide" data-fancybox="certificate">
                  <img src="<?php echo $item['image']; ?>" alt="image">
                </a>
              <?php endforeach; ?>

            </div>
          </div>
        </div>
        <div class="col-xl-5">
          <div class="swiper certSliderContent">
            <div class="swiper-wrapper">

              <?php foreach ($doctor_doc_slider as $item) : ?>
                <div class="swiper-slide certSliderContentSlide">
                  <div class="text--md text-action ls-12 text-uppercase mb-2 mb-lg-4">
                    <?php echo $item['subtitle']; ?>
                  </div>
                  <div class="certSliderContentSlideTitle">
                    <?php echo $item['title']; ?>
                  </div>
                  <div class="fz-20 fz-lg-16 text-action lh-140 mb-2 mb-lg-4">
                    <?php echo $item['descr']; ?>
                  </div>
                  <div class="h2">
                    <?php echo $item['year']; ?>
                  </div>
                </div>
              <?php endforeach; ?>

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

    </div>
  </section>
<?php
}
?>