<script type="module" src="handlers/events/capture.js"></script> 
<script type="module" src="handlers/events/calculations.js"></script>
<script src="handlers/events/diags.js"></script>
<script src="handlers/control-mod/diagControl.js"></script>

<div class="container">

 <div class="">
    <div class="row align-items-center justify-content-center">
    <div class="row center-panel ">
    <div class="col-4 bg-white mt-1">
        <div class="p-5 px-3">
        <div class="fs-5 fw-bold text-start">Batch Calculations</div>
           <form class="row align-items-center justify-content-center" id="capture">
                <div class="input1 col-12 d-flex flex-column my-3">
                <input class="mt-2 form-control" type="text" name="" id="batch" placeholder="batch">
                <input class="mt-2 form-control" type="text" name="" id="flask" placeholder="flask">
                <input class="mt-2 form-control"  type="text" name="" id="strain" placeholder="strain">
                </div> 

                <div class="input2 col-12 d-flex flex-column my-3">
                <input class="mt-2 form-control"  type="text" name="" id="dilution" placeholder="Dilution index">
                <p class="p-1" style="font-size: .95rem">Enter dilution index as -6 or -7 only correspondingly.</p>
                <input class="mt-2 form-control"  type="text" name="" id="label" placeholder="Label">
                <p class="p-1" style="font-size: .95rem">Enter dilution as A or B only.</p>
                </div>

                <div class="input3 col-12 d-flex flex-column my-3">
                <input class="mt-2 form-control"  type="text" name="" id="counts" placeholder="Enter colony counts">
                <p class="p-1" style="font-size: .95rem">Enter colony counts separated with a coma.</p>

                <button class="mt-2 btn btn-outline-secondary" id="next">Next</button>
                </div>
                


           </form>
        </div>
    </div>
    <div class="col-8">
            <div class="fs-5 fw-bold text-start">Preview</div>
            <div class="output border">
               
                <div class="container-fluid h100 " name="" id="view" >
                      
                </div>

            </div>
           <div class="action p-3 d-flex flex-row">
           <a href="#"class="fs-5 p-4 text-secondary" id="clear"><i class="fa fa-eraser"></i> Clear</a>
            <a href="#"class="fs-5 p-4 text-secondary" id="calc"><i class="fa fa-calculator"></i> Calculate</a>
            <?php
              if(isset($_SESSION['id'])){
             ?>
            <a href="#" class="fs-5 p-4 text-secondary d-none" id="save"><i class="fa fa-save"></i> Save</a>
            <?php
              }
            ?>
           </div>
        </div>
        <!-- Panels -->
        <div class="d-none row bg-white rounded p-5 px-5 py-5 w-50 shadow" id="errorpanel">
      
       <div class="lead border-0 border-bottom py-2 col-12 row justify-content-end">
       <span class="fw-bold col-12 fs-2 text-secondary col-10">Error</span>
       </div>

       <div class="px-5 py-5 col-12" id="message"></div> 

       <div class="px-5 py-5 col-12 row justify-content-even">
         <button class="btn btn-outline-secondary col-3" panel="errorpanel" onclick="on_Close(event)">Ok</button>
       </div> 

       </div>

        <div class="d-none row bg-white rounded p-5 px-5 py-5 w-50 shadow" id="savepanel">
      
       <div class="px-5 py-5 col-12 row align-items-center justify-content-center">
               <div class="spinner-border col-4" style="width: 5rem; height: 5rem;"  role="status">
                <span class="visually-hidden">Loading...</span>
               </div>
               <span class="text-secondary display-1 lead col-4">Saving</span>
       </div> 
       <div class="bg-dark opacity-50 d-none" id="cover"></div>

</div>
</div>
</div>
    </div>
 </div>

</div>
