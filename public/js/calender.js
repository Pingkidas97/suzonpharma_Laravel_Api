function initialiseCalender(mainContent)
{
    var startdayposition=mainContent.firstday;
    var totalNoDay=mainContent.totalDay;
    var day=parseInt(mainContent.day);
    console.log(day);
    var showDate='';
    do {
        var tr=createHtmlElement({tag:"tr"});;
        for (let index = 1; index <8; index++) {
            var td=createHtmlElement({tag:"td"});
            if (showDate=='' && startdayposition==index) {
                showDate=1;
            }
            td.className='table_text';
            if(day==showDate)
            {
                td.classList.add('currentday');
            }
            if(index=='7')
            {
                td.style="color:red;";
            }
            td.innerText=showDate;
            tr.appendChild(td);
            if (showDate!='' && showDate<=totalNoDay) {
                showDate++;
            }
            if (showDate!='' && showDate>totalNoDay) {
                showDate='';
            }
        }
        document.getElementById("calender").appendChild(tr);
    } while (showDate!='');
}
