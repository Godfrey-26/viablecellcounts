<?php

$showtable ='';
$page_num = ''; 
if(isset($_GET['page_num']))
{
   $page_num = $_GET['page_num'];
}
else
{
   $page_num = 1;
}


?>
<script type="module" src="handlers/events/search.js"></script>
<script src="handlers/events/openView.js"></script>
<script src="handlers/events/diags.js"></script>
<script src="handlers/control-mod/diagControl.js"></script>
<script src="handlers/events/printing.js"></script>
<div class="container">
   <div class="ps-1 py-1 row" id = "pageheading" >
    
            <span class="display-6 fw-bold col-7 bg-success text-white ms-3 "><i class="fa fa-database px-3"></i> Results</span>
            <div class="col-4">
            <div class="input-group">
               <input type="text" class=" form-control p-2 ps-4 py-2 fs-4 border-0 border-bottom bg-transparent rounded-0" name="search" id="inputtext" aria-describedby="button-addon2" placeholder="Search batch number or strain">
               <button class="btn btn-white border-bottom rounded-0" type="button" id="search"><i class="fa fa-search"></i></button>
            </div>
            </div>
  </div>  
   <div class="ps-1 p-0 row">
               <?php

               $output ='';
              
               
                $data = new \Bgs\Vcc\classes\loaddata\Data();
                $data->setPage_Num($page_num);
                if(isset($_SESSION['id']))
                {
                  $data->setUser($_SESSION['id']);
                

                if($data->getUserData() != false)
                {
                  
                  foreach( $data->getUserData() as $batch => $batch_data)
                  {
                     
                       foreach($batch_data as $key => $value)
                       {
                        
                          $output .= '
                          <tr >
                          <td id="checks"><input type="checkbox" name="" id=""></td>
                          <td class="text-center">'.$value['batch'].'</td>
                          <td class="text-center">'.$value['flask'].'</td>
                          <td class="text-center">'.$value['strain'].'</td>
                          <td class="text-center">'.$value['viable_count'].'</td>
                          <td class="text-center">'.status($value['b_status']).'</td>
                          <td class="text-center" id="btns"><a href="#" class="ms-1 fs-6 px-3 view text-secondary" batch ="'.$value['batch'].'" onclick="view(event)"><i class="px-1 fa fa-eye"></i>View </a><a href="#" class="ms-1 fs-6 px-3 text-warning" batch ="'.$value['batch'].'" onclick="delete_Item(event)"><i class="px-1 fa fa-trash"></i>Delete</a></td>
                          </tr>
                          ';
                        
                      
                       }
                  }
                  $showtable = ' <table class="table table-striped-columns" id="tb">
                  <thead class="thead-dark">
                  
                  '.addCols().'<th class="text-center fw-bold">Batch</th><th class="text-center fw-bold">Flask</th><th class="text-center fw-bold">Strain</th><th class="text-center fw-bold">Average viable cell counts</th><th class="text-center fw-bold">Decision</th>'.addCols().'
                  </thead>
                  <tbody class="rows bg-white">
                  '.$output.'  
                  </tbody>
                  </table>';
                       
                }
                else{
                    $showtable = '<div class="mt-5 p-3 row align-items-center justify-content-center">
                    <span class="fs-2 mt-5 my-5 mb-5 px-3 py-5 col-12 text-secondary opacity-50 text-center">No record found.</span>
                    </div>';
                }
                }
                else if(!isset($_SESSION['id']) || isset($_SESSION['admin']))
                {
                  
  
                  if($data->getData() != false)
                  {
                    
                    foreach( $data->getData() as $batch => $batch_data)
                    {
                       
                         foreach($batch_data as $key => $value)
                         {
                          
                            $output .= '
                            <tr>
                            <td class="text-center">'.$value['batch'].'</td>
                            <td class="text-center">'.$value['flask'].'</td>
                            <td class="text-center">'.$value['strain'].'</td>
                            <td class="text-center">'.$value['viable_count'].'</td>
                            <td class="text-center">'.status($value['b_status']).'</td>
                            <td class="text-center" id="btns"><a href="#" class="ms-1 fs-6 px-3 view text-secondary" batch ="'.$value['batch'].'" onclick="view(event)"><i class="px-1 fa fa-eye"></i>View</a>'.admin_delete_fxn($value['batch']).'</td>
                            </tr>
                            ';
                          
                        
                         }
                    }   
                    
                    
                    
                    $showtable = ' <table class="table table-striped-columns" id="tb">
                    <thead class="thead-dark">
                    
                    '.addCols().'<th class="text-center fw-bold">Batch</th><th class="text-center fw-bold">Flask</th><th class="text-center fw-bold">Strain</th><th class="text-center fw-bold">Average viable cell counts</th><th class="text-center fw-bold">Decision</th>'.addCols().'
                    </thead>
                    <tbody class="rows bg-white">
                    '.$output.'  
                    </tbody>
                    </table>';
                 }else{
                  $showtable = '<div class="mt-5 p-3 row align-items-center justify-content-center">
                  <span class="fs-2 mt-5 my-5 mb-5 px-3 py-5 col-12 text-secondary text-center opacity-50">No record found.</span>
                  </div>';
                 }
                 
                }
               
                
                

                
               
                function addCols()
                {
                  if(isset($_SESSION['id']))
                       return '<th class="empty"></th>';
                }
         
                function admin_delete_fxn($value)
                    {
                     if(isset($_SESSION['admin_id'])){
                      return '<a href="#" class="ms-1 fs-6 px-3 text-warning" batch ="'.$value.'" onclick="delete_Item(event)"><i class="px-1 fa fa-trash"></i>Delete</a>'; 
                     }
                     else
                     {
                      return;
                     }
                    } 
                
               ?>
       <div class="table_layout col-12" id="table_display">
       
                <?php echo $showtable; ?>
            
       </div>
      <div class="page_bottom ms-4 pt-2 border-top row align-items-center justify-content-start" id="page_bottom">
        <?php
           if(isset($_SESSION['id']))
           {
            if((int)$data->counts() > 0){
        ?>
        <!-- <button class="btn btn-outline-secondary col-2 mx-2" id="selectAll">Select All</button>
        <button class="btn btn-outline-secondary col-2 mx-2" id="mass_delete">Delete</button> -->
        <?php
            }
           }
           if((int)$data->counts() > 0 || (int)$data->getCount() > 0){
        ?>
        <button class="btn btn-outline-secondary col-2 mx-2" id="print">Print</button>
        <?php
           }
        ?>
        <div class="ps-5 row col-4">

            <div id="paging">
               <?php 
               if(isset($_SESSION['id'])){
                $no = $page_num + 1;
                     if($page_num > 1 && (int)$page_num < (int)$data->counts()){
                 ?>
                <a class="btn btn-outline-secondary" onclick="window.history.back()">Prev</a>
                
                <?php 
                  echo '<a href="index.php?route=data&page_num='.$no.'" class="btn btn-outline-secondary">Next</a>';
                }
                else if((int)$page_num === (int)$data->counts())
                {
                  echo '<a class="btn btn-outline-secondary" onclick="window.history.back()">Prev</a>';
                }
                 else
                {
                  
                 
                     	if((int)$page_num < (int)$data->counts() )
                      {  
               
                 echo '<a href="index.php?route=data&page_num='.$no.'" class="btn btn-outline-secondary">Next</a>';
             
                      }
                 }
                 if((int)$data->counts() > 0){
                ?>
                Page <span class="px-1" id="page"><?php echo $page_num; ?></span> of <span class="px-1" id="total"><?php echo $data->counts();?></span></div>
                 <?php
                 }
                   }else{
                    $no = $page_num + 1;
                     if($page_num > 1 && (int)$page_num < (int)$data->getCount()){
                 ?>
                <a class="btn btn-outline-secondary" onclick="window.history.back()">Prev</a>
                
                <?php 
                  echo '<a href="index.php?route=data&page_num='.$no.'" class="btn btn-outline-secondary">Next</a>';
                }
                else if((int)$page_num === (int)$data->getCount())
                {
                  echo '<a class="btn btn-outline-secondary" onclick="window.history.back()">Prev</a>';
                }
                 else
                {
                  
                 
                     	if((int)$page_num < (int)$data->getCount() )
                      {  
               
                 echo '<a href="index.php?route=data&page_num='.$no.'" class="btn btn-outline-secondary">Next</a>';
             
                      }
                 }
                 if((int)$data->getCount() > 0){
                ?>
                Page <span class="px-1" id="page"><?php echo $page_num; ?></span> of <span class="px-1" id="total"><?php echo $data->getCount();?></span></div>
                 <?php
                 }
                   }
                 ?>
           </div>

      </div>
    </div>
    
  <?php
  function status($state)
  {
       if($state !== 0)
       {
        return 'Release';
       }
       else{
        return 'Repeat';
       }
  }
  ?>  


   
</div>
<div class="d-none row bg-white rounded p-5 px-5 py-5 w-50 shadow" id="viewpanel">
      
       <div class="lead border-0 border-bottom py-2 col-12 row justify-content-end">
       <span class="fw-bold col-12 fs-2 text-secondary col-10">Summary</span><span class="p-0 px-2 fs-3 bg-danger col-2 text-white text-center close" id="close" panel="viewpanel" onclick="on_Close(event)"><i class="fa fa-close" panel="viewpanel" onclick="on_Close(event)"></i></span>
       </div>

       <div class="px-5 py-5 col-12" id="view"></div> 

</div>
<div class="d-none row bg-white rounded p-5 px-5 py-5 w-50 shadow" id="confirmpanel">
      
       <div class="lead border-0 border-bottom py-2 col-12 row align-items-center justify-content-end">
       <span class="fw-bold col-12 fs-2 text-secondary col-10">Confirm Action</span><span class="p-0 px-2 fs-3 bg-danger col-2 text-white text-center close" id="close" panel="confirmpanel" onclick="on_Close(event)"><i class="fa fa-close" panel="confirmpanel" onclick="on_Close(event)"></i></span>
       </div>
      
       <div class="px-5 py-5 col-12">
         <p class="fs-4" id="message"></p>
         Are you sure you want to delete ?
       </div> 
       <input id="batch_key" type="hidden" name="" value="">
       <div class="px-5 py-5 col-12 row justify-content-even">
         <button class="btn btn-outline-secondary col-3" onclick="confirm_Ok_delete(event)">Ok</button><button class="btn btn-outline-secondary col-3 ms-2" onclick="cancel(event)">Cancel</button>
       </div> 

</div>
<div class="bg-dark opacity-50 d-none" id="cover"></div>
<!--  -->