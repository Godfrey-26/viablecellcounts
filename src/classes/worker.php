<?php
namespace Bgs\Vcc\classes;

use Bgs\Vcc\interfaces\Handler;

class Worker 
{
    public function worker(Handler $handler)
    {
        return $handler->handler();
    }

    public function save(Handler $save)
    {
        return $save->handler();
    }
}