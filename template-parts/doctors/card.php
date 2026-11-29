<?php
$featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
?>
<div class="doctor-card pl-20">

  <!-- Вертикальный текст, который виден ТОЛЬКО у неактивных слайдов -->
  <div class="vertical-badge">Познакомиться с врачом</div>

  <a href="<?php the_permalink(); ?>" class="doctor-card__photo">
    <img src="<?= $featured_img_url; ?>" alt="<?php the_title(); ?>">
    <div class="bg"></div>
  </a>

  <div class="doctor-card__info">
    <h3 class="doctor-card__name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="doctor-card__specialty"><?php echo carbon_get_the_post_meta('doctor_specs'); ?></p>
    <div class="doctor-card__experience">
      <span>стаж работы</span>
      <div class="sep"></div>
      <span><?php echo carbon_get_the_post_meta('doctor_stazh'); ?></span>
    </div>

    <!-- Кнопка CTA, которая плавно появляется ТОЛЬКО у активного слайда -->
    <div class="doctor-card__cta mt-20 mt-lg-10">
      <a href="<?php the_permalink(); ?>" class="button button--border-action-primary justify-between h-74 h-xl-40 w-100 pr-16 pr-sm-8 pl-42 pl-sm-24 fz-15 fz-xl-10 radius-sm-4">
        <span class="mx-auto">Записаться<span class="d-none d-sm-inline"> на прием</span></span>
        <div class="icon w-xl-22">
          <svg>
            <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#arrow-link' ?>"></use>
          </svg>
        </div>
      </a>
    </div>

  </div>

</div>