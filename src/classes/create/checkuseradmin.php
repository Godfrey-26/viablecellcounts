<?php

namespace Bgs\Vcc\classes\create;

use Bgs\Vcc\classes\lib\DataSource;
use Bgs\Vcc\interfaces\Handler;


class CheckUserAdmin extends DataSource implements Handler
{
    private $username;
    
    public function __construct($username)
    {
      $this->username = $username;     
    }

    public function handler()
    {
        switch($this->userAdmin($this->username))
        {
            case false :
                return false;
                   break;
                default:
                   return $this->userAdmin($this->username);
                                
        }
    }

    
    
}