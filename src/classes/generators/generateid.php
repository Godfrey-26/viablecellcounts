<?php

namespace Bgs\Vcc\classes\generators;

class GenerateId
{
    public function newId()
    {
        return rand(1000,9000);
    }
}