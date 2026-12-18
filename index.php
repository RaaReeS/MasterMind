<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Utils\Controllers\Clave;

//Muestra errrores en dev
ini_set('display_errors', 1);
error_reporting(E_ALL);



session_start();
$clave = Clave::get_clave();

require_once "./route.php";
require_once "./view/$view.php";









?>
