
<div class="container">
  <div class="p-3">
    <h2 class="text-secondary"><i class="fa fa-list"></i> Product assurance call list</h2>
    <!--  -->
    <div class="p-3">
      <div class="input-section">
        <!-- search box -->
         <div class="input-group mb-3">
           <input type="search" name="search" id="" class="form-control" placeholder="Search reference number">
           <button type="button" class="btn btn-outline-secondary"><i class="fa fa-search"></i></button>
         </div>
      </div>
    </div>
    <!-- List contents -->
    <div class="p-3" id="assuranceNodeList"></div>
    <!-- Pagination -->
    <div class="pages"></div>
    <!-- call to action -->
     <div class="p-3">
         <!-- buttons wrapper -->
          <div class="button-wrapper">
              <button id="exportToPDF" class="btn btn-outline-secondary">Export to PDF</button>
          </div>
     </div>
  </div>
</div>

<script src="handlers/main/modules/main.js"></script>
