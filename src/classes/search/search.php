<?php

namespace Bgs\Vcc\classes\search;

use Connection;

class Search extends Connection
{
    private $limit = 12;
    private $page_num;
    private $str;
    private $user;
    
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
        $this->str = $str;
    }

    public function getResult()
    {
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
       return $this->search_total_count();
    }
    public function open_search()
    {
        return $this->open_search_results();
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
    
            if($result->num_rows > 0)
            {
               return ceil($result->num_rows/$this->limit); 
            }else{
                return false;
            }
    
            $stmt->close();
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
}