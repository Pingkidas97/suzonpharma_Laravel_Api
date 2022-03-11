function initialiseCalender()
{
    var start=1;
    var end=31;
    var data='';
    for (let index = start; index <= end; index++) {
        if(index%7==1)
        {
            var data=data+'<tr><td><span class="table_text">'+index+'</span></td>';
        }
        else if(index%7==0)
        {
            var data=data+'<td><span class="table_text">'+index+'</span></td></tr>';
        }
        else
        {
            var data=data+'<td><span class="table_text">'+index+'</span></td>';
        }

    }
    document.getElementById("calender").innerHTML=data;

}

//  window.addEventListener("load", initialiseCalender());
