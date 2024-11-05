<?php

namespace Bgs\Vcc\classes\updating;

use Connection;

class ChangePass extends Connection
{
    private $user;
    private $password;

    public function setUser($user)
    {
        $this->user = $user;
    }

    public function setPass($password)
    {
        $this->password = $password;
    }

    public function changePass()
    {
        return $this->update_pass();
    }

    protected function update_pass()
    {
        $channel = $this->connect();

        $update = 'UPDATE 
        users
        SET users.pass=? WHERE users.user_id=?';

        if($stmt = $channel->prepare($update))
        {
            $stmt->bind_param('ss', $this->password, $this->user);
            return $stmt->execute();

            $stmt->close();
        }
    }
}