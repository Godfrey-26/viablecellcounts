<?php

namespace Bgs\Vcc\classes\calculations;

class CalculateCfus{
    private $h_dilution;
    private $l_dilution;
    public function __construct($h_dilution,$l_dilution)
    {
        $this->h_dilution = $h_dilution;
        $this->l_dilution = $l_dilution;
    }
    public function calcs()
    {
       return (float)$this->h_dilution + (float)$this->l_dilution;
    }
}