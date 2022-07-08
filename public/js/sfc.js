function showSfcTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"SfcTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Location','Location','distance (KM)','Action'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.sfcs) {
        let sfc = mainContent.sfcs[i];
        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=sfc.editUrl;
        //end action

        var tr=createTableBody([sfc.srNo,sfc['location1'] ,sfc['location2'],sfc['distance'],img]) ;

        tbody.appendChild(tr);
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

    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > SFC',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'SFC List'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add SFC'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.locations = JSON.stringify(mainContent.locations) ;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showSfcFormData({
            locations:JSON.parse(evt.currentTarget.dataset.locations),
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

function showSfcFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"roleForm",className:'formDiv'});
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.sfc==undefined)?"":mainContent.sfc.location_id1),id:"location_id1",name:"location_id1",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"select",value:((mainContent.sfc==undefined)?"":mainContent.sfc.location_id2),id:"location_id2",name:"location_id2",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.sfc==undefined)?"":mainContent.sfc.distance),id:"distance",name:"distance",type:"text",innerText:"Distance"}));

    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.role==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.role==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.role.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.role==undefined)?"Add New S F C Details":'Edit S F C Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
