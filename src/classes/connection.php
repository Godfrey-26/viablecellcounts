<?php

/*
* establishes database connections 
 */

 class Connection {
    private $dbname = "sprl";
    private $root = "root";
    private $password = "DevMaid@2024";
    private $host = "localhost";

  protected function connect(){
      $conn = new mysqli($this->host, $this->root, $this->password, $this->dbname);
      if(!$conn){
          exit('Connection'.mysqli_connect_error());
      }

      return $conn;
  }

  public function connector()
  {
    return $this->connect();
  }

}