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


?>
<!-- Top section bar -->
<div class="app-name-bar border p-3">
  <h1 class="display-1 fw-bold fs-4 text-success">VCC</h1>
</div>  
<?php
  /**
   * opens the set window on route
   */
  if($_GET['route'] == 'session' || $_GET['route'] == 'newsession'){
  }else{
?>  
  
  <!-- navigation panel -->
<div class="position-fixed top" id="sidepanel" style="z-index: 20;">
     <ul class="list-group border-0 rounded-0 shadow">
      <!-- #Home -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'home' ? 'active' : '';?>"><a href="index.php?route=home" class="text-secondary"><i class="fa fa-home"></i></a></li>
      <?php
       if(isset($_SESSION['id'])){
      ?>
      
      <!-- #Calculator -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'calculations' ? 'active' : '';?>"><a href="index.php?route=calculations" class="text-secondary"><i class="fa fa-calculator"></i></a></li>
      <!-- #Database -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'data' ? 'active' : '';?>"><a href="index.php?route=data" class="text-secondary"><i class="fa fa-database"></i></a></li>
      <!-- #Files and pdfs -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'pdffiles' ? 'active' : '';?>"><a href="index.php?route=pdffiles" class="text-secondary"><i class="fa fa-file"></i></a></li>
      <!-- #Create account -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'newsession' ? 'active' : '';?>"><a href="index.php?route=newsession" class="text-secondary"><i class="fa fa-user-plus"></i></a></li>
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'newsession' ? 'active' : '';?>"><a href="index.php?route=session&type=admin" class="text-secondary"><i class="fa fa-crown"></i></a></li>

      <?php
      }else{
        ?>
        <!-- #Home -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'users' ? 'active' : '';?>"><a href="index.php?route=users" class="text-secondary"><i class="fa fa-users"></i></a></li>
        <?php
      }
      ?>
      <!-- #Sign in and sign out-->
        <?php
        if(isset($_SESSION['id']) || isset($_SESSION['id'])){ 
        ?>
        <li class="list-group-item border-0 border-bottom text-center"><a href="closeSession.php" class="text-secondary"><i class="fa fa-sign-out"></i></a></li> 
        <?php
        }else{
          ?>
        <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'session' ? 'active' : '';?>"><a href="index.php?route=session" class="text-secondary"><i class="fa fa-sign-in"></i></a></li>
        <?php 
        }
        ?>
      <!-- #App about -->
      <li class="list-group-item border-0 border-bottom text-center <?php echo $_GET['route'] == 'about' ? 'active' : '';?>"><a href="index.php?route=about" class="text-secondary"><i class="fa fa-info-circle"></i></a></li>
     </ul>
   
</div>
<?php
  }
  ?>
<div class="container-fluid">

 <?php 
 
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