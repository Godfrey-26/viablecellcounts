/**
 * handles the input by the user for the calculations
 */

import {inputValue} from "../control-mod/inputControl.js";
import {colony_counts} from "../control-mod/calcInputs.js";
import {capture, display_raw_data as raw} from './fetch_api.js';


let batch  = document.querySelector('#batch');
let flask = document.querySelector('#flask');
let strain = document.querySelector('#strain');

let dilution = document.querySelector('#dilution');
let label = document.querySelector('#label');

let counts = document.querySelector('#counts');

document.querySelector('#next').addEventListener('click', nextEntry)

function nextEntry(event)
{
    event.preventDefault();
    if(inputValue(batch.value) !== false)
    {
      if(inputValue(flask.value) !== false)
      {
        if(inputValue(strain.value) !== false)
        {
            if(inputValue(dilution.value) !== false)
            {
                if (inputValue(label.value != false)) {
                    if (inputValue(counts.value) !== false) {
                        
                           switch(colony_counts(counts.value))
                           {
                            case false:
                                alert('Only four counts are allowed input value.');
                                break;
                                default:
                                  const cap = capture(batch.value, flask.value, strain.value, dilution.value, label.value, counts.value);  

                                  cap.then((data)=>{
                                    
                                    switch(data['response'])
                                    {
                                        case 'newdata':
                                        /**
                                         * new data to the label to be recorded
                                         */
                                        label.value = 'B';
                                        counts.value = '';
                                        break;
                                        case true:
                                            /**
                                             * refers to the complete recording of the data to the same dilution label
                                             */
                                             dilution.value = '';
                                             label.value = 'A';
                                             counts.value = '';
                                            break;
                                             case 'new_dilution':
                                                dilution.value = '-7';
                                               label.value = 'B',
                                               counts.value = ''; 
                                              break;
                                        default:
                                            console.log(data['response']);
                                    }
                                raw();
                                  })
                           }
                    } else {
                        alert("please enter the counts to continue");
                    }
                } else {
                    alert('Please the label value');
                }
            }
            else
            {
                alert('Please set dilution value.')
            }
        }
        else
        {
            alert('strain must not be empty to continue.')
        }
      }
      else{
        alert('Flask must not be empty to continue.');
      }
    }
    else
    {
        alert('Insert batch please to continue.');
    }

}

raw();

