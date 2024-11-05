<?php

require '../../vendor/autoload.php';
$worker = new \Bgs\Vcc\classes\Worker();

$username = '';
if(isset($_POST['open']))
{
   $username = $_POST['username'];
   $password = $_POST['password'];
   $checkuser = $worker->worker(new \Bgs\Vcc\classes\create\CheckUser($username));
}
else if(isset($_POST['admin'])){

   $username = $_POST['username'];
   $password = $_POST['password'];


   $checkuser = $worker->worker(new \Bgs\Vcc\classes\create\CheckUserAdmin($username));
}
   

   if($checkuser !== false)
   {

       
         if($checkuser['user']['a_status'] !== 1)
          {
             header('Location: ../../index.php?route=session&error=authfailed');
             exit();
          } 

  
       

      
      

       if(password_verify($password, $checkuser['user']['pass']) === true)
       {
          session_start();
          
          if(isset($_POST['admin']))
          {
            $_SESSION['admin_id'] = $checkuser['user']['user_id'];
            $_SESSION['admin'] = $checkuser['user']['name'];
            
          }
          else
          {
            $_SESSION['id'] = $checkuser['user']['user_id'];
            $_SESSION['name'] = $checkuser['user']['name'];
  
          }
          
          header('Location: ../../index.php?route=home');
          exit();

       }
       else
       {
          
       
        if(isset($_POST['admin']))
        {
            $type = 'admin';
            header('Location: ../../index.php?route=session&type='.$type.'&error=logfailed');
        }
        else
        {
         header('Location: ../../index.php?route=session&error=logfailed');
        }
        exit();
       }
   }
   else
   {
    
      if(isset($_POST['admin']))
      {
          $type = 'admin';
          header('Location: ../../index.php?route=session&type='.$type.'&error=nouser');
      }
      else
      {
         header('Location: ../../index.php?route=session&error=nouser');
      }
    exit();
   }
