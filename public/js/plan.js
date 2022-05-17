initializeWorkTypeChange=()=>{
    document.querySelector("#type").addEventListener('change',function(evt){
        let element = createHtmlElement({tag:"a"});
            element.dataset.url = evt.target.selectedOptions[0].dataset.url;
            CallForshowTable(element);
        });
    }
initializeCalenderevent=()=>{
    document.querySelectorAll(".calenderevent").forEach((ele,i,arr)=>{
        ele.addEventListener('click',function(evt){
            let element = createHtmlElement({tag:"a"});
                element.dataset.url = evt.currentTarget.dataset.url;
                window.sessionStorage.setItem("url", evt.currentTarget.dataset.url);
                CallForshowTable(element);
            });
    });

}
let visitableChangeFunction = checkbox =>{
    let visitableUl = checkbox.parentNode.parentNode;
    let allChecked = false;
    let allUnChecked = false;
    visitableUl.querySelectorAll("input").forEach(e=>{
        if(e.checked){
            allChecked = true;
        }else{
            allUnChecked = true;
        }
    });
     let visitabletypeCheckbox=checkbox.parentNode.parentNode.parentNode.querySelector(".visitabletype");
    let locationInput = checkbox.parentNode.parentNode.parentNode.parentNode.parentNode.firstChild.firstChild.querySelector("input");
    if(allChecked && allUnChecked){
        visitabletypeCheckbox.checked = false;
        visitabletypeCheckbox.indeterminate = true;
    }else if(!allChecked && allUnChecked){
        visitabletypeCheckbox.checked = false;
        visitabletypeCheckbox.indeterminate = false;
    }else if(allChecked && !allUnChecked){
        visitabletypeCheckbox.checked = true;
        visitabletypeCheckbox.indeterminate = false;
    }


    let allChecked1 = false;
    let allUnChecked1 = false;
    let allIndeterminate=false;
    checkbox.parentNode.parentNode.parentNode.parentNode.parentNode.querySelectorAll(".visitabletype").forEach(e=>{
        if(e.checked){
            allChecked1 = true;
        }else{
            if(e.indeterminate)
            {
                allIndeterminate=true;
            }
            else
            {
                allUnChecked1 = true;
            }
        }
    });
    if(allChecked1 && allUnChecked1){
         locationInput.checked = false;
        locationInput.indeterminate = true;
    }else if(!allChecked1 && allUnChecked1 && allIndeterminate){

        locationInput.checked = false;
        locationInput.indeterminate = true;
    }else if(!allChecked1 && allUnChecked1 && !allIndeterminate){

        locationInput.checked = false;
        locationInput.indeterminate = false;
    }else if(allChecked1 && !allUnChecked1 && allIndeterminate){
        locationInput.checked = false;
        locationInput.indeterminate = true;
    }
    else if(!allChecked1 && !allUnChecked1 && allIndeterminate){
        locationInput.checked = false;
        locationInput.indeterminate = true;
    }
    else if(allChecked1 && !allUnChecked1 && !allIndeterminate){
        locationInput.checked =true;
        locationInput.indeterminate = false;
    }
};

initialiseSelectField=(mainContent)=>{

    var storeDatalocplan=mainContent.plans.locplan;
    for (const key in storeDatalocplan) {
        if (Object.hasOwnProperty.call(storeDatalocplan, key)) {
            const element = storeDatalocplan[key];
            for (const key in element.visitables) {
                if (Object.hasOwnProperty.call(element.visitables, key)) {
                    const elementvisitables = element.visitables[key];
                    if(elementvisitables.class.indexOf("Chemist")>-1){
                        let checkbox = document.querySelector("input[name*='chemist_id'][value='"+element.location_id+"_"+elementvisitables.id+"']");
                        checkbox.checked = true;
                        visitableChangeFunction(checkbox);
                    //   inputfield.checked=true;
                    }
                    else  if(elementvisitables.class.indexOf("Visitable")>-1){
                        let checkbox = document.querySelector("input[name*='visitable_id'][value='"+element.location_id+"_"+elementvisitables.id+"']");
                        checkbox.checked = true;
                        visitableChangeFunction(checkbox);
                        // inputfield.checked=true;
                      }


                }
            }
        }
    }
    //
}


let visitableClicked = (evt)=>{
    visitableChangeFunction(evt.currentTarget);
};

initialiseHideShow=()=>{
    document.querySelectorAll(".locationLi").forEach(element => {
        element.addEventListener('click',function(evt){
            button_area = evt.currentTarget;
            if(button_area.classList.contains('show')){
                button_area.classList.remove('show');
            }else{
                document.querySelectorAll(".locationLi.show").forEach(ele=>{
                    ele.classList.remove("show");
                });
                button_area.classList.add('show');
            }
        });
    });
    document.querySelectorAll(".visitable,.VisibleNameLi,.visitabletype").forEach(element => {
        element.addEventListener('click',function(evt){
            evt.stopPropagation();
        });
    });
    document.querySelectorAll(".location").forEach(element => {
        element.addEventListener('click',function(evt){
            evt.stopPropagation();
            let checkbox = evt.currentTarget;
            let locationLi = checkbox.parentNode.parentNode.parentNode;
            if (!locationLi.classList.contains('show')) {
                document.querySelectorAll(".locationLi.show").forEach(ele=>{
                    ele.classList.remove("show");
                });
                locationLi.classList.add('show');
            }
        });
    });
    document.querySelectorAll(".location").forEach(element => {
        element.addEventListener('change',function(evt){
            evt.stopPropagation();
            let input = evt.currentTarget;
                input.parentNode.parentNode.parentNode.querySelectorAll("input").forEach(ele=>{
                    ele.checked = input.checked;
                    ele.indeterminate = false;
                });
        });
    });


    document.querySelectorAll(".visitabletype,.visitabletypename").forEach(element => {
        element.addEventListener('change',function(evt){
            evt.stopPropagation();
            let input = evt.currentTarget;
                input.parentNode.querySelectorAll("input").forEach(ele=>{
                    ele.checked = input.checked;
                    ele.indeterminate = false;
                });

            let allChecked = false;
            let allUnChecked = false;
            input.parentNode.parentNode.querySelectorAll("input").forEach(ele=>{
                    if(ele.checked){
                        allChecked = true;
                    }else{
                        allUnChecked = true;
                    }
                });
            let locationInput = input.parentNode.parentNode.parentNode.firstChild.firstChild.querySelector("input");
            if(allChecked && allUnChecked){
                locationInput.checked = false;
                locationInput.indeterminate = true;
            }else if(!allChecked && allUnChecked){
                locationInput.checked = false;
                locationInput.indeterminate = false;
            }else if(allChecked && !allUnChecked){
                locationInput.checked = true;
                locationInput.indeterminate = false;
            }

        });
    });
    document.querySelectorAll(".visitable,.VisibleName").forEach(element => {
        element.addEventListener('change',visitableClicked);
    });
}
function planContent(mainContent){

    document.getElementById("mainSection").innerHTML='';
    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > Plan',});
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
function showPlanFormData(mainContent)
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
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.plans==undefined)?"Add New Details":'Edit  Details')});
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

function fieldDetailsContent(mainContent)
// {
//     let div =createHtmlElement({tag:"div"});
//    for (const key in mainContent.content) {
//        if (Object.hasOwnProperty.call(mainContent.content, key)) {
//            const element = mainContent.content[key];
//            switch (key) {
//                 case "multilocation":
//                     for (let index = 0; index < mainContent.content.count; index++) {
//                         let outerUL =createHtmlElement({tag:"ul"});
//                         for (const i in element)
//                         {
//                             let locationData=element[i];
//                             let locationLi =createHtmlElement({tag:"li",className:"locationLi list"});
//                                 let gridDiv =createHtmlElement({tag:"div",className:"grid"});
//                                     var firstdiv=createHtmlElement({tag:"div",});
//                                         var checkbox=createHtmlElement({tag:"input",value:locationData['id'],name:"location_id["+i+"]",type:"checkbox",id:"location"+locationData['id'],className:"location"});
//                                         firstdiv.appendChild(checkbox);
//                                         var label=createHtmlElement({tag:"label",for:"location"+locationData['id'],innerText:locationData['name']});
//                                         firstdiv.appendChild(label);
//                                     gridDiv.appendChild(firstdiv);
//                                     var img=createHtmlElement({tag:"span",className:'downArrow'});
//                                     gridDiv.appendChild(img);
//                                 locationLi.appendChild(gridDiv);
//                             outerUL.appendChild(locationLi);
//                                 let visitableUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});

//                                 if(locationData.doc.length>0)
//                                 {
//                                     let docLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi doctorli list"});
//                                         var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'doctor'+locationData['id']});
//                                         docLi.appendChild(checkbox);
//                                         var label=createHtmlElement({tag:"label",innerText:'Doctor',className:"visitabletypename",for:('doctor'+locationData['id'])});
//                                         docLi.appendChild(label);
//                                         visitableUL.appendChild(docLi);
//                                         let visitabledocUL =createHtmlElement({tag:"ul"});
//                                             for (const ii in locationData.doc)
//                                             {
//                                                 let doc=locationData.doc[ii];
//                                                 let docLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
//                                                     var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+doc['id'],name:"visitable_id["+i+"][]",type:"checkbox",id:"doc"+doc['id'],className:"visitable"});
//                                                     docLi.appendChild(checkbox);

//                                                     var label=createHtmlElement({tag:"label",className:"VisibleName",for:"doc"+doc['id'],innerText:doc['name']+' ( '+doc.speciality+' Specialities ) - '+doc.phone})
//                                                     docLi.appendChild(label);
//                                                 visitabledocUL.appendChild(docLi);
//                                             }
//                                         docLi.appendChild(visitabledocUL);
//                                     locationLi.appendChild(visitableUL);
//                                 }
//                                 if(locationData.cip.length>0)
//                                 {
//                                     // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
//                                     let cipLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi cipLi list"});
//                                         var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'cipheading'+locationData['id']});
//                                         cipLi.appendChild(checkbox);
//                                         var label=createHtmlElement({tag:"label",innerText:'Cip',className:"visitabletypename",for:'cipheading'+locationData['id']});
//                                         cipLi.appendChild(label);
//                                         visitableUL.appendChild(cipLi);
//                                         let visitablecipUL =createHtmlElement({tag:"ul"});
//                                             for (const iii in locationData.cip)
//                                             {
//                                                 let cip=locationData.cip[iii];
//                                                 let cipLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
//                                                     var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+cip['id'],name:"visitable_id["+i+"][]",type:"checkbox",id:"cip"+cip['id'],className:"visitable"});
//                                                     cipLi.appendChild(checkbox);
//                                                     var label=createHtmlElement({tag:"label",className:"VisibleName",for:"cip"+cip['id'],innerText:cip['name']+' ( '+cip.associated_hospital+' Hospital ) - '+cip.phone})
//                                                     cipLi.appendChild(label);
//                                                 visitablecipUL.appendChild(cipLi);
//                                             }
//                                             cipLi.appendChild(visitablecipUL);
//                                         locationLi.appendChild(visitableUL);
//                                 }
//                                 if(locationData.chemist.length>0)
//                                 {
//                                     // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
//                                     let chemistLi =createHtmlElement({tag:"li",className:"VisibleHeaderLi cipLi list"});
//                                         var checkbox=createHtmlElement({tag:"input",type:"checkbox",className:"visitabletype",id:'cipheading'+locationData['id']});
//                                         chemistLi.appendChild(checkbox);
//                                         var label=createHtmlElement({tag:"label",innerText:'Chemist',className:"visitabletypename",for:'cipheading'+locationData['id']});
//                                         chemistLi.appendChild(label);
//                                         visitableUL.appendChild(chemistLi);
//                                         let visitablecipUL =createHtmlElement({tag:"ul"});
//                                             for (const iii in locationData.chemist)
//                                             {
//                                                 let chemist=locationData.chemist[iii];
//                                                 let chemistLi =createHtmlElement({tag:"li",className:"VisibleNameLi list"});
//                                                     var checkbox=createHtmlElement({tag:"input",value:locationData['id']+'_'+chemist['id'],name:"chemist_id["+i+"][]",type:"checkbox",id:"chemist"+chemist['id'],className:"visitable"});
//                                                     chemistLi.appendChild(checkbox);
//                                                     var label=createHtmlElement({tag:"label",className:"VisibleName",for:"chemist"+chemist['id'],innerText:chemist['name']+' ( '+chemist.contact_person+' ) - '+chemist.phone})
//                                                     chemistLi.appendChild(label);
//                                                 visitablecipUL.appendChild(chemistLi);
//                                             }
//                                             chemistLi.appendChild(visitablecipUL);
//                                         locationLi.appendChild(visitableUL);
//                                 }

//                         }
//                         div.appendChild(outerUL);
//                     }

//                    break;
//                 case "adminHQ":
//                     for (let index = 0; index < mainContent.content.count; index++) {
//                         div.appendChild(createFieldSet({tag:"select",value:'',id:"location_id",name:"location_id",innerText:"Location",list:[mainContent.content.adminHQ]}));
//                     }

//                     break;
//                 case "allPlanLocation":
//                     for (let index = 0; index < mainContent.content.count; index++) {
//                         var id="location_id";
//                         var name="location_id";
//                         var innerText="Location";
//                         var value=((mainContent.plans==undefined)?'':mainContent.plans.locplan[0].location_id);
//                         if(mainContent.content.field=="3")
//                         {
//                             div.className='grid';
//                             if(index==1)
//                             {
//                                 id="location_idTo";
//                                 name="location_idTo";
//                                 innerText="To Location";
//                                 var value=((mainContent.plans==undefined)?'':mainContent.plans.locplan[0].location_id);
//                             }
//                             else if(index==0)
//                             {
//                                 id="location_idFrom";
//                                 name="location_idFrom";
//                                 innerText="From Location";
//                                 var value=((mainContent.plans==undefined)?'':mainContent.plans.locplan[1].location_id);
//                             }
//                         }
//                         div.appendChild(createFieldSet({tag:"select",value:value,id:id,name:name,innerText:innerText,list:mainContent.content.allPlanLocation,}));
//                     }
//                     break;
//                 default:
//                    break;
//            }
//        }
//    }
//    document.getElementById('FieldDetails').innerHTML='';

//     document.getElementById('FieldDetails').appendChild(div);
// }
{
    let div =createHtmlElement({tag:"div",className:"grid"});

   for (let index = 0; index < mainContent.content.length; index++) {
       const element1 = mainContent.content[index];
        for (const key in element1) {
            if (Object.hasOwnProperty.call(element1, key)) {
                const element = element1[key];
                switch (key)
                {
                    case "multilocation":
                        for (let index = 0; index < element1.count; index++) {
                            let outerUL =createHtmlElement({tag:"ul"});
                            for (const i in element)
                            {
                                let locationData=element[i];
                                let locationLi =createHtmlElement({tag:"li",className:"locationLi list"});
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
                                    let visitableUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});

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
                            var value=((mainContent.plans==undefined)?'':mainContent.plans.locplan[0].location_id);
                            if(element1.field=="3")
                            {
                                div.className='grid';
                                if(index==1)
                                {
                                    id="location_idTo";
                                    name="location_idTo";
                                    innerText="To Location";
                                    var value=((mainContent.plans==undefined)?'':mainContent.plans.locplan[0].location_id);
                                }
                                else if(index==0)
                                {
                                    id="location_idFrom";
                                    name="location_idFrom";
                                    innerText="From Location";
                                    var value=((mainContent.plans==undefined)?'':mainContent.plans.locplan[1].location_id);
                                }
                            }
                            div.appendChild(createFieldSet({tag:"select",value:value,id:id,name:name,innerText:innerText,list:element1.allPlanLocation,}));
                        }
                        break;
                    case "remarks":
                        for (let index = 0; index < element1.count; index++) {
                            div.appendChild(createFieldSet({tag:"textarea",value:value,id:'remarks',name:'remarks',innerText:'Remarks'}));
                        }
                        break;
                    case "purpose":
                        for (let index = 0; index < element1.count; index++) {
                            div.appendChild(createFieldSet({tag:"textarea",value:value,id:'purpose',name:'purpose',innerText:'Purpose'}));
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
}
