<?php

require '../../vendor/autoload.php';
session_start();
if(isset($_POST['calc']))
{


    if(isset($_SESSION['id']))
    {
        $filename = $_SESSION['id'];
    }
    else
    { 
       $filename = 'temporary';
    }
    $file = 'bin/'.$filename.'.json';

if(\Bgs\Vcc\classes\writer\Check::readSize($file))
{


$batches = \Bgs\Vcc\classes\writer\Check::getAllContents($file);

$calculations = calculate_viable_cell_counts($batches);

$save_in_cache = \Bgs\Vcc\classes\writer\Check::write_to($file, $calculations);




$read_file = \Bgs\Vcc\classes\writer\Check::getAllContents($file);

$content ='';

foreach ($read_file as $key => $value) {
    # code...

    $content .= '
    
  
    <tr>
    <td>
         '.$key.'
    </td>
    <td>
         '.$value['flask'].'
    </td>
    <td>
         '.$value['strain'].'
    </td>
    <td>
    '.$value['viable_cell_count'].'
</td>
    <tr>
   
         ';
}
echo json_encode(['response'=>$content]);
}
}
function calculate_viable_cell_counts($json_data)
{
foreach ($json_data as $batch_name => $batch_data) {
    # code...
    $average_higher_dilution = 0;
    $average_lower_dilution = 0;

    foreach ($batch_data['data'] as $dilution => $replicate_data) {
        # code...
        $average_a = array_sum($replicate_data['A'])/count($replicate_data['A']);
        $average_b = array_sum($replicate_data['B'])/count($replicate_data['B']);
    
        if((Integer)$dilution === -6)
        {
            $average_higher_dilution += $average_a + $average_b; 
        }
        else
        {
            $average_lower_dilution = $average_a + $average_b;
        }
         
        
    }
        $value1 = (($average_higher_dilution + ($average_lower_dilution * 10))/(4*0.03));
        $standard = 1e+6;
        $v_count = sprintf("%.2e", $value1);
        $average_viable_cell_count = $v_count * $standard;
        $batch_data['viable_cell_count'] = sprintf("%.2e", $average_viable_cell_count);
        $json_data[$batch_name] = $batch_data;
}

return $json_data;
}    

