<?php

namespace Bgs\Vcc\classes\updating;

use Connection;

class ManageAccount extends Connection
{
    private $user;
    private $bool;

    public function setUser($user)
    {
    $this->user = $user;
    }

    public function setBool($bool)
    {
        $this->bool = $bool;
    }

    public function switch_Acc_status()
    {
        return $this->run_acc_status();
    }

    protected function run_acc_status()
    {
        $channel = $this->connect();

        $update = 'UPDATE users 
        SET users.a_status =? WHERE users.user_id = ?';

        if($stmt = $channel->prepare($update))
        {
            $stmt->bind_param('ss', $this->bool, $this->user);
            return $stmt->execute();

            $stmt->close();
        }
    }
}