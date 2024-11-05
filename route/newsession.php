<script type ="module" src="handlers/events/register.js"></script>
<div class="item row" item="adduser">
      <div class="row justify-content-center ps-5 mt-5">

        
        <div class="col-6 row mx-5 px-3 py-4 bg-white">
        <div class="fs-3 fw-bold text-start col-12 p-5 px-3 py-2"><i class="text-secondary fs-1 fa fa-user-plus"></i> <span class="rounded-5 px-3 border border-secondary bg-secondary text-white fs-5">Create session</span></div>
       <div class="row justify-content-center align-items-center border-top p-3">
       <form class="col-7 d-flex flex-column justify-contents-center p-3 py-5">
           
           <input id="names" class="form-control  mt-3 mb-3" type="text" name="name" placeholder="Name(s)" required>
               
            
           <input id="username" class="form-control mt-3 mb-3" type="text" name="username" placeholder="Username" required>
           
              
           <input id="password" class="form-control mt-3 mb-3" type="password" name="password" placeholder="Password" required>
        
   
              <button class=" btn btn-outline-secondary fs-6 submit col-6 mt-3" id="register">Create</button>
              
              <div class="response col-12 fs-6" id="response">
   
              </div>
             </form>
   
       </div>
                </div>
      </div>
    </div>
    