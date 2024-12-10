var listWrapper = document.querySelector('#pdfs #listpdf');
var formdata = new FormData();
loadPdfs();

function loadPdfs()
{
    
      console.log(listWrapper)
      getDataHandler()
      .then((data)=>{
         var listItem = '';
         data.forEach(item => {
              listItem += `<li file="${item.id}">${item.file_name}</li>`;
         });
         listWrapper.innerHTML = listItem;
      })
      .catch(message=>{
         //  listWrapper.innerHTML = `<div>${error}</div>`
         console.log(message)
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