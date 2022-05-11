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
                startdayposition = -1;
            }
            td.className='table_text';
            var count=0;
            for (const key in  mainContent.plans) {
                if (Object.hasOwnProperty.call(mainContent.plans, key)) {
                    const element = mainContent.plans[key];
                    if((element.day==showDate) &&(element.duration=='full'))
                    {
                        td.style="color:#a8f0a8;";
                        td.dataset.url=element.storeUrl;
                        td.className='editPlan table_text';
                        count++;
                        break;
                    }
                    else{
                        if((element.day==showDate) && (element.duration=='half') && (count==0))
                        {
                            td.style="color:#b09f9f;";
                            td.dataset.url=element.storeUrl;
                            td.className='editPlan table_text';
                            count++;

                        }
                        else
                        {
                            if((element.day==showDate) && (element.duration=='half') && (count==1))
                            {
                                td.style="color:#a8f0a8;";
                                td.dataset.url=element.storeUrl;
                                td.className='editPlan table_text';
                                count++;
                                break;

                            }

                        }
                    }


                }
            }
            if(mainContent.type=='dashboard' && day==showDate)
            {
                td.classList.add('currentday');
            }
            if(index=='7')
            {
                td.style="color:red;";
            }

            else if(mainContent.type=='plan' && showDate!='' && count==0)
            {

                td.dataset.preMnUrl=mainContent.preMnUrl;
                td.dataset.nextMnUrl=mainContent.nextMnUrl;
                td.dataset.storeUrl=mainContent.storeUrl;
                td.dataset.csrf=mainContent.csrf;
                td.dataset.date = JSON.stringify(mainContent.year+'-'+mainContent.monthNo+'-'+showDate) ;
                td.dataset.showdate = JSON.stringify(showDate+' '+mainContent.month+','+mainContent.year) ;
                td.dataset.works = JSON.stringify(mainContent.works) ;
                td.dataset.durations = JSON.stringify(mainContent.durations) ;
                td.dataset.adminHQ = JSON.stringify(mainContent.adminHQ) ;
                td.addEventListener("click", (evt)=>{
                    showPlanFormData({
                        preMnUrl:evt.currentTarget.dataset.preMnUrl,
                        nextMnUrl:evt.currentTarget.dataset.nextMnUrl,
                        url:evt.currentTarget.dataset.storeUrl,
                        works:JSON.parse(evt.currentTarget.dataset.works),
                        durations:JSON.parse(evt.currentTarget.dataset.durations),
                        adminHQ:JSON.parse(evt.currentTarget.dataset.adminHQ),
                        date:JSON.parse(evt.currentTarget.dataset.date),
                        showdate:JSON.parse(evt.currentTarget.dataset.showdate),
                        csrf:evt.currentTarget.dataset.csrf});
                        initializeWorkTypeChange();
                    closePopUpForm();
                    storePopUpForm();
                });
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

