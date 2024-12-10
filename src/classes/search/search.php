<?php

namespace Bgs\Vcc\classes\search;

use Bgs\Vcc\classes\loaddata\LoadByDate; 
use Connection;
use DateTime;

class Search extends Connection
{
    private $limit = 12;
    private $page_num;
    private $str;
    private $user;
    
    use LoadByDate;

    public function setPage_Num($page_num)
    {
        $this->page_num = $page_num;
    }
   
    public function setUser($user)
    {
        $this->user = $user;
    }

    public function setSearchStr($str)
    {
        $this->str = rawurldecode($str);
    }

    public function getResult()
    {
        switch (count($this->getDate_from_string($this->str))) {
            case 0:
                # code...
                return $this->search_results();
                break;
            
            default:
                # code...
                return $this->resultsBy();
                break;
        }
        return $this->search_results();
    }
    

    public function getcount()
    {
        return $this->count();
    }
    
    private function count()
    {
        $connect = $this->connect();

        $str = '%'.$this->str.'%'; 
        $usr = '^'.$this->user.'$';
        $search = "SELECT * FROM batch_data WHERE user_id REGEXP ? AND batch LIKE ? OR strain LIKE ? ORDER BY insert_date DESC";
          
        if($stmt = $connect->prepare($search))
        {
            
            $stmt->bind_param('sss', $usr, $str, $str);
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
    private function search_results()
    {
     
       $connect = $this->connect();
       $offset = ($this->page_num -1) * $this->limit;
       
       $str = '%'.$this->str.'%';
       $usr = '^'.$this->user.'$';
       $search = "SELECT * FROM batch_data WHERE  user_id REGEXP ? AND batch  LIKE ? OR strain LIKE ? ORDER BY insert_date DESC  LIMIT {$offset}, {$this->limit};";

       if($stmt = $connect->prepare($search))
       {
        $stmt->bind_param('sss', $usr,$str, $str);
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
    * Open search part
    */
    public function open_count()
    {
        
        switch (count($this->getDate_from_string($this->str))) {
            case 0:
                # code...
                return $this->search_total_count();
                break;
            
            default:
                # code...
                return $this->open_count_for_dates();
                break;
        }
       
    }
    /**
     * open count data
     */
    public function open_count_for_dates()
    {
        $result = $this->runCheck();
        return self::calculate_total_pages($result->num_rows, $this->limit);
     
    }
    protected function runCheck()
    {
        $connect = $this->connect();
        $dateArray = $this->getDate_from_string($this->str);

        $select =  "SELECT * FROM batch_data WHERE DATE_FORMAT(insert_date, '%Y-%m-%d') BETWEEN ? AND ? ORDER BY insert_date DESC ";

     if($stmt = $connect->prepare($select))
     {
      $stmt->bind_param('ss', $dateArray[0], $dateArray[1]);
       $stmt->execute();
         $result = $stmt->get_result();
         return $result;
         
         $stmt->close();
        
     }
    }
    public function totalRecordCount()
    {
       $result = $this->runCheck();
       return $result->num_rows;
    }
    public function open_search()
    {
       
        switch (count($this->getDate_from_string($this->str))) {
            case 0:
                # code...
                return $this->open_search_results();;
                break;
            
            default:
                # code...
                return $this->resultsBy();
                break;
        }
      
    }
    private function search_total_count()
    {
        $connect = $this->connect();

        $str = '%'.$this->str.'%'; 
        
        $search = "SELECT * FROM batch_data WHERE batch LIKE ? OR strain LIKE ? ORDER BY insert_date DESC";
          
        if($stmt = $connect->prepare($search))
        {
            
            $stmt->bind_param('ss', $str, $str);
            $stmt->execute();
            $result = $stmt->get_result();
            $numRows = $result->num_rows;

            return intval(self::calculate_total_pages($numRows, $this->limit));
    
            $stmt->close();
        }
    }
    public static function calculate_total_pages(int $rowsCount, int $limit)
    {
        if($rowsCount > 0)
            {
               return ceil((int)$rowsCount/(int)$limit); 
            }else{
                return 0;
            }
    }
    private function open_search_results()
    {
     
       $connect = $this->connect();
       $offset = ($this->page_num -1) * $this->limit;
       
       $str = '%'.$this->str.'%';
       
       $search = "SELECT * FROM batch_data WHERE batch  LIKE ? OR strain LIKE ? ORDER BY insert_date DESC  LIMIT {$offset}, {$this->limit};";

       if($stmt = $connect->prepare($search))
       {
        $stmt->bind_param('ss', $str, $str);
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

    private function resultsBy()
    {
       
        return $this->stringSearchResult($this->str);
    }
}