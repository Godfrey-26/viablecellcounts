<?php
namespace Bgs\Vcc\classes\users;

use Connection;

class DeleteUser extends Connection
{
    private $user;

    public function setUser($user)
    {
        $this->user = $user;
    }

    public function deletion()
    {
        return $this->delete_user();
    }

    protected function delete_user()
    {
        $channel = $this->connect();
        $delete = 'DELETE FROM users WHERE users.user_id = ?';
        if($stmt = $channel->prepare($delete))
        {
            $stmt->bind_param('s', $this->user);
            return $stmt->execute();

            $stmt->close();
        }
    }
}