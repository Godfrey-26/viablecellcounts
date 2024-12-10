/**
 * generating the pdf 
 *  
 */


document.addEventListener('DOMContentLoaded',()=>{
   
    let p = document.querySelector('#topdf');
     if(p)
    p.addEventListener('click', createPdf);
});

function createPdf()
{
  var stringSplit  = window.location.search.split('=');
  var searchString = stringSplit[stringSplit.length - 1];
  
 if(stringSplit.length > 3)
  {
    var val = stringSplit[stringSplit.length - 2];
    var v = val.split('&');
    searchString = v[0];

  }
 
  requestGenerator(searchString);
}

async function requestGenerator(searchString)
{

 const cover = document.getElementById('cover'); 
 const loader = document.getElementById('loader');

 if(cover.classList.contains('d-none')){

  cover.classList.remove('d-none');
  cover.classList.add('d-block');

   cover.innerHTML = `<div class="p-5 row bg-white rounded position-absolute top-50 start-50 translate-middle opacity-100" id="loader">
   <div class="col-auto spinner-border text-secondary" role="status">
    <span class="visually-hidden">Loading</span>
    
   </div>
   <div class="col-auto"><span>Exporting to PDF...</span></div>
</div>`;
 }else{
  cover.classList.remove('d-block');
  cover.classList.add('d-done');

 }


  const url = '../../vendor_files/includes/pdfgenerator.php';
  
  formdata.append('searchString', searchString);
  var parser = await fetch(url,{
    method: 'POST',
    body: formdata
  });

  var resp = await parser.json();
   
 const  {response, message} = await resp;

 if(response)
  {
    
     
              cover.innerHTML = `<div class="p-5  bg-white rounded position-absolute top-50 start-50 translate-middle text-success opacity-100">${message}</div>`;
     
      setTimeout(()=>{
        cover.innerHTML = '';
        cover.classList.add('d-none')
        cover.classList.remove('d-block')
     },4000);
  }else{
     
    
              cover.innerHTML = `<div class="p-5  bg-white rounded position-absolute top-50 start-50 translate-middle text-success opacity-100">${message}</div>`;
     
      setTimeout(()=>{
        cover.innerHTML = '';
        cover.classList.add('d-none')
        cover.classList.remove('d-block')
     },4000);
  }



}
