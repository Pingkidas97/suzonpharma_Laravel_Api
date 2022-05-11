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
                        var firstUrl='';
                        var secondUrl='';
                        if((element.day==showDate) && (element.duration=='half') && (count==0))
                        {
                            td.style="color:#b09f9f;";
                            firstUrl=element.storeUrl;
                            secondUrl=mainContent.storeUrl;
                            td.className='editHalfPlan table_text';
                            count++;

                        }
                        else
                        {
                            if((element.day==showDate) && (element.duration=='half') && (count==1))
                            {
                                td.style="color:#a8f0a8;";
                                secondUrl=element.storeUrl;
                                td.className='editHalfPlan table_text';
                                count++;
                                break;

                            }

                        }
                        td.addEventListener("click", (evt)=>{
                            showhalfPlanFormData({
                                firstUrl:firstUrl,
                                secondUrl:secondUrl,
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
    var form = createHtmlElement({tag:"form",id:"planForm",className:'formDiv grid halfPlanPopup',style:'text-align:center;'});
    // form.appendChild(createHtmlElement({tag:"label",innerText:'Date : '+((mainContent.plans!=undefined)?mainContent.plans.showdate:mainContent.showdate),style:'grid-column: 1 / 3;'}));
    // form.appendChild(createHtmlElement({tag:"input",value:((mainContent.plans!=undefined)?mainContent.plans.date:mainContent.date),id:"plan_date",name:"plan_date",type:"hidden"}));
    // form.appendChild(createHtmlElement({tag:"input",disabled:'',name:"checked",type:"hidden"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.plans!=undefined)?mainContent.plans.field:''),id:"type",name:"type_id",innerText:"Work Type",list:mainContent.works}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.plans!=undefined)?mainContent.plans.duration:''),id:"duration",name:"duration",innerText:"Duration",list:mainContent.durations}));


    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    // var header1=createHtmlElement({tag:"h3",innerText:((mainContent.plans==undefined)?"Add New Details":'Edit  Details')});
    // header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    var fieldDetails =createHtmlElement({tag:"div",id:'FieldDetails',style:"grid-column: 1 / 3;"});
    if(mainContent.adminHQ!=undefined)
    {
        fieldDetails.appendChild(createFieldSet({tag:"select",value:'',id:"location_id",name:"location_id",innerText:"Location",list:[mainContent.adminHQ]}));

    }
    form.appendChild(fieldDetails);

    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.plans==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.plans==undefined)?mainContent.url:mainContent.plans.url);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);
    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.plans==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.plans==undefined)?mainContent.url:mainContent.plans.url);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
