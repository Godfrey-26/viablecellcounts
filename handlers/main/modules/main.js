//listing assurance from factory
async function getList()
{
    const assuranceListingNode = document.getElementById('assuranceNodeList');
    let listChild = '';
   //fetch the api
   const {list} = await import('./loaders.js'); 
   //extract the data from api
   list.forEach(element => {
    listChild += `<li class="list-group-item mb-2 text-start notification-listing-thumbs">
    
    <div class="notification-content">
    <span class="text-secondary fw-lighter ">Reference Number</span><span class="fs-5 ps-1 pe-2">${element.rand_id}</span> 
    <span class="text-secondary fw-lighter ">Production Barcode</span><span class="fs-5 ps-1 pe-2">${element.barcode}</span> 
    <span class="text-secondary fw-lighter ">Product type</span><span class="fs-5 ps-1 pe-2">${element.type}</span> 
    <span class="text-secondary fw-lighter ">Batch</span><span class="fs-5 ps-1 pe-2">${element.batch}</span>
    <span class="fs-5 ps-1 pe-2">
     ${element.ready !== 1 ? attachLink(element.rand_id) : ''}
    </span>
    </div>
    <div class="notification-icon"><i class="fs-5 fas fa-${element.ready !== 1? 'exclamation-circle':'check-circle'} text-${element.ready !== 1 ? 'warning' : 'success'}"></i> <span class="lead text-${element.ready !== 1 ? 'primary' : 'success'}">${element.ready !== 1 ? 'Product assurance request':'Product assurance done' }.</span> <span class="fs-6 ps-3 text-secondary">1 min ago</span></div>
    </li>`;
 });
 if(assuranceListingNode)assuranceListingNode.innerHTML = `<ul class="list-group">${listChild}</ul>`; 
}

function attachLink(value)
{
   return `<a href="index.php?route=calculate&ref=${value}" class="btn btn-outline-secondary border-0">
    <i class="fa fa-calculator"></i>
    </a>`;
}
//exporting the data to pdf

//invoke function
/**
 * display element formatted data
 */
getList();