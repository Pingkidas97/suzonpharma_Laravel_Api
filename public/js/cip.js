function showCipTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"CipTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    let data=[];
    let colspan=0;
    if(mainContent.view=='admin'){
        data = ['#','Name','Email','Ph No.','Associated Hospital','Action'];
        colspan=6;
    }
    else
    {
        data = ['#','Name','Email','Ph No.','Associated Hospital','Category','Status','Action'];
        colspan=8;
    }
    var tr=createTableHeader(data);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.cips) {
        let cip = mainContent.cips[i];
        let cipTableData={};
        //start status
        var outerDiv = createHtmlElement({tag:"div"});
        if(cip.status=='0')
        {
            var div = createHtmlElement({tag:"div",className:'button_area off'});
        }else{
            var div = createHtmlElement({tag:"div",className:'button_area'});
        }
        div.dataset.url=cip.statusUrl;
        var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        div.appendChild(button_div) ;
        outerDiv.appendChild(div);
        var input =createHtmlElement({tag:"input",type:'hidden',value:cip.status,id:'ball'});
        outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=cip.editUrl;
        //end action
        if(mainContent.view=='admin'){
            cipTableData.srNo=cip.srNo;
            cipTableData.name=cip.name;
            cipTableData.email=cip.email;
            cipTableData.phone=cip.phone;
            cipTableData.hospital=cip.associated_hospital;
            cipTableData.action=img;
            //  var tr=createTableBody([cip.srNo,cip['name'],cip['email'],cip['phone'],cip.associated_hospital,img]) ;
        }
        else
        {
            cipTableData.srNo=cip.srNo;
            cipTableData.name=cip.name;
            cipTableData.email=cip.email;
            cipTableData.phone=cip.phone;
            cipTableData.hospital=cip.associated_hospital;
            cipTableData.category=cip.category;
            cipTableData.status=outerDiv;
            cipTableData.action=img;
            // var tr=createTableBody([cip.srNo,cip['name'],cip['email'],cip['phone'],cip.associated_hospital,cip['category'],outerDiv,img]) ;
        }

        var tr=createTableBody(cipTableData);
        tbody.appendChild(tr);
    }
    if(mainContent.cips.length==0)
    {
        var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
        td.setAttribute("colspan", colspan);
        var tr=createHtmlElement({tag:"tr"});
        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    table.appendChild(tbody);

    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > Cip',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Cip List'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Cip'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.locations = JSON.stringify((mainContent.locations!=undefined)?mainContent.locations:"undefined") ;
    input.dataset.csrf=mainContent.csrf;
    input.dataset.categories = JSON.stringify((mainContent.categories!=undefined)?mainContent.categories:"undefined") ;
    input.dataset.employees = JSON.stringify((mainContent.employees!=undefined)?mainContent.employees:"undefined") ;
    input.dataset.view = (mainContent.view!=undefined)?mainContent.view:"undefined";
    input.addEventListener("click", (evt)=>{
        showCipFormData({
            locations:JSON.parse(evt.currentTarget.dataset.locations),
            categories:JSON.parse(evt.currentTarget.dataset.categories),
            employees:JSON.parse(evt.currentTarget.dataset.employees),
            url:evt.currentTarget.dataset.url,
            view:evt.currentTarget.dataset.view,
            csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name, Email, Ph No., Associated Hospital, Location';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}

function showCipFormData(mainContent)
{
var form = createHtmlElement({tag:"form",id:"cipForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.dob),id:"Dob",name:"dob",type:"date",innerText:"Date Of Birth"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.anniversary),id:"Anniversary",name:"anniversary",type:"date",innerText:"Anniversary"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.cip==undefined)?"":mainContent.cip.visitable.location_id),id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.associated_hospital),id:"Associated_hospital",name:"associated_hospital",type:"text",innerText:"Associated Hospital"}));

    if(mainContent.view!="admin")
    {
        if(mainContent.categories!=undefined)
        {
            form.appendChild(createFieldSet({tag:"select",value:((mainContent.cip==undefined)?"":mainContent.cip.category),id:"Category",name:"category_id",type:"date",innerText:"Category",list:mainContent.categories}));

        }
        if(mainContent.locations!==undefined || mainContent.locations!=="undefined" )
        {
        let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
            var label = createHtmlElement({tag:"label",for:"Location",innerText:"Location"});
            fieldset.appendChild(label);
            var div = createHtmlElement({tag:"div",className:"LocationCheckbox"});
            let inp = createHtmlElement({tag:"input",type:"hidden",name:"location_id"});
            inp.disabled = true;
            fieldset.appendChild(inp);
            fieldset.appendChild(div);
            for (const i in mainContent.locations) {
                let location = mainContent.locations[i];
                var fieldsetdiv = createHtmlElement({tag:"div"});
                    var checkbox=createHtmlElement({tag:"input",value:location['id'],name:"location_id["+i+"]",type:"checkbox",id:"location"+location['id']})
                    if((mainContent.cip!=undefined) && (checkLocationIsSelected(mainContent.cip.locations,location['id']))
                    // (mainContent.selectLocation.indexOf(location['id']) !== -1)
                    ){
                        checkbox.checked=true;
                    }
                    fieldsetdiv.appendChild(checkbox);
                    var label=createHtmlElement({tag:"label",for:"location"+location['id'],innerText:location['name']})
                    fieldsetdiv.appendChild(label);
                div.appendChild(fieldsetdiv);

            }
            form.appendChild(fieldset);
        }
    }

    if(mainContent.view=="admin"){
        var table = createHtmlElement({tag:"table",id:"EmployeeLocationTable",className:'table', style:'grid-column: 1/3', });
        var thead = createHtmlElement({tag:"thead"});
        var outerDiv = createHtmlElement({tag:"span",title:'Add More Location',innerText:'+ Add More',className:'addmoreLocation'});
        outerDiv.dataset.employees = JSON.stringify(mainContent.employees) ;
        outerDiv.dataset.categories = JSON.stringify(mainContent.categories) ;
        outerDiv.addEventListener("click", (evt)=>{
            createNewRowEmployee({
                employees:JSON.parse(evt.currentTarget.dataset.employees),
                categories:JSON.parse(evt.currentTarget.dataset.categories)});
                // deleteRow();
        });
        var tr=createTableHeader(['Employee','Location','Category',outerDiv]);
        thead.appendChild(tr);
        table.appendChild(thead);
        var tbody = createHtmlElement({tag:"tbody", id:"EmployeeLocationTableId"});
        table.appendChild(tbody);
        form.appendChild(table);
        let data = {employees:mainContent.employees,employeeLocation:mainContent.employeeLocation,categories:mainContent.categories};
        if(mainContent.cip==undefined || mainContent.cip.length== 0){
            tr = createrowEmployee(data, null);
            tbody.appendChild(tr);
        }
        else{
            for (const key in mainContent.cip.employees) {
                if (mainContent.cip.employees.hasOwnProperty.call(mainContent.cip.employees, key)) {
                    const doctorEmployeeLocation = mainContent.cip.employees[key];
                    tr = createrowEmployee(data, doctorEmployeeLocation);
                    tbody.appendChild(tr);
                }
            }
        }

    }



    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.cip==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.cip==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.cip.id);
    input.dataset.url=((mainContent.cip==undefined)?mainContent.url:mainContent.storeUrl);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.cip==undefined)?"Add New Cip Details":'Cip Edit Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
function locationPopupForm(mainContent){
    var form = createHtmlElement({tag:"form",id:"doctorLocationForm",className:'grid formDiv'});

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.cip==undefined)?"":mainContent.cip.visitable.location_id),id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.speciality),id:"Speciality",name:"speciality",type:"text",innerText:"Speciality"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.category),id:"Category",name:"category",type:"text",innerText:"Category"}));


    if(mainContent.locations!==undefined ||mainContent.locations!=="" )
    {
       let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
        var label = createHtmlElement({tag:"label",for:"Location",innerText:"Location"});
        fieldset.appendChild(label);
        var div = createHtmlElement({tag:"div",className:"LocationCheckbox"});
        fieldset.appendChild(div);
        for (const i in mainContent.locations) {
            let location = mainContent.locations[i];
            var fieldsetdiv = createHtmlElement({tag:"div"});
                var checkbox=createHtmlElement({tag:"input",value:location['id'],name:"location_id[]",type:"checkbox",id:"location"+location['id']})
                fieldsetdiv.appendChild(checkbox);
                var label=createHtmlElement({tag:"label",for:"location"+location['id'],innerText:location['name']})
                fieldsetdiv.appendChild(label);
            div.appendChild(fieldsetdiv);

        }
        form.appendChild(fieldset);
    }



    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.cip==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.cip==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.cip.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.cip==undefined)?"Add New Cip Details":'Edit Cip Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
function createrowEmployee(mainContent, doctorEmployeeLocation)
{
    if(doctorEmployeeLocation == null){
        var i=0;
        while(document.getElementsByName('employee_id['+i+']').length!=0)
        {
            i++;
        }
    }else{
        i = doctorEmployeeLocation.id;
    }
    let selectEmployee = createHtmlElement({tag:"select",id:'employee'+i,name:'employee_id['+i+']'});
    let optionData = {tag:"option",value:'',innerText:"Select Employee"};
    var option =createHtmlElement(optionData);
    selectEmployee.appendChild(option);
    for (const key in mainContent.employees) {
        if (Object.hasOwnProperty.call(mainContent.employees, key)) {
            object=mainContent.employees;
            const element = object[key];
            let optionData = {tag:"option",value:element.id,innerText:element.name};
            // if(select.dataset.selectedOptions !== undefined && element.id == select.dataset.selectedOptions){
            //     optionData.selected = "1";
            // }
            var option =createHtmlElement(optionData);
            if(object[key].url !== undefined){
                option.dataset.url = object[key].url;
            }
            option.dataset.targetId = "Locationsection"+i;
            option.dataset.targetIndex = i;
            if(doctorEmployeeLocation != null && element.id == doctorEmployeeLocation.id){
                option.selected = true;
            }
            selectEmployee.appendChild(option);

        }
    }

    let selectCategories = createHtmlElement({tag:"select",id:'category'+i,name:'category_id['+i+']'});
    let optionData1 = {tag:"option",value:'',innerText:"Select Category"};
    var option =createHtmlElement(optionData1);
    selectCategories.appendChild(option);
    for (const key in mainContent.categories) {
        if (Object.hasOwnProperty.call(mainContent.categories, key)) {
            object=mainContent.categories;
            const element = object[key];
            let optionData1 = {tag:"option",value:element.id,innerText:element.name};
            // if(select.dataset.selectedOptions !== undefined && element.id == select.dataset.selectedOptions){
            //     optionData.selected = "1";
            // }
            var option =createHtmlElement(optionData1);
            if(doctorEmployeeLocation != null && element.id == doctorEmployeeLocation.category){
                option.selected = true;
            }
            selectCategories.appendChild(option);

        }
    }

    selectEmployee.addEventListener('change',
        function(evt){
            window.sessionStorage.setItem("targetIndex", evt.currentTarget.selectedOptions[0].dataset.targetIndex );
            window.sessionStorage.setItem("targetElement", evt.currentTarget.selectedOptions[0].dataset.targetId );
            CallForshowTable(evt.target.selectedOptions[0]);
        }
    );
    let selectLocation = createHtmlElement({tag:"span",name:'location['+i+']',className:'Locationsection' , id:'Locationsection'+i});

    if(doctorEmployeeLocation != null){
        // eachEmployeeLocationList(location);
        let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
        for (const ii in doctorEmployeeLocation.locations) {
            let doctorEmployeeLocatiodata = doctorEmployeeLocation.locations[ii];
            var fieldsetdiv = createHtmlElement({tag:"div"});
                var checkbox=createHtmlElement({tag:"input",value:doctorEmployeeLocatiodata['id'],name:"employee_location_id["+i+"]["+ii+"]",type:"checkbox",id:"location"+i+doctorEmployeeLocatiodata['id']})
                if((doctorEmployeeLocation.selectedLocations!=undefined) && (checkLocationIsSelected(doctorEmployeeLocation.selectedLocations,doctorEmployeeLocatiodata['id']))
                // (doctorEmployeeLocation.selectedLocations.findIndex(itm => itm==doctorEmployeeLocatiodata.id) !== -1)
                ){
                    checkbox.checked=true;
                }
                fieldsetdiv.appendChild(checkbox);
                var label=createHtmlElement({tag:"label",for:"location"+i+doctorEmployeeLocatiodata['id'],innerText:doctorEmployeeLocatiodata['name']})
                fieldsetdiv.appendChild(label);
                fieldset.appendChild(fieldsetdiv);

        }
        if(selectLocation.firstChild == undefined){
            selectLocation.appendChild(fieldset);
        }else{
            selectLocation.replaceChild(fieldset, selectLocation.firstChild);
        }
    }
    var img =createHtmlElement({tag:"img",src:'image/closeBlue.svg',style:'width:1em',className:'editimg'});
    img.addEventListener("click", (evt)=>{
        evt.currentTarget.parentNode.parentNode.remove();
        var tbody=document.getElementById('EmployeeLocationTableId');
        if(tbody.children.length == 0)
        {
            var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
            td.setAttribute("colspan", 3);
            var tr=createHtmlElement({tag:"tr",id:'nullTd'});
            tr.appendChild(td);
            tbody.appendChild(tr);
        }
    });
    var tr=createTableBody([selectEmployee,selectLocation,selectCategories,img]) ;


    return tr;
}
function createNewRowEmployee(mainContent)
{
    var tbody=document.getElementById('EmployeeLocationTableId');
    if(document.getElementById('nullTd')!=undefined)
    {
        document.getElementById('nullTd').remove();
    }
    tr=createrowEmployee(mainContent, null);

    tbody.appendChild(tr);

}
function eachEmployeeLocationList(mainContent){
    let index=window.sessionStorage.getItem("targetIndex");
    let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
            var label = createHtmlElement({tag:"label",for:"Location"});
            fieldset.appendChild(label);
            var div = createHtmlElement({tag:"div",className:"LocationCheckbox"});
            let inp = createHtmlElement({tag:"input",type:"hidden",name:"location_id"});
            inp.disabled = true;
            fieldset.appendChild(inp);
            fieldset.appendChild(div);
            for (const i in mainContent.locations) {
                let location = mainContent.locations[i];
                var fieldsetdiv = createHtmlElement({tag:"div"});
                    var checkbox=createHtmlElement({tag:"input",value:location['id'],name:"employee_location_id["+index+"]["+i+"]",type:"checkbox",id:"location"+index+location['id']})
                    if((mainContent.selectEmployee!=undefined) && (mainContent.selectEmployee.indexOf(location['id']) !== -1)){
                        checkbox.checked=true;
                    }
                    fieldsetdiv.appendChild(checkbox);
                    var label=createHtmlElement({tag:"label",for:"location"+index+location['id'],innerText:location['name']})
                    fieldsetdiv.appendChild(label);
                div.appendChild(fieldsetdiv);

            }
            let span = document.getElementById(window.sessionStorage.getItem("targetElement"));
            if(span.firstChild == undefined){
                span.appendChild(fieldset);
            }else{
                span.replaceChild(fieldset, span.firstChild);
            }
            window.sessionStorage.removeItem("targetElement");
            window.sessionStorage.removeItem("targetIndex");
}
function checkLocationIsSelected(mainContent,location)
{
    for (const key in mainContent) {
        if (Object.hasOwnProperty.call(mainContent, key)) {
            const element = mainContent[key];
            if(element.id==location)
            {
                return true;
            }
        }
    }
    return false;
}
