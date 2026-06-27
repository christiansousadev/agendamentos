<?php

// =========================
// Configurações iniciais
// =========================

// Define o ambiente: development | testing | production
define('ENVIRONMENT', 'development');

// Caminhos do sistema
$system_path       = 'system';
$application_folder = 'application';
$view_folder        = '';

// =========================
// Ajustes de path
// =========================

// Corrige path real
$system_path = realpath($system_path) !== false ? realpath($system_path) . DIRECTORY_SEPARATOR : rtrim($system_path, '/\\') . '/';

// Valida pasta 'system'
if (!is_dir($system_path)) {
    header("HTTP/1.1 503 Service Unavailable", true, 503);
    exit("Caminho inválido para a pasta 'system': $system_path");
}

// Constantes principais
define('BASEPATH', $system_path);
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('SYSDIR', basename(BASEPATH));

// Valida pasta 'application'
if (is_dir($application_folder)) {
    define('APPPATH', realpath($application_folder) . DIRECTORY_SEPARATOR);
} else {
    header("HTTP/1.1 503 Service Unavailable", true, 503);
    exit("Caminho inválido para a pasta 'application'.");
}

// Define VIEWPATH corretamente
if ($view_folder === '') {
    if (is_dir(APPPATH . 'views')) {
        $view_folder = APPPATH . 'views';
    } else {
        header("HTTP/1.1 503 Service Unavailable", true, 503);
        exit("A pasta de 'views' não foi localizada.");
    }
} elseif (is_dir($view_folder)) {
    $view_folder = realpath($view_folder);
} else {
    header("HTTP/1.1 503 Service Unavailable", true, 503);
    exit("Caminho inválido para a pasta 'views'.");
}

define('VIEWPATH', rtrim($view_folder, '/\\') . DIRECTORY_SEPARATOR);

// =========================
// Configuração de erros
// =========================
switch (ENVIRONMENT) {
    case 'development':
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        ini_set('display_errors', 1);
        break;

    case 'testing':
    case 'production':
        ini_set('display_errors', 0);
        if (version_compare(PHP_VERSION, '5.3', '>=')) {
            error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
        } else {
            error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT);
        }
        break;

    default:
        header("HTTP/1.1 503 Service Unavailable", true, 503);
        exit('O ambiente não está corretamente configurado.');
}

// =========================
// Inicializa o CodeIgniter
// =========================
require_once BASEPATH . 'core/CodeIgniter.php';
