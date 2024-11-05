/**
 * set to manage accounts either by activating or suspending.
 */

import {susp_res_acc, deleteUser} from './fetch_api.js';

let managebtns = Array.from(document.querySelectorAll('.manageAcc'));

if(managebtns)
{
    managebtns.forEach((btn)=>
    {
        btn.onclick = (event)=>{
           manage(event);
        }
    })
}

function manage(event)
{
    event.preventDefault();
    var user = event.target.getAttribute('data');
    var  cmd = event.target.getAttribute('fxn');
 
     
    susp_res_acc(user, cmd)
    .then((data)=>{

        if(data['suspend'] != false)
        {
            var action = '';
            switch(data['bool'])
            {
                case 1 :
                      action = '<i class="fa fa-cancel"></i>Suspend';
                      cmd = 'suspend';
                    break;
                    default:
                        action = 'Activate';
                        cmd = 'resume';

            }
             event.target.innerHTML = `${action}`;
             event.target.setAttribute('fxn', cmd);
        }
        else
        {
            alert('Something went wrong. Try again.');
        }
    })
    
}

/**
 * Deleting user account
 */

let deleteBtns = Array.from(document.querySelectorAll('.deleteuser'));

if(deleteBtns)
{
   deleteBtns.forEach((btn)=>{
      btn.onclick = (event)=>{
        event.preventDefault();
        var user = event.target.getAttribute('data');
        var parent = event.target.parentNode.parentNode;
       
     
        deleteUser(user).then((data)=>{
           if(data['cmd_del'] != false)
           {
         parent.remove();
           }
        });
      }
   })
  
}