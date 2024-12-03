<?php

namespace Bgs\Vcc\classes\loaddata;

use DateTime;

trait LoadByDate{

/**
 * extract by exact date
 */
protected function exactDate($str, $limit, $offset)
{
     $connect = $this->connect();

     $dateStr = $str = '%'.$str.'%';

     $select =  "SELECT * FROM batch_data WHERE insert_date  LIKE ? ORDER BY insert_date DESC  LIMIT {$offset}, {$limit};";

     if($stmt = $connect->prepare($select))
     {
      $stmt->bind_param('s', $dateStr);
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
 * between exlusive dates that is between two dates, excluding the start and end date
 */

 protected function exclusivetDates($arr, $limit, $offset)
{
    
     $connect = $this->connect();

     $dateArray = $this->getDate_from_string($arr);

     $select =  "SELECT * FROM batch_data WHERE DATE_FORMAT(insert_date, '%Y-%m-%d') BETWEEN ? AND ? ORDER BY insert_date DESC  LIMIT {$offset}, {$limit};";

     if($stmt = $connect->prepare($select))
     {
      $stmt->bind_param('ss', $dateArray[0], $dateArray[1]);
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

private function getDate_from_string($dateStr)
{
     $pattern  = "/\b\d{4}-\d{2}-\d{2}\b/";
     preg_match_all($pattern, $this->str, $matches);
     return $matches[0];
}

private function stringSearchResult()
{
    $offset = $this->dataOffset();
    $dates = $this->getDate_from_string($this->str);
    
    if(count($dates) > 1)
    {
       
        if($this->testDate($dates[0]) !== false || $this->testDate($dates[1]) !== false){
              return $this->exclusivetDates($dates, $this->limit, $offset);
        }
    }
    if(self::testDate($this->str) !== false)
    {
        /**
         * perform date search
         */
         return $this->exactDate($this->str, $this->limit, $offset);
    }

       
}

private static function testDate($dateStr)
{
  return DateTime::createFromFormat('Y-m-d', $dateStr);
}

private function dataOffset()
{
    return ((int)$this->page_num -1) * $this->limit;
}
}