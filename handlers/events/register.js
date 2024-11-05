/**
 * register the new user
 */

import { inputValue, password_length } from "../control-mod/inputControl.js";
import {register} from "./fetch_api.js";

let names = document.querySelector('#names');
let username = document.querySelector('#username');
let password = document.querySelector('#password');
document.querySelector('#register').addEventListener('click', (event)=>{

 event.preventDefault();

if(inputValue(names.value) === true)
{
    restore_style(names);
    if(inputValue(username.value) === true)
    {
        restore_style(username);
      if(inputValue(password) ===  true)
      {
        restore_style(password);
        if(password_length(password.value) !== false)
        {
            restore_style(password);
            register(names.value, username.value, password.value)
            .then((data)=>{
                switch(data['response'])
                {
                    case true:
                        bool = true;
                        message = data['response'];
                        clearFields();
            setTimeout(
                ()=>{
                       window.location = 'index.php?route=home';
                },
                1000
            )
                        break;
                        default:
                            message = data['response'];
                }
                errorMsg(message, bool);
            });
        }
        else
        {
            alert('Password should be 8 characters long.');
            field_elem(password);
        }
      }
      else
      {
        field_elem(password)
      }
   }
   else
   {
    field_elem(username);
   }
}
else
{
    field_elem(names);
}


})

function field_elem(elem)
{
    elem.style.border = '1px solid red';
}
function restore_style(elem)
{
    elem.style.border = '1px solid silver';
}

function errorMsg(message, bool)
{
    switch(bool)
    {
        case true:
            document.querySelector('#response').innerHTML = `<div class="fs-4 fw-light p-3 py-3 text-start text-success">Session created</div>`;
           break;
             default:
                document.querySelector('#response').innerHTML = `<div class="fs-4 fw-light p-3 py-3 text-start text-danger">${message}</div>`;

    }
   
}
function clearFields()
{
  
    document.querySelector('#names').value ='';
    document.querySelector('#username').value ='';
    document.querySelector('#password').value ='';
    
}

 