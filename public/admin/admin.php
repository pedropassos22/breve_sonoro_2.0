<?php
require_once dirname(__DIR__) . '/bootstrap.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die('Acesso negado');
}
?>

<h1>Painel Administrativo</h1>