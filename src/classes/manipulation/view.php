<?php

namespace Bgs\Vcc\classes\manipulation;

use Bgs\Vcc\classes\bin\ConnectDatabase;
use Bgs\Vcc\interfaces\Handler;

class View extends ConnectDatabase implements Handler
{
    private $batch;

    public function __construct($batch)
    {
        $this->batch = $batch;
    } 

    public function handler()
    {
        return $this->viewData($this->batch);
    }

    
}