function initialiseCalender(mainContent)
{
    var startdayposition=mainContent.firstday;
    var totalNoDay=mainContent.totalDay;
    var day=parseInt(mainContent.day);
    let holidays = mainContent.holidays;
    if(holidays == undefined){
        holidays = Array();
    }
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
            var FirstUrl='';
            var SecondUrl='';
            let visits = Array();
            let work = 0; // Default holiday
            if(mainContent.type=='plan' || mainContent.type=='reportCalender')
            {
                    mainContent.plans.forEach(element => {
                    if(element.day == showDate){
                        visits = visits.concat([element]);
                    }
                });
                // console.log(visits);
                if(index != 7 && holidays.indexOf(showDate) == -1){
                    if(visits.length == 0){
                        work = 1; //No plan found
                    }else if(visits[0].duration == "full"){
                        work = 2; // Full day found
                    }else if(visits[1] == undefined){
                        work = 3; // One Half day found
                    }else{
                        work = 4; // Two Half day found
                    }
                }
                switch(work){
                    default:
                    case 0:
                        td.style="color:red;";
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
                        td.style="color:#a8f0a8;";
                        td.dataset.url=visits[0].storeUrl;
                        td.classList.add("editPlan");
                        break;
                    case 3:
                        td.style="color:#b09f9f;";
                        td.classList.add("editHalfPlan");
                        td.dataset.FirstUrl=visits[0].storeUrl;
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
                    case 4:
                        td.style="color:#a8f0a8;";
                        td.classList.add("editHalfPlan");
                        td.dataset.FirstUrl=visits[0].storeUrl;
                        td.dataset.SecondUrl=visits[1].storeUrl;
                        td.dataset.FirstClass='editPlan';
                        td.dataset.SecondClass='editPlan';
                        td.dataset.csrf=mainContent.csrf;
                }
            }
            if(mainContent.type=='dashboard' && day==showDate)
            {
                td.classList.add('currentday');
            }

            // for (const key in  mainContent.plans) {
            //     if (Object.hasOwnProperty.call(mainContent.plans, key)) {
            //         const element = mainContent.plans[key];
            //         if((element.day==showDate) &&(element.duration=='full'))
            //         {
            //             td.style="color:#a8f0a8;";
            //             td.dataset.url=element.storeUrl;
            //             td.className='editPlan table_text';
            //             count++;
            //             break;
            //         }else{

            //             if((element.day==showDate) && (element.duration=='half') && (count==0))
            //             {
            //                 td.style="color:#b09f9f;";
            //                 FirstUrl=element.storeUrl;
            //                 SecondUrl=mainContent.storeUrl;
            //                 td.className='editHalfPlan table_text';
            //                 td.dataset.FirstUrl=FirstUrl;
            //                 td.dataset.SecondUrl=SecondUrl;
            //                 td.dataset.FirstClass='editPlan';
            //                 td.dataset.SecondClass='';
            //                 count++;

            //             }
            //             else
            //             {
            //                 if((element.day==showDate) && (element.duration=='half') && (count==1))
            //                 {
            //                     td.style="color:#a8f0a8;";
            //                     SecondUrl=element.storeUrl;
            //                     td.className='editHalfPlan table_text';
            //                     td.dataset.FirstUrl=FirstUrl;
            //                     td.dataset.SecondUrl=SecondUrl;
            //                     td.dataset.SecondClass='editPlan';
            //                     count++;
            //                     break;

            //                 }

            //             }
            //         }


            //     }
            // }
            // if(mainContent.type=='dashboard' && day==showDate)
            // {
            //     td.classList.add('currentday');
            // }
            // if(index=='7'){
            //     td.style="color:red;";
            // }else if(mainContent.type=='plan' && showDate!='' && count==0){

            //     // td.dataset.preMnUrl=mainContent.preMnUrl;
            //     // td.dataset.nextMnUrl=mainContent.nextMnUrl;
            //     td.dataset.storeUrl=mainContent.storeUrl;
            //     td.dataset.csrf=mainContent.csrf;
            //     td.dataset.date = JSON.stringify(mainContent.year+'-'+mainContent.monthNo+'-'+showDate) ;
            //     td.dataset.showdate = JSON.stringify(showDate+' '+mainContent.month+','+mainContent.year) ;
            //     td.dataset.works = JSON.stringify(mainContent.works) ;
            //     td.dataset.durations = JSON.stringify(mainContent.durations) ;
            //     td.dataset.adminHQ = JSON.stringify(mainContent.adminHQ) ;
            //     td.addEventListener("click", (evt)=>{
            //         showPlanFormData({
            //             // preMnUrl:evt.currentTarget.dataset.preMnUrl,
            //             // nextMnUrl:evt.currentTarget.dataset.nextMnUrl,
            //             url:evt.currentTarget.dataset.storeUrl,
            //             works:JSON.parse(evt.currentTarget.dataset.works),
            //             durations:JSON.parse(evt.currentTarget.dataset.durations),
            //             adminHQ:JSON.parse(evt.currentTarget.dataset.adminHQ),
            //             date:JSON.parse(evt.currentTarget.dataset.date),
            //             showdate:JSON.parse(evt.currentTarget.dataset.showdate),
            //             csrf:evt.currentTarget.dataset.csrf});
            //             initializeWorkTypeChange();
            //         closePopUpForm();
            //         storePopUpForm();
            //     });
            // }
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
