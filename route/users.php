<?php




if(isset($_SESSION['admin_id']))
{

    $users = new \Bgs\Vcc\classes\users\LoadUsers();
   
?>
<script type="module" src="handlers/events/manageaccount.js"></script>
<div class="container">
<div class="ps-1 py-1 row" id = "pageheading" >
    
    <span class="display-6 fw-bold col-8 bg-secondary text-white"><i class="fa fa-users px-3"></i> Users</span>
    <div class="col-4">
    <div class="input-group">
       <input type="text" class=" form-control p-2 ps-4 py-2 fs-4 border-0 border-bottom bg-transparent rounded-0" name="search" id="inputtext" aria-describedby="button-addon2" placeholder="Search by username or name">
       <button class="btn btn-white border-bottom rounded-0" type="button" id="search"><i class="fa fa-search"></i></button>
    </div>
    </div>
</div>  
<div class="ps-1 p-0 row">
    <?php
     
     $output = '';
     if($users->list_users() !== false)
     {
        $user = $users->list_users();
        for($i = 0; $i < count($user); $i++)
        {
            $output .= '<div class="border p-2 px-3 bg-white row align-items-center">
                               <div class="mx-2 col-6 row">
                               <span class="col-12 d-flex align-items-center">
                               <i class=" fs-3 fa fa-user-circle text-secondary"></i>
                               <span class="col-8 px-3 fs-2">'.$user[$i]['name'].'</span>
                               </span>
                               
                               <span class="col-12 text-secondary">'.$user[$i]['username'].'</span>
                               </div>
                               <div class="mx-2 col-5">
                               <a href="index.php?route=user&u='.$user[$i]['user_id'].'" class="btn btn-primary"><i class="fa fa-eye"></i>View user</a>
                               <a href="" class="btn btn-outline-secondary manageAcc" data="'.$user[$i]['user_id'].'" fxn="'.a_status($user[$i]['a_status']).'" id="">'.readable($user[$i]['a_status']).'</a>
                               <a href="" class="btn btn-outline-danger deleteuser" data="'.$user[$i]['user_id'].'" id=""><i class="fa fa-trash"></i>Delete</a>
                               </div>
                        </div>';
        }

     }
     else
     {
        $output = 'No users found.';
     }
    ?>
    <div class="container">
        <?php echo $output;?>
    </div>
</div>
</div>
<?php
}

function a_status($bool)
{
    if((int) $bool ===  1)
    {
       return 'suspend';
      
    }
    else
    {
        return 'resume'; 
    }
}

function readable($bool)
{
    if((int) $bool ===  1)
    {
       return '<i class="fa fa-cancel"></i>Suspend';
      
    }
    else
    {
        return 'Activate'; 
    }
}
?>