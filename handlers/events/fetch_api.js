let url = '';
let response = '';
let formdata = new FormData();
let data ='';
let arr;
async function register(name, username, password)
{
    url = 'vendor_files/includes/register.php';
    arr = {
        'name': name, 
        'username': username,
        'password': password
    }
    const arr_data = JSON.stringify(arr);
    formdata.append('arr_data', arr_data);
    response = await fetch(url,{method: 'POST', body: formdata});

   return await response.json();

}

async function capture(batch, flask, strain, dilution, label,count)
{
    const data_values = JSON.stringify({
        'batch': batch,
        'flask': flask,
        'strain': strain,
        'data': {
                 'dilution_index': dilution,
                 'label': label,
                 'colony_counts': colonyCounts(count)
                }
}); 
    
    url = 'vendor_files/includes/mediator.php';
    
    formdata.append('data_values', data_values)
    response = await fetch(url,{method:'POST',body:formdata});

    data = await response.json();

    return data;
    
}
function colonyCounts(count)
{
    var arr = count;
    var items = arr.split(',');
    if(items.length < 4)
    {
        return true;
    }
    else
    {
        return items;
    }
}
async function calculations()
{
    url = 'vendor_files/includes/calcs.php';
    var calc = 'calc';
    formdata.append('calc', calc);
    var response = await fetch(url,{method:'POST', body:formdata});
    var data = await response.json();
  
       
    view.innerHTML = `<table class="table table-striped">
    <thead class="fw-bold">
    <tr>
    <td>
         Batch No
    </td>
    <td>
         Flask No
    </td> 
    <td>
         Strain Id
    </td>
    <td>
         Viable cell count
    </td>    
    </tr>
    </thead>
    <tbody>
    ${data['response']}
    </tbody>
    </table>`;
     
    
    
}
async function save()
{
    url = 'vendor_files/includes/save.php';
    var save_data = 'save-data';
    
    formdata.append('save_data', save_data);
    var response = await fetch(url,{method:'POST', body:formdata});

    data = await response.json();
    
    if(data['response'])
    {
        
         setTimeout(()=>{
            stopLoader();
            
        }, 2000);
    }
    else 
    { 
        document.querySelector('#message').innerHTML = `Data Not saved`;
        save.setAttribute('disabled', 'disabled');
        stopLoader();
        openError(); 
    }

    display_raw_data();
}
async function display_raw_data()
{

    url = 'vendor_files/includes/memory.php';
    var read_cache = 'read';
    formdata.append('read_cache', read_cache);
    var response = await fetch(url,{method:'POST', body:formdata});
    var data = await response.text();

   
    view.innerHTML = `
    <div>
    ${data}
    </div>
    `;
}

async function clear_memory()
{
    url = 'vendor_files/includes/clear.php';
    response = await fetch(url);

    data = await response.json();

    display_raw_data();
}

async function Reset_default_Pass(user)
{
     url = 'vendor_files/includes/resetpass.php';

     formdata.append('user',user);

     response = await  fetch(url,{method:'POST',body:formdata});

     data  = await response.json();

     return data;
}

async function changePassword(user, pass)
{
     url = 'vendor_files/includes/resetpass.php';

     formdata.append('user',user);
     formdata.append('pass',pass);
     response = await  fetch(url,{method:'POST',body:formdata});

     data  = await response.json();

     return data;
}

async function susp_res_acc(user, cmd)
{
    url = 'vendor_files/includes/manage.php';

    formdata.append('user', user);
    formdata.append('cmd', cmd);
     
    response = await  fetch(url,{method:'POST',body:formdata});

     data  = await response.json();

     return data;

}
 
async function deleteUser(user)
{
    url = 'vendor_files/includes/deleteuser.php';

    formdata.append('user', user);
     
    response = await  fetch(url,{method:'POST',body:formdata});

     data  = await response.json();

     return data;

}
export
{
register,
capture, 
calculations,
save,
display_raw_data,
clear_memory,
Reset_default_Pass,
susp_res_acc,
deleteUser,
changePassword
}

/**
 * additional functions to the open view function
 */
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