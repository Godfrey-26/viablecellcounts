<?php

namespace Bgs\Vcc\classes\savedata;

use Bgs\Vcc\classes\bin\ConnectDatabase;
use Bgs\Vcc\interfaces\Handler;


class CheckBatchRecord extends ConnectDatabase implements Handler
{

    public $batch;
    
    public function __construct($batch)
    {
        $this->batch = $batch;
    }
    
    public function handler()
    {
        return $this->checkBatch($this->batch);
    }
   

}