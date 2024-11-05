<?php

require __DIR__.'/../../vendor/autoload.php';

session_start();
$file = '';
if(isset($_SESSION['id']))
{
    $file = 'bin/'.$_SESSION['id'].'.json';
}
else
{
    $file ='bin/temporary.json';
}

