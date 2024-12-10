var formdata = new FormData();

document.addEventListener('DOMContentLoaded', function(){
   var listWrapper = document.getElementById('listpdf');

   loadPdfs(listWrapper);
})


function loadPdfs(listWrapper)
{
    
      getDataHandler()
      .then((data)=>{
         var listItem = '';
         data.forEach(item => {
           
              listItem += `<li class="list-group-item d-flex align-items-center p-2 fs-4"><a class="text-start text-secondary  p-3" file="${item.id}" style="text-decoration: none;">${item.file_name}</a><a href="" class="text-secondary" filename="${item.file_name}" onclick="exportFile(event)"><i class="fa fa-save"></i></a></li>`;
         });
         listWrapper.innerHTML = `<ul class="list-group">${listItem}</ul>`;
      })
      .catch(error=>{
          listWrapper.innerHTML = `<div>${error}</div>`

      })
}

async function getDataHandler()
{

   var url = '../../vendor_files/includes/loadpdfs.php';
   const fetchData = await fetch(url,{method:'GET'});

   const {response, data} = await fetchData.json();
   
 return  new Promise((resolve, reject)=>{
     if(response)resolve(data);
     reject('Data not found');
   });
}

async function getFile(fileName)
{
   const trimfileName = removeSpaces(fileName)+'.pdf';
    const resp = await fetch('../../vendor_files/records/'+trimfileName);
    const blob = await resp.blob();


   return URL.createObjectURL(blob);
    
}

function removeSpaces(str)
{
    var strArray = str.split(" "), newString = '';

    strArray.forEach((s, i)=>{
        newString += strArray[i];
    });
  
   return newString;
}

function exportFile(event)
{
   event.preventDefault();
   var elem = event.target;
   
    var filename = elem.parentNode.getAttribute('filename');

    getFile(filename);

}