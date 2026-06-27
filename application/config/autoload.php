<?php

defined('BASEPATH') or exit('No direct script access allowed');

$autoload['packages']  = array();
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['drivers']   = array();
$autoload['helper'] = array('url', 'form', 'text', 'custom');
$autoload['config']    = array();
$autoload['language']  = array();
$autoload['model']     = array(
    'auth_model',
    'admin_model',
    'common_model',
    'email_model'
);
