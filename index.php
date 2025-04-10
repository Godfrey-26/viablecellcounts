<?php

use Dotenv\Dotenv;

require __DIR__.'/vendor/autoload.php';
session_start();
$dotEnv = Dotenv::createImmutable(__DIR__);
$dotEnv->load();
require __DIR__.'/vendor_files/win_part/header.php';


$top = '<div class="top-panel row p-0 bg-white" id="toppanel" >
<div class="name fs-4 fw-bold text-secondary p-2 px-3 col-12 ">VCC</div>
</div>';



  /**
   * opens the set window on route
   */
?>  
<div class="container-fluid">

 <?php 
 echo $top;

 echo '<div class="col-auto" id="sidepanel">';
 
       echo '<div class="side-bar border">';
           echo '<div class="ico_group mt-5" id="navigate">';
           ?>
              <a href="index.php?route=home" class="side-nav
               <?php
               if(isset($_GET['route']))
               {
                 echo $_GET['route'] === 'home'?'active':'';
               }
               else
               {
                echo 'active';
               }
                ?>"
              >
              <i class="fa fa-home"></i></a>
              <?php
              if(!isset($_SESSION['admin_id'])){
              ?>
              <a href="index.php?route=calculations" class="side-nav <?php echo $_GET['route'] === 'calculations'? 'active':'';?> "><i class="fa fa-calculator"></i></a> 
              <?php
               }
              ?>
              <a href="index.php?route=data" class="side-nav <?php echo $_GET['route'] === 'data'? 'active':'';?>"><i class="fa fa-database"></i></a>
              <a href="index.php?route=pdffiles" class="side-nav <?php echo $_GET['route'] === 'pdffiles'? 'active':'';?>"><i class="fa fa-file"></i></a>
              <?php
                if(isset($_SESSION['id']))
                {
                 ?>
                 <a href="index.php?route=user" class="side-nav <?php echo $_GET['route'] === 'user'? 'active':'';?>"><i class="fa fa-user"></i></a>
                 <?php
                }else
                if(isset($_SESSION['admin_id']) || !isset($_SESSION['id']))
                {
                  ?>
                 <a href="index.php?route=newsession" class="side-nav <?php echo $_GET['route'] === 'newsession'? 'active':'';?>"><i class="fa fa-user-plus"></i></a>
                   
                  <?php

                } 

                if(isset($_SESSION['id']) || isset($_SESSION['admin_id'])){
              ?>
              <a href="vendor_files/includes/closesession.php" class="side-nav"><i class="fa fa-sign-out"></i></a> 
              
              <?php
                }else{
              ?>
              <a href="index.php?route=session" class="side-nav <?php echo $_GET['route'] === 'session'? 'active':'';?>"><i class="fa fa-sign-in"></i></a>

              <?php
              }
              ?>
              <?php
               if(isset($_SESSION['admin']))
               {
              ?>
              <a href="index.php?route=users" class="side-nav <?php echo $_GET['route'] === 'users'? 'active':'';?>"><i class="fa fa-users"></i></a>
              <a href="index.php?route=newsession" class="side-nav <?php echo $_GET['route'] === 'newsession'? 'active':'';?>"><i class="fa fa-user-plus"></i></a>
               <?php
               }
                ?>
              <a href="index.php?route=about" class="side-nav <?php echo $_GET['route'] === 'about'? 'active':'';?>"><i class="fa fa-info-circle"></i></a>     
         <?php
              echo '</div>';
       echo '</div>';
 echo '</div>';
 
 if(isset($_GET['route'])){
 require 'route/'.$_GET['route'].'.php';
 }
 else{
  require 'route/home.php';
 }

 ?>
 </div>
 </div>
<?php

require 'vendor_files/win_part/footer.php';
?>