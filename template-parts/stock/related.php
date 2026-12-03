 <?php
  // параметры по умолчанию
  $current_page_id = get_the_ID();
  $my_posts = get_posts(array(
    'numberposts' => -1,
    'post_parent' => 19,
    'post_type'   => 'page',
    'post__not_in'     => array($current_page_id), // 2. Исключаем текущую страницу
    'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
  ));
  if (!empty($my_posts)) {
  ?>
   <section class="related related-stocks sect swiperW overflow-hidden">
     <div class="container">

       <div class="reviewsHead mb-3 mb-xl-4">
         <div class="grid-12">
           <div class="col-lg-7">
             <h2 class="h2 h2--lg">
               <?php echo carbon_get_the_post_meta('stocks_related_title'); ?>
             </h2>
           </div>
           <div class="col-lg-5">
             <div class="sliderNav d-none d-lg-flex align-center justify-end gap-4">
               <button type="button" class="navArrow w-76 navArrow--brand-100 navArrowPrev">
                 <svg>
                   <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-prev' ?>"></use>
                 </svg>
               </button>
               <button type="button" class="navArrow w-76 navArrow--brand-100 navArrowNext">
                 <svg>
                   <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-next' ?>"></use>
                 </svg>
               </button>
             </div>
           </div>
         </div>
       </div>

       <div class="swiper reviewsSlider">
         <div class="swiper-wrapper">

           <?php
            global $post;

            foreach ($my_posts as $post) {
              setup_postdata($post);
              $post_terms = get_the_terms(get_the_ID(), 'stocks_cat');
              $category = (!empty($post_terms) && !is_wp_error($post_terms)) ? $post_terms[0] : null;

              // Аргументы для шаблона
              $template_args = ['cat_name' => $category->name];
            ?>
             <div class="swiper-slide">
               <?php get_template_part('template-parts/stocks/card-hor', null, $template_args); ?>
             </div>
           <?php
              // формат вывода the_title() ...
            }
            wp_reset_postdata(); // сброс
            ?>

         </div>

         <div class="slider-pagination-wrapper">
           <div class="swiper-scrollbar"></div>
           <!-- <div class="swiper-pagination swiper-pagination-punkt"></div> -->
         </div>

       </div>

     </div>
   </section>
 <?php
  }
  ?>