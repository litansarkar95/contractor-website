<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// main
$route['default_controller'] = 'home';
$route['404_override'] = 'error_page/not_found';
$route['translate_uri_dashes'] = FALSE;

// ---- login ----
$route['login']           = 'auth/login';
$route['logout']          = 'auth/logout';
$route['change-password'] = 'auth/change_password';

// ---- admin ----
$route['admin']                       = 'admin/dashboard';
$route['admin/menus/(:num)/items']    = 'admin/menu_items/index/$1';

//home
$route['page/(:any)'] = 'page/detail/$1';
$route['team'] = 'home/team';

$route['privacy-policy']       = 'home/legal/privacy-policy';
$route['terms-and-conditions'] = 'home/legal/terms-and-conditions';
// future add  legal page 
$route['legal/(:any)']         = 'home/legal/$1';
$route['faq'] = 'home/faq';

$route['project-details/(:any)'] = 'projects/details/$1';
