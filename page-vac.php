<?php
/*
* Template name: Вакансии (шаблон страницы)
*/

get_header('standart');

get_template_part('template-parts/vac/intro');
get_template_part('template-parts/vac/profi');
get_template_part('template-parts/vac/content');
get_template_part('template-parts/doctors');
get_template_part('template-parts/vac/order');
get_template_part('template-parts/contacts');

get_template_part('template-parts/modal');
get_footer();
