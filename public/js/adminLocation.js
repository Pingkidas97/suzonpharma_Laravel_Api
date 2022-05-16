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
    var tr=createTableHeader(['#','Name','Type','Parent Location','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.locations) {
        let location = mainContent.locations[i];
        // switch(location.type){
        //     case 1:
        //        var hdq='Region';
        //         break;
        //     case 2:
        //         var hdq='Area';
        //         break;
        //     case 3:
        //         var hdq='Head Quaters';
        //         break;
        //     case 4:
        //         var  hdq='Ex-Station';
        //         break;
        //     case 5:
        //         var  hdq='Out-Station';
        //         break;
        // }
        // let parent = "";
        // if(location.parent!=null){
        //     parent = location.parent.name;
        // }
        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=location['editUrl'];
        //end action
        var tr=createTableBody([location.srNo,location['name'],location['type'],location['parent'],img]) ;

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
    input.dataset.Locatuiontype = JSON.stringify(mainContent.Locatuiontype) ;
    input.addEventListener("click", (evt)=>{
        showLocationFormData({
            url:evt.currentTarget.dataset.url,
            Locatuiontype:JSON.parse(evt.currentTarget.dataset.Locatuiontype),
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

    // var type=[{'id':'1','name':"Region"},{'id':'2','name':'Area'},{'id':'3','name':'Head Quaters'},{'id':'4','name':'X-Station'},{'id':'5','name':'Out-Station'}];
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.location==undefined)?"":mainContent.location.type),id:"Type",name:"type",innerText:"Location Type",list:mainContent.Locatuiontype}));



    var parent=mainContent.location;
    if(mainContent.location!=undefined)
    {
        if(mainContent.location.location_id==null)
        {
            parent=undefined;
        }
        else

        {
            // var parent=[{'id':mainContent.location.location_id,'name':mainContent.location.parent.name}];
            var parent=mainContent.parents;
        }
    }
    form.appendChild(getParentOptions(parent, mainContent.location==undefined?null:mainContent.location.location_id));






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
getParentOptions = (parent, location) =>{;
    return createFieldSet({tag:"select",value:((location==null)?"":location),id:"Parent",name:"location_id",innerText:"Parent Location",list:parent,fieldsetId:"ParentFieldSet"})
}

updateparent = responseJSON =>{
    document.getElementById("ParentFieldSet").replaceWith(getParentOptions(responseJSON.parents, null));
}
