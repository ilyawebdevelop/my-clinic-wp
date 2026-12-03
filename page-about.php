<?php
/*
* Template name: О клинике (шаблон страницы)
*/
?>

<?php get_header();

get_template_part('template-parts/about/intro');
get_template_part('template-parts/about/comfort');
get_template_part('template-parts/doctors');
get_template_part('template-parts/main/care');
get_template_part('template-parts/main/gal');
get_template_part('template-parts/about/equipment');
get_template_part('template-parts/reviews');
get_template_part('template-parts/consult');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();
?>