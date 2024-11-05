/**
 * performs calculations and save function to the database
 */
import {calculations, save, clear_memory, display_raw_data as raw} from "./fetch_api.js";

/**
 * perform calculation
 */
let saveBtn = document.querySelector('#save');

document.querySelector('#calc').addEventListener('click', (event)=>{
event.preventDefault();

calculations();
if(saveBtn){
if(saveBtn.classList.contains('d-none'))
{
   saveBtn.classList.remove('d-none');
   saveBtn.classList.add('d-block');
}else{
   saveBtn.classList.add('d-none');
}
}
})
 
if(document.querySelector('#save')){

    document.querySelector('#save').addEventListener('click', (event)=>{
      event.preventDefault();
       var wrapper = document.querySelector('#cover');
       var dialogBox = document.querySelector('#savepanel');
        showDisplay_Dialog(wrapper, dialogBox);

         
       save()
       .then((data)=>{
            if(data['response'] != true)
            {
               
               document.querySelector('#message').innerHTML = `Data Not saved`;
                   save.setAttribute('disabled', 'disabled');
                   stopLoader();
                   openError();

            }
            else
            {
               setTimeout(()=>{
                  stopLoader();
               }, 1000);
            }
       }).then(()=>
       {
         raw();
       }); 
      
       
      
    })
}
document.querySelector('#clear').addEventListener('click',()=>{
    clear_memory();
    raw();
})
