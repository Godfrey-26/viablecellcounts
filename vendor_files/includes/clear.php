<?php

require '../../vendor/autoload.php';
session_start();
if(isset($_SESSION['id']))
{
    $filename = $_SESSION['id'];
}else{
    $filename = 'temporary';
}

$file = 'bin/'.$filename.'.json';

echo json_encode(['response'=>\Bgs\Vcc\classes\writer\Check::clear_memory_file($file)]);

