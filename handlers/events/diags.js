function showLoader()
{
    var wrapper = document.querySelector('#cover');
    var dialogBox = document.querySelector('#savepanel');
    showDisplay_Dialog(wrapper, dialogBox);  
}

function stopLoader()
{
    var wrapper = document.querySelector('#cover');
    var dialogBox = document.querySelector('#savepanel');
    close(wrapper, dialogBox); 
}

function openError()
{
    var wrapper = document.querySelector('#cover');
    var dialogBox = document.querySelector('#errorpanel');
    showDisplay_Dialog(wrapper, dialogBox);     
    
}