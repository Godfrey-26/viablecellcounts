var nextBtn = document.getElementById('next');
var prevBtn = document.getElementById('prev');

var tabs = Array.from(document.getElementsByClassName('tab'));
var i = 0;
//get element position
function getTabs()
{
    let index = tabs.findIndex(tab=>tab.classList.contains('current'));
    return getSiblingTabs(index);
}

function getSiblingTabs(index)
{
    let pos = index + 1, 
     
     prev = index - 1;

     return {
        nextTab : pos + 1,
        prevTab : index,
        curr: pos 
    }
}

nextBtn.onclick = (event)=>{
   //perform validation of the input
   
   let validation = validateInput()

   validation.then((res)=>{
    let colonies = null;
     if(res.valid)
     {
        let tab = getTabs();
        if(tabs[4]){
            let obj = {}, arr = [];
            let keys = Array.from(document.querySelectorAll('p .label'));
            
            for(i = 0; i < keys.length; i++)
            {
                  obj[keys[i].textContent] = tabs[i].children[1];
            }
             colonies = getValues(obj);
            let listValues = '';
            
            Object.entries(colonies).map(([key,value], i)=>{
                   listValues += `<li class="list-group-item"><span class="fs-5">${key}<span> <span class="lead">${value}</span></li>`;
            });
            document.getElementById('conf_values').innerHTML = `<ul class="list-group">${listValues}</ul>`;
            
        }
        if(tab.nextTab > tabs.length){
            event.target.innerText = 'Calculate';
            getCalculations(colonies);
            return;
        } 
            tabs[tab['prevTab']].classList.remove('current');
            tabs[tab['curr']].classList.add('current');
            
    
       
        if(tab['prevTab'] > -1)prevBtn.removeAttribute('disabled');
     }else{
        document.querySelector('.current #feedback').innerHTML = `<div class="alert alert-danger">${res.message}</div>`;
        setTimeout(()=>{
        document.querySelector('.current #feedback').innerHTML = '';
        Array.from(document.getElementsByTagName('input')).forEach(element => {
            element.classList.remove('invalid');

            
        });   
        }, 2000);
     }
   });
   
}

prevBtn.onclick = (event) =>{
    let tab = getTabs();
    
    if(tab['prevTab'] < 1){
        prevBtn.setAttribute('disabled','disabled');
        nextBtn.innerText = 'Next';
        return;
     }
        tabs[tab.curr - 1].classList.remove('current');
        tabs[tab.prevTab - 1].classList.add('current');
       
}

//validation

/**
 * declaration
 */


async function validateInput()
{
    var inputBoxes = Array.from(document.querySelectorAll('.current input')), c = 0, valid = true, message = '';
    const {inputValue, isValid_Digit_Type} = await import("../../../control-mod/inputControl.js");
    for(c; c < inputBoxes.length; c++)
    {
        if(!inputValue(inputBoxes[c].value) || !isValid_Digit_Type(inputBoxes[c].value)){ 
            inputBoxes[c].classList.add('invalid');
            valid = false;
            message = 'Input invalid. Please check all the input provided for missing value or empty field.';
            break;
            
        }
    }

    return {
        'valid': valid,
        'message': message
    }
}

//get values
function getValues(obj)
{
    object = {};
    Object.entries(obj).map(([key,value], i)=>{
        object[key] = extract(value.children);
        i++;
    });
    return object;
}

function extract(values)
{
    let elems = Array.from(values);
    arr = [];
    Array.from(values).forEach(element=>{
       arr.push(Number(element.value));
    });

    return arr;
}

function getCounts(counts)
{
   
    let rows = '';
    counts.forEach((count, i)=>{

       rows += `<li>${count}</li>`;
    });

    return rows;
}

async function getCalculations(colonies)
{

    let formdata = new FormData();
    formdata.append('colonies', JSON.stringify(colonies));
    formdata.append('ref', document.getElementById('reference').value);
    let uri = '../../../../vendor_files/includes/productioncalculations.php';
    let fetchData = await fetch(uri,{method:"POST", body: formdata});

    let resp = await fetchData.json();

    const {EndPoint} = await import("../../helpers/endpoint/EndPoint.js");

    const apiEndpoint = new EndPoint('https://api.sprl.local/factoryapi/'); 
    const passKey =  document.querySelector('meta[name="key"]').content;
    apiEndpoint.post('packs/production/assurance/calls/',resp, passKey)
    .then((res)=>{
    
       document.querySelector('.current #feedback').innerHTML = `<div class="alert alert-${res.response === 1? 'success':'danger'}">${res.message}</div>`;

       if(res.response !== 0) setTimeout(()=>{window.location = 'index.php?route=productioncalculations'},2000);

       document.querySelector('.current #feedback').innerHTML ="";

    });
}