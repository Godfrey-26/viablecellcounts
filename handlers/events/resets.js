/**
 * Handles resets 
 */
import { Reset_default_Pass as passreset, changePassword } from './fetch_api.js';

let btn_pass_reset = document.querySelector('#pass_reset');
let changepass = document.querySelector('#change');

if(changepass)
{
   changepass.addEventListener('click', ChangePassword);
}

if(btn_pass_reset)
{
btn_pass_reset.addEventListener('click', ResetPassword);
}

function ResetPassword(event) {

    var user = event.target.getAttribute('data');
  
    passreset(user)
    .then((data)=>{
        if( data['change'] != false )
        {
            document.querySelector('#code').innerHTML = `User to enter code <b>${data['newpass']}</b> in the password field for account recovery.`;
        }
        else
        {
            document.querySelector('#code').innerHTML = `Something went wrong. Try again.`;
        }
    });
    
}

function ChangePassword(event)
{
    var user = event.target.getAttribute('data');
    var password = document.querySelector('#password').value;
    changePassword(user, password)
    .then((data)=>{
        if( data['change'] != false )
        {
            document.querySelector('#code').innerHTML = `Password change successful`;
        }
        else
        {
            document.querySelector('#code').innerHTML = `Something went wrong. Try again.`;
        }
    });
}