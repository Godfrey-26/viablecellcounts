<?php
namespace Bgs\Vcc\classes;
class GrantAccess implements \Bgs\Vcc\interfaces\Handler
{
     private $check;
     private $password;

     public function __construct($check, $password)
     {
        $this->check = $check;
        $this->password = $password;
     }
      
     public function handler()
     {
             if($this->verifypassword() !== false)
             {
               return true;
             }
             else
             {
                return false;
             }
     }
     private function verifypassword()
     {
        return password_verify($this->password, $this->check['user']['password']);
     }   
}