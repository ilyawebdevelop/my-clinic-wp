<?php
$count = $args['count'];
$item  = $args['item'] ?? [];
$id_cur_post  = $args['id_cur_post'];
?>
<div class="pt-50 pb-50 pt-lg-25 pb-lg-25" id="block_<?php echo $count; ?>">
  <h2 class="h2 fz-46 fz-lg-28 mb-2 mb-lg-3">
    <?php echo $item['title']; ?>
  </h2>
  <div class="text--lg content mb-3 mb-lg-5">
    <?php echo wpautop($item['text']); ?>
  </div>
  <div class="bg-white p-50 p-lg-24 border-l-brand-800 rounded-0-60-0">
    <div class="d-flex flex-column flex-lg-row gap-3 gap-lg-6">
      <div class="d-flex flex-column">
        <h3 class="fz-42 fz-xl-24 text-no-uppercase mb-2 mb-lg-3">
          <?php echo $item['quote_title']; ?>
        </h3>
        <div class="content fz-lg-14">
          <?php echo $item['quote_text']; ?>
        </div>
      </div>

      <?php
      if (!empty($related = carbon_get_post_meta($id_cur_post, 'single_intro_doctor'))) {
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
            <div class="d-flex flex-column content-baner-image-wrap">
              <?php
              if (!empty(carbon_get_the_post_meta('doctor_arcticle_intro_img'))) {
              ?>
                <img class="content-baner-image mb-2" src="<?php echo carbon_get_the_post_meta('doctor_arcticle_intro_img'); ?>" alt="image">
              <?php
              } else {
              ?>
                <img class="content-baner-image mb-2" src="<?= get_the_post_thumbnail_url(); ?>" alt="image">
              <?php
              }
              ?>
              <h3 class="fz-18 text-no-uppercase mb-1 text-center">
                <?php the_title(); ?>
              </h3>
              <div
                class="article-intro-person-cat d-flex flex-wrap gap-3px lh-125 text-secondary justify-center text--md">
                <!-- <span>Главный врач</span> -->
                <span><span><?php echo carbon_get_the_post_meta('doctor_specs'); ?></span></span>
              </div>
            </div>
      <?php
          }
          wp_reset_postdata(); // сброс
        }
      }
      ?>
    </div>
  </div>
</div>