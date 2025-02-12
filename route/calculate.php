<div class="container">
    <div class="center-object mt-5">

        <div class="row align-items-center justify-content-center">
        <div class="card border-0 shadow mb-3 my-3 col-lg-4">
            <div class="card-header bg-white">
                <h4>Viable Cell Calculation</h4>
            </div>
            <div class="card-text">Batch calculations for reference <?php echo $_GET['ref']?> to assess the product assurance.</div>
            <input id="reference" type="hidden" value="<?php echo htmlspecialchars($_GET['ref'])?>">
            <div class="card-body tab current">
                <p class="card-text lead">
                    Enter the numerical values for dilution at <span class="label">-6A</span>
                </p>
                <div class="input p-3 my-5 ">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                </div>
                 <div class="feedback" id="feedback"></div>
            </div>
            <div class="card-body tab">
                <p class="card-text lead">
                    Enter the numerical values for dilution at <span class="label">-6B</span>
                </p>
                <div class="input p-3 my-5 ">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                </div>
               
            </div>
            <div class="card-body tab">
                <p class="card-text lead">
                    Enter the numerical values for dilution at <span class="label">-7A</span>
                </p>
                <div class="input p-3 my-5 ">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                </div>
                 <div class="feedback" id="feedback"></div>
            </div>
            <div class="card-body tab">
                <p class="card-text lead">
                    Enter the numerical values for dilution at <span class="label">-7B</span>
                </p>
                <div class="input p-3 my-5 ">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                    <input type="text" class="form-control mb-3">
                </div>
                 <div class="feedback" id="feedback"></div>
            </div>
            <div class="card-body tab">
                <p class="card-text lead">
                    Confirm colony counts before submission for <?php echo $_GET['ref']?>
                </p>
                <div class="input p-3 my-5 ">
                    <div id="conf_values" class="conf-values row align-items-center justify-content-center">

                    </div>
                </div>
                 <div class="feedback" id="feedback"></div>
            </div>
            <div class="action card-footer bg-white row">
                    <div class="col-6 text-start"><button class="btn btn-outline-secondary" id="prev" disabled>Previous</button></div>
                    <div class="col-6 text-end"><button class="btn btn-outline-secondary" id="next">Next</button></div>
            </div>
        </div>
        </div>
        
    </div>
</div>
<style>
    .tab:not(.current){
        display: none;
    }
    .invalid{
        border: 1px solid rgba(111, 53, 46, 0.5);
        box-shadow: 0 0 2px rgba(111, 53, 46, 0.5);
    }
</style>
<script src="handlers/main/modules/events/event.js"></script>