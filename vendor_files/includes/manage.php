<?php

require '../../vendor/autoload.php';

session_start();

$manage = new \Bgs\Vcc\classes\updating\ManageAccount();
$user = '';
$bool = '';
if(isset($_POST['cmd']))
{
    $user = $_POST['user'];
    if($_POST['cmd'] === 'suspend')
    {
        $bool = 0;
    } 
    else if($_POST['cmd'] === 'resume'){
       $bool = 1;
    }
   
    $manage->setUser($user);
    $manage->setBool($bool);
    
    echo json_encode(['suspend'=>$manage->switch_Acc_status(), 'bool'=>$bool]);

}




