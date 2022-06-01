
function showPermissionTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"HolidayTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Date','Description','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.holiday) {
        let holi = mainContent.holiday[i];

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=holi.editUrl;
        //end action
        var tr=createTableBody([holi.srNo,holi['date'],holi['description'],img]) ;

        tbody.appendChild(tr);
    }
    if(mainContent.holiday.length==0)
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
    var span = createHtmlElement({tag:"span",innerText:' > Holiday',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Holiday Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Holiday'});
    input.dataset.storeUrl=mainContent.storeUrl;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showPermissionFormData({
            storeUrl:evt.currentTarget.dataset.storeUrl,
            csrf:evt.currentTarget.dataset.csrf,
        });
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Date, Description';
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
var form = createHtmlElement({tag:"form",id:"HolidayForm",className:'grid formDiv'});

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.holiday==undefined)?"":mainContent.holiday.date),id:"date",name:"date",type:"date",innerText:"Date"}));
     form.appendChild(createFieldSet({tag:"input",value:((mainContent.holiday==undefined)?"":mainContent.holiday.description),id:"description",name:"description",type:"text",innerText:"description"}));


    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.holiday==undefined)?"Save":'Update'),});
     input.dataset.url=mainContent.storeUrl;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.holiday==undefined)?"Add New Holiday Details":'Edit Holiday Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
