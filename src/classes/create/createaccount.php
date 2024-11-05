<?php
namespace Bgs\Vcc\classes\create;

use Bgs\Vcc\interfaces\Handler;
use Connection;

class CreateAccount extends Connection implements Handler 
{
  private $identity;
  private $name;
  private $username;
  private $pass;

  public function __construct($identity, $name,  $username, $pass)
  {
    $this->identity = $identity;
    $this->name = $name;
    $this->username = $username;
    $this->pass = $pass;
  }
    public function handler()
    {
        return $this->create();
    }

    private function create()
    {
        $channel = $this->connect();
        $insert = 'INSERT INTO users(`user_id`, `name`,`username`,`pass`) VALUES(?,?,?,?)';

        if($stmt = $channel->prepare($insert))
        {
            $stmt->bind_param('ssss', $this->identity, $this->name, $this->username, $this->pass);
            return $stmt->execute();

            $stmt->close();
        }
    }

  
}