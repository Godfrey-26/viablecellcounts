<?php



require '../../vendor/autoload.php';
session_start();

$worker = new \Bgs\Vcc\classes\Worker();
/**
 * checks session
 * saves user data based on session
 * 
 */
if(isset($_SESSION['id']))
{
    $user = $_SESSION['id'];
    $response = '';
    $file = 'bin/'.$user.'.json';
    $standard = 2e+08;
    $bool = 0;
    if(isset($_POST['save_data']))
    {
        $getFileContents = \Bgs\Vcc\classes\writer\Check::getAllContents($file);
        $buffer = new \Bgs\Vcc\classes\savedata\Buffer();
       
    
        $dataset = [];
    
        foreach ($getFileContents as $batch_name => $batch_data) {
            # code...
            $batch = $batch_name;
            $flask = $batch_data['flask'];
            $strain = $batch_data['strain'];
            $viable_count = $batch_data['viable_cell_count'];
            
    
            $dataset = json_encode($batch_data['data']);
            
            $checkBatch = $worker->worker(new \Bgs\Vcc\classes\savedata\CheckBatchRecord($batch));

            if($viable_count >= $standard)
              {
                $bool = 1;
              }
                else
              {
                $bool = 0;
              }
    
            if($checkBatch['batch_info']['batch'] == $batch && $checkBatch['batch_info']['strain'] == $strain )
            { 
                /**
                 * check batch if recorded
                 * 
                 * the suggests are to drop a record,
                 * save the record as duplicate
                 * provide the record as same batch but different flask number
                 */

                 if($checkBatch['batch_info']['flask'] == $flask)
                 {
                   
                    if($checkBatch['batch_info']['b_status'] == 0)
                    {
                        /**
                         * set for labelling the batch to repeat
                         */
                        $buffer->setFlask($flask);
                        $flask = $buffer->rename();   
                        
                        $response = $worker->save(new \Bgs\Vcc\classes\savedata\SaveClass($batch, $flask, $strain, $viable_count, $dataset, $bool, $user));
                    }
                    
                    
                       
                 }
                 else if($checkBatch['batch_info']['flask'] !== $flask)
                 {
                    $response = $worker->save(new \Bgs\Vcc\classes\savedata\SaveClass($batch, $flask, $strain, $viable_count, $dataset, $bool, $user));
                 }

                continue;
            }
           
            $response = $worker->save(new \Bgs\Vcc\classes\savedata\SaveClass($batch, $flask, $strain, $viable_count, $dataset, $bool, $user));
         
           
        }
    
        if($response === true)
        {
            $response = \Bgs\Vcc\classes\writer\Check::clear_memory_file($file);
        }
        
        echo json_encode(['response'=>$response]);
        
    }

}

