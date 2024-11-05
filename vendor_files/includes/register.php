<?php



require '../../vendor/autoload.php';

$worker = new \Bgs\Vcc\classes\Worker();


    $read = json_decode($_POST['arr_data'],true);
    
    $name = $read['name'];
    $username = $read['username'];
    $password = $read['password'];

   
   
   if($worker->worker(new \Bgs\Vcc\classes\create\CheckUser($username)) === false)
   {   

    $userid = new \Bgs\Vcc\classes\generators\GenerateId();
    $identity = $userid->newId();
    $pass = \Bgs\Vcc\classes\encrypts\Encryption::encryptpassword($password);

    $create = $worker->worker(new \Bgs\Vcc\classes\create\CreateAccount($identity, $name, $username, $pass));
    
    if($create !== false)
    {
        $file = 'bin/'.$identity.'.json';
        \Bgs\Vcc\classes\writer\Check::createUser_Memory($file);
        echo json_encode(['response'=>true]);
    }
    else 
    {
        echo json_encode(['response'=>'Something went wrong.']);
    }
   }
   else
   {
    echo json_encode(['response'=>'Username already exists']);
   }
   
