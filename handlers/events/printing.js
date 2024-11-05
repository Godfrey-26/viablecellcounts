/**
 * Printing methods 
 */

document.addEventListener('DOMContentLoaded',()=>{
   
    let p = document.querySelector('#print');
     if(p)
    p.addEventListener('click', printPage);
});

function printPage()
  {
    //    printJS({
    // printable: 'table_display',
    // type: 'html',
    // header: 'Average Viable Cell Counts'
    // });

    window.print();
  }