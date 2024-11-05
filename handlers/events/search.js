/**
 * mini search the database 
 */
import {inputValue} from '../control-mod/inputControl.js';
let input = document.querySelector('#inputtext');

document.querySelector('#search').addEventListener('click', search_function);

function search_function()
{
    if(inputValue(input.value) != false)
    window.location = 'index.php?route=search&search='+ input.value;
}


