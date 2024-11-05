<?php

namespace Bgs\Vcc\classes\logs;

use Bgs\Vcc\classes\lib\DataSource;
use Bgs\Vcc\interfaces\Handler;
use lib;
class Loggings extends DataSource implements Handler
{

    public function handler()
    {
        return $this->logs();
    }

} 