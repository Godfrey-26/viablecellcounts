<?php

require '../../vendor/autoload.php';

session_start();



if(isset($_SESSION['admin_id']))
{
   
    $user = $_POST['user'];
   $pass = rand(10000,50000);
   
}
else if(isset($_SESSION['id']))
{
    $user = $_POST['user'];
    $pass = $_POST['pass'];
}

$password = \Bgs\Vcc\classes\encrypts\Encryption::encryptpassword($pass);



/**
 * updating the field of choice in the class changePassword
 */

 $change = new \Bgs\Vcc\classes\updating\ChangePass();
 $change->setUser($user);
 $change->setPass($password);

 echo json_encode(['change'=>$change->changePass(), 'newpass'=>$pass]);