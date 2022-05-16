function showReportTable(mainContent){
    console.log(mainContent);

    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > Report',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Report Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);

    var div = createHtmlElement({tag:"div",className:'tableSearchArea gridreport'});
    report_data_url=mainContent.url;
    var fieldset =createHtmlElement({tag:"fieldset",className:"tableSelectHeading grid"});
    var h3=createHtmlElement({tag:"h4",innerText:"Employee : "});
    fieldset.appendChild(h3)
    var employeeSelect =createHtmlElement({tag:"select",name:"employee",value:mainContent.employees.selected,className:"tableSelectBox"});
    let employee=mainContent.employees.employees;
            for (const key in employee) {
                if (key != "selected") {
                    let optionData = {tag:"option",value:key,innerText:employee[key]};
                    if(employee.selected != null && key == employee.selected.id){
                        optionData.selected = "selected";
                    }
                    var option =createHtmlElement(optionData);
                    employeeSelect.appendChild(option);
                }
            }
    employeeSelect.dataset.url=mainContent.url;
    fieldset.appendChild(employeeSelect);
    div.appendChild(fieldset);


    var fieldset =createHtmlElement({tag:"fieldset",className:"tableSelectHeading grid"});
    var h3=createHtmlElement({tag:"h4",innerText:"Month-Year : "});
    fieldset.appendChild(h3)
    var monthYearSelect =createHtmlElement({tag:"select",name:"month_year",value:((mainContent.reportMonthYears==undefined)?"":mainContent.reportMonthYears.selected),className:"tableSelectBox"});
    if (mainContent.reportMonthYears!=undefined) {
         let monthYear= mainContent.reportMonthYears.dates;
        for (const key in monthYear) {
            if (Object.hasOwnProperty.call(monthYear, key)) {
                let optionData = {tag:"option",value:monthYear[key],innerText:monthYear[key]};
                if(monthYear[key] == mainContent.reportMonthYears.selected){
                    optionData.selected = "selected";
                }
                var option =createHtmlElement(optionData);
                monthYearSelect.appendChild(option);
                monthYearSelect.dataset.url=mainContent.url;
            }
        }
    }
    else
    {
        monthYearSelect.appendChild(createHtmlElement({tag:"option",innerText:'Choose Employee First'}));
    }


    fieldset.appendChild(monthYearSelect);
    div.appendChild(fieldset);


    var fieldset =createHtmlElement({tag:"fieldset",className:"tableSelectHeading grid"});
    var h3=createHtmlElement({tag:"h4",innerText:"Day : "});
    fieldset.appendChild(h3)
    var daySelect =createHtmlElement({tag:"select",name:"selected_date",value:((mainContent.reportDates==undefined)?"":mainContent.reportDates.selected),className:"tableSelectBox"});
    if (mainContent.reportDates!=undefined) {
        let day=mainContent.reportDates.dates;
        var flag=0;
        for (const key in day) {
            if (Object.hasOwnProperty.call(day, key)) {
                let optionData = {tag:"option",value:day[key],innerText:day[key]};
                if(day[key] == mainContent.reportDates.selected){
                    optionData.selected = true;
                    flag=1;
                }
                var option =createHtmlElement(optionData);
                daySelect.appendChild(option);
            }
        }
        if(flag==0)
        {
            let optionData = {tag:"option",value:mainContent.reportDates.selected,innerText:mainContent.reportDates.selected};
            optionData.selected = true;
            optionData.disabled = true;
            var option =createHtmlElement(optionData);
            daySelect.appendChild(option);
        }
        daySelect.dataset.url=mainContent.url;
    }
    else
    {
        daySelect.appendChild(createHtmlElement({tag:"option",innerText:'Choose Employee First'}));
    }
    fieldset.appendChild(daySelect);
    div.appendChild(fieldset);
    document.querySelector("#mainSection").appendChild(div);
    var table = createHtmlElement({
        tag:"table",
        id:"ReportTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Doctor / Cip Name','Call Notes','Medicine'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});

    if(mainContent.reports!=undefined)
    {
        for (const i in mainContent.reports.reports) {
            let report = mainContent.reports.reports[i];
            let medicine='';
            for (const j in report.medicines)
            {
                medicine=medicine+report.medicines[j];

                if(j!=report.medicines.length-1)
                {
                    medicine=medicine+',';
                }
            }
            var tr=createTableBody([report.srNo,report.visitable,report.callnotes,medicine]) ;

            tbody.appendChild(tr);
        }
    }
        if(tbody.children.length == 0)
        {
            var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
            td.setAttribute("colspan", 4);
            var tr=createHtmlElement({tag:"tr"});
            tr.appendChild(td);
            tbody.appendChild(tr);
        }
        table.appendChild(tbody);
        document.querySelector("#mainSection").appendChild(table);
        document.querySelector("#mainSection").appendChild(cretePagination((mainContent.reports==undefined)?"0":mainContent.reports));




}
function callForReportUrl(evt){
   var employee= document.getElementsByName('employee')[0].value;
   var month_year=document.getElementsByName('month_year')[0].value;
   var selected_date=document.getElementsByName('selected_date')[0].value;
   var url=report_data_url+'?employee='+employee+'&month_year='+month_year+'&selected_date='+selected_date;
   const myHeaders = new Headers();
    // myHeaders.append('Content-Type', 'application/json');
    myHeaders.append('Authorization','Bearer ' + window.sessionStorage.getItem("api-token"));
    myHeaders.append("X-Requested-With", "XMLHttpRequest");

    fetch(url,{headers: myHeaders}).then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
        })
    .then(displayMainSection);
}
function reportContent(mainContent){

    document.getElementById("mainSection").innerHTML='';
    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > Report',});
    div.appendChild(span);
    header.appendChild(div);
    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.querySelector("#mainSection").appendChild(header);



    var left_section=createHtmlElement({tag:"section",className:"left_section"});
        var calenderTable=createHtmlElement({tag:"table",id:"calenderTable"});
            var thead=createHtmlElement({tag:"thead"});
                var tr=createHtmlElement({tag:"tr"});
                    var th=createHtmlElement({tag:"th",className:"preCalenderIcon calenderevent"});
                    th.dataset.url=mainContent.preMnUrl;
                    tr.appendChild(th);
                    var th=createHtmlElement({tag:"th",innerText:mainContent.month+", "+mainContent.year});
                    th.colSpan="5";
                    tr.appendChild(th);
                    var th=createHtmlElement({tag:"th",className:"nextCalenderIcon calenderevent"});
                    th.dataset.url=mainContent.nextMnUrl;
                    tr.appendChild(th);
            thead.appendChild(tr);
                 var tr=createTableHeader(['mon','tue','wed','thu','fri','sat','sun']);
            thead.appendChild(tr);
        calenderTable.appendChild(thead);
        var tbody=createHtmlElement({tag:"tbody",id:"calender"});
        calenderTable.appendChild(tbody);


    left_section.appendChild(calenderTable);

document.querySelector('#mainSection').appendChild(left_section);


}
function showReportFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"planForm",className:'formDiv grid',style:'text-align:center;'});
    form.appendChild(createHtmlElement({tag:"label",innerText:'Date : '+((mainContent.plans!=undefined)?mainContent.plans.showdate:mainContent.showdate),style:'grid-column: 1 / 3;'}));
    form.appendChild(createHtmlElement({tag:"input",value:((mainContent.plans!=undefined)?mainContent.plans.date:mainContent.date),id:"plan_date",name:"plan_date",type:"hidden"}));
    form.appendChild(createHtmlElement({tag:"input",disabled:'',name:"checked",type:"hidden"}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.plans!=undefined)?mainContent.plans.field:''),id:"type",name:"type_id",innerText:"Work Type",list:mainContent.works}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.plans!=undefined)?mainContent.plans.duration:''),id:"duration",name:"duration",innerText:"Duration",list:mainContent.durations}));


    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.plans==undefined)?"Add New Report Details":'Edit Report Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    var fieldDetails =createHtmlElement({tag:"div",id:'FieldDetails',style:"grid-column: 1 / 3;"});
    if(mainContent.adminHQ!=undefined)
    {
        fieldDetails.appendChild(createFieldSet({tag:"select",value:'',id:"location_id",name:"location_id",innerText:"Location",list:[mainContent.adminHQ]}));

    }
    form.appendChild(fieldDetails);
    if(!mainContent.disabled)
    {
        var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.plans==undefined)?"Save":'Update'),});
        input.dataset.url=((mainContent.plans==undefined)?mainContent.url:mainContent.plans.url);
        input.dataset.csrf = mainContent.csrf;
        form.appendChild(input);
    }


    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
