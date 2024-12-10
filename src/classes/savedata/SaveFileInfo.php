<?php

namespace Bgs\Vcc\classes\savedata;

use Bgs\Vcc\classes\generators\GenerateId;

class SaveFileInfo extends \Connection {

    public function __construct(private string $fileName, private string $typeMime)
    {
        $this->fileName = $fileName;
        $this->typeMime = $typeMime;
    }

    public function save()
    {
        return $this->recordDataInfo();
    }

    private function recordDataInfo() : bool
    {
         $ch = $this->connect();
         $id = GenerateId::binString('file', 6);
         $insert = 'INSERT INTO file_info(id, file_name, mime_type) VALUE(?,?,?)';

         if($stmt = $ch->prepare($insert))
         {
            $stmt->bind_param('sss', $id, $this->fileName, $this->typeMime);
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