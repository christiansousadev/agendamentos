<?php

defined('BASEPATH') or exit('No direct script access allowed');

$db['default'] = array(
    'dsn'      => '',
    'hostname' => 'localhost',
    'username' => 'root', 
    'password' => '',     
    'database' => 'agendamento',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => false,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => false,
    'cachedir' => APPPATH . 'cache/db/',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => false,
    'compress' => false,
    'stricton' => false,
    'failover' => array(),
    'save_queries' => true
);

$active_group = 'default';
