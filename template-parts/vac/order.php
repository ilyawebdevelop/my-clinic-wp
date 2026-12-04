<section class="consult sect border-b-gray">
  <div class="container position-relative">

    <div class="grid-12 align-center">
      <div class="col-lg-5">

        <div class="mb-1">
          <h2 class="h2 h2--lg">
            <?php echo carbon_get_theme_option('var_order_title'); ?>
          </h2>
        </div>

        <div class="sectDescr mb-3">
          <?php echo carbon_get_theme_option('var_order_descr'); ?>
        </div>
        <div class="consultImageW d-block d-lg-none">
          <img src="<?php echo carbon_get_theme_option('var_order_image'); ?>" alt="image">
          <img class="consultImageAbstr" src="<?= get_template_directory_uri() . '/assets/img/consult/abstract.svg' ?>" alt="abstract">
        </div>

        <div class="consultForm">
          <?php echo do_shortcode('[contact-form-7 id="1d06ed7" title="Вакансии"]'); ?>
        </div>
      </div>
      <div class="col-lg-1">

      </div>
      <div class="col-lg-6">
        <div class="consultImageW d-none d-lg-block">
          <img src="<?php echo carbon_get_theme_option('var_order_image'); ?>" alt="image">
          <img class="consultImageAbstr" src="<?= get_template_directory_uri() . '/assets/img/consult/abstract.svg' ?>" alt="abstract">
        </div>
      </div>
    </div>

  </div>
</section>