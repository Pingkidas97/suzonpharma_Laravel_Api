
function showAllowenceTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"allowenceTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Designation','Head Queater allowance','Ex-Station allowance','Out-Station allowance','Travelling allowance','Action'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.allowences) {
        let allowance = mainContent.allowences[i];
        let allowenceTabledata={};
        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=allowance.editUrl;
        //end action
        allowenceTabledata.srNo=allowance.srNo;
        allowenceTabledata.designation=allowance.designation;
        allowenceTabledata.HeadQueater=allowance.hq_allowence;
        allowenceTabledata.ExStation=allowance.ex_st_allowence;
        allowenceTabledata.OutStation=allowance.out_st_allowence;
        allowenceTabledata.Travelling =allowance.tr_allowence;
        allowenceTabledata.action=img;
        // var tr=createTableBody([allowance.srNo,allowance['name']/*,allowance['location_type']*/,allowance['valuation'],img]) ;
        var tr=createTableBody(allowenceTabledata);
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
    var span = createHtmlElement({tag:"span",innerText:' > allowance',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'allowance List'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add allowance'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.csrf=mainContent.csrf;
    input.dataset.designations = JSON.stringify(mainContent.designations) ;
    input.addEventListener("click", (evt)=>{
        showAllowenceFormData({
            url:evt.currentTarget.dataset.url,
            designations:JSON.parse(evt.currentTarget.dataset.designations),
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
    // var form = createHtmlElement({tag:"form",id:"deesignationForm",className:'allowanceForm'});
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.hq_allowence),id:"hq_allowence",name:"hq_allowence",type:"text",innerText:"Head Queater allowance"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.ex_st_allowence),id:"ex_st_allowence",name:"ex_st_allowence",type:"text",innerText:"Ex-Station allowance"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.out_st_allowence),id:"out_st_allowence",name:"out_st_allowence",type:"text",innerText:"Out-Station allowance"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.tr_allowence),id:"tr_allowence",name:"tr_allowence",type:"text",innerText:"Travelling allowance"}));
    // var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.allowence==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.allowence==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.allowence.id);
    // input.dataset.csrf = mainContent.csrf;
    // form.appendChild(input);
    // document.querySelector("#mainSection").appendChild(form);

}



function showAllowenceFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"deesignationForm",className:'formDiv'});
    form.appendChild(createFieldSet({tag:"select",value:((mainContent.allowence==undefined)?"":mainContent.allowence.designation_id),id:"designation_id",name:"designation_id",innerText:"Designation",list:mainContent.designations}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.hq_allowence),id:"hq_allowence",name:"hq_allowence",type:"text",innerText:"Head Queater allowance"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.ex_st_allowence),id:"ex_st_allowence",name:"ex_st_allowence",type:"text",innerText:"Ex-Station allowance"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.out_st_allowence),id:"out_st_allowence",name:"out_st_allowence",type:"text",innerText:"Out-Station allowance"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.allowence==undefined)?"":mainContent.allowence.tr_allowence),id:"tr_allowence",name:"tr_allowence",type:"text",innerText:"Travelling allowance"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.allowance==undefined)?"":mainContent.allowance.location_type),id:"Type",name:"location_type",innerText:"Location Type",list:mainContent.Locatuiontype}));
    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:((mainContent.allowence==undefined)?"Save":'Update'),});
    input.dataset.url=((mainContent.allowence==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.allowence.id);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.allowance==undefined)?"Add New allowance Details":'Edit allowance Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}

