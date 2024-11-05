<?php

namespace Bgs\Vcc\classes\encrypts;

class Encryption
{   
    private static $pass = '';

    public static function encryptpassword($password)
    {  
      return self::$pass = password_hash($password, PASSWORD_DEFAULT);
    }
}