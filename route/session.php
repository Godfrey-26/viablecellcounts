
<!-- login form -->
 <div class="container mt-5 my-5">
  <div class="p-3">
    <div class="row align-items-center justify-content-center my-5">
        <form class="card col-lg-4 my-4 p-3 pb-4" action="vendor_files/includes/opensession.php" method="post">
             <div class="card-header bg-transparent mt-3 border-0">
                  <h1 class="p-2 py-1 text-success fs-4">
                      <i class="fs-1 fa fa-user"></i> 
                        <?php 
                          if(isset($_GET['type']))
                          {
                              if($_GET['type'] === 'admin')
                              {
                                echo 'Admin';
                              }
                          }
                          else
                          {
                              echo 'Load session';
                          }
                        ?>
                  </h1>        
             </div>
             <div class="card-body p-4">
                <input id="username" class="form-control mb-3" type="text" name="username" placeholder="Username" required>
	      
	    	        <input id="password" class="form-control mb-3" type="password" name="password" placeholder="Password" required>

              <?php
                 if(isset($_GET['error']))
                 {
                  ?>
              <div class="response alert alert-danger" id="response">
                
                 <?php

                  switch($_GET['error'])
                  {
                    case 'authfailed':
                      echo 'User not authenticated. Check with administrator for permission.';
                      break;
                      case 'passfailed':
                        echo 'Password or Username not valid.';
                         break;
                         default:
                         echo 'User not found.';
                  }
               ?>
               </div>
               <?php
                 }
              ?>
            

             </div>
             <div class="card-footer p-4 border-0 bg-transparent">
               <button class="mb-3 btn btn-outline-secondary submit col-12 mt-3" id="log" name="<?php 
           if(isset($_GET['type']))
             {
                if($_GET['type'] === 'admin')
                {
                  echo $_GET['type'];
                }
             }
             else
             {
                echo 'open';
             } ?>">
             <?php 
             if(isset($_GET['type']))
             {
                if($_GET['type'] === 'admin')
                {
                  echo 'Log in';
                }
             }
             else
             {
                 echo 'Load session';
             }
              ?>
           </button>
             </div>
        </form>
    </div>
  </div>
 </div>
