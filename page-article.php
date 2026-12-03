<?php
/*
* Template name: Статья (шаблон страницы)
*/
?>

<?php
get_header('standart');
get_template_part('template-parts/article/intro');
get_template_part('template-parts/article/content');
get_template_part('template-parts/article/related');
get_template_part('template-parts/consult');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();

