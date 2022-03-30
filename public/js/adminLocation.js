function showAdminLocationTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"locationTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Type','Head Quater','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.locations) {
        let location = mainContent.locations[i];
        switch(location.type){
            case 1:
               var hdq='Region';
                break;
            case 2:
                var hdq='Area';
                break;
            case 3:
                var hdq='Head Quaters';
                break;
            case 4:
                var  hdq='Location';
                break;
        }
        let parent = "";
        if(location.parent!=null){
            parent = location.parent.name;
        }
        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=mainContent.url+"/"+location.id;
        //end action
        var tr=createTableBody([(parseInt(i)+1),location['name'],hdq,parent,img]) ;

        tbody.appendChild(tr);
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

    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > Location',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Location Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Location'});
    input.dataset.url=mainContent.url+"/store";
    input.dataset.csrf=mainContent.csrf;
    // input.dataset.parent = JSON.stringify(mainContent.location.parent) ;
    input.addEventListener("click", (evt)=>{
        showLocationFormData({
            url:evt.currentTarget.dataset.url,
            // managers:JSON.parse(evt.currentTarget.dataset.managers),
            csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
    searchBox.dataset.url=mainContent.url;
    div.appendChild(searchBox);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}

function showLocationFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"locationForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.location==undefined)?"":mainContent.location.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.location==undefined)?"":mainContent.location.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.location==undefined)?"":mainContent.location.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.location==undefined)?"":mainContent.location.doj),id:"Doj",name:"doj",type:"date",innerText:"Date Of Join"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.location==undefined)?"":mainContent.location.dol),id:"Anniversary",name:"dol",type:"date",innerText:"Date Of Leave"}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.location==undefined)?"":mainContent.location.location_id),id:"Location",name:"location_id",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.location==undefined)?"":mainContent.location.designation_id),id:"Designation",name:"designation_id",innerText:"Designation",list:mainContent.designations}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.location==undefined)?"":mainContent.location.manager_id),id:"Manager",name:"manager_id",innerText:"Manager",list:mainContent.managers}));





    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.location==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.location==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.location.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.location==undefined)?"Add New Details":'Edit  Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
