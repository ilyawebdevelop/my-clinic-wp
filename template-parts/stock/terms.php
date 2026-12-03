<?php
$title =  carbon_get_the_post_meta('stocks_terms_title');
$price =  carbon_get_the_post_meta('stocks_terms_price');
$price_descr =  carbon_get_the_post_meta('stocks_terms_price_descr');
$stocks_terms_image =  carbon_get_the_post_meta('stocks_terms_image');
$items =  carbon_get_the_post_meta('stocks_terms_cards');
if (!empty($items)) {
?>
  <section class="term sect border-b-gray">
    <div class="container">

      <h2 class="h2 mb-3 mb-xl-5">
        <?= $title; ?>
      </h2>
      <div class="grid-12 gap-0">
        <div class="col-xl-5">
          <div class="termL">
            <img src="<?= $stocks_terms_image; ?>" alt="image" class="termImg">
            <?php
            if (!empty($price)) {
            ?>
              <div class="termPriceW">
                <div class="termPrice text-end">
                  <?= $price; ?>
                </div>
                <div class="termPriceName text-end">
                  <?= $price_descr; ?>
                </div>
              </div>
            <?php
            }
            ?>
          </div>
        </div>
        <div class="col-xl-7 mt-3 mt-lg-4">
          <div class="termList">

            <?php          
            $count = 0;
            foreach ($items as $item) :
              $count++;            
            ?>
              <div class="termItem">
                <div class="termItemCount">
                  0<?= $count; ?>
                </div>
                <div class="termItemContent">
                  <div class="termItemTitle">
                    <?php echo $item['title']; ?>
                  </div>
                  <div class="termItemText">
                    <?php echo $item['text']; ?>
                  </div>
                </div>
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