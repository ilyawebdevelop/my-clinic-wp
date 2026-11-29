<?php

$doctor_study_title = carbon_get_the_post_meta('doctor_study_title');
$doctor_study_slider = carbon_get_the_post_meta('doctor_study_slider');
$doctor_study_adv = carbon_get_the_post_meta('doctor_study_adv');
if (!empty($doctor_study_slider)) {
?>
  <section class="study sect">
    <div class="container">
      <div class="studyContent">
        <div class="grid-12">
          <div class="col-xl-8">

            <div class="swiper studySlider">
              <div class="swiper-wrapper">

                <?php foreach ($doctor_study_slider as $item) : ?>
                  <div class="swiper-slide studySlide" data-year="<?php echo $item['study_year']; ?>" data-label="<?php echo $item['study_title']; ?>">
                    <div class="studySlideCol d-none d-xl-block">
                      <div class="h3 fz-20 mb-2 mb-lg-3 text-action">
                        <?php echo $item['subtitle']; ?>
                      </div>
                      <div class="text--lg text-secondary fz-lg-14">
                        <?php echo $item['text']; ?>
                      </div>
                    </div>
                    <div class="studySlideCol">
                      <h2 class="h2 h2--lg">
                        <?php echo $item['title']; ?>
                      </h2>
                      <div class="d-block d-xl-none">
                        <div class="h3 fz-20 mb-2 mb-lg-3 text-action">
                          <?php echo $item['subtitle']; ?>
                        </div>
                        <div class="text--lg text-secondary fz-lg-14">
                          <?php echo $item['text']; ?>
                        </div>
                      </div>
                      <div class="studySlideFooter d-flex gap-3">
                        <div class="studySlideFooterNum">
                          <?php echo $item['study_year']; ?>
                        </div>
                        <div class="d-flex flex-column gap-2">
                          <div class="fz-20 text-uppercase">
                            <?php echo $item['study_title']; ?>
                          </div>
                          <div class="text--lg text-secondary fz-lg-14">
                            <?php echo $item['study_descr']; ?>
                          </div>
                        </div>
                      </div>

                    </div>
                    <div class="studySlideYear">
                      <?php echo $item['study_year']; ?>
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
          <div class="col-xl-1"></div>
          <div class="col-xl-3 d-none d-xl-block">
            <div class="studyAdv">
              <ul>

                <?php foreach ($doctor_study_adv as $item) : ?>
                  <li>
                    <span><?php echo $item['number']; ?></span>
                    <span><?php echo $item['text']; ?></span>
                  </li>
                <?php endforeach; ?>

              </ul>
            </div>
          </div>
        </div>
        <div class="swiper studyThumbSlider">
          <div class="swiper-wrapper">

            <?php foreach ($doctor_study_slider as $item) : ?>
              <div class="swiper-slide studyThumbSlide study-timeline-bullet">
                <div class="bullet-year"><?php echo $item['study_year']; ?></div>
                <div class="bullet-label"><?php echo $item['study_title']; ?></div>
              </div>
            <?php endforeach; ?>

          </div>
        </div>

      </div>

    </div>
  </section>
<?php
}
?>