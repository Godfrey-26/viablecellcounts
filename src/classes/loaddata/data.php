<?php

namespace Bgs\Vcc\classes\loaddata;

use Connection;

class Data extends Connection
{
    private $limit = 12;
    private $page_num;
    private $user;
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
        return $this->load();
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
        $offset = ($this->page_num -1) * $this->limit;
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

}