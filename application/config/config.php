<?php

//application/config/config.php

defined('BASEPATH') or exit('No direct script access allowed');

// URL Base
$config['base_url'] = (ENVIRONMENT === 'production')
    ? 'https://seudominio.com/agendamento/'
    : 'http://localhost/agendamento/';

// Roteamento e URI
$config['index_page'] = '';
$config['uri_protocol'] = 'REQUEST_URI';
$config['url_suffix'] = ''; // REMOVIDO '.html' para evitar conflitos
$config['language'] = 'english';
$config['charset']  = 'UTF-8';
$config['enable_hooks'] = false;
$config['subclass_prefix'] = 'MY_';

// Composer autoload
$config['composer_autoload'] = FCPATH . 'vendor/autoload.php';

// Segurança de URI
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';
$config['enable_query_strings'] = false;
$config['controller_trigger']   = 'c';
$config['function_trigger']     = 'm';
$config['directory_trigger']    = 'd';
$config['allow_get_array'] = true;

// LOGs
$config['log_threshold'] = (ENVIRONMENT === 'development') ? 1 : 0;
$config['log_path'] = FCPATH . 'application/logs/';
$config['log_file_extension'] = 'log';
$config['log_file_permissions'] = 0644;
$config['log_date_format'] = 'Y-m-d H:i:s';

// Encryption
$config['encryption_key'] = '18da83c859e8d80bfb20264f90b11103f14d7165a337c2d87826d72e5ffcc550'; // Gera abaixo

// Sessões
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = APPPATH . 'sessions'; // melhor que sys_temp_dir
$config['sess_match_ip'] = false;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = false;

// Cookies
$config['cookie_prefix'] = '';
$config['cookie_domain'] = '';
$config['cookie_path']   = '/';
$config['cookie_secure'] = (ENVIRONMENT === 'production'); // true em prod
$config['cookie_httponly'] = true;

// Segurança
$config['standardize_newlines'] = true;
$config['global_xss_filtering'] = true;
$config['csrf_protection'] = true;
$config['csrf_token_name'] = 'csrf_test_name';
$config['csrf_cookie_name'] = 'csrf_cookie';
$config['csrf_expire'] = 7200;
$config['csrf_regenerate'] = true;
$config['csrf_exclude_uris'] = ['api/*']; // ajuste conforme necessidade

// Performance
$config['compress_output'] = (ENVIRONMENT === 'production');
$config['time_reference'] = 'local';
$config['rewrite_short_tags'] = false;
$config['proxy_ips'] = '';
