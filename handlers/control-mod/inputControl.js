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
function isValid_Digit_Type(digit)
{
    var regex = /^\d+$/;

    return regex.test(digit);
}
export 
{
    inputValue, 
    password_length, 
    isValid_Digit_Type
}