<?php

namespace Bgs\Vcc\classes\generators;

class GenerateId
{
    public function newId()
    {
        return rand(1000,9000);
    }

    public static function binString(string $prefix, int $length)
    {
        return $prefix.'-'.bin2hex(random_bytes((int) $length));
    }
}