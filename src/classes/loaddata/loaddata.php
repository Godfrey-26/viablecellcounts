<?php
namespace Bgs\Vcc\classes\loaddata;

use Bgs\Vcc\classes\bin\ConnectDatabase;

class LoadData extends ConnectDatabase implements \Bgs\Vcc\interfaces\Handler {

    
    public function handler()
    {
        return $this->load_processed_data();
    }
}