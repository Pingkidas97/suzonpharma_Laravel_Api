function initialiseCalender(mainContent)
{
    var startdayposition=mainContent.firstday;
    var totalNoDay=mainContent.totalDay;
    var currentday=parseInt(mainContent.day);
    let holidays = mainContent.holidays;

    if(holidays == undefined){
        holidays = Array();
    }
    // console.log(day);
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
            var FirstUrl='';
            var SecondUrl='';
            let planVisits = Array();
            let reportVisits= Array();
            let work = 0; // Default holiday
            let holidayStatus=0;
            if(mainContent.type=='plan' || mainContent.type=='reportCalender')
            {
                if(mainContent.plans!=undefined){
                    mainContent.plans.forEach(element => {
                        if(element.day == showDate){
                            planVisits = planVisits.concat([element]);
                        }
                    });
                }
                if(mainContent.holidays!=undefined){
                    mainContent.holidays.forEach(element => {
                        if(element.day == showDate){
                            holidayStatus = 1;
                        }
                    });
                }


                if( mainContent.report!=undefined)
                {
                    mainContent.report.forEach(element => {
                        if(element.day == showDate){
                            reportVisits = reportVisits.concat([element]);
                        }
                    });
                }

                // if(/*index != 7 && */ holidays.indexOf(showDate) == -1){
                    if(mainContent.type=='plan')
                    {
                        work=getWorkConditionForPlan(planVisits,index,holidayStatus);
                    }
                    if(mainContent.type=='reportCalender')
                    {
                        work=getWorkConditionForReport(planVisits,reportVisits,index,holidayStatus);
                    }

                // }
                // if(index==7)
                // {
                //     if(mainContent.type=='plan')
                //     {
                //         work=getWorkConditionForPlan(planVisits,index);
                //     }
                // }
                switch(work){
                    default:
                    case 0:
                        td.style="color:red;";
                        if(!mainContent.disabled.find(day => day==showDate)){
                            td.dataset.storeUrl=mainContent.storeUrl;
                            td.dataset.csrf=mainContent.csrf;
                            td.dataset.date = mainContent.year+'-'+mainContent.monthNo+'-'+showDate;
                            td.dataset.showdate = showDate+' '+mainContent.month+','+mainContent.year;
                            td.dataset.works = JSON.stringify(mainContent.works);
                            td.dataset.durations = JSON.stringify(mainContent.durations) ;
                            td.dataset.adminHQ = JSON.stringify(mainContent.adminHQ) ;
                            td.classList.add("new_plan");
                        }
                        break;
                    case 1:
                        if(!mainContent.disabled.find(day => day==showDate)){
                            td.dataset.storeUrl=mainContent.storeUrl;
                            td.dataset.csrf=mainContent.csrf;
                            td.dataset.date = mainContent.year+'-'+mainContent.monthNo+'-'+showDate;
                            td.dataset.showdate = showDate+' '+mainContent.month+','+mainContent.year;
                            td.dataset.works = JSON.stringify(mainContent.works);
                            td.dataset.durations = JSON.stringify(mainContent.durations) ;
                            td.dataset.adminHQ = JSON.stringify(mainContent.adminHQ) ;
                            td.classList.add("new_plan");
                        }
                        break;
                    case 2:
                        if((mainContent.type=='plan')||((!mainContent.disabled.find(day => day==showDate)) && (mainContent.type=='reportCalender'))){
                            td.style="color:#a8f0a8;";
                            td.dataset.url=planVisits[0].storeUrl;
                            td.classList.add("editPlan");
                        }else if((mainContent.disabled.find(day => day==showDate)) && (mainContent.type=='reportCalender')){
                            td.style="color:#a8f0a8;";
                        }
                        break;
                    case 3:
                        if((mainContent.type=='plan')||((!mainContent.disabled.find(day => day==showDate)) && (mainContent.type=='reportCalender'))){
                            td.style="color:#b09f9f;";
                            td.classList.add("editHalfPlan");
                            td.dataset.FirstUrl=planVisits[0].storeUrl;
                            td.dataset.FirstClass='editPlan';
                            if(!mainContent.disabled.find(day => day==showDate)){
                                td.dataset.SecondUrl=mainContent.storeUrl;
                                td.dataset.csrf=mainContent.csrf;
                                td.dataset.date = mainContent.year+'-'+mainContent.monthNo+'-'+showDate;
                                td.dataset.showdate = showDate+' '+mainContent.month+','+mainContent.year;
                                td.dataset.works = JSON.stringify(mainContent.works) ;
                                td.dataset.durations = JSON.stringify(mainContent.durations) ;
                                td.dataset.adminHQ = JSON.stringify(mainContent.adminHQ) ;
                                td.dataset.SecondClass='new_plan';
                            }
                        }else if((mainContent.disabled.find(day => day==showDate)) && (mainContent.type=='reportCalender')){
                            td.style="color:#b09f9f;";
                        }
                        break;
                    case 4:
                        if((mainContent.type=='plan')||((!mainContent.disabled.find(day => day==showDate)) && (mainContent.type=='reportCalender'))){
                            td.style="color:#a8f0a8;";
                            td.classList.add("editHalfPlan");
                            td.dataset.FirstUrl=planVisits[0].storeUrl;
                            td.dataset.SecondUrl=planVisits[1].storeUrl;
                            td.dataset.FirstClass='editPlan';
                            td.dataset.SecondClass='editPlan';
                            td.dataset.csrf=mainContent.csrf;
                        }else if((mainContent.disabled.find(day => day==showDate)) && (mainContent.type=='reportCalender')){
                            td.style="color:#a8f0a8;";
                        }
                        break;
                    case 5:
                        td.style="color:yellow;";
                        td.dataset.url=reportVisits[0].storeUrl;
                        td.classList.add("editPlan");
                        break;
                    case 6:
                        td.style="color:orange;";
                        td.classList.add("editHalfPlan");
                        td.dataset.FirstUrl=reportVisits[0].storeUrl;
                        td.dataset.FirstClass='editPlan';
                        if(!mainContent.disabled.find(day => day==showDate)){
                            td.dataset.SecondUrl=mainContent.storeUrl;
                            td.dataset.csrf=mainContent.csrf;
                            td.dataset.date = mainContent.year+'-'+mainContent.monthNo+'-'+showDate;
                            td.dataset.showdate = showDate+' '+mainContent.month+','+mainContent.year;
                            td.dataset.works = JSON.stringify(mainContent.works) ;
                            td.dataset.durations = JSON.stringify(mainContent.durations) ;
                            td.dataset.adminHQ = JSON.stringify(mainContent.adminHQ) ;
                            td.dataset.SecondClass='new_plan';
                        }
                        break;
                    case 7:
                        td.style="color:yellow;";
                        td.classList.add("editHalfPlan");
                        td.dataset.FirstUrl=reportVisits[0].storeUrl;
                        td.dataset.SecondUrl=reportVisits[1].storeUrl;
                        td.dataset.FirstClass='editPlan';
                        td.dataset.SecondClass='editPlan';
                        td.dataset.csrf=mainContent.csrf;
                        break;
                    case 8:
                        td.style="color:orange;";
                        td.classList.add("editHalfPlan");
                        td.dataset.FirstUrl=reportVisits[0].storeUrl;
                        td.dataset.SecondUrl=planVisits[1].storeUrl;
                        td.dataset.FirstClass='editPlan';
                        td.dataset.SecondClass='editPlan';
                        td.dataset.csrf=mainContent.csrf;
                        break;
                    case 9:
                        td.style="color:red;";
                        break;
                }
            }


            if(mainContent.type=='dashboard'){
                if(currentday==showDate && currentday!=0)
                {
                    td.classList.add('currentday');
                }
                day='';
                if(showDate!=''){
                    if(showDate<10){
                        day='0'+showDate;
                    }
                    else{
                        day=showDate;
                    }
                }

                td.dataset.url=mainContent.url+'/'+mainContent.year+'-'+mainContent.monthnumber+'-'+ day;
                td.classList.add("editPlan");
                editForm();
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

function getWorkConditionForPlan(planVisits,index,holidayStatus) {
    if(planVisits.length == 0){
        if(index==7 || holidayStatus==1)
        {
            return 0;//sunday
        }
        else
        {return 1; //No plan found

        }

    }else if(planVisits[0].duration == "full"){
        return 2; // Full day found
    }else if(planVisits[1] == undefined){
        return 3; // One Half day found
    }else{
        return 4; // Two Half day found
    }
}
function getWorkConditionForReport(planVisits,reportVisits,index,holidayStatus) {
    if(planVisits.length == 0 && reportVisits.length == 0){
        if(index==7 || holidayStatus==1)
        {
            return 9;//sunday
        }
        else
        {return 1; //No plan found And No Report found

        }
        // return 1;
    }else if(planVisits[0].duration == "full"){
        if(reportVisits.length == 0){
            return 2; // Full day found And No Report found
        }else if (reportVisits[0].duration == "full") {
            return 5; // Full day plan found And full day Report found
        }else if (reportVisits[1]== undefined) {
            return 6; // Full day plan found And one half day Report found
        }else{
            return 7; // Full day plan found And two half day Report found
        }
    }else if(planVisits[1] == undefined){
        if(reportVisits.length == 0){
            return 3; // One Half day found
        }else if (reportVisits[0].duration == "full") {
            return 5; // One Half day plan found And full day Report found
        }else if (reportVisits[1]== undefined) {
            return 6; // One Half day plan found And one half day Report found
        }else{
            return 7; // One Half day plan found And two half day Report found
        }
    }else{
        if(reportVisits.length == 0){
            return 4; // Two Half day found
        }else if (reportVisits[0].duration == "full") {
            return 5; // Two Half day plan found And full day Report found
        }else if (reportVisits[1]== undefined) {
            return 8; // Two Half day plan found And one half day Report found
        }else{
            return 7; // Two Half day plan found And two half day Report found
        }
    }
}

function showhalfPlanFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"planForm",className:'grid halfPlanPopup',style:'text-align:center;'});


    var div =createHtmlElement({tag:"div",id:'PopUpFormhalfplan'});

    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButtonSlot',innerText:'First Half',className:mainContent.FirstClass});
    input.dataset.url=mainContent.firstUrl;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);
    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButtonSlot',innerText:'Second Half',className:mainContent.SecondClass});
    input.dataset.csrf = mainContent.csrf;
    if(mainContent.works != undefined){
        input.dataset.storeUrl=mainContent.secondUrl;
        input.dataset.works = mainContent.works;
        input.dataset.adminHQ = mainContent.adminHQ;
        input.dataset.date = mainContent.date;
        input.dataset.showdate = mainContent.showdate;
        input.dataset.durations = mainContent.durations;
    }else{
        input.dataset.url=mainContent.secondUrl;
    }

    form.appendChild(input);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
