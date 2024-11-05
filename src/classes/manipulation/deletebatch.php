<?php
namespace Bgs\Vcc\classes\manipulation;

use Connection;

class DeleteBatch  extends Connection
{
    private $batch;

    public function setBatch($batch)
    {
        $this->batch = $batch;
    }

    public function deleteBatch()
     {
        $connect = $this->connect();

        $delete = 'DELETE FROM batch_data WHERE batch =?';

        if($stmt = $connect->prepare($delete))
        {
            $stmt->bind_param('s', $this->batch);
            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;
            }
           $stmt->close();

        }

     }
}