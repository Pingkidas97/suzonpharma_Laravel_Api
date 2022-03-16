
function showDoctorTable(mainContent){

    var table = createHtmlElement({
        tag:"table",
        id:"DoctorTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Email','Ph No.','Location','Specialisation','Category','Status','Action'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.doctors) {
        let doctor = mainContent.doctors[i];
        //start status
        var outerDiv = createHtmlElement({tag:"div"});
        if(doctor.status=='0')
        {
            var div = createHtmlElement({tag:"div",className:'button_area off'});
        }else{
            var div = createHtmlElement({tag:"div",className:'button_area'});
        }
        div.dataset.url=mainContent.url+"/"+doctor.id+"/status";
        var button_div =createHtmlElement({tag:"div",className:'button',id:'ball'});
        div.appendChild(button_div) ;
        outerDiv.appendChild(div);
        var input =createHtmlElement({tag:"input",type:'hidden',value:doctor.status,id:'ball'});
        outerDiv.appendChild(input);
        //end status

        //start action
        var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
        img.dataset.url=mainContent.url+"/"+doctor.id;
        //end action
        var tr=createTableBody([(parseInt(i)+1),doctor['name'],doctor['email'],doctor['phone'],doctor.location.name,doctor.doctor.speciality,doctor.doctor.category,outerDiv,img]) ;

        tbody.appendChild(tr);
    }
    table.appendChild(tbody);

    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",innerText:'Dashboard > Doctor',className:'breadcrumbs'});

    var h1 = createHtmlElement({tag:"h1",className:'main_table_header',innerText:'Doctor Details'});
    header.appendChild(div);
    header.appendChild(h1);

    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    document.querySelector("#mainSection").appendChild(table);
    document.querySelector("#mainSection").appendChild(cretePagination(mainContent));
}



function showDoctorFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"doctorForm",className:'grid formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.visitable.name,id:"Name",name:"name",type:"text",innerText:"Name"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.visitable.email,id:"Email",name:"email",type:"email",innerText:"Email Id"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.visitable.phone,id:"Phone",name:"phone",type:"tel",innerText:"Phone Number"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.visitable.dob,id:"Dob",name:"dob",type:"date",innerText:"Date Of Birth"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.visitable.anniversary,id:"Anniversary",name:"anniversary",type:"date",innerText:"Anniversary"}));
    form.appendChild(createFieldSet({tag:"select",value:mainContent.doctor.visitable.location_id,id:"Location",name:"location_id",type:"date",innerText:"Location",list:mainContent.locations}));

    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.speciality,id:"Speciality",name:"speciality",type:"text",innerText:"Speciality"}));
    form.appendChild(createFieldSet({tag:"input",value:mainContent.doctor.category,id:"Category",name:"category",type:"text",innerText:"Category"}));



    var input =createHtmlElement({tag:"button",type:'button',id:'PopUpButton',innerText:'Update',});
    input.dataset.url=mainContent.url+"/store/"+mainContent.doctor.id;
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

