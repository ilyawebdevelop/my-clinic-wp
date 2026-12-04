<?php
/*
* Template name: Инфо для пациентов (шаблон страницы)
*/

get_header('standart');

get_template_part('template-parts/breadcrumbs');
get_template_part('template-parts/pacient/content');
get_template_part('template-parts/consult');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();
