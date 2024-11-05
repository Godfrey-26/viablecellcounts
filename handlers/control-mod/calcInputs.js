function colony_counts(colonies)
{
    var arr = colonies;
    let reg = /^\d{1,},\d{1,},\d{1,},\d{1,}/; 
    return reg.test(arr);
   
}


export{
    colony_counts
}