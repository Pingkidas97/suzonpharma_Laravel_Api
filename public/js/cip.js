function showCipTable(mainContent){
    console.log(mainContent);
    var table = createHtmlElement({
        tag:"table",
        id:"CipTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Email','Ph No.','Location','associated_hospital','Status','Action']);
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.cips) {
        let cip = mainContent.cips[i];
        //start status
        var outerDiv = createHtmlElement({tag:"div"});
        if(cip.status=='0')
        {var div = createHtmlElement({tag:"div",className:'button_area off'});}
        else{var div = createHtmlElement({tag:"div",className:'button_area'});}
        div.dataset.url=mainContent.url+"/"+cip.id+"/status";
        var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        div.appendChild(button_div) ;
        outerDiv.appendChild(div);
        var input =createHtmlElement({tag:"input",type:'hidden',value:cip.status,id:'ball'});
        outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=mainContent.url+"/"+cip.id;
        //end action
        var tr=createTableBody([(parseInt(i)+1),cip['name'],cip['email'],cip['phone'],cip.location.name,cip.cip.associated_hospital,outerDiv,img]) ;

        tbody.appendChild(tr);
    }
    table.appendChild(tbody);

    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",innerText:'Dashboard > cip',className:'breadcrumbs'});

    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Cip Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}

function showCipFormData(mainContent)
{
console.log(mainContent.cip.visitable);

var form = createHtmlElement({tag:"form",id:"cipForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:mainContent.cip.visitable.name,id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.cip.visitable.email,id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.cip.visitable.phone,id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.cip.visitable.dob,id:"Dob",name:"dob",type:"date",innerText:"Date Of Birth"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.cip.visitable.anniversary,id:"Anniversary",name:"anniversary",type:"date",innerText:"Anniversary"}));
    form.appendChild(createFieldSet({tag:"select",value:mainContent.cip.visitable.location_id,id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:mainContent.cip.associated_hospital,id:"Associated_hospital",name:"associated_hospital",type:"text",innerText:"Associated Hospital"}));



    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:'Update',});
    input.dataset.url=mainContent.url+"/store/"+mainContent.cip.id;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:'Edit  Details'});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}
