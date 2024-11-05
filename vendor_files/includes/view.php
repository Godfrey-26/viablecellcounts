<?php

require '../../vendor/autoload.php';
$worker = new \Bgs\Vcc\classes\Worker();
if(isset($_POST['batch']))
{
    $batch = $_POST['batch'];

    $batch_view = $worker->worker(new \Bgs\Vcc\classes\manipulation\View($batch));
    echo $batch_view;
           
}

