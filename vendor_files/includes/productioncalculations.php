<?php



if(isset($_POST['colonies']))
{
    $output = [];
    $dataObj = json_decode($_POST['colonies'], true);
     
    $higher_dilution = getAverage($dataObj['-6A']) + getAverage($dataObj['-6B']);
    $lower_dilution = getAverage($dataObj['-7A']) + getAverage($dataObj['-7B']);
    $output[] = [
        'ref' => htmlspecialchars($_POST['ref']),
        'summary' => [
           'data'=>[
              '-6'=>[
                'A'=>$dataObj['-6A'],
                'B'=>$dataObj['-6B']
                ], 
              '-7'=>[
                'A'=>$dataObj['-7A'],
                'B'=>$dataObj['-7B']
                ], 
           ] ,
           'higher_dilution_avg' => $higher_dilution,
           'lower_dilution_avg' => $lower_dilution,
           'viable_cell'=> calculate_viable_cell_counts($higher_dilution, $lower_dilution)
          ]
        ]
        ;

    echo json_encode($output);
}

function getAverage($values)
{
    return array_sum($values)/count($values);
}

function calculate_viable_cell_counts($higher_dilution, $lower_dilution)
{
    $value = (($higher_dilution) + ($lower_dilution * 10))/(4*0.03);

    $standard = 1e+6;
    
    $v_count = sprintf("%.2e", $value);

    $vc = $v_count * $standard;

    return sprintf("%.2e", $vc);
}