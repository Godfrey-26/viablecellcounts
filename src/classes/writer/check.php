<?php
/**
 * Checks if the parameters are already in the script to remove duplication
 */
namespace Bgs\Vcc\classes\writer;

class Check
{
    public static $file = '';
    public static $filesize = '';
    public static $batch = '';
    public static $flask = '';
    public static $strain = '';

    public static $key_batch = '';
    public static $output = false;

    public static $decode_file  = '';

    public static $batch_dilution = '';
    public static $dilution_index = '';
    public static $label = '';

    public static function readSize($file)
    {
        $f = $file;
        $filesize = filesize($f);
        return self::$filesize = $filesize;
    }

    public static function check_batch($file, $batch)
    {
        $output = '';  
        $batch  = $batch;

          
          $file = $file;

          $readContents = file_get_contents($file);

          $decode_batch = json_decode($readContents, true);

          foreach ($decode_batch as $key => $value) {
            # code...
            if($key === $batch)
            {
               $output = $value;
            }
            else{
                $output = false;
            }
          }

          return self::$output = $output;
    }
    
    public static function getAllContents($file)
    {
        
        $readContents = file_get_contents($file);

          $decode_file = json_decode($readContents, true);

          return self::$decode_file = $decode_file;
    }

    public static function getDilution($file, $batch, $dilution_index, $label)
    {
      
      $primary_data = self::check_batch($file, $batch);
      foreach ($primary_data['data'] as $key => $value) {
        # code...

        if((Integer) $key === (Integer) $dilution_index)
        {
            $output = $value;
        }
        else
        {
            $output = false;
        }
   
        
       
      }
      return self::$output = $output;
    }

    public static function check_label($file, $batch, $dilution_index, $label)
    {
       $output = '';
       $primary_data = self::check_batch($file, $batch);
       $checkbatch = self::check_batch($file, $batch);
        foreach($checkbatch['data'][$dilution_index] as $key => $l)
        {
            if($key === $label)
            {
                $output = true;
            }
            else
            {
                  $output = false;
            }

            //  $output = $key;
        }
        return self::$output = $output;
    }
    public static function newLabel_and_data($file, $batch, $dilution_index, $label, $counts)
    {
        $getContents = self::getAllContents($file);
        $checkbatch = self::check_batch($file, $batch);
        $getDilution = self::getDilution($file, $batch, $dilution_index, $label, $counts);
         
        
        
       // get the dataset key dilution index
       
       
           $new_dataset = [
            $batch =>[
            'flask'=>$getContents[$batch]['flask'],
            'strain'=>$getContents[$batch]['strain'],
            'data'=>
              
                self::check_dataset($checkbatch['data'][$dilution_index], $getContents, $checkbatch, $batch, $label, $dilution_index, $counts)
            
             ] 
           ];
                   
        return self::$output = $new_dataset;
        ;

    }

    public static function check_dataset($data_dilutions, $getContents, $checkbatch, $batch, $label, $dilution_index, $counts)
    {
             
       switch(count($checkbatch['data']))
        {
            case 1: 
                $add_dataset = [
                    $label=>$counts
                ];

                $modified = array_merge($checkbatch['data'][$dilution_index], $add_dataset);
                
                $new_dataset = [
                     $dilution_index => $modified
                ];
                return $new_dataset ;
                break;
                case 2: 


                    $add_dataset = [
                        $label=>$counts
                    ];

                    $modified = array_merge($checkbatch['data'][$dilution_index], $add_dataset);
                    
                    $new_dataset = [
                         $dilution_index => $modified
                    ];
                    return array_replace($checkbatch['data'],$new_dataset);
                    break;
                      default:
                         return 'devise new method';    

        }
 
        return count($checkbatch['data']);
    }


  public static function current_dataset($getContents, $batch, $dilution_index)
  {
    $output = [];
     foreach( $getContents[$batch]['data'] as $key => $value)
     {
        if($key !== (int)$dilution_index)
        {
          $output = [
              
                $key => $value
              
          ];
        }
     }
     return $output;
  }
  public static function current_dataset_key1($getContents, $batch, $dilution_index)
  {
    $output = '';
     foreach( $getContents[$batch]['data'] as $key => $value)
     {
        if($key === (int)$dilution_index)
        {
          $output = $key;
        }
     }
     return $output;
  }
  public static function current_dataset_key($getContents, $batch, $dilution_index)
  {
    $output = '';
     foreach( $getContents[$batch]['data'] as $key => $value)
     {
        if($key !== (int)$dilution_index)
        {
          $output = $key;
        }
     }
     return $output;
  }

    public static function newDilution($file,$batch, $dilution_index, $label, $counts)
    {
        $checkbatch = self::getAllContents($file, $batch);
        

     
        foreach ($checkbatch[$batch]['data'] as $key => $value) {
            # code...
            $current_dataset = $value;
            $current_dataset_key = $key;
        }
           $new_dataset = [
            $batch =>[
            'flask'=>$checkbatch[$batch]['flask'],
            'strain'=>$checkbatch[$batch]['strain'],
            'data'=>
              [

                    $current_dataset_key => $current_dataset,
                     $dilution_index =>[
                        $label => $counts
                     ]   
                    
                    
              ]
             ] 
           ];

        return self::$output = $new_dataset;
    }
  public static function write_to($file, $calculations)
  {
       $entry = json_encode($calculations, JSON_PRETTY_PRINT);
   $f = fopen($file, 'w');

    fwrite($f, $entry);

    fclose($f);
       return self::$output = json_encode(['response'=> true]);
  }

  public static function clear_memory_file($file)
  {
     $clear = '';

     $f = fopen($file, 'w');
     fwrite($f, $clear);

     fclose($f);

     return true;
  }  

  public static function createUser_Memory($file)
  {
    $clear = '';

     $f = fopen($file, 'w');
     fwrite($f, $clear);

     fclose($f);

     return true;
  }

}