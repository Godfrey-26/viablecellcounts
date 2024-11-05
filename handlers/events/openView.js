let url = '';
let formdata = new FormData();
function view(event)
{
  event.preventDefault();   


  let elem = event.target;
  
    openView(elem.getAttribute('batch'));

    

}
async function openView(batch)
{
    var wrapper = document.querySelector('#cover');
    var dialogBox = document.querySelector('#viewpanel');
    showDisplay_Dialog(wrapper, dialogBox);   
    url = 'vendor_files/includes/view.php';

   formdata.append('batch', batch);

   var response = await fetch(url,{method: "POST", body: formdata});

   var data = await response.json();

   var raw = JSON.parse(data['raw_data']);

   document.querySelector('#view').innerHTML = 
              `<div class="row">
               <div class="row"><span class="p-3 px-3 py-3 lead col-12">${data['date']}</span></div>
               <div class="row col-3"><span class="fs-4 p-3 px-3 py-3 fw-bold col-12">Batch</span><span class="p-3 px-3 py-3 lead col-12">${data['batch']}</span></div>
               <div class="row col-3"><span class="fs-4 p-3 px-3 py-3 fw-bold col-12">Flask</span><span class="p-3 px-3 py-3 lead col-12">${data['flask']}</span></div>
               <div class="row col-3"><span class="fs-4 p-3 px-3 py-3 fw-bold col-12">Strain</span><span class="p-3 px-3 py-3 lead col-12">${data['strain']}</span></div>
               <div class="row col-12"><span class="fs-4 p-3 px-3 py-3 fw-bold col-12 text-secondary">Plate colony counts</span><span class="p-3 px-3 py-3 lead col-12 row">${read_raw_data(raw)}</span></div>
               <div class="row col-12"><span class="fs-4 p-3 px-3 py-3 fw-bold col-12 text-success">Average Viable Cell Count</span><span class="p-3 px-3 py-3 lead col-12">${data['viable_count']}</span></div>
              </div>`;        
}

function read_raw_data(raw)
{
    let k = '';
     Object.entries(raw).forEach(([key, value]) =>
     {
           k += `<div class="col-6">${key} ${values(value)}</div>`;
     });
      
    return k;
}

function values(value)
{
    var output = '';
  
    Object.entries(value).forEach(([key, v]) =>{
        output += `<div class="lead ">${key} : ${v}</div>`;
                   

    });
   
    return output;
}
/**
 * close the dialog box view
 * @param {*} event 
 */

function on_Close(event)
{
    var wrapper = document.querySelector('#cover');
    var box = event.target.getAttribute('panel');
    var dialogBox = document.querySelector('#' + box);
    close(wrapper, dialogBox);  
    

    
}

/**
 * delete event
 * @param {*} event
 */

function delete_Item(event)
{

    event.preventDefault();
    let elem = event.target;
    
    var wrapper = document.querySelector('#cover');
    var dialogBox = document.querySelector('#confirmpanel');

    showDisplay_Dialog(wrapper, dialogBox);
     
  let batch_key = elem.getAttribute('batch');
  
  let inpu = document.querySelector('#batch_key');
  inpu.value = batch_key;
    
  document.querySelector('#message').innerHTML = `You about to delete the ${batch_key}`;

}

function confirm_Ok_delete(event)
{
    /**
     * confirms delete action from the box
     */
    let batch = document.querySelector('#batch_key').value;

    deleteItem(batch);
}

function cancel(event)
{
    /**
     * calls the cancel action
     */

    var wrapper = document.querySelector('#cover');
    var box = event.target.parentNode.parentNode;
    var parent = box.getAttribute('id');
    var dialogBox = document.querySelector('#' + parent);
    close(wrapper, dialogBox);  
    
}

async function deleteItem(batch)
{
  
    
    url = 'vendor_files/includes/deleteItem.php';

    formdata.append('batch', batch);

    var response = await fetch(url,{method:'POST',body:formdata});
    
    var data = await response.json();


if(data['response'] != false)
    reload_Action();


}

/**
 * multiple deletions of records
 */

/**
 * reload the display data after an action or event
 */

function reload_Action()
{
    window.location = 'index.php?route=data';
}
