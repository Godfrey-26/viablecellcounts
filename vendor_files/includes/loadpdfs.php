<?php

require __DIR__.'/../../vendor/autoload.php';



          //instatiate load class
          $load = new \Bgs\Vcc\classes\loaddata\LoadData();
          //load the pdf files list
          $list_of_pdfs = $load->loadPdfs();
         //encode json
         echo json_encode($list_of_pdfs);

