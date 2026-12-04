<section class="profi sect border-b-gray swiperW">
  <div class="container">
    <div class="grid-12 mb-3 mb-lg-5 gap-2 gap-lg-4">
      <div class="col-lg-7">
        <h2 class="h2">
          <?php echo carbon_get_the_post_meta('vac_profi_title'); ?>
        </h2>
      </div>
      <div class="col-lg-5">
        <div class="text--lg text-secondary fz-xl-14">
          <?php echo carbon_get_the_post_meta('vac_profi_descr'); ?>
        </div>
      </div>
    </div>

    <div class="profiW">

      <div class="profiCol">
        <div class="profiItem">
          <div class="profiItemCount">01</div>
          <div class="profiItemTitle">
            <?php echo carbon_get_the_post_meta('profi_title_1'); ?>
          </div>
          <div class="profiItemDescr">
            <?php echo carbon_get_the_post_meta('profi_descr_1'); ?>
          </div>
        </div>
        <div class="profiItem">
          <div class="profiItemCount">02</div>
          <div class="profiItemTitle">
            <?php echo carbon_get_the_post_meta('profi_title_2'); ?>
          </div>
          <div class="profiItemDescr">
            <?php echo carbon_get_the_post_meta('profi_descr_2'); ?>
          </div>
        </div>
      </div>

      <div class="profiImageW">
        <img src="<?php echo carbon_get_the_post_meta('vac_profi_image'); ?>" alt="image" class="profiImage">

        <div class="swiper comfortSlider">

          <div class="swiper-wrapper">


            <div class="swiper-slide">
              <div class="profiItem">
                <div class="profiItemCount">01</div>
                <div class="profiItemTitle">
                  <?php echo carbon_get_the_post_meta('profi_title_1'); ?>
                </div>
                <div class="profiItemDescr">
                  <?php echo carbon_get_the_post_meta('profi_descr_1'); ?>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="profiItem">
                <div class="profiItemCount">02</div>
                <div class="profiItemTitle">
                  <?php echo carbon_get_the_post_meta('profi_title_2'); ?>
                </div>
                <div class="profiItemDescr">
                  <?php echo carbon_get_the_post_meta('profi_descr_2'); ?>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="profiItem">
                <div class="profiItemCount">03</div>
                <div class="profiItemTitle">
                  <?php echo carbon_get_the_post_meta('profi_title_3'); ?>
                </div>
                <div class="profiItemDescr">
                  <?php echo carbon_get_the_post_meta('profi_descr_3'); ?>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="profiItem">
                <div class="profiItemCount">04</div>
                <div class="profiItemTitle">
                  <?php echo carbon_get_the_post_meta('profi_title_4'); ?>
                </div>
                <div class="profiItemDescr">
                  <?php echo carbon_get_the_post_meta('profi_descr_4'); ?>
                </div>
              </div>
            </div>


          </div>
          <div class="swiper-scrollbar"></div>
        </div>


        <a href="#" class="button button--brand-700 w-100 h-74 pr-16 pl-42 fz-15 mt-4 mt-md-0" data-fancybox data-src="#modalOrder">
          <span class="d-block mx-auto"> развиваемся вместе</span>
          <div class="icon">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
            </svg>
          </div>
        </a>
      </div>

      <div class="profiCol">
        <div class="profiItem">
          <div class="profiItemCount">03</div>
          <div class="profiItemTitle">
            <?php echo carbon_get_the_post_meta('profi_title_3'); ?>
          </div>
          <div class="profiItemDescr">
            <?php echo carbon_get_the_post_meta('profi_descr_3'); ?>
          </div>
        </div>
        <div class="profiItem">
          <div class="profiItemCount">04</div>
          <div class="profiItemTitle">
            <?php echo carbon_get_the_post_meta('profi_title_4'); ?>
          </div>
          <div class="profiItemDescr">
            <?php echo carbon_get_the_post_meta('profi_descr_4'); ?>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>