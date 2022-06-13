initializeTypeChange=()=>{
    document.querySelector("#Type").addEventListener('change',function(evt){
        let element = createHtmlElement({tag:"a"});
            element.dataset.url = window.sessionStorage.getItem("url")+'/'+evt.currentTarget.value+'/parent';
            CallForshowTable(element);
        });

}

function showAdminLocationTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"locationTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.locations) {
        let location = mainContent.locations[i];
        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=location['editUrl'];
        //end action
        var tr=createTableBody([location.srNo,location['name'],img]) ;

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
    var span = createHtmlElement({tag:"span",innerText:' > Location',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Location Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML=' ';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Location'});
    input.dataset.url=mainContent.storeurl;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showLocationFormData({
            url:evt.currentTarget.dataset.url,
            csrf:evt.currentTarget.dataset.csrf});
        initializeTypeChange();
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name, Type, Parent Location';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}

function showLocationFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"locationForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.location==undefined)?"":mainContent.location.name),id:"Name",name:"name",type:"text",innerText:"Name"}));

    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.location==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.location==undefined)?mainContent.url:mainContent.url+"/"+mainContent.location.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.location==undefined)?"Add New Location Details":'Edit Location Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);


}


