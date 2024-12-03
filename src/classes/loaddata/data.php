<?php

namespace Bgs\Vcc\classes\loaddata;

use Connection;
use DateTime;

class Data extends Connection
{
    private $limit = 12;
    private $page_num;
    private $user;
    public static $filter_command = 'all';
    private $str;

   /**
    * load traits 
     */ 
    use LoadByDate;
   /**
    * loads data based on user
    */
    public function setUser($user)
    {
        $this->user = $user;
    }
    
    public function setPage_Num($page_num)
    {
        $this->page_num = $page_num;
    }
    /**
     * handles the command to consider data feedback 
     */
    public function setfilterCommand($filter_command)
    {
           self::$filter_command = $filter_command;
    }
    /**
     * Search string
     */
    public function setDates($str)
    {
            $this->str = $str;
    }
    public function getUserData()
    {
        return $this->getLoaded_User_Data();
    }

    public function counts()
    {
        return $this->total_count();
    } 
    /**
     * getData from the database
     */
    public function getData()
    {
        return $this->filterRecords();
    }
    public function getCount()
    {
        return $this->runCount();
    }
    /**
     * accesses the database
     */
    private function total_count()
    {
       
    $connect = $this->connect();

    $select = 'SELECT * 
    FROM 
    `batch_data` WHERE user_id =? ORDER BY `insert_date` DESC';

    if($stmt = $connect->prepare($select))
    {
        $stmt->bind_param('s', $this->user);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0)
        {
           return ceil($result->num_rows/$this->limit); 
        }else{
            return false;
        }

        $stmt->close();
    }
    }
    private function getLoaded_User_Data()
    {
        $output = [];
        $connect = $this->connect();
        $offset = ($this->page_num -1) * $this->limit;
        $select = "SELECT * FROM batch_data WHERE user_id = ? ORDER BY insert_date DESC  LIMIT {$offset}, {$this->limit}";
        
        if($stmt = $connect->prepare($select))
        {
           $stmt->bind_param('s', $this->user);
           $stmt->execute();
           $result = $stmt->get_result();
           
           if($result->num_rows > 0)
           {
            while($row = $result->fetch_assoc())
            {
              $output[] = [$row]; 
            } 
            return $output;  
           }
           else
           {
            return false;
           }
           $stmt->close();
        }
    }
    /**
     * loads overall data
     */
     private function load()
     {
        $output = [];
        $connect = $this->connect();
        $offset = $this->dataOffset();
        $select = "SELECT * FROM batch_data ORDER BY insert_date DESC  LIMIT {$offset}, {$this->limit}";
        
        if($stmt = $connect->prepare($select))
        {
           $stmt->execute();
           $result = $stmt->get_result();
           
           if($result->num_rows > 0)
           {
            while($row = $result->fetch_assoc())
            {
              $output[] = [$row]; 
            } 
            return $output;  
           }
           else
           {
            return false;
           }
           $stmt->close();
        }
     }
     
     private function runCount()
     {
        $connect = $this->connect();

    $select = 'SELECT * 
    FROM 
    `batch_data`ORDER BY `insert_date` DESC';

    if($stmt = $connect->prepare($select))
    {
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0)
        {
           return ceil($result->num_rows/$this->limit); 
        }else{
            return false;
        }

        $stmt->close();
    }
     }
    
     /**
      * get the filtered records based on select
      */
    protected function filterRecords()
    {
        $output= null;
            switch ((string)self::$filter_command) {
                case 'all':
                    # code...
                    $output = $this->load();
                    break;
                
                default:
                    # code...
                    $output = $this->resultsBy();
                    break;
            }

            return $output;
            
    }  

    private function resultsBy()
    {
        return $this->stringSearchResult($this->str);
    }

   
    
}