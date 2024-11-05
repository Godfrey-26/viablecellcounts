<?php

require '../../vendor/autoload.php';

session_start();

if(isset($_SESSION['admin_id']))
{
    if(isset($_POST['user']))
    {
        $delete = new \Bgs\Vcc\classes\users\DeleteUser();
        $delete->setUser($_POST['user']);
        echo json_encode(['cmd_del'=>$delete->deletion()]);
    }
}