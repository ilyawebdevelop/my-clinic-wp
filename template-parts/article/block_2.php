<?php
$count = $args['count'];
$item  = $args['item'] ?? [];
?>
<div class="pt-50 pb-50 pt-lg-25 pb-lg-25 border-b-default swiperW" id="block_<?php echo $count; ?>">
  <h2 class="h2 fz-46 fz-lg-28 mb-2 mb-lg-3">
    <?php echo $item['title']; ?>
  </h2>
  <div class="text--lg content mb-3 mb-lg-5">
    <?php echo wpautop($item['text']); ?>
  </div>

  <?php
  $cards = $item['cards'];
  if (!empty($cards)) {
  ?>
    <div class="swiper rateSlider mb-3 mb-lg-5 d-block d-md-none">
      <div class="swiper-wrapper">
        <?php
        $cards = $item['cards'];
        foreach ($cards as $card) : ?>
          <div class="swiper-slide">
            <div class="rateItem justify-start">
              <h3 class="fz-24 mb-1">
                <?php echo $card['title']; ?>
              </h3>
              <p class="text-secondary lh-175 text--md">
                <?php echo $card['text']; ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-scrollbar mt-0"></div>
    </div>
  <?php
  }
  ?>

  <?php
  $cards = $item['cards'];
  if (!empty($cards)) {
  ?>
    <div class="rateList mb-3 mb-lg-5 d-none d-md-grid">

      <?php
      foreach ($cards as $card) : ?>
        <div class="rateItem justify-start">
          <h3 class="fz-24 mb-1">
            <?php echo $card['title']; ?>
          </h3>
          <p class="text-secondary lh-175">
            <?php echo $card['text']; ?>
          </p>
        </div>
      <?php endforeach; ?>

    </div>
  <?php
  }
  ?>

  <div class="bg--brand-200 p-20-35 p-lg-24-24 rounded-0-50-0">
    <div class="grid-12 gap-0 align-center">
      <div class="col-lg-6 border-r-strong border-r-lg-none pr-50 pr-lg-0 d-flex align-center">
        <div class="lh-150 fz-lg-14">
          <?php echo $item['banner_text']; ?>
        </div>
      </div>
      <div class="col-lg-6 pl-50 pl-lg-0 quoteFooter">
        <div class="d-flex justify-between justify-lg-end align-center gap-5">
          <div class="lh-150"><?php echo $item['banner_link_name']; ?></div>
          <a href="<?php echo $item['banner_link']; ?>" class="round-btn w-72 border-strong mt-auto mb-auto">
            <svg>
              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>

</div>