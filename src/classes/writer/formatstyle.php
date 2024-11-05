<?php

namespace Bgs\Vcc\classes\writer;

class FormatStyle implements \Bgs\Vcc\interfaces\Handler
{
    //properties
    private $batch;
    private $flask;
    private $strain;
    private $dilution_index;
    private $label;
    private $counts;


    public function __construct($batch, $flask, $strain, $dilution_index, $label, $counts)
    {
        $this->batch = $batch;
        $this->flask = $flask;
        $this->strain = $strain;
        $this->dilution_index = $dilution_index;
        $this->label = $label;
        $this->counts = $counts;
    }

    public function handler()
    {
        return $this->format_File_Style();
    }
   
   
    protected function format_File_Style()
    {
       $style = [
            $this->batch =>[
                      'flask'=>$this->flask,
                      'strain'=>$this->strain,
                       'data'=>[
                        $this->dilution_index=>
                        [
                            $this->label => $this->counts 
                        ]
                       ]
                     ]
       ];

       return $style;
       }

       
}