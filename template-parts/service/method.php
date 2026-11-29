<?php
$serv_method_title = carbon_get_the_post_meta('serv_method_title');
$serv_method_text = carbon_get_the_post_meta('serv_method_text');
$serv_method_img = carbon_get_the_post_meta('serv_method_img');
if (!empty(carbon_get_the_post_meta('serv_method_text'))) {
?>
  <section class="method sect border-b-gray">
    <div class="container">
      <div class="grid-12">
        <div class="col-lg-7">
          <h2 class="h2" style="max-width: 490px;">
            <?= $serv_method_title; ?>
          </h2>
        </div>
        <div class="col-lg-5">
          <div class="action-text-wrap">
            <div class="content content--hidden fz-lg-14">
              <?php echo wpautop($serv_method_text); ?>
            </div>
            <button class="js-show-more-text mt-3 mt-lg-4 ml-auto" type="button">Загрузить еще</button>
          </div>
        </div>
      </div>
      <img src="<?= $serv_method_img; ?>" alt="image" class="methodImage mt-4 mt-lg-5">
    </div>
  </section>
<?php
}
?>