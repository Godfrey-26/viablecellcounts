<?php
namespace Bgs\Vcc\classes\users;

use Connection;

class User extends Connection
{
    private $id;

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getUser()
    {
        return $this->find_user(); 
    }

    protected function find_user()
    {
     $channel = $this->connect();

     $select = 'SELECT users.user_id, users.name, users.username, users.a_status FROM users WHERE users.user_id =?';
      if($stmt = $channel->prepare($select))
      {
        $stmt->bind_param('s', $this->id);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0)
        {
           if($row = $result->fetch_assoc())
           {
             return ['user'=>$row];
           }
        }
        else
        {
            return false;
        } 
      }
    }
}