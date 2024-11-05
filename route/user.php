<?php

$user = new Bgs\Vcc\classes\users\User();
$u = '';
if(isset($_GET['u']))
{

    $user->setId($_GET['u']);
    $u = $user->getUser();
    

}
else if(isset($_SESSION['id'])){
    $user->setId($_SESSION['id']);
    $u = $user->getUser();
}
?>
<script type="module" src="handlers/events/resets.js"></script>

<div class="container">
<div class="ps-1 py-1 row" id = "pageheading">
<span class="display-6 fw-bold col-12"><i class="fa fa-user px-3"></i> Account</span>
</div>
<div class="row ps-1 bg-white">
    <div class="col-12">
        <div class="row">
            <h1 class="mx-3 lead fs-4 mt-2">Detail</h1>
            <div class=" col-8 row align-items-center m-3">
             <div class=" col-4 d-flex flex-column p-3 m-3">
             <span class="fs-5 lead text-secondary col-12">Name</span>
             <span class="fs-5 lead text-secondary col-12">Username</span>
             <span class="fs-5 lead text-secondary col-12">Account type</span>
             <span class="fs-5 lead text-secondary col-12">Account Status</span>

             </div>
             <div class=" col-6 d-flex flex-column justify-content-start">
             <span class="fs-5  col-12"><?php echo $u['user']['name']?></span>
             <span class="fs-5  col-12"><?php echo $u['user']['username']?></span>
             <span class="fs-5  col-12"><?php if(isset($_SESSION['admin_id']) || isset($_SESSION['id']) ){ echo 'Ordinary';}?></span>
             <span class="fs-5  col-12"><?php echo $u['user']['a_status'] === 0? '<span class="text-white rounded-3 px-3 bg-danger fw-bold ">Suspended</span>': '<span class="text-white rounded-3 px-3 bg-success">Activated</span>';?></span>

             </div>   
             <?php
                  if(isset($_SESSION['admin_id'])){
                    ?>
                      <h5 class="mx-3 lead col-12">User Password Reset</h5>
             <div class="col-12 px-5 d-flex flex-column">
                <p classs="p-3">
                    Reset of password for account recovery. Click the button reset to allow the user change password incase of the forgot password.
                </p>
                <button class="btn btn-primary col-4" data="<?php echo $u['user']['user_id'];?>" id="pass_reset">Reset Password</button>
                <span class="fs-5" id="code"></span>
             </div>
            </div>
                    <?php
                  }else{
                             
              ?>
             
             <h5 class="mx-3 lead col-12">Change Password</h5>
             <div class="col-12 px-5 d-flex flex-column">
                <div class="row">
                    <div class="col-4 py-2">
                    <input class="form-control" type="password" name="new" id="newpassword" placeholder="Enter new password"> 
                    </div>
                    <div class="col-4 py-2">
                    <input class="form-control" type="password" name="confirm" id="password" placeholder="Confirm password">
                    </div>
                </div>
                <button class="btn btn-primary col-4" data="<?php echo $u['user']['user_id'];?>" id="change">Change Password</button>
                <span class="fs-5" id="code"></span>
             </div>
            </div>
            <?php
                  }
                  ?>
            <h1 class="mx-3 lead fs-4">Account Activity</h1>

        </div>
    </div>
</div>
</div>