<?php

require '../../vendor/autoload.php';

session_start();

$data = json_decode($_POST['data_values'], true);

if(isset($_SESSION['id']))
{
    $filename = $_SESSION['id'];
}
else
{ 
   $filename = 'temporary';
}
$file = 'bin/'.$filename.'.json';

$batch = $data['batch'];
$flask = $data['flask'];
$strain = $data['strain'];

$dilution_index = $data['data']['dilution_index'];
$label = $data['data']['label'];
$counts = $data['data']['colony_counts'];





$size =  \Bgs\Vcc\classes\writer\Check::readSize($file);

$formatstyle = new \Bgs\Vcc\classes\writer\FormatStyle($batch, $flask, $strain, $dilution_index, $label, $counts);

if($size !== 0)
{
    $batch_key = \Bgs\Vcc\classes\writer\Check::check_batch($file, $batch);
     $getFileContents = \Bgs\Vcc\classes\writer\Check::getAllContents($file);
    if($batch_key !== false)
    {
       
        $getBatch_dilution = \Bgs\Vcc\classes\writer\Check::getDilution($file, $batch, $dilution_index, $label);

     if($getBatch_dilution === false)
     {
        //adding new dilution
     $addNewdilution = \Bgs\Vcc\classes\writer\Check::newDilution($file,$batch, $dilution_index, $label, $counts); 
              $replacement = array_replace($getFileContents,$addNewdilution);
    
             $merge = array_merge($getFileContents,$replacement);
    
             $addBatch = json_encode($merge, JSON_PRETTY_PRINT);
            
          
             $f = fopen($file, 'w');
         
              $w = fwrite($f, $addBatch);
         
              fclose($f);  
              echo json_encode(['response'=> 'new_dilution']);
     }
     else{

    $checkLabels = \Bgs\Vcc\classes\writer\Check::check_label($file, $batch, $dilution_index, $label);
        
     
         if($checkLabels !== false)
        {
           echo json_encode(['response' =>'Already captured']);
                   
           
        }else{
            $addNewLabel_data = \Bgs\Vcc\classes\writer\Check::newLabel_and_data($file, $batch, $dilution_index, $label, $counts);

            $replace = array_replace($getFileContents,$addNewLabel_data);
    
            $merge = array_merge($getFileContents,$replace);
    
            $addBatch = json_encode($merge, JSON_PRETTY_PRINT);
            
          
            $f = fopen($file, 'w');
         
             $w = fwrite($f, $addBatch);
         
             fclose($f);
             
             echo json_encode(['response'=> true]);
        }
     }
        

    
    }else{
        
    
        $merge = array_merge($getFileContents, $formatstyle->handler());

        $addBatch = json_encode($merge, JSON_PRETTY_PRINT);
        
      
        $f = fopen($file, 'w');
     
         $w = fwrite($f, $addBatch);
     
         fclose($f);
         echo json_encode(['response'=> 'sec_par']);
    }
    
}
else
{
   
    $entry = json_encode($formatstyle->handler(), JSON_PRETTY_PRINT);
   $f = fopen($file, 'w');

    $w = fwrite($f, $entry);

    fclose($f);
      echo json_encode(['response'=> 'newdata']);
}