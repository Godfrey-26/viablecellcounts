/**
 * event the view data panel 
 * 
 */
let display = 'd-block';
var none = 'd-none';
  
 function showDisplay_Dialog(wrapper, box)
 {
   
    wrapper.classList.remove(none);
     box.classList.remove(none);

    wrapper.classList.add(display);
    box.classList.add(display);
 }

 function close(wrapper, box)
 {
    
    wrapper.classList.remove(display);
     box.classList.remove(display);

    wrapper.classList.add(none);
    box.classList.add(none);
 }
 
