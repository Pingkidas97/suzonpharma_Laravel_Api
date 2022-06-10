
function showEmployeeTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"EmployeeTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Email','Ph No.','D.O.J.','Location','Designation','Manager','Role','Status','Action'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.employees) {
        let employee = mainContent.employees[i];
        //start status
        var outerDiv = createHtmlElement({tag:"div"});
        if(employee.status=='0')
        {
            var div = createHtmlElement({tag:"div",className:'button_area off'});
        }else{
            var div = createHtmlElement({tag:"div",className:'button_area'});
        }
        div.dataset.url=employee.statusUrl;
        var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        div.appendChild(button_div) ;
        outerDiv.appendChild(div);
        var input =createHtmlElement({tag:"input",type:'hidden',value:employee.status,id:'ball'});
        outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=employee.editUrl;
        //end action
        // let manager = "";
        // if(employee.manager!=null){
        //     manager = employee.manager;
        // }
        var tr=createTableBody([employee.srNo,employee['name'],employee['email'],employee['phone'],employee['doj'],employee.location,employee.designation,employee.manager,employee.role,outerDiv,img]) ;

        tbody.appendChild(tr);
    }
    if(tbody.children.length == 0)
    {
        var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
        td.setAttribute("colspan", 9);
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
    var span = createHtmlElement({tag:"span",innerText:' > Employee',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Employee Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Employee'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.locations = JSON.stringify(mainContent.locations) ;
    input.dataset.designations = JSON.stringify(mainContent.designations) ;
    input.dataset.managers = JSON.stringify(mainContent.managers) ;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showEmployeeFormData({
            locations:JSON.parse(evt.currentTarget.dataset.locations),
            designations:JSON.parse(evt.currentTarget.dataset.designations),
            managers:JSON.parse(evt.currentTarget.dataset.managers),
            url:evt.currentTarget.dataset.url,
            csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name, Email, Ph No., D.O.J., Location, Designation, Manager';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}


function logoutPopup(mainContent)
{
    console.log(mainContent);
    var form = createHtmlElement({tag:"form",id:"employeeForm",className:'grid formDiv'});




    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.employee==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.employee==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.employee.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.employee==undefined)?"Add New Details":'Edit  Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
function showEmployeeFormData(mainContent)
{
    console.log(mainContent);
    var form = createHtmlElement({tag:"form",id:"employeeForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.employee==undefined)?"":mainContent.employee.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.employee==undefined)?"":mainContent.employee.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.employee==undefined)?"":mainContent.employee.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.employee==undefined)?"":mainContent.employee.doj),id:"Doj",name:"doj",type:"date",innerText:"Date Of Join"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.employee==undefined)?"":mainContent.employee.dol),id:"Anniversary",name:"dol",type:"date",innerText:"Date Of Leave"}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.employee==undefined)?"":mainContent.employee.role_id),id:"designation_id",name:"designation_id",innerText:"Designation",list:mainContent.designations}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.employee==undefined)?"":mainContent.employee.role_id),id:"role_id",name:"role_id",innerText:"Employee Role",list:mainContent.roles}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.employee==undefined)?"":mainContent.employee.manager_id),id:"manager_id",name:"manager_id",innerText:"Manager",list:mainContent.managers}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.employee==undefined)?"":mainContent.employee.location_id),id:"location_id",name:"location_id",innerText:"Location",list:mainContent.locations}));


    var table = createHtmlElement({
        tag:"table",
        id:"EmployeeLocationTable",
        className:'table',
        style:'grid-column: 1/3',
    });
    var thead = createHtmlElement({tag:"thead"});
    var outerDiv = createHtmlElement({tag:"button",innerText:'Add More'});
    var tr=createTableHeader(['Location','Location Type',outerDiv]);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    // for (const i in mainContent.employees) {
    //     let employee = mainContent.employees[i];
    //     //start status
    //     // var outerDiv = createHtmlElement({tag:"button",innerText:'Add More'});
    //     // if(employee.status=='0')
    //     // {
    //     //     var div = createHtmlElement({tag:"div",className:'button_area off'});
    //     // }else{
    //     //     var div = createHtmlElement({tag:"div",className:'button_area'});
    //     // }
    //     // div.dataset.url=employee.statusUrl;
    //     // var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
    //     // div.appendChild(button_div) ;
    //     // outerDiv.appendChild(div);
    //     // var input =createHtmlElement({tag:"input",type:'hidden',value:employee.status,id:'ball'});
    //     // outerDiv.appendChild(input);
    //     //end status

    //     //start action
    //     var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
    //     img.dataset.url=employee.editUrl;
    //     //end action
    //     // let manager = "";
    //     // if(employee.manager!=null){
    //     //     manager = employee.manager;
    //     // }
        let selectLocation = createHtmlElement({tag:"select",name:'location_id[]'});
        for (const key in mainContent.locations) {
            if (Object.hasOwnProperty.call(mainContent.locations, key)) {
                object=mainContent.locations;
                const element = object[key];
                let optionData = {tag:"option",value:element.id,innerText:element.name};
                // if(select.dataset.selectedOptions !== undefined && element.id == select.dataset.selectedOptions){
                //     optionData.selected = "1";
                // }
                var option =createHtmlElement(optionData);

                selectLocation.appendChild(option);

            }
        }
        let selectLocationType = createHtmlElement({tag:"select",name:'location_id[]'});
        for (const key in mainContent.employeeLocation) {
            if (Object.hasOwnProperty.call(mainContent.employeeLocation, key)) {
                object=mainContent.employeeLocation;
                const element = object[key];
                let optionData = {tag:"option",value:element.id,innerText:element.name};
                // if(select.dataset.selectedOptions !== undefined && element.id == select.dataset.selectedOptions){
                //     optionData.selected = "1";
                // }
                var option =createHtmlElement(optionData);

                selectLocationType.appendChild(option);

            }
        }
        var img =createHtmlElement({tag:"img",src:'image/closeBlue.svg',style:'width:1em',className:'editimg'});

        var tr=createTableBody([selectLocation,selectLocationType,img]) ;

        tbody.appendChild(tr);
    // }
    if(tbody.children.length == 0)
    {
        var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
        td.setAttribute("colspan", 3);
        var tr=createHtmlElement({tag:"tr"});
        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    table.appendChild(tbody);
    form.appendChild(table);


    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.employee==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.employee==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.employee.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.employee==undefined)?"Add New Details":'Edit  Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
    document.querySelector("#designation_id").addEventListener('change',function(evt){

        let element = createHtmlElement({tag:"a"});

            element.dataset.url = evt.target.selectedOptions[0].dataset.url;
            CallForshowTable(element);

        });
}

function showMyProfile(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"employeeMyProfileForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.name,id:"Name",name:"name",type:"text",innerText:"Name",disabled:"true"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.email,id:"Email",name:"email",type:"email",innerText:"Email Id",disabled:"true"}));
    if(mainContent.type2=="team"){disabled=true;}
    if(mainContent.type2==undefined){disabled=false;}
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.phone,id:"Phone",name:"phone",type:"tel",innerText:"Phone Number",disabled:disabled}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.doj,id:"Doj",name:"doj",type:"date",innerText:"Date Of Join",disabled:"true"}));
    if(mainContent.employee.dol!=undefined)
    {
        form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.dol,id:"Anniversary",name:"dol",type:"date",innerText:"Date Of Leave",disabled:"true"}));
    }
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.location,id:"Location",name:"location_id",type:"text",innerText:"Location",disabled:"true"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.designation,id:"Designation",name:"designation_id",type:"text",innerText:"Designation",disabled:true}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.role,id:"Employee Role",name:"role_id",type:"text",innerText:"Employee Role",disabled:true}));
    if(mainContent.employee.manager_id!=undefined)
    {
        form.appendChild(createFieldSet({tag:"input",value:mainContent.employee.manager,id:"Manager",name:"manager_id",type:"text",innerText:"Manager",disabled:true}));
    }





    if(mainContent.type2==undefined){
        var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:'Update'});
        input.dataset.url=mainContent.updateUrl;
        input.dataset.csrf = mainContent.csrf;
        form.appendChild(input);

    }





    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.employee==undefined)?"Add New Details":'My Profile  Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);

    // document.querySelector("#mainSection").appendChild(div);
    document.getElementsByTagName("body")[0].appendChild(div);
}
function changeLocationForEmployee(mainContent)
{
    let select = document.getElementById('manager_id')
    select.innerHTML='';

        var option =createHtmlElement({tag:"option",value:'',innerText:'No Manager Selected',readOnly:'true'});
        select.appendChild(option);

    for (const key in mainContent.managers) {
        if (Object.hasOwnProperty.call(mainContent.managers, key)) {
            object=mainContent.managers;
            const element = object[key];
            let optionData = {tag:"option",value:element.id,innerText:element.name};
            if(select.dataset.selectedOptions !== undefined && element.id == select.dataset.selectedOptions){
                optionData.selected = "1";
            }
            var option =createHtmlElement(optionData);

            select.appendChild(option);

        }
    }
}
function showEmployeeTeamTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"EmployeeTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Email','Ph No.','D.O.J.','Location','Designation','Manager','Role'/*,'Status'*/,'Action'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.employees) {
        let employee = mainContent.employees[i];
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=employee.editUrl;

        var tr=createTableBody([employee.srNo,employee['name'],employee['email'],employee['phone'],employee['doj'],employee.location,employee.designation,employee.manager,employee.role/*,outerDiv*/,img]) ;

        tbody.appendChild(tr);
    }
    if(tbody.children.length == 0)
    {
        var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
        td.setAttribute("colspan", 9);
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
    var span = createHtmlElement({tag:"span",innerText:' > Employee',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Employee Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Employee'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.locations = JSON.stringify(mainContent.locations) ;
    input.dataset.designations = JSON.stringify(mainContent.designations) ;
    input.dataset.managers = JSON.stringify(mainContent.managers) ;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showEmployeeFormData({
            locations:JSON.parse(evt.currentTarget.dataset.locations),
            designations:JSON.parse(evt.currentTarget.dataset.designations),
            managers:JSON.parse(evt.currentTarget.dataset.managers),
            url:evt.currentTarget.dataset.url,
            csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name, Email, Ph No., D.O.J., Location, Designation, Manager';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}
