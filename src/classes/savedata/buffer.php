<?php
namespace Bgs\Vcc\classes\savedata;

class Buffer
{
    private $flask;

    public function setFlask($flask)
    {
        $this->flask = $flask;
    }

    public function rename()
    {
       return $this->flask.'R*';
    }
}