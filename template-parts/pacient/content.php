<section class="sect border-b-gray pt-40">
  <div class="container">
    <div class="sectHead mb-3 mb-lg-5">
      <h1 class="h1 mb-1">
        <?php echo carbon_get_the_post_meta('info_title'); ?>
      </h1>
      <div class="fz-20 text-secondary fz-xl-14">
        <?php echo carbon_get_the_post_meta('info_descr'); ?>
      </div>
    </div>

    <div class="border-t-gray">
      <div class="accordion-wrapper pt-2 pt-lg-0">

        <?php
        $count = 0;
        $items = carbon_get_the_post_meta('info_repeat'); ?>
        <?php foreach ($items as $item) :
          $count++;
          $active  = ($count == 1) ? 'active' : '';
          $dblock  = ($count == 1) ? 'display:block;' : '';
          $title_head = $item['title_head'];
          $subtitle_head = $item['subtitle_head'];
          $title = $item['title'];
          $descr = $item['descr'];
          $type_block = $item['type_block'];
          $table_block = $item['table_block'];
          $table_block_descr = $item['table_block_descr'];
          $doc_block = $item['doc_block'];
          $content_block = $item['content_block'];

        ?>
          <div class="accordion-item accordion-item--white">
            <div class="accordion-header <?= $active; ?>">
              <div class="count"><?= $subtitle_head; ?></div>
              <?= $title_head; ?>
            </div>
            <div class="accordion-content" style="<?= $dblock; ?>">
              <div class="d-flex flex-column flex-xl-row">
                <div class="border-r-default border-r-xl-none pt-30 d-flex flex-column justify-center pacientTableColL">
                  <div class="d-flex flex-column">
                    <h3 class="fz-54 fz-xl-24 text-no-uppercase mb-1 mb-xxl-3">
                      <?= $title; ?>
                    </h3>
                    <div class="fz-24 fz-xl-16 text-brand-500">
                      <?= $descr; ?>
                    </div>
                  </div>
                </div>
                <?php
                if ($type_block == 'text') {
                ?>
                  <div class="d-flex flex-column pl-40 pl-xl-0">


                    <?php foreach ($item['table_block'] as $table_block) : ?>
                      <div class="grid-12 border-b-brand-050 py-2 py-xl-4">
                        <div class="col-sm-6">
                          <div class="fz-20 fz-xl-14 text-brand-600">
                            <?php echo $table_block['title']; ?>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="fz-20 fz-xl-14">
                            <?php echo $table_block['text']; ?>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>

                    <div class="grid-12 pt-2 pt-lg-4">
                      <div class="col-lg-12">
                        <div class="fz-20 fz-xl-14 text-brand-800">
                          <?= $table_block_descr; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php
                } elseif ($type_block == 'cert') {
                ?>
                  <div class="d-flex flex-column pl-40 pl-xl-0">
                    <div class="grid-12 gap-3 border-b-gray pb-4">


                      <?php foreach ($item['doc_block'] as $doc_block) : ?>
                        <div class="col-6 col-lg-2">
                          <a href="<?php echo $doc_block['image']; ?>" class="certLink" data-fancybox="gallery">
                            <img src="<?php echo $doc_block['image']; ?>" alt="image">
                          </a>
                        </div>
                      <?php endforeach; ?>

                    </div>
                    <?php foreach ($item['doc_block'] as $doc_block) : ?>
                      <div class="grid-12 py-30 py-lg-12 border-b-gray align-end">
                        <div class="col-lg-8">
                          <div class="text--lg">
                            <?php echo $doc_block['title']; ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="text--md text-brand-500 text-nowrap">
                            <?php echo $doc_block['size']; ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <a class="d-flex gap-2 text--lg text-brand-700" href="<?php echo $doc_block['link']; ?>" download>
                            <svg class="icon w-24 h-24 w-lg-20 h-lg-20">
                              <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#download' ?>"></use>
                            </svg>
                            <span>Скачать</span>
                          </a>
                        </div>
                      </div>
                    <?php endforeach; ?>

                  </div>
                <?php
                } elseif ($type_block == 'content') {
                ?>
                  <div class="d-flex flex-column pl-40 pl-xl-0">
                    <div class="content">
                      <?php echo wpautop($content_block); ?>
                    </div>
                  </div>
                  <?php            
                }
                ?>

              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>

  </div>
</section>