<?php

namespace Bgs\Vcc\classes\savedata;

use Bgs\Vcc\classes\generators\GenerateId;

class SaveFileInfo extends \Connection {

    public static $ext = '.pdf';
    public function __construct(private $fileName, private $filePath, private $fileStringID)
    {
        $this->fileName = $fileName;
        $this->filePath = $filePath;
        $this->fileStringID = $fileStringID;
    }

    public function save()
    {
        return $this->recordDataInfo();
    }

    private function recordDataInfo() : bool
    {
         $ch = $this->connect();
         
         $insert = 'INSERT INTO file_info(id, name, filename) VALUE(?,?,?)';

         if($stmt = $ch->prepare($insert))
         {
            $stmt->bind_param('sss', $this->fileStringID, $this->filePath, $this->fileName);
            $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmt->close();

            if($affected > 0)
            {
                return true;
            }
            else{
                return false;
            }
         }
    }


}