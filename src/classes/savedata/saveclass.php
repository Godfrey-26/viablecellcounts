<?php

namespace Bgs\Vcc\classes\savedata;

use Bgs\Vcc\classes\bin\ConnectDatabase;
use Bgs\Vcc\interfaces\Handler;


class SaveClass extends ConnectDatabase implements Handler
{
    private $batch ;
    private $flask;
    private $strain;
    private $viable_count;
    private $dataset;
    private $bool;
    private $user;

   public function __construct($batch, $flask, $strain, $viable_count, $dataset, $bool, $user)
   {
     $this->batch = $batch;
     $this->flask = $flask;
     $this->strain = $strain;
     $this->viable_count = $viable_count;
     $this->dataset = $dataset;
     $this->bool = $bool;
     $this->user = $user;
    }
   
    public function handler()
    {
        return $this->insertData($this->batch, $this->flask, $this->strain, $this->viable_count, $this->dataset, $this->bool, $this->user);
    }
}