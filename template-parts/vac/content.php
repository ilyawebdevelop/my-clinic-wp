<?php
if (!empty(carbon_get_the_post_meta('vac_who_repeat'))) {
?>
  <section class="find sect" id="find-vac">
    <div class="container">

      <div class="grid-12 findHead">
        <div class="col-lg-5">
          <h2 class="h2">
            <?php echo carbon_get_the_post_meta('vac_who_title'); ?>
          </h2>
        </div>
        <div class="col-lg-7">
          <div class="text--lg text-secondary">
            <?php echo carbon_get_the_post_meta('vac_who_descr'); ?>
          </div>
        </div>
      </div>

      <div class="findList">

        <?php $items = carbon_get_the_post_meta('vac_who_repeat'); ?>
        <?php foreach ($items as $item) : ?>
          <div class="findItem">
            <div class="findItemCol">
              <div class="findItemTitle">
                <?php echo $item['title']; ?>
              </div>
              <img src="<?php echo $item['image']; ?>" alt="image" class="findItemImg">
            </div>
            <div class="findItemCol">
              <div class="findItemContentW">
                <div class="findItemContent">
                  <?php
                  if (!empty($item['exp'])) {
                  ?>
                    <div class="findItemExp">
                      <?php echo $item['exp']; ?>
                    </div>
                  <?php
                  }
                  ?>
                  <div class="findItemText">
                    <?php echo $item['text']; ?>
                  </div>
                </div>
                <button class="round-btn w-72 border-strong" data-fancybox data-src="#modalOrder">
                  <svg>
                    <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>

    </div>
  </section>
<?php
}
?>