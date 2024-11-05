<?php
namespace Bgs\Vcc\classes\lib;

use Connection;

abstract class DataSource extends \Connection
{
    protected function user($username)
    {
        $channel = $this->connect();

        $select = 'SELECT * 
        FROM users WHERE username = ?';

        if($stmt = $channel->prepare($select))
        {
            $stmt->bind_param('s', $username);
            $stmt->execute();

            $result = $stmt->get_result();

            if($result->num_rows > 0)
            {
                while($row = $result->fetch_assoc())
                {
               return ['user'=>$row];  
                }
            }
            else
            {
                return false;
            }
            $stmt->close();
        }
       
    }
    protected function userAdmin($username)
    {
        $channel = $this->connect();

        $select = 'SELECT * FROM `administrator` WHERE `username` = ?';

        if($stmt = $channel->prepare($select))
        {
            $stmt->bind_param('s', $username);
            $stmt->execute();

            $result = $stmt->get_result();

            if($result->num_rows > 0)
            {
                while($row = $result->fetch_assoc())
                {
               return ['user'=>$row];  
                }
            }
            else
            {
                return false;
            }
            $stmt->close();
        }
        
    }   
 protected function logs()
 {
  return;
 }

   
    abstract public function handler();
}