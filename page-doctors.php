<?php
/*
* Template name: Врачи(шаблон страницы)
*/
?>

<?php get_header('standart');

get_template_part('template-parts/doctors/intro');
get_template_part('template-parts/doctors/content');
get_template_part('template-parts/consult');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();
?>