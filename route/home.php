<style>
    .session img{
        height: 80px;
        width: 80px;
    }
</style>
<script src="handlers/events/listingpdfs.js"></script>
<div class="container mt-5 window-section">

    <div class="row p-3 py-5 mt-5">
        
        <div class="card p-3 ms-1 me-1 mb-3 col-sm-12 col-lg-4 shadow">
                <div class="card-header bg-white border-0  mb-2">
                    
                <h1 class="fs-5 sm-fs fw-bolder text-secondary"><i class="fa fa-user"></i>
                <?php
                  if(isset($_SESSION['admin_id']))
                   {
                    echo $_SESSION['admin'];
                   }
                   else
                   if(isset($_SESSION['id']))
                   {
                    echo $_SESSION['name'];
                   }
                   else
                   {
                    echo 'Session';
                   }
                  ?>
                </h1>
                  </div>
                  <div>
                 <p class="p-3">
                 <?php
                 
                 if(isset($_SESSION['admin_id']))
                 {
                    echo 'Manage users, change passwords, delete accounts.';
                 }
                 else{
                    echo 'Load session to have full access to features.';
                 }  
                 ?>
                 <?php
                   
                   if(isset($_SESSION['id']))
                   {
                  ?>
                  
                  <a href="vendor_files/includes/closesession.php" class="btn btn-outline-secondary mt-2 mx-1">Quit</a>
             
           
                  <?php
                   }else{
                      if(isset($_SESSION['admin_id']))
                      {
                  ?>
                      <a href="index.php?route=users" class="btn btn-outline-secondary mt-2 mx-1">Manage Users</a>
                 <?php
                      }
                      else
                      {
                    ?>
                      
                  <a href="index.php?route=session" class="btn btn-outline-secondary mt-2 mx-1">Start</a>
                  
                    <?php      
                      }
                  }
                  ?>
                </p>
            </div>
        </div>
       
        <div class="card bg-secondary p-3 ms-1 me-1 mb-3 col-sm-12 col-lg-6 shadow">
            
              
                    <?php
                       if(isset($_SESSION['admin_id']))
                       {

                              echo '<div class="card-header text-white bg-transparent border-0"><h1 class="fs-5 sm-fs fw-bolder">Seasonal data</h1></div>
                              <div class="card-body">
                              <div class="text-end">
                              <a href="index.php?route=gouping" class="col-3 btn btn-outline-secondary border-white text-white"> Open</a>
                              </div>
                              <p class="p-3 text-white">
                              Data on the seasonal production.
                              </p>
                              </div>
                              ';

                       }
                        else
                        {
                          echo ' <div class="card-header text-white bg-transparent border-0"><h1 class="fs-5 sm-fs fw-bolder "><i class="fa fa-calculator"></i> Serial Dilution Calculations</h1></div>
                                 <div class="text-end">
                                 <a href="index.php?route=calculations" class=" col-3 btn btn-outline-secondary border-white text-white">Start</a>
                                 </div>
                                 <p class="p-3 text-white">
                                   Serial dilution calculations for any calculations need.
                                 </p>';
                        }
                    ?>
               
                
                
                
        </div>
        
        
        <div class="card p-3 ms-1 me-1 mb-3 mt-2 col-sm-12 col-lg-3 shadow">
            
                <div class="card-header bg-secondary rounded-4">
                <h1 class="fs-5 p-2 sm-fs fw-bolder text-white"><i class="fa fa-database"></i> Open Data</h1>
                </div>
                 <div class="card-body">  
                 <p class="">
                    Open saved calculations 
                 </p>

                 <a href="index.php?route=data" class=" col-8 btn btn-outline-secondary mb-3">Open</a>
                 </div>

        </div>
        <?php
          if(isset($_SESSION['id'])){
            ?>
            <div class="card p-3 ms-1 me-1 mb-3 mt-2 col-sm-12 col-lg-3 shadow">
            
                <div class="card-header border-0 bg-white">
                <h1 class="fs-5 sm-fs fw-bolder"><i class="fa fa-check-circle"></i> Quality Assurance</h1>
                </div>
                 <div class="card-body">
                 <p class="">
                     All product assurance calculations.  
                 </p>
                 <div class="mb-3">
                 <a href="index.php?route=productioncalculations" class="col-8 btn btn-outline-secondary">Open</a>
                 <span class="fs-6 text-white p-3 text-end" id="n_counts"></span> 
                 </div>

                 </div>
                
        </div>
        <script src="handlers/main/modules/main.js"></script>
            <?php
          }
         ?>

        <?php
           if(!isset($_SESSION['id']))
           {       
        ?>
         <div class="card p-3 ms-1 me-1 mb-3 mt-2 col-sm-12 col-lg-3 shadow" >
               <div class="card-header border-0 bg-secondary rounded-4">
                <h1 class="fs-5 sm-fs fw-bolder p-2 text-white"><i class="fa fa-user-plus"></i> Create Session</h1>
               </div> 
                
                <div class="card-body">
                   <p class="">
                       Create session to have operational privileges on the system.
                     </p>
                   <a href="index.php?route=newsession" class=" col-8 btn btn-outline-secondary">Create Account</a> 
                </div>
                 
                      
                  
        </div>
        <?php
           }
        ?>
         <?php 
           if(!isset($_SESSION['id'])){

     
         ?>
        <div class="card p-3 ms-1 me-1 mb-3 mt-2 col-sm-12 col-lg-3 shadow" >
              <div class="card-header border-0 bg-secondary rounded-4">
                <h1 class="fs-5 sm-fs fw-bolder bg-secondary rounded-4 p-2 text-white"><i class="fa fa-user"></i> Administrator</h1>
              </div>  
                <div class="card-body">

                <?php
                   if(isset($_SESSION['admin_id'])){
                    ?>
                     <p class="p-3">
                        Click to log out of the administrative account back to the home window.
                   </p>
                 <a href="vendor/includes/closesession.php" class=" col-8 btn btn-outline-secondary">Log out</a>  
                    <?php
                   }else{
                  ?>
                  <p class="p-3">
                  Log in to set administrative privileges and control over the whole data of the system.
                   </p>
                 <a href="index.php?route=session&type=admin" class=" col-8 btn btn-outline-secondary">Log in</a>
                 <?php
                   }
                  ?>
             

                </div>
                    
        </div>
        <?php
          }
        ?>
    </div>

</div>