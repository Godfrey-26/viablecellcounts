<style>
    .session img{
        height: 80px;
        width: 80px;
    }
</style>
<script src="handlers/events/listingpdfs.js"></script>
<div class="container">

    <div class="row">
       
        <div class="session col-5">
            <div class="container shadow bg-white rounded p-3 px-3 py-5 mt-5 border">
                <div class="px-3 py-3 row align-items-center">
                    
                <h1 class="fs-4 fw-bolder col-8 text-secondary"><i class="fa fa-user"></i>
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
                <div class="col-4 px-3">
                    <?php
                   
                     if(isset($_SESSION['id']))
                     {
                    ?>
                    
                    <a href="vendor_files/includes/closesession.php" class="btn btn-outline-secondary col-12 mx-1">Quit Session</a>
               
             
                    <?php
                     }else{
                        if(isset($_SESSION['admin_id']))
                        {
                    ?>
                        <a href="index.php?route=users" class="btn btn-outline-secondary col-12 mx-1">Manage Users</a>
                   <?php
                        }
                        else
                        {
                      ?>
                        
                    <a href="index.php?route=session" class="btn btn-outline-secondary col-12 mx-1">Start</a>
                    
                      <?php      
                        }
                    }
                    ?>
                </div>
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
                </p>

                 
                </div>
            </div>
        </div>
       
        <div class="session col-7">
            <div class="container shadow bg-secondary text-white rounded p-3 px-3 py-5 mt-5 border">
                <div class="px-3 py-3 row align-items-center">
                    <?php
                       if(isset($_SESSION['admin_id']))
                       {

                              echo ' <h1 class="fs-4 fw-bolder col-8">Seasonal data</h1>
                              <a href="index.php?route=gouping" class=" col-3 btn btn-outline-secondary border-white text-white"> Open</a>
                              <p class="p-3">
                              Data on the seasonal production.
                              </p>';

                       }
                        else
                        {
                          echo ' <h1 class="fs-4 fw-bolder col-8"><i class="fa fa-calculator"></i> Serial Dilution Calculations</h1>
                                 <a href="index.php?route=calculations" class=" col-3 btn btn-outline-secondary border-white text-white">Start</a>
                                 <p class="p-3">
                                   Serial dilution calculations for any calculations need.
                                 </p>';
                        }
                    ?>
               
                
                </div>
                
            </div>
        </div>
        
        
        <div class="session col-4">
            <div class="container shadow bg-white rounded p-3 px-3 py-5 mt-5 border" style="height: 300px;">
                <div class="px-3 py-3 row align-items-center mb-3">
                <h1 class="fs-4 fw-bolder col-8 bg-secondary rounded-4 p-2 text-white"><i class="fa fa-database"></i> Open Data</h1>
                
                 <p class="p-3">
                    Shows the saved data on calculations, categorization of data and searches. 
                 </p>

                 <a href="index.php?route=data" class=" col-3 btn btn-outline-secondary mb-3">Open</a>

                </div>
                
            </div>
        </div>
        <?php
          if(isset($_SESSION['id'])){
            ?>
            <div class="session col-4">
            <div class="container shadow bg-white rounded p-3 px-3 py-5 mt-5 border" style="height:300px;">
                <div class="px-3 py-3 row align-items-center mb-3" >
                <h1 class="fs-4 fw-bolder col-8 bg-secondary rounded-4 p-2 text-white"><i class="fa fa-check-circle"></i> Quality Assurance</h1>
                
                 <p class="p-3">
                     Shows the factory product assurance notifications. All calculations for batches to be calcuated for product assurance.  
                 </p>

                  <a href="index.php?route=productioncalculations" class=" col-3 btn btn-outline-secondary mb-3">Open</a>

                </div>
                
            </div>
        </div>
            <?php
          }
         ?>

        <?php
           if(!isset($_SESSION['id']))
           {       
        ?>
         <div class="session col-4" >
            <div class="container shadow bg-white rounded p-3 px-3 py-5 mt-5 border">
                <div class="px-3 py-3 row align-items-center">
                <h1 class="fs-4 fw-bolder col-8 bg-secondary rounded-4 p-2 text-white"><i class="fa fa-user-plus"></i> Create Session</h1>
                
                
                 
                     <p class="p-3">
                       Create session to have operational privileges on the system.
                     </p>
                   <a href="index.php?route=newsession" class=" col-5 btn btn-outline-secondary">Create Account</a>  
                    
                  
                </div>
                
            </div>
        </div>
        <?php
           }
        ?>
         <?php 
           if(!isset($_SESSION['id'])){

     
         ?>
        <div class="session col-4" >
            <div class="container shadow bg-white rounded p-3 px-3 py-5 mt-5 border">
                <div class="px-3 py-3 row align-items-center">
                <h1 class="fs-4 fw-bolder col-8 bg-secondary rounded-4 p-2 text-white"><i class="fa fa-user"></i> Administrator</h1>
                
                
                 <?php
                   if(isset($_SESSION['admin_id'])){
                    ?>
                     <p class="p-3">
                        Click to log out of the administrative account back to the home window.
                   </p>
                 <a href="vendor/includes/closesession.php" class=" col-3 btn btn-outline-secondary">Log out</a>  
                    <?php
                   }else{
                  ?>
                  <p class="p-3">
                  Log in to set administrative privileges and control over the whole data of the system.
                   </p>
                 <a href="index.php?route=session&type=admin" class=" col-3 btn btn-outline-secondary">Log in</a>
                 <?php
                   }
                  ?>
                </div>
                
            </div>
        </div>
        <?php
          }
        ?>
    </div>

</div>