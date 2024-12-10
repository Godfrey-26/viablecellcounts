<?php

namespace Bgs\Vcc\classes\loaddata;

use Connection;

trait ConnectTrait{
    public function connection(Connection $conn)
    {
        return $conn->connector();
    }
}