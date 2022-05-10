initializeAmountTypeChange=()=>{
    document.querySelector("#amount").addEventListener('change',function(evt){
        let element = createHtmlElement({tag:"a"});
            element.dataset.url = evt.target.selectedOptions[0].dataset.url;
            CallForshowTable(element);
        });
}

function showPermissionTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"PermissionTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Type','Employee','Created By','Start Date','End date','Valid Date','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.permissions) {
        let permission = mainContent.permissions[i];
        //start status
        // var outerDiv = createHtmlElement({tag:"div"});
        // if(permission.status=='0')
        // {
        //     var div = createHtmlElement({tag:"div",className:'button_area off'});
        // }else{
        //     var div = createHtmlElement({tag:"div",className:'button_area'});
        // }
        // div.dataset.url=permission.statusUrl;
        // var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        // div.appendChild(button_div) ;
        // outerDiv.appendChild(div);
        // var input =createHtmlElement({tag:"input",type:'hidden',value:permission.status,id:'ball'});
        // outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=permission.editUrl;
        //end action
        var tr=createTableBody([permission.srNo,permission['sectionName'],permission['employee_id'],permission['user_id'],permission.startDate,permission['endDate'],permission['valid'],,img]) ;

        tbody.appendChild(tr);
    }
    if(mainContent.permissions.length==0)
    {
        var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
        td.setAttribute("colspan", 8);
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
    var span = createHtmlElement({tag:"span",innerText:' > Permission',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Permission Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Permission'});
    input.dataset.storeUrl=mainContent.storeUrl;
    input.dataset.amountoption = JSON.stringify(mainContent.amountoption) ;
    input.dataset.locations = JSON.stringify(mainContent.locations) ;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showPermissionFormData({
            storeUrl:evt.currentTarget.dataset.storeUrl,
            csrf:evt.currentTarget.dataset.csrf,
            locations:JSON.parse(evt.currentTarget.dataset.locations),
            amountoption:JSON.parse(evt.currentTarget.dataset.amountoption)});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name, Email, Ph No., Contact Person, Amount';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}
function showPermissionFormData(mainContent)
{
var form = createHtmlElement({tag:"form",id:"cipForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.permission==undefined)?"":mainContent.permission.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.permission==undefined)?"":mainContent.permission.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.permission==undefined)?"":mainContent.permission.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.permission==undefined)?"":mainContent.permission.contact_person),id:"Contact Person",name:"contact_person",type:"text",innerText:"Contact Person"}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.permission==undefined)?"":mainContent.permission.amount),id:"amount",name:"amount",innerText:"Amount Ratio",list:mainContent.amountoption}));
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.permission==undefined)?"":mainContent.permission.location_id),id:"Location",name:"location_id",innerText:"Location",list:mainContent.locations}));



    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.permission==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.permission==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.permission.id);
    input.dataset.url=mainContent.storeUrl;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.doctor==undefined)?"Add New Details":'Edit  Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
