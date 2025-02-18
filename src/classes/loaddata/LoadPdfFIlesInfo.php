<?php

namespace Bgs\Vcc\classes\loaddata;

trait loadPdfFilesInfo {

   use ConnectTrait;

    protected function loadPdf_Files_Info() : array
    {
        $res = false;
        
        $output = [];
       
       $ch = $this->connect();

       $select = 'SELECT * FROM file_info ORDER BY created_on DESC';

       if($stmt = $ch->prepare($select))
       {
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0)
         {
            $res = true;
            while($row = $result->fetch_assoc())
              {
                $output[] = $row;
              }  
         }
        }
        
        return  [
            'response'=>$res,
             'data'=>$output
            ];
        
        
    }

}