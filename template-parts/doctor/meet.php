<?php
$doctor_meet_title = carbon_get_the_post_meta('doctor_meet_title');
$doctor_meet_descr = carbon_get_the_post_meta('doctor_meet_descr');
$doctor_meet_quote = carbon_get_the_post_meta('doctor_meet_quote');
$doctor_meet_img = carbon_get_the_post_meta('doctor_meet_img');
if (!empty($doctor_meet_descr)) {
?>
  <section class="meet sect border-b-gray">
    <div class="container">
      <div class="grid-12">
        <div class="col-lg-7 py-50 pb-lg-16 pr-50 pr-xl-0">
          <h2 class="h2 mb-2 mb-lg-5">
            <?= $doctor_meet_title; ?>
          </h2>
          <div class="fz-24 fz-lg-14 text-secondary">
            <?= $doctor_meet_descr; ?>
          </div>
          <div class="quoteBlock mt-5 d-none d-lg-block">
            <?= $doctor_meet_quote; ?>
          </div>
        </div>
        <div class="col-lg-5">
          <img src="<?= $doctor_meet_img; ?>" alt="image" class="meetImage">
        </div>
        <div class="quoteBlock mt-2 d-block d-lg-none">
          <?= $doctor_meet_quote; ?>
        </div>
      </div>
    </div>
  </section>
<?php
}
?>