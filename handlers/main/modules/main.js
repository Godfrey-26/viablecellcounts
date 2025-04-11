//listing assurance from factory
async function getList()
{
    const assuranceListingNode = document.getElementById('assuranceNodeList');
    const count = document.getElementById('n_counts');
    let listChild = '';
    notificationCount = 0;
   //fetch the api
   const {list} = await import('./loaders.js'); 
   console.log(list);
   //extract the data from api
   list.forEach((element, i )=> {
    listChild += `<li class="list-group-item mb-1 text-start notification-listing-thumbs rounded">
    
    <div class="notification-content row align-items-start p-2">
    <span class="text-secondary fw-lighter col-lg-2">Reference <span class="fs-5 fw-medium ps-1 pe-2">${element.rand_id}</span></span> 
    <span class="text-secondary fw-lighter col-lg-3">Barcode <span class="fs-5 fw-medium ps-1 pe-2">${element.barcode}</span></span> 
    <span class="text-secondary fw-lighter col-lg-2">Type <span class="fs-5 fw-medium ps-1 pe-2">${element.type}</span></span> 
    <span class="text-secondary fw-lighter col-lg-3">Batch <span class="fs-5 fw-medium ps-1 pe-2">${element.batch}</span></span>
    <span class="fs-5 col-lg-2 ps-1 pe-2">
     ${element.ready !== 1 ? attachLink(element.rand_id) : ''}
    </span>
    </div>
    <div class="notification-icon"><i class="fs-5 fas fa-${element.ready !== 1? 'exclamation-circle':'check-circle'} text-${element.ready !== 1 ? 'warning' : 'success'}"></i> <span class="lead text-${element.ready !== 1 ? 'primary' : 'success'}">${element.ready !== 1 ? 'Product assurance request':'Product assurance done' }.</span> <span class="fs-6 ps-3 text-secondary">1 min ago</span></div>
    </li>`;

    if(element.calculated !== 1)notificationCount += 1;
 });
 if(assuranceListingNode)assuranceListingNode.innerHTML = `<ul class="list-group p-0">${listChild}</ul>`; 
 //show number of notifications here
 if(count && notificationCount > 0)count.innerHTML = `<span class="bg-primary p-2 rounded-3"><i class="fs-5 fa fa-bell"></i><span class="fs-6 ps-1 n-counts text-white">${notificationCount}</span></span>`;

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