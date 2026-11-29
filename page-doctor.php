<?php
/*
* Template name: Врач(шаблон страницы)
*/
?>

<?php get_header('standart');

get_template_part('template-parts/breadcrumbs');
get_template_part('template-parts/doctor/intro');
get_template_part('template-parts/doctor/meet');
get_template_part('template-parts/doctor/spec');
get_template_part('template-parts/doctor/study');
get_template_part('template-parts/doctor/cert');
get_template_part('template-parts/doctor/individ');
get_template_part('template-parts/result');
get_template_part('template-parts/doctor/reviews');
get_template_part('template-parts/rate');
get_template_part('template-parts/consult');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();
?>