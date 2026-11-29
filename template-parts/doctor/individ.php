<?php
$doctor_individ_image_main = carbon_get_the_post_meta('doctor_individ_image_main');
$doctor_individ_image_gal = carbon_get_the_post_meta('doctor_individ_image_gal');
$doctor_individ_title = carbon_get_the_post_meta('doctor_individ_title');
$doctor_individ_descr = carbon_get_the_post_meta('doctor_individ_descr');
$doctor_individ_fio = carbon_get_the_post_meta('doctor_individ_fio');
$doctor_individ_spec = carbon_get_the_post_meta('doctor_individ_spec');
$doctor_individ_podpis = carbon_get_the_post_meta('doctor_individ_podpis');
if (!empty($doctor_individ_image_main)) {
?>
  <section class="individ sect">
    <div class="container">
      <div class="grid-12 align-center gap-0">
        <div class="col-lg-7">
          <div class="h2 h2--lg mb-3 d-block d-lg-none">
            <?= $doctor_individ_title; ?>
          </div>
          <div class="individL">
            <div class="individGal">
              <div class="individImageMain">
                <a href="<?= $doctor_individ_image_main; ?>" class="individImage" data-fancybox="ind_1">
                  <img src="<?= $doctor_individ_image_main; ?>" alt="image">
                </a>
              </div>
              <div class="individImageSecond">

                <?php foreach ($doctor_individ_image_gal as $item) : ?>
                  <a href="<?php echo wp_get_attachment_url($item); ?>" class="individImage" data-fancybox="ind_1">
                    <img src="<?php echo wp_get_attachment_url($item); ?>" alt="image">
                  </a>
                <?php endforeach; ?>

              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 mt-4 mt-lg-0">
          <h2 class="h2 h2--lg mb-4 d-none d-lg-block">
            <?= $doctor_individ_title; ?>
          </h2>
          <div class="individQuote mb-4">
            <?= $doctor_individ_descr; ?>
          </div>
          <div class="individDoctorName">
            <?= $doctor_individ_fio; ?>
          </div>
          <div class="individDoctorSpec mt-2 text--md text-secondary">
            <?= $doctor_individ_spec; ?>
          </div>
          <img src="<?= $doctor_individ_podpis; ?>" alt="podpis" class="individPodpis mt-0 mt-lg-2">
          <div class="d-flex align-center gap-2 gap-xl-5 mt-2 mt-lg-5">
            <a href="#" class="button button--brand-700 h-74 pr-16 pl-42 fz-15" data-fancybox data-src="#modalOrder">
              <span class="text-nowrap">записаться на прием</span>
              <div class="icon">
                <svg>
                  <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                </svg>
              </div>
            </a>
            <span class="text--md d-none d-lg-block" style="max-width: 175px;">
              Подберем удобное время для консультации
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php
}
?>