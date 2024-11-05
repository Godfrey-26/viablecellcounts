<?php

namespace Bgs\Vcc\classes\bin;

use Connection;

abstract class ConnectDatabase extends Connection
{
  
   protected function insertData($batch, $flask, $strain, $viable_count, $dataset, $bool, $user)
   {
    $output ='';
    $connect =  $this->connect();

    $insert = "INSERT INTO `batch_data`
    (
    `batch`,
    `flask`,
    `strain`,
    `raw_data`,
    `viable_count`,
    `b_status`,
    `user_id`
    
      )
    VALUES
    (
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    ?
     )";
    if($stmt = $connect->prepare($insert))
    {
       $stmt->bind_param('sssssss', $batch, $flask, $strain, $dataset, $viable_count, $bool, $user);
       $execute = $stmt->execute();
       
       switch($execute)
            {

                case true :
                    $output = true;
                    break;
                    case false:
                        $output = false;
                        break;
                        default:
                         $output = 'Something went wrong. Could not save data.';

            }
            return $output;
         $stmt->close();

    }
    
   }
   protected function checkBatch($batch)
   {
       $conn = $this->connect();
       $output = '';
       $select = "SELECT *
       FROM `batch_data`
       WHERE `batch` = ?";
       if($stmt = $conn->prepare($select))
       {
           $stmt->bind_param('s', $batch);
           $stmt->execute();
           $result = $stmt->get_result();
            
           if($result->num_rows > 0)
           {
               while($row = $result->fetch_assoc())
               {
                   $output = ['batch_info' => $row];
               }
           }
           else 
           {
               $output = false;
           }

           return $output;
           $stmt->close();
       }
       
      
   }
   protected function load_processed_data()
   {
    $output = [];
    $connect = $this->connect();

    $select = 'SELECT * 
    FROM 
    `batch_data` ORDER BY `insert_date` DESC';

    if($stmt = $connect->prepare($select))
    {
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0)
        {
          while($row = $result->fetch_assoc())
          {
            $output[] = [$row]; 
          } 
          return $output;  
        }else{
            return false;
        }

        $stmt->close();
    }
   }
   
   protected function viewData($batch)
   {
    $output = '';
    $data = $this->load_processed_data();

    for($i = 0; $i < count($data); $i++)
    {
        foreach ($data[$i] as $key => $value) {
            # code...
            if($value['batch'] === $batch)
            {
            $output = [
                'date'=> $value['insert_date'],
                'batch' => $value['batch'],
                'flask' => $value['flask'],
                'strain' => $value['strain'],
                'raw_data' => $value['raw_data'],
                'viable_count' => $value['viable_count'],

            ];
            break;
            }
        }
        
    }
    return json_encode($output);
   }

    abstract public function handler();
}