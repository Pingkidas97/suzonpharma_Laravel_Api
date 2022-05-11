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
                        var FirstUrl='';
                        var SecondUrl='';
                        if((element.day==showDate) && (element.duration=='half') && (count==0))
                        {
                            td.style="color:#b09f9f;";
                            FirstUrl=element.storeUrl;
                            SecondUrl=mainContent.storeUrl;
                            td.className='editHalfPlan table_text';
                            count++;

                        }
                        else
                        {
                            if((element.day==showDate) && (element.duration=='half') && (count==1))
                            {
                                td.style="color:#a8f0a8;";
                                SecondUrl=element.storeUrl;
                                td.className='editHalfPlan table_text';
                                count++;
                                break;

                            }

                        }
                        td.addEventListener("click", (evt)=>{
                            showhalfPlanFormData({
                                firstUrl:FirstUrl,
                                secondUrl:SecondUrl,
                                csrf:mainContent.csrf});
                                // initializeWorkTypeChange();
                            closePopUpForm();
                            // storePopUpForm();
                        });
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


function showhalfPlanFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"planForm",className:'formDiv grid ',style:'text-align:center;'});


    var div =createHtmlElement({tag:"div",id:'PopUpForm',className:'halfPlanPopup'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose',style:"grid-column: 1 / 3;"});
    // var header1=createHtmlElement({tag:"h3",innerText:((mainContent.plans==undefined)?"Add New Details":'Edit  Details')});
    // header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);


    form.appendChild(fieldDetails);

    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButtonSlot',innerText:((mainContent.plans==undefined)?"Save":'Update'),});
    input.dataset.url=mainContent.firstUrl;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);
    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButtonSlot',innerText:((mainContent.plans==undefined)?"Save":'Update'),});
    input.dataset.url=mainContent.secondUrl;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
