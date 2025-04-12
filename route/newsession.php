<script type ="module" src="handlers/events/register.js"></script> 
<div class="container mt-5 my-5">
  <div class="p-3">
    <div class="row align-items-center justify-content-center my-5">
      <form action="" class="card col-lg-4 my-4 p-3 pb-4">
        <div class="card-header bg-transparent mt-3 border-0">
          <h1 class="p-2 py-1 text-success fs-4">
          <i class="fs-1 fa fa-user-plus"></i> Create Session
          </h1>
        </div>
        <div class="card-body p-4">
               <input id="names" class="form-control  mt-3 mb-3" type="text" name="name" placeholder="Name(s)" required>
               
            
               <input id="username" class="form-control mt-3 mb-3" type="text" name="username" placeholder="Username" required>
               
                  
               <input id="password" class="form-control mt-3 mb-3" type="password" name="password" placeholder="Password" required>

               <div class="response col-12 fs-6" id="response"></div>
        </div>
        <div class="card-footer bg-transparent border-0 p-4">
        <button class=" btn btn-outline-success fs-6 submit col-12 mt-3" id="register">Create</button>   
        </div>
      </form>
    </div>
  </div>
</div>
