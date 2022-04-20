function showChemistTable(mainContent){
    var table = createHtmlElement({
        tag:"table",
        id:"ChemistTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Email','Ph No.','Contact Person','Amount','Status','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.chemists) {
        let chemist = mainContent.chemists[i];
        //start status
        var outerDiv = createHtmlElement({tag:"div"});
        if(chemist.status=='0')
        {
            var div = createHtmlElement({tag:"div",className:'button_area off'});
        }else{
            var div = createHtmlElement({tag:"div",className:'button_area'});
        }
        div.dataset.url=chemist.statusUrl;
        var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        div.appendChild(button_div) ;
        outerDiv.appendChild(div);
        var input =createHtmlElement({tag:"input",type:'hidden',value:chemist.status,id:'ball'});
        outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=chemist.editUrl;
        //end action
        var tr=createTableBody([chemist.srNo,chemist['name'],chemist['email'],chemist['phone'],chemist.contact_person,chemist['amount'],outerDiv,img]) ;

        tbody.appendChild(tr);
    }
    if(mainContent.chemists.length==0)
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
    var span = createHtmlElement({tag:"span",innerText:' > chemist',});
    div.appendChild(span);
    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'chemist Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var div = createHtmlElement({tag:"div",className:'tableSearchArea grid'});
    var input =createHtmlElement({tag:"button",type:'button',id:'TableAddButton',innerText:'+ Add chemist'});
    input.dataset.url=mainContent.storeUrl;
    // input.dataset.locations = JSON.stringify((mainContent.locations!=undefined)?mainContent.locations:"") ;
    input.dataset.csrf=mainContent.csrf;
    input.addEventListener("click", (evt)=>{
        showChemistFormData({locations:JSON.parse(evt.currentTarget.dataset.locations),url:evt.currentTarget.dataset.url,csrf:evt.currentTarget.dataset.csrf});
        closePopUpForm();
        storePopUpForm();
    });
    div.appendChild(input);
    var searchBox = createHtmlElement({tag:"input",id:'tableSearchBox',type:'text',placeholder:'Search Text ...',value:mainContent.search});
    searchBox.dataset.url=mainContent.searchUrl;
    div.appendChild(searchBox);
    document.querySelector("#mainSection").appendChild(div);

    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}
function showChemistFormData(mainContent)
{
var form = createHtmlElement({tag:"form",id:"cipForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.chemist==undefined)?"":mainContent.chemist.name),id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.chemist==undefined)?"":mainContent.chemist.email),id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.chemist==undefined)?"":mainContent.chemist.phone),id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:((mainContent.chemist==undefined)?"":mainContent.chemist.contact_person),id:"Contact Person",name:"contact_person",type:"text",innerText:"Contact Person"}));
    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.chemist==undefined)?"":mainContent.chemist.anniversary),id:"Anniversary",name:"anniversary",type:"date",innerText:"Anniversary"}));
    // form.appendChild(createFieldSet({tag:"select",value:((mainContent.chemist==undefined)?"":mainContent.chemist.visitable.location_id),id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    // form.appendChild(createFieldSet({tag:"input",value:((mainContent.chemist==undefined)?"":mainContent.chemist.associated_hospital),id:"Associated_hospital",name:"associated_hospital",type:"text",innerText:"Associated Hospital"}));


    // if(mainContent.locations!==undefined)
    // {
    //    let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
    //     var label = createHtmlElement({tag:"label",for:"Location",innerText:"Location"});
    //     fieldset.appendChild(label);
    //     var div = createHtmlElement({tag:"div",className:"LocationCheckbox"});
    //     fieldset.appendChild(div);
    //     for (const i in mainContent.locations) {
    //         let location = mainContent.locations[i];
    //         var fieldsetdiv = createHtmlElement({tag:"div"});
    //             var checkbox=createHtmlElement({tag:"input",value:location['id'],name:"location_id[]",type:"checkbox",id:"location"+location['id']})
    //             fieldsetdiv.appendChild(checkbox);
    //             var label=createHtmlElement({tag:"label",for:"location"+location['id'],innerText:location['name']})
    //             fieldsetdiv.appendChild(label);
    //         div.appendChild(fieldsetdiv);

    //     }
    //     form.appendChild(fieldset);
    // }



    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:((mainContent.chemist==undefined)?"Save":'Update'),});
    // input.dataset.url=((mainContent.chemist==undefined)?mainContent.url:mainContent.url+"/store/"+mainContent.chemist.id);
    input.dataset.url=((mainContent.chemist==undefined)?mainContent.url:mainContent.storeUrl);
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
