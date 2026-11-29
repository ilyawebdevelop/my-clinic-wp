<?php
$doctor_spec_title = carbon_get_the_post_meta('doctor_spec_title');
$doctor_spec_image = carbon_get_the_post_meta('doctor_spec_image');
$doctor_spec_posts = carbon_get_the_post_meta('doctor_spec_posts');
if (!empty($doctor_spec_posts)) {
?>
  <section class="spec sect border-b-gray">
    <div class="container">

      <div class="mb-3 mb-lg-5">
        <h2 class="h2">
          <?= $doctor_spec_title; ?>
        </h2>
      </div>

      <div class="grid-12">
        <div class="col-lg-5 d-none d-lg-block">
          <img src="<?= $doctor_spec_image; ?>" alt="image" class="specImage">
        </div>
        <div class="col-12 col-lg-7">
          <div class="specGrid">

            <?php
            if (!empty($doctor_spec_posts)) {
              $count = 0;
              foreach ($doctor_spec_posts as $related_item) {
                $count++;
                if ($related_item['type'] == 'post') {
                  // получаем данные поста по его ID
                  global $post;
                  $post = get_post($related_item['id']);
                  setup_postdata($post);
            ?>
                  <a href="<?php the_permalink(); ?>" class="specItem">
                    <div class="specItemCount">0<?= $count; ?></div>
                    <div class="d-flex gap-2 justify-between align-sm-end align-center w-100">
                      <h4><?php the_title(); ?></h4>
                      <div class="round-btn w-46 border-strong pe-none">
                        <svg>
                          <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                        </svg>
                      </div>
                    </div>
                  </a>
            <?php
                }
              }
              wp_reset_postdata(); // сброс
            }
            ?>

          </div>
        </div>
      </div>

    </div>
  </section>
<?php
}
?>