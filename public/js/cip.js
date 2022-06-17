function showCipTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"CipTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    let data=[];
    let colspan=0;
    if(mainContent.view=='admin'){
        data = ['#','Name','Email','Ph No.','Specialisation','Action'];
        colspan=6;
    }
    else
    {
        data = ['#','Name','Email','Ph No.','Specialisation','Category','Status','Action'];
        colspan=8;
    }
    var tr=createTableHeader(data);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.cips) {
        let cip = mainContent.cips[i];
        //start status
        var outerDiv = createHtmlElement({tag:"div"});
        if(cip.status=='0')
        {
            var div = createHtmlElement({tag:"div",className:'button_area off'});
        }else{
            var div = createHtmlElement({tag:"div",className:'button_area'});
        }
        div.dataset.url=cip.statusUrl;
        var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        div.appendChild(button_div) ;
        outerDiv.appendChild(div);
        var input =createHtmlElement({tag:"input",type:'hidden',value:cip.status,id:'ball'});
        outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=cip.editUrl;
        //end action
        var tr=createTableBody([cip.srNo,cip['name'],cip['email'],cip['phone'],cip.associated_hospital,outerDiv,img]) ;

        tbody.appendChild(tr);
    }
    if(mainContent.cips.length==0)
    {
        var td=createHtmlElement({tag:"td",className:'nullTd',innerText:"No Data Found"});
        td.setAttribute("colspan", colspan);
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
    var span = createHtmlElement({tag:"span",innerText:' > Cip',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Cip Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add Cip'});
    input.dataset.url=mainContent.storeUrl;
    input.dataset.locations = JSON.stringify((mainContent.locations!=undefined)?mainContent.locations:"undefined") ;
    input.dataset.csrf=mainContent.csrf;
    input.dataset.categories = JSON.stringify((mainContent.categories!=undefined)?mainContent.categories:"undefined") ;
    input.dataset.employees = JSON.stringify((mainContent.employees!=undefined)?mainContent.employees:"undefined") ;
    input.dataset.view = (mainContent.view!=undefined)?mainContent.view:"undefined";
    input.addEventListener("click", (evt)=>{
        showCipFormData({
            locations:JSON.parse(evt.currentTarget.dataset.locations),
            categories:JSON.parse(evt.currentTarget.dataset.categories),
            employees:JSON.parse(evt.currentTarget.dataset.employees),
            url:evt.currentTarget.dataset.url,
            view:evt.currentTarget.dataset.view,
            csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchdiv = createHtmlElement({tag:"div",className:'searchdiv'});
        var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
        searchBox.dataset.url=mainContent.searchUrl;
        searchBox.title='Search For Name, Email, Ph No., Associated Hospital, Location';
        searchdiv.appendChild(searchBox);
        var img=createHtmlElement({tag:"span",className:'search',id:'tableSearchButton' });
        searchdiv.appendChild(img);
    div.appendChild(searchdiv);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}

function showCipFormData(mainContent)
{
var form = createHtmlElement({tag:"form",id:"cipForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.dob),id:"Dob",name:"dob",type:"date",innerText:"Date Of Birth"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.anniversary),id:"Anniversary",name:"anniversary",type:"date",innerText:"Anniversary"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.cip==undefined)?"":mainContent.cip.visitable.location_id),id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:((mainContent.cip==undefined)?"":mainContent.cip.associated_hospital),id:"Associated_hospital",name:"associated_hospital",type:"text",innerText:"Associated Hospital"}));

    if(mainContent.view!="admin")
    {
        if(mainContent.categories!=undefined)
        {
            form.appendChild(createFieldSet({tag:"select",value:((mainContent.doctor==undefined)?"":mainContent.doctor.category),id:"Category",name:"category_id",type:"date",innerText:"Category",list:mainContent.categories}));

        }
        if(mainContent.locations!==undefined || mainContent.locations!=="undefined" )
        {
        let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
            var label = createHtmlElement({tag:"label",for:"Location",innerText:"Location"});
            fieldset.appendChild(label);
            var div = createHtmlElement({tag:"div",className:"LocationCheckbox"});
            let inp = createHtmlElement({tag:"input",type:"hidden",name:"location_id"});
            inp.disabled = true;
            fieldset.appendChild(inp);
            fieldset.appendChild(div);
            for (const i in mainContent.locations) {
                let location = mainContent.locations[i];
                var fieldsetdiv = createHtmlElement({tag:"div"});
                    var checkbox=createHtmlElement({tag:"input",value:location['id'],name:"location_id["+i+"]",type:"checkbox",id:"location"+location['id']})
                    if((mainContent.selectLocation!=undefined) && (mainContent.selectLocation.indexOf(location['id']) !== -1)){
                        checkbox.checked=true;
                    }
                    fieldsetdiv.appendChild(checkbox);
                    var label=createHtmlElement({tag:"label",for:"location"+location['id'],innerText:location['name']})
                    fieldsetdiv.appendChild(label);
                div.appendChild(fieldsetdiv);

            }
            form.appendChild(fieldset);
        }
    }




    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.cip==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.cip==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.cip.id);
    input.dataset.url=((mainContent.cip==undefined)?mainContent.url:mainContent.storeUrl);
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:((mainContent.doctor==undefined)?"Add New Cip Details":'Cip Edit Details')});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
