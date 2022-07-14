
function showDeesignationTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"EmployeeRoleTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name'/*,'Location Type'*/,'Valuation','Action'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.deesignations) {
        let deesignation = mainContent.deesignations[i];
        let deesignationTableData={};
        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=deesignation.editUrl;
        //end action
        deesignationTableData.srNo=deesignation.srNo;
        deesignationTableData.name=deesignation.name;
        deesignationTableData.valuation=deesignation.valuation
        deesignationTableData.action=img;
        // var tr=createTableBody([deesignation.srNo,deesignation['name']/*,deesignation['location_type']*/,deesignation['valuation'],img]) ;
        var tr=createTableBody(deesignationTableData);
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
    var span = createHtmlElement({tag:"span",innerText:' > Deesignation',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Designation List'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Designation'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showDesignationFormData({
            url:evt.currentTarget.dataset.url,
            csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}



function showDesignationFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"deesignationForm",className:'formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.deesignation==undefined)?"":mainContent.deesignation.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.deesignation==undefined)?"":mainContent.deesignation.valuation),id:"Valuation",name:"valuation",type:"text",innerText:"Valuation"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.deesignation==undefined)?"":mainContent.deesignation.location_type),id:"Type",name:"location_type",innerText:"Location Type",list:mainContent.Locatuiontype}));
    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.deesignation==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.deesignation==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.deesignation.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.deesignation==undefined)?"Add New Designation Details":'Edit Designation Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}

