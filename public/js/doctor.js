
function showDoctorTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"DoctorTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    let data=[];
    let colspan=0;
    if(mainContent.view=='admin'){
        data = ['#','Name','Email','Ph No.','Specialisation','Qualification','Action'];
        colspan=7;
    }
    else
    {
        data = ['#','Name','Email','Ph No.','Specialisation','Category','Qualification','Status','Action'];
        colspan=9;
    }


    var tr=createTableHeader(data)
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.doctors) {
        let doctor = mainContent.doctors[i];
        let doctorTableData={};
        if(mainContent.doctors[0].statusUrl!=undefined)
        {
            //start status
            var outerDiv = createHtmlElement({tag:"div"});
            if(doctor.status=='0')
            {
                var div = createHtmlElement({tag:"div",className:'button_area off'});
            }else{
                var div = createHtmlElement({tag:"div",className:'button_area'});
            }
            div.dataset.url=doctor.statusUrl;
            var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
            div.appendChild(button_div) ;
            outerDiv.appendChild(div);
            var input =createHtmlElement({tag:"input",type:'hidden',value:doctor.status,id:'ball'});
            outerDiv.appendChild(input);

            //end status
        }


        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=doctor.editUrl;
        //end action
        if(mainContent.view=='admin'){
            // var tr=createTableBody([doctor.srNo,doctor.name,doctor.email,doctor.phone,doctor.speciality,doctor.qualification,img]) ;
            doctorTableData.srNo=doctor.srNo;
            doctorTableData.name=doctor.name;
            doctorTableData.email=doctor.email;
            doctorTableData.phone=doctor.phone;
            doctorTableData.speciality=doctor.speciality;
            doctorTableData.qualification=doctor.qualification;
            // doctorTableData.status=outerDiv;
            doctorTableData.action = img;
        }
        else
        {
          //  var tr=createTableBody([doctor.srNo,doctor.name,doctor.email,doctor.phone,doctor.speciality,doctor.category,doctor.qualification,outerDiv,img]) ;
            doctorTableData.srNo=doctor.srNo;
            doctorTableData.name=doctor.name;
            doctorTableData.email=doctor.email;
            doctorTableData.phone=doctor.phone;
            doctorTableData.speciality=doctor.speciality;
            doctorTableData.category=doctor.category;
            doctorTableData.qualification=doctor.qualification;
            doctorTableData.status=outerDiv;
            doctorTableData.action = img;

        }

        var tr=createTableBody(doctorTableData);
        tbody.appendChild(tr);
    }
    if(tbody.children.length == 0)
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
    var span = createHtmlElement({tag:"span",innerText:' > Doctor',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Doctor List'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Doctor'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.locations = JSON.stringify((mainContent.locations!=undefined)?mainContent.locations:"undefined") ;
    input.dataset.csrf=mainContent.csrf;
    input.dataset.categories = JSON.stringify((mainContent.categories!=undefined)?mainContent.categories:"undefined") ;
    input.dataset.employees = JSON.stringify((mainContent.employees!=undefined)?mainContent.employees:"undefined") ;
    input.dataset.view = (mainContent.view!=undefined)?mainContent.view:"undefined";

    input.addEventListener("click", (evt)=>{
        showDoctorFormData({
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
        searchBox.title='Search For Name, Email, Ph No., Specialisation, Qualification , Category, Location';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);

    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}



function showDoctorFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"doctorForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.dob),id:"Dob",name:"dob",type:"date",innerText:"Date Of Birth"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.anniversary),id:"Anniversary",name:"anniversary",type:"date",innerText:"Anniversary"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.qualification),id:"qualification",name:"qualification",type:"text",innerText:"Qualification"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.doctor==undefined)?"":mainContent.doctor.visitable.location_id),id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.speciality),id:"Speciality",name:"speciality",type:"text",innerText:"Speciality"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.category),id:"Category",name:"category",type:"text",innerText:"Category"}));
    if(mainContent.view!="admin")
    {
        if(mainContent.categories!=undefined)
        {
            form.appendChild(createFieldSet({tag:"select",value:((mainContent.doctor==undefined)?"":mainContent.doctor.category),id:"Category",name:"category_id",type:"date",innerText:"Category",list:mainContent.categories}));

        }


        if(mainContent.locations!=undefined || mainContent.locations!=="undefined" )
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
                    if((mainContent.doctor!=undefined) && (checkLocationIsSelected(mainContent.doctor.locations,location['id']))){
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
        if(mainContent.doctor==undefined || mainContent.doctor.length== 0){
            tr = createrowEmployee(data, null);
            tbody.appendChild(tr);
        }
        else{
            for (const key in mainContent.doctor.employees) {
                if (mainContent.doctor.employees.hasOwnProperty.call(mainContent.doctor.employees, key)) {
                    const doctorEmployeeLocation = mainContent.doctor.employees[key];
                    tr = createrowEmployee(data, doctorEmployeeLocation);
                    tbody.appendChild(tr);
                }
            }
        }

    }




    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.doctor==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.doctor==undefined)?mainContent.url:mainContent.storeUrl);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.doctor==undefined)?"Add New Doctor Details":'Edit Doctor Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}

function locationPopupForm(mainContent){
    var form = createHtmlElement({tag:"form",id:"doctorLocationForm",className:'grid formDiv'});

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.doctor==undefined)?"":mainContent.doctor.visitable.location_id),id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.speciality),id:"Speciality",name:"speciality",type:"text",innerText:"Speciality"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.doctor==undefined)?"":mainContent.doctor.category),id:"Category",name:"category",type:"text",innerText:"Category"}));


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



    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.doctor==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.doctor==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.doctor.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.doctor==undefined)?"Add New Doctor Details":'Edit Doctor Details')});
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
                if((doctorEmployeeLocation.selectedLocations!=undefined) && (doctorEmployeeLocation.selectedLocations.findIndex(itm => itm==doctorEmployeeLocatiodata.id) !== -1)){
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
