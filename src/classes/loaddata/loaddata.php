<?php
namespace Bgs\Vcc\classes\loaddata;

use Bgs\Vcc\classes\bin\ConnectDatabase;

class LoadData extends ConnectDatabase implements \Bgs\Vcc\interfaces\Handler, \Bgs\Vcc\interfaces\loader {

    use loadPdfFilesInfo;

    public function handler()
    {
        return $this->load_processed_data();
    }

    public function loadPdfs()
    {
        return $this->loadPdf_Files_Info();
    }
}