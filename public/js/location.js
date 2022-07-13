function showLocationTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"locationTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Type'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.locations) {
        let location = mainContent.locations[i];
        // let parent = "";
        // if(location.parent!=null){
        //     parent = location.parent.name;
        // }
        var tr=createTableBody([location.srNo,location['name'],location['type']]) ;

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
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Location List'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});

    // var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
    // searchBox.dataset.url=mainContent.url;
    // div.appendChild(searchBox);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
    var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',className:'locationSearch',type:'text',placeholder:'Search Text ...',value:mainContent.search});
    searchBox.dataset.url=mainContent.searchUrl;
    searchBox.title='Search For Name, Type, Parent Location';
    searchdiv.appendChild(searchBox);
    var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
    searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',style:'display:none'});
    div.appendChild(input);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}
