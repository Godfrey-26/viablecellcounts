 function inputValue(input) {
    if(input != '')
    {
        return true;
    }
    else
    {
        return false;
    }
}
function password_length(password)
{
    if(password.length >= 8)
    {
        return true;
    }
    else 
    {
        return false;
    }
}

export 
{
    inputValue, 
    password_length
}