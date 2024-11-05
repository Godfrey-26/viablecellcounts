<?php

/**
 * calls for delete action to the database
 */
require '../../vendor/autoload.php';

 if(isset($_POST['batch']))
 {
     $batch = $_POST['batch'];

     $delete = new \Bgs\Vcc\classes\manipulation\DeleteBatch();
     $delete->setBatch($batch);
     

echo json_encode(['response'=>$delete->deleteBatch()]);

 }