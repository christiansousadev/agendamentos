<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| ROTAS PADRÕES
|--------------------------------------------------------------------------
*/
$route['default_controller'] = 'home/index';
$route['404_override'] = 'home/error_404';
$route['translate_uri_dashes'] = false;

/*
|--------------------------------------------------------------------------
| ROTAS FIXAS DO SITE
|--------------------------------------------------------------------------
*/
$route['index']             = 'home/index';
$route['error-404']         = 'home/error_404';
$route['demo']              = 'home/demo';
$route['features']          = 'home/features';
$route['faqs']              = 'home/faqs';
$route['pricing']           = 'home/pricing';
$route['contact']           = 'home/contact';
$route['blogs']             = 'home/blogs';
$route['users']             = 'home/users';
$route['companies']         = 'home/users';
$route['category/(:any)']   = 'home/category/$1';
$route['post/(:any)']       = 'home/post_details/$1';
$route['page/(:any)']       = 'home/page/$1';

/*
|--------------------------------------------------------------------------
| PERFIL E PAGAMENTO
|--------------------------------------------------------------------------
*/
$route['create-profile']             = 'home/create_profile';
$route['create-profile/(:any)']      = 'home/create_profile/$1';
$route['home/check_username/(:any)'] = 'home/check_username/$1';
$route['purchase-plan/(:any)']       = 'home/purchase/$1';
$route['payment-success/(:any)']     = 'home/payment_success/$1';
$route['payment-cancel/(:any)']      = 'home/payment_cancel/$1';
$route['pay']                         = 'home/pays';

/*
|--------------------------------------------------------------------------
| AUTENTICAÇÃO
|--------------------------------------------------------------------------
*/
$route['login']        = 'auth/login';
$route['register']     = 'auth/register';
$route['verify-email'] = 'auth/verify';
$route['setup']        = 'auth/setup';

/*
|--------------------------------------------------------------------------
| INTEGRAÇÃO COM GOOGLE CALENDAR
|--------------------------------------------------------------------------
*/
$route['gc/auth/index'] = 'googlecalendar/index';
$route['gc/auth/login'] = 'googlecalendar/login';
$route['gc/auth/oauth'] = 'googlecalendar/oauth';

/*
|--------------------------------------------------------------------------
| ÁREA DO USUÁRIO / EMPRESA
|--------------------------------------------------------------------------
*/
$route['company/(:any)']          = 'company/home/$1';
$route['pages/(:any)/(:any)']     = 'company/page/$1/$2';
$route['staffs/(:any)']           = 'company/staff/$1';
$route['services/(:any)']         = 'company/services/$1';
$route['gallery/(:any)']          = 'company/gallery/$1';
$route['booking/(:any)']          = 'company/booking/$1';
$route['confirm_booking/(:any)/(:any)'] = 'company/confirm_booking/$1/$2';
$route['service/(:any)/(:any)']   = 'company/service/$1/$2';

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
$route['change_password'] = 'admin/dashboard/change_password';

// Rota para buscar dados de agendamento por ID (edição AJAX)
$route['staff/get_appointment_data/(:num)'] = 'staff/get_appointment_data/$1';

$route['company/get_time/(:any)/(:any)/(:any)'] = 'company/get_time/$1/$2/$3';
