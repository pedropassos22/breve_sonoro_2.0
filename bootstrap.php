<?php

// Caminhos globais do sistema

define('APP_PATH', __DIR__ . '/app');
define('PUBLIC_PATH', __DIR__ . '/public');
define('STORAGE_PATH', __DIR__ . '/storage');

// Carregar variáveis de ambiente
$env = parse_ini_file(__DIR__ . '/.env');






/*
|--------------------------------------------------------------------------
| AUTOLOAD PSR-4 SIMPLIFICADO
|--------------------------------------------------------------------------
*/

spl_autoload_register(function ($class) {

    $prefix = 'App\\';
    $base_dir = APP_PATH . '/';

    $len = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);

    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

/*
|--------------------------------------------------------------------------
*/




foreach ($env as $key => $value) {
    $_ENV[$key] = $value;
}


// Carregar configuração
require_once __DIR__ . '/config/config.php';


// Iniciar sessão
session_start();