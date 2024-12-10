<?php

namespace Bgs\Vcc\classes\manipulation;

class DeleteFile extends \Connection{
    

    public function __construct(private string $fileId, private string $fileName, private string $filePath)
    {
        $this->fileId = $fileId;
        $this->fileName = $fileName;
        $this->filePath = $filePath;
    }

    public function delete() : array
    {
        if($this->removeFile())return $this->deleteFileRecord();
        return ['response'=> false, 'messgae'=>'Something went wrong. Try again' ];
    }

    final public function removeFile() : bool
    {
        $fileStream = $this->filePath.$this->fileName;
        return unlink($fileStream);
    }
    
    private function deleteFileRecord()
    {
        $ch = $this->connect();

        $delete = 'DELETE FROM file_info WHERE id=? AND file_name=?';

        if($stmt = $ch->prepare($delete))
        {
            $stmt->bind_param('ss', $fileId, $fileName);
            $stmt->execute();
            $affected = $stmt->affected_rows;

            if($affected > 0)
            {
                return ['response'=>true, 'message'=>'Successful'];
            }
            return ['response'=> false, 'messgae'=>'Something went wrong. Try again' ];
        }
    }
}