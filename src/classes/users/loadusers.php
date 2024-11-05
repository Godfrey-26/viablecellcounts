<?php

namespace Bgs\Vcc\classes\users;

use Connection;

class LoadUsers extends Connection
{
    public function list_users()
    {
        return $this->list_of_users();
    }

    protected function list_of_users()
    {
       $output = [];
       $channel = $this->connect();

       $select = 'SELECT users.user_id, users.name, users.username, users.a_status FROM users';

       if($stmt = $channel->prepare($select))
       {
         $stmt->execute();
         $result = $stmt->get_result();

         if($result->num_rows > 0)
         {
            while($row = $result->fetch_assoc())
            {
                $output[] = $row;
            }
            return $output;
         }
         else
         {
            return false;
         }

       }
    }
}