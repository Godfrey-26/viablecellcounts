

<!--add user-->
<div class="item row" item="adduser">
      <div class="row justify-content-center ps-5 mt-5">

        
        <div class="col-6 row mx-5 px-3 py-4 bg-white rounded shadow">
        <div class="fs-3 fw-bold text-start col-5 p-5 px-3 py-2"><i class="text-secondary fs-1 fa fa-user"></i> <span class="bg-secondary p-2 py-1 rounded-4 text-white">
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
        </span>
        </div>
        <form class="d-flex flex-column justify-contents-center p-3 px-4 py-5 " action="vendor_files/includes/opensession.php" method="POST">
           
	    	<input id="username" class="form-control mb-3 border-0 border-2 border-bottom" type="text" name="username" placeholder="Username" required>
	      
	      
           
	    	<input id="password" class="form-control mb-3 border-0 border-2 border-bottom" type="password" name="password" placeholder="Password" required>
	   
         
	    	
           <button class=" btn btn-outline-secondary submit col-6 mt-3" id="log" name="<?php 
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
           
           <div class="response col-12 fs-6" id="response">
              <?php
                 if(isset($_GET['error']))
                 {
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
                 }
              ?>
           </div>
          </form>
        </div>
      </div>
    </div>
