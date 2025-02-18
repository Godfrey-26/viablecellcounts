<?php

require __DIR__.'/../../vendor/autoload.php';

// reference the Dompdf namespace
use Dompdf\Dompdf;

if(isset($_REQUEST['searchString'])){
$result = true;
$message = 'success';
//instantiate and use the search class
 $search = new \Bgs\Vcc\classes\search\Search();

 $search->setSearchStr($_REQUEST['searchString']);

 $resultCount = $search->open_count();

 if((int) $resultCount > 0)
 {
   // instantiate and use the dompdf class
$dompdf = new Dompdf();


$searchString = rawurldecode($_REQUEST['searchString']);
$thead = '<th style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">Batch</th><th style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">Flask</th><th style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">Strain</th><th style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">Average viable cell</th><th style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">Decision</th><th style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">Date</th>';
$body = '';
$pages = $resultCount - 1;
$countPages = 0;
for($i = 0; $i  < $resultCount; $i++)
{

  $page_num = (int)$i + 1;
  $search->setPage_Num($page_num) ;
  if($search->open_search() != false)
  {
    
    foreach( $search->open_search() as $batch => $batch_data)
    {
       
         foreach($batch_data as $key => $value)
         {
          
            
            $body .= 
            '<tr>
            <td style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">'.$value['batch'].'</td>
            <td style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">'.$value['flask'].'</td>
            <td style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">'.$value['strain'].'</td>
            <td style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">'.$value['viable_count'].'</td>
            <td style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">'.status($value['b_status']).'</td>
            <td style=" border-bottom: 1px solid #ddd;padding: 10px; text-align: left;">'.formatDate($value['insert_date']).'</td>
            ' ;
           
           
         }
    }
  }
}
$fileName = $searchString;
$fileStringID = 'file'.bin2hex(random_bytes(6));
$filePath = $fileStringID.'.pdf';
$html = '
        <div style="margin:auto; width: 90%; ">
        <h1 style="color: green;">Viable cell counts calculations</h1>
        <hr>
        <h2>'.$searchString.'</h2>  
        <div>
        <p>Scientific notation is used to represent the number of viable cell counts. They represent very large number or small numbers in compact form,  for example, 1.30e+8.
        </p>
        <ol>
           <li><b>Coefficient</b>: 1.30 - the number before <em><b>"e"</b></em></li>
           <li><b>Base</b>: e - is the number that is raised to the power of the exponent. In scientific notation, the base is always 10, but its represented as <em><b>"e"</b></em> to avoid confusion with the exponent.</li>
           <li><b>Exponent</b>: +8 -is the power to which the base is raised. In this case, the exponent is +8. This means that the base (10) is multiplied by itself 8 times.</li>
        </ul>
        <pre>
        To calculate the actual value we
        multiply the coefficient (1.30) by 10 raised to the power of the exponent (+8).

           1.30 x 10<sup>+8</sup> 
           = 1.30  x 100,000,000 
           = 130,000,000,000
        </pre>.
        <p>Note: The standard for viable cell counts is 2.0 x 10<sup>+8</sup> (2.0e+8). if the coefficient value is closer that is from 1.8 decision is release</p>
        </div>
        <span><p>There are '.$search->totalRecordCount().' records on list and a total pages of '.$pages.'</p> </span> 
        <table style="page-break-inside: avoid; width: 90%;border-collapse: collapse; margin: auto;"> 
        <thead style="background: green; color: white;">
            '.$thead.'
        </thead>  
        <tbody> 
          '.$body.'
        </tbody> 
        </table> 
        </div> 
        
        ';

$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'landscape');

// Render the HTML as PDF
$dompdf->render();


$pdf = $dompdf->output();
// file_put_contents('../records/'.$filePath, $pdf);
$file = fopen('../records/'.$filePath, 'w');
fwrite($file, $pdf);
fclose($file);

 }


$currentPath = '../records/'.$filePath;
if(!file_exists($currentPath))
{
   $result = false;
   $message = 'Something went wrong please. Try again.';
}else{
  $typeMime = mime_content_type($currentPath);
  //save data information
  $saveFileInfo = new \Bgs\Vcc\classes\savedata\SaveFileInfo((string) $fileName,(string) $filePath, (string) $fileStringID);
  //invoke save file 
  $result = $saveFileInfo->save();
}

echo json_encode(['response'=> $result, 'message'=>$message]);

} 

function status($state)
{
     if($state !== 0)
     {
      return 'Release';
     }
     else{
      return 'Repeat';
     }
}
function formatDate(string $dateStr)
{
 return date('j M Y', strtotime($dateStr));
}

function backgroundColor($key)
{
  $result= true;
  
   if(intval($key) % 3 !== 0)
   {
    $result = false;
   }
  return $result;

}