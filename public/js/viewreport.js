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
    var tr=createTableHeader(['#','Work Type','Duration','Remarks'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});

    if(mainContent.reports!=undefined)
    {
        for (const i in mainContent.reports.reports) {
            let report = mainContent.reports.reports[i];
            // let medicine='';
            // for (const j in report.medicines)
            // {
            //     medicine=medicine+report.medicines[j];

            //     if(j!=report.medicines.length-1)
            //     {
            //         medicine=medicine+',';
            //     }
            // }
            var tr=createTableBody([report.srNo,report.field,report.duration+' Day',report.remarks]) ;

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
    var form = createHtmlElement({tag:"form",id:"reportForm",className:'formDiv grid',style:'text-align:center;'});
    form.appendChild(createHtmlElement({tag:"label",innerText:'Date : '+((mainContent.plans!=undefined)?mainContent.plans.showdate:(mainContent.reports!=undefined)?mainContent.reports.showdate:mainContent.showdate),style:'grid-column: 1 / 3;'}));
    form.appendChild(createHtmlElement({tag:"input",value:((mainContent.plans!=undefined)?mainContent.plans.date:(mainContent.reports!=undefined)?mainContent.reports.date:mainContent.date),id:"report_date",name:"report_date",type:"hidden"}));
    form.appendChild(createHtmlElement({tag:"input",disabled:'',name:"checked",type:"hidden"}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.plans!=undefined)?mainContent.plans.field:(mainContent.reports!=undefined)?mainContent.reports.field:''),id:"type",name:"type_id",innerText:"Work Type",list:mainContent.works}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.plans!=undefined)?mainContent.plans.duration:(mainContent.reports!=undefined)?mainContent.reports.duration:''),id:"duration",name:"duration",innerText:"Duration",list:mainContent.durations}));


    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.reports==undefined)?"Add New Report Details":'Edit Report Details')});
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
        var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.reports==undefined)?"Save":'Update'),});
        input.dataset.url=((mainContent.plans!=undefined)?mainContent.plans.url:(mainContent.reports!=undefined)?mainContent.reports.url:mainContent.url);
        // ((mainContent.plans==undefined)?mainContent.url:mainContent.plans.url);
        input.dataset.csrf = mainContent.csrf;
        form.appendChild(input);
    }


    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
function fieldDetailsContentReport(mainContent)
{
    let div =createHtmlElement({tag:"div"});

    var casefield ='';
   for (let index = 0; index < mainContent.content.length; index++) {
       const element1 = mainContent.content[index];
        for (const key in element1) {
            if (Object.hasOwnProperty.call(element1, key)) {
                const element = element1[key];
                switch (key)
                {
                    case "multilocation":

                        for (let index = 0; index < element1.count; index++) {
                            let outerUL =createHtmlElement({tag:"ul",className:"scrollbar"});
                            for (const i in element)
                            {
                                let locationData=element[i];
                                let locationLi =createHtmlElement({tag:"li",className:"locationLi list",style:"background-color:#e6e0e0;"});
                                    let gridDiv =createHtmlElement({tag:"div",className:"grid"});
                                        var firstdiv=createHtmlElement({tag:"div",});
                                            var checkbox=createHtmlElement({tag:"input",value:locationData['id'],name:"location_id["+i+"]",type:"checkbox",id:"location"+locationData['id'],className:"location"});
                                            firstdiv.appendChild(checkbox);
                                            var label=createHtmlElement({tag:"label",for:"location"+locationData['id'],innerText:locationData['name']});
                                            firstdiv.appendChild(label);
                                        gridDiv.appendChild(firstdiv);
                                        var img=createHtmlElement({tag:"span",className:'downArrow'});
                                        gridDiv.appendChild(img);
                                    locationLi.appendChild(gridDiv);
                                outerUL.appendChild(locationLi);
                                    let visitableUL =createHtmlElement({tag:"ul"});

                                    if(locationData.doc.length>0)
                                    {
                                        let docLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi doctorli list"});
                                            var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'doctor'+locationData['id']});
                                            docLi.appendChild(checkbox);
                                            var label=createHtmlElement({tag:"label",innerText:'Doctor',className:"visitabletypename",for:('doctor'+locationData['id'])});
                                            docLi.appendChild(label);
                                            visitableUL.appendChild(docLi);
                                            let visitabledocUL =createHtmlElement({tag:"ul"});
                                                for (const ii in locationData.doc)
                                                {
                                                    let doc=locationData.doc[ii];
                                                    let docLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
                                                        var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+doc['id'],name:"visitable_id["+i+"][]",type:"checkbox",id:"doc"+doc['id'],className:"visitable"});
                                                        docLi.appendChild(checkbox);

                                                        var label=createHtmlElement({tag:"label",className:"VisibleName",for:"doc"+doc['id'],innerText:doc['name']+' ( '+doc.speciality+' Specialities ) - '+doc.phone})
                                                        docLi.appendChild(label);
                                                    visitabledocUL.appendChild(docLi);
                                                }
                                            docLi.appendChild(visitabledocUL);
                                        locationLi.appendChild(visitableUL);
                                    }
                                    if(locationData.cip.length>0)
                                    {
                                        // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                                        let cipLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi cipLi list"});
                                            var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'cipheading'+locationData['id']});
                                            cipLi.appendChild(checkbox);
                                            var label=createHtmlElement({tag:"label",innerText:'Cip',className:"visitabletypename",for:'cipheading'+locationData['id']});
                                            cipLi.appendChild(label);
                                            visitableUL.appendChild(cipLi);
                                            let visitablecipUL =createHtmlElement({tag:"ul"});
                                                for (const iii in locationData.cip)
                                                {
                                                    let cip=locationData.cip[iii];
                                                    let cipLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
                                                        var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+cip['id'],name:"visitable_id["+i+"][]",type:"checkbox",id:"cip"+cip['id'],className:"visitable"});
                                                        cipLi.appendChild(checkbox);
                                                        var label=createHtmlElement({tag:"label",className:"VisibleName",for:"cip"+cip['id'],innerText:cip['name']+' ( '+cip.associated_hospital+' Hospital ) - '+cip.phone})
                                                        cipLi.appendChild(label);
                                                    visitablecipUL.appendChild(cipLi);
                                                }
                                                cipLi.appendChild(visitablecipUL);
                                            locationLi.appendChild(visitableUL);
                                    }
                                    if(locationData.chemist.length>0)
                                    {
                                        // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                                        let chemistLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi cipLi list"});
                                            var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'cipheading'+locationData['id']});
                                            chemistLi.appendChild(checkbox);
                                            var label=createHtmlElement({tag:"label",innerText:'Chemist',className:"visitabletypename",for:'cipheading'+locationData['id']});
                                            chemistLi.appendChild(label);
                                            visitableUL.appendChild(chemistLi);
                                            let visitablecipUL =createHtmlElement({tag:"ul"});
                                                for (const iii in locationData.chemist)
                                                {
                                                    let chemist=locationData.chemist[iii];
                                                    let chemistLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
                                                        var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+chemist['id'],name:"chemist_id["+i+"][]",type:"checkbox",id:"chemist"+chemist['id'],className:"visitable"});
                                                        chemistLi.appendChild(checkbox);
                                                        var label=createHtmlElement({tag:"label",className:"VisibleName",for:"chemist"+chemist['id'],innerText:chemist['name']+' ( '+chemist.contact_person+' ) - '+chemist.phone})
                                                        chemistLi.appendChild(label);
                                                    visitablecipUL.appendChild(chemistLi);
                                                }
                                                chemistLi.appendChild(visitablecipUL);
                                            locationLi.appendChild(visitableUL);
                                    }

                            }
                            div.appendChild(outerUL);
                        }
                        var tableSection = createHtmlElement({tag:"div",className:"scrollbar"});
                        var table = createHtmlElement({
                            tag:"table",
                            id:"ReportTable",
                            className:'table ',
                            style:"width: 100%;"
                        });
                        var thead = createHtmlElement({tag:"thead",style:"position: sticky;top: 0;"});
                        var tr=createTableHeader(['Name','Visit / Not Visit','Medicine','Remarks']);
                        thead.appendChild(tr);
                        table.appendChild(thead);
                        var tbody = createHtmlElement({tag:"tbody"});
                        sr=1;
                        for (let index = 0; index < element1.count; index++) {

                            for (const i in element)
                            {
                                let locationData=element[i];
                                if(locationData.doc.length>0)
                                {
                                    for (const ii in locationData.doc)
                                    {
                                        let doc=locationData.doc[ii];
                                        var value=locationData['id']+'_'+doc['id'];
                                        var divsection =createHtmlElement({tag:"div"});
                                        var vid =createHtmlElement({tag:"label",type:"text",innerText:doc['name']+' - '+locationData['name']});
                                        divsection.appendChild(vid);
                                        var id =createHtmlElement({tag:"input",type:"hidden",value:value,name:"id["+i+"]"});
                                        divsection.appendChild(id);
                                        var tr=createTableBody([
                                            divsection,
                                            createFieldSet({tag:"select",value:'',id:"visit_id",name:"visit_id["+i+"]",list:element1.visit}),
                                            createFieldSet({tag:"select",value:'',id:"medicine_id",name:"medicine_id["+i+"]",list:element1.medicine}),
                                            createFieldSet({tag:"input",value:'',id:'remarks',name:"remarks["+i+"]"}),
                                        ]) ;
                                        tbody.appendChild(tr);

                                    }

                                }
                                if(locationData.cip.length>0)
                                {
                                    for (const ii in locationData.cip)
                                    {
                                        let cip=locationData.cip[ii];
                                        var value=locationData['id']+'_'+cip['id'];
                                        var divsection =createHtmlElement({tag:"div"});
                                        var vid =createHtmlElement({tag:"label",type:"text",innerText:chemist['name']+' - '+locationData['name']});
                                        divsection.appendChild(vid);
                                        var id =createHtmlElement({tag:"input",type:"hidden",value:value,name:"id["+i+"]"});
                                        divsection.appendChild(id);
                                        var tr=createTableBody([
                                            divsection,
                                            createFieldSet({tag:"select",value:'',id:"visit_id",name:"visit_id["+i+"]",list:element1.visit}),
                                            createFieldSet({tag:"select",value:'',id:"medicine_id",name:"medicine_id["+i+"]",list:element1.medicine}),
                                            createFieldSet({tag:"input",value:'',id:'remarks',name:"remarks["+i+"]"}),
                                        ]) ;
                                        tbody.appendChild(tr);

                                    }

                                }
                                 if(locationData.chemist.length>0)
                                {
                                    for (const ii in locationData.chemist)
                                    {
                                        let chemist=locationData.chemist[ii];
                                        var value=locationData['id']+'_'+chemist['id'];
                                        var divsection =createHtmlElement({tag:"div"});
                                        var vid =createHtmlElement({tag:"label",type:"text",innerText:chemist['name']+' - '+locationData['name']});
                                        divsection.appendChild(vid);
                                        var id =createHtmlElement({tag:"input",type:"hidden",value:value,name:"id["+i+"]"});
                                        divsection.appendChild(id);
                                        var tr=createTableBody([
                                            divsection,
                                            createFieldSet({tag:"select",value:'',id:"visit_id",name:"visit_id["+i+"]",list:element1.visit}),
                                            createFieldSet({tag:"select",value:'',id:"medicine_id",name:"medicine_id["+i+"]",list:element1.medicine}),
                                            createFieldSet({tag:"input",value:'',id:'remarks',name:"remarks["+i+"]"}),
                                        ]) ;
                                        tbody.appendChild(tr);

                                    }

                                }
                                    // if(locationData.cip.length>0)
                                    // {
                                    //     // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                                    //     let cipLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi cipLi list"});
                                    //         var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'cipheading'+locationData['id']});
                                    //         cipLi.appendChild(checkbox);
                                    //         var label=createHtmlElement({tag:"label",innerText:'Cip',className:"visitabletypename",for:'cipheading'+locationData['id']});
                                    //         cipLi.appendChild(label);
                                    //         visitableUL.appendChild(cipLi);
                                    //         let visitablecipUL =createHtmlElement({tag:"ul"});
                                    //             for (const iii in locationData.cip)
                                    //             {
                                    //                 let cip=locationData.cip[iii];
                                    //                 let cipLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
                                    //                     var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+cip['id'],name:"visitable_id["+i+"][]",type:"checkbox",id:"cip"+cip['id'],className:"visitable"});
                                    //                     cipLi.appendChild(checkbox);
                                    //                     var label=createHtmlElement({tag:"label",className:"VisibleName",for:"cip"+cip['id'],innerText:cip['name']+' ( '+cip.associated_hospital+' Hospital ) - '+cip.phone})
                                    //                     cipLi.appendChild(label);
                                    //                 visitablecipUL.appendChild(cipLi);
                                    //             }
                                    //             cipLi.appendChild(visitablecipUL);
                                    //         locationLi.appendChild(visitableUL);
                                    // }
                                    // if(locationData.chemist.length>0)
                                    // {
                                    //     // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                                    //     let chemistLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi cipLi list"});
                                    //         var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'cipheading'+locationData['id']});
                                    //         chemistLi.appendChild(checkbox);
                                    //         var label=createHtmlElement({tag:"label",innerText:'Chemist',className:"visitabletypename",for:'cipheading'+locationData['id']});
                                    //         chemistLi.appendChild(label);
                                    //         visitableUL.appendChild(chemistLi);
                                    //         let visitablecipUL =createHtmlElement({tag:"ul"});
                                    //             for (const iii in locationData.chemist)
                                    //             {
                                    //                 let chemist=locationData.chemist[iii];
                                    //                 let chemistLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
                                    //                     var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+chemist['id'],name:"chemist_id["+i+"][]",type:"checkbox",id:"chemist"+chemist['id'],className:"visitable"});
                                    //                     chemistLi.appendChild(checkbox);
                                    //                     var label=createHtmlElement({tag:"label",className:"VisibleName",for:"chemist"+chemist['id'],innerText:chemist['name']+' ( '+chemist.contact_person+' ) - '+chemist.phone})
                                    //                     chemistLi.appendChild(label);
                                    //                 visitablecipUL.appendChild(chemistLi);
                                    //             }
                                    //             chemistLi.appendChild(visitablecipUL);
                                    //         locationLi.appendChild(visitableUL);
                                    // }

                            }

                        }
                        if(tbody.children.length == 0)
                            {
                                var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
                                td.setAttribute("colspan", 5);
                                var tr=createHtmlElement({tag:"tr"});
                                tr.appendChild(td);
                                tbody.appendChild(tr);
                            }
                        table.appendChild(tbody);
                        tableSection.appendChild(table);
                        div.appendChild(tableSection);


                    break;
                    case "adminHQ":
                        for (let index = 0; index < element1.count; index++) {
                            div.appendChild(createFieldSet({tag:"select",value:'',id:"location_id",name:"location_id",innerText:"Location",list:[element1.adminHQ]}));
                        }

                        break;
                    case "allPlanLocation":
                        for (let index = 0; index < element1.count; index++) {
                            var id="location_id";
                            var name="location_id";
                            var innerText="Location";
                            var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[0].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[0].location_id:'');
                            if(element1.field=="3")
                            {

                                div.className='grid';
                                if(index==1)
                                {
                                    id="location_idTo";
                                    name="location_idTo";
                                    innerText="To Location";
                                    var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[0].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[0].location_id:'');
                                }
                                else if(index==0)
                                {
                                    id="location_idFrom";
                                    name="location_idFrom";
                                    innerText="From Location";
                                    var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[1].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[1].location_id:'');
                                }
                            }
                            div.appendChild(createFieldSet({tag:"select",value:value,id:id,name:name,innerText:innerText,list:element1.allPlanLocation,}));
                        }
                        break;
                    case "remarks":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.reports!=undefined)?mainContent.reports.remarks:'');
                            div.appendChild(createFieldSet({tag:"textarea",value:value,id:'remarks',name:'remarks',innerText:'Remarks'}));
                        }
                        break;
                    case "purpose":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.reports!=undefined)?mainContent.reports.purpouse.purpouse:'');
                            div.appendChild(createFieldSet({tag:"textarea",value:value,id:'purpose',name:'purpose',innerText:'Purpose'}));
                        }
                        break;
                    case "noOf":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.reports!=undefined)?mainContent.reports.cme.visit_count:'');
                            div.appendChild(createFieldSet({tag:"input",value:value,id:'noOf',name:'noOf',innerText:'Total no. Of Dr / CIP visited'}));
                        }
                        break;
                    case "cost":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.reports!=undefined)?mainContent.reports.cme.cost:'');
                            div.appendChild(createFieldSet({tag:"input",value:value,id:'cost',name:'cost',innerText:'Cost ( Tentative )'}));
                        }
                        break;
                    case "km":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[index].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[index].location_id:'');
                            div.appendChild(createFieldSet({tag:"input",value:value,id:'km',name:'km',innerText:'Km Travellled'}));
                        }
                        break;
                    case "mode":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[index].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[index].location_id:'');
                            div.appendChild(createFieldSet({tag:"input",value:value,id:'mode',name:'mode',innerText:'Mode of Transportation'}));
                        }
                        break;
                    case "allDoctorLocation":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[index].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[index].location_id:'');
                            div.appendChild(createFieldSet({tag:"select",value:((mainContent.plans==undefined)?element1.location:mainContent.plans.locplan[0].location_id),id:"location_id",name:"location_id",innerText:"Location",list:element1.allDoctorLocation}));
                        }
                        casefield= "allDoctorLocation";
                        break;
                    case "allDoctor":
                        for (let index = 0; index < element1.count; index++) {
                            var value=((mainContent.plans!=undefined)?mainContent.plans.locplan[index].location_id:(mainContent.reports!=undefined)?mainContent.reports.locplan[index].location_id:'');
                            div.appendChild(createFieldSet({tag:"select",value:'',id:"visitable_id",name:"visitable_id",innerText:"Doctor",list:element1.allDoctor}));
                        }
                        break;
                    default:
                    break;
                }

            }
        }
   }
   document.getElementById('FieldDetails').innerHTML='';

    document.getElementById('FieldDetails').appendChild(div);
    if(casefield=="allDoctorLocation"){
        document.querySelector("#location_id").addEventListener('change',function(evt){
             CallForshowTable(evt.target.selectedOptions[0]);
         });

         if(mainContent.plans!=undefined){
             CallForshowTable(document.querySelector("#location_id").selectedOptions[0]);
         }
         document.querySelector("#visitable_id").dataset.selectedOptions = mainContent.plans.locplan[0].visitables[0].id;

     }
}
