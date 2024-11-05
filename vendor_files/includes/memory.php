<?php

/**
 * reads the memory
 */

 require '../../vendor/autoload.php';

session_start();

 if(isset($_POST['read_cache']))
{
    $read = $_POST['read_cache'];
    if(isset($_SESSION['id']))
    {
        $filename = $_SESSION['id'];
    }
    else
    { 
       $filename = 'temporary';
    }
    $file = 'bin/'.$filename.'.json';

   
 
$content ='';
echo "<table class='table table-striped'>";
echo "<tr><th>Batch</th><th>Flask</th><th>Strain</th><th>Dilution</th><th>A Replicates</th><th>B Replicates</th></tr>";
if(\Bgs\Vcc\classes\writer\Check::readSize($file) !== 0)
{
  $json_data = \Bgs\Vcc\classes\writer\Check::getAllContents($file);

  foreach ($json_data as $batch_name => $batch_data) {
    $flask = $batch_data['flask'];
    $strain = $batch_data['strain'];
  
    foreach ($batch_data['data'] as $dilution => $replicate_data) {
      echo "<tr>";
      echo "<td>$batch_name</td>";
      echo "<td>$flask</td>";
      echo "<td>$strain</td>";
      echo "<td>$dilution</td>";
      //check if all keys are present
      //if all keys are present set to display all of them
      
      echo "<td>" . implode(", ", $replicate_data['A']) . "</td>";
      if(isset($replicate_data['B'])){
      echo "<td>" . implode(", ", $replicate_data['B']) . "</td>";
      }
      
      echo "</tr>";
    }
  }
  
}

echo "</table>";
}