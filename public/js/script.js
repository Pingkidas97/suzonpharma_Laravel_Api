var token='';
let showError = (element, error)=>{
    let span = document.createElement("SPAN");
    span.className = "error";
    span.innerText = error;
    element.insertAdjacentElement("afterend", span);
};
function successAlert(message)
{
    var div =createHtmlElement({tag:"div",id:"PopUpAlert"});
    var PopUpAlertMessage =createHtmlElement({tag:"div",id:"PopUpAlertMessage"});

    var img =createHtmlElement({tag:"img",src:'image/success.svg',style:'width:4em;margin-bottom: 30px;',className:'alertImg'});
    PopUpAlertMessage.appendChild(img);

    var h3 =createHtmlElement({tag:"p",innerText:message});
    PopUpAlertMessage.appendChild(h3);

    var button =createHtmlElement({tag:"button",type:'button',id:'PopUpAlertButton',innerText:'Ok',});
    PopUpAlertMessage.appendChild(button);

    div.appendChild(PopUpAlertMessage);
    document.getElementsByTagName("body")[0].appendChild(div);
}
function formload(evt){
    if(evt.target.status == 200){
        response = JSON.parse(evt.target.response)
        token =response.token;
        console.log(response);
        const myHeaders = new Headers();
        myHeaders.append('Authorization','Bearer ' + token);

        fetch(response.url, {
        headers: myHeaders
        })
        .then(function(response) {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
            })
        .then(dashboardBody);
    }else if(evt.target.status == 422){
        console.log(JSON.parse(evt.target.response));
        let errors = JSON.parse(evt.target.response).errors;
        for(error in errors){
            let element = document.querySelector("*[name="+error+"]");
            showError(element, errors[error]);
            console.log(element);
        }
    }
    else if(evt.target.status == 201){
        // message = JSON.parse(evt.target.response).message;
        displayMainSection(JSON.parse(evt.target.response));
        // successAlert(message);
        // closePopUpForm()
    }
}

function createTableBody(tabledata)
{
    var tr = createHtmlElement({tag:"tr"});
    for (let index = 0; index < tabledata.length; index++) {
        if(tabledata[index].nodeName!=undefined)
        {
            var td = createHtmlElement({tag:"td",appendChild:tabledata[index]});
        tr.appendChild(td);
        }
        else
        {
            var td = createHtmlElement({tag:"td",innerText:  tabledata[index]});
            tr.appendChild(td);
        }
    }
    return tr;
}

function createTableHeader(tabledata)
{
    var tr = createHtmlElement({tag:"tr"});
    for (let index = 0; index < tabledata.length; index++) {
        var th = createHtmlElement({tag:"th",innerText:  tabledata[index]});
        tr.appendChild(th);
    }
    tr.appendChild(th);
    return tr;
}

function createHtmlElement(data)
{
   var htmlTag= document.createElement(data.tag);
   htmlTag.className=(data.className!= undefined) ? data.className : '';
   htmlTag.id=(data.id!= undefined) ? data.id : '';
   htmlTag.innerText=(data.innerText!= undefined) ? data.innerText : '';
   (data.appendChild!= undefined) ? htmlTag.appendChild(data.appendChild) : '';
   htmlTag.value=(data.value!= undefined) ? data.value : '';
   htmlTag.type=(data.type!= undefined) ? data.type : '';
   htmlTag.src=(data.src!= undefined) ? data.src : '';
   htmlTag.style=(data.style!= undefined) ? data.style : '';
   htmlTag.name=(data.name!= undefined) ? data.name : '';
   data.selected != undefined?htmlTag.selected="selected":"";
   return htmlTag;
}
function createFieldSet(data){
    let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset'});
    var label = createHtmlElement({tag:"label",for:data.id,innerText:data.innerText});
    var field =createHtmlElement({tag:data.tag,id:data.id,name:data.name,type:data.type,value:data.value});
    if(data.list!=undefined)
    {
        data.list.forEach(element => {
                let optionData = {tag:"option",value:element.id,innerText:element.name};
                if(element.id == data.value){
                    optionData.selected = "1";
                }
                var option =createHtmlElement(optionData);
                field.appendChild(option);
        });
    }

    fieldset.appendChild(label);
    fieldset.appendChild(field);
    return fieldset;
}
function closePopUpForm()
{
    document.querySelectorAll("#PopUpForm,#PopUpClose,#PopUpAlertButton").forEach((ele,i,arr)=>{
        ele.addEventListener('click',function(evt){
            if(evt.target === ele){
                document.querySelectorAll("#PopUpForm").forEach((ele,i,arr)=>{
                    ele.remove();
                });
                document.querySelectorAll("#PopUpAlert").forEach((ele,i,arr)=>{
                    ele.remove();
                });
            }
        });
    });

}
function callForStoreForm(element)
{
    let storeDataForm = document.querySelector("#PopUpForm form");
    let formData=new FormData(storeDataForm);
    var object = {};
    formData.forEach(function(value, key){
        object[key] = value;
    });
    var json = JSON.stringify(object);
    let xhr=new XMLHttpRequest();
    xhr.addEventListener('load',formload);
    xhr.open("post", element.dataset.url);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    xhr.setRequestHeader("Authorization","Bearer " + token);
    xhr.setRequestHeader("Content-Type","application/json");
    xhr.setRequestHeader("X-CSRF-TOKEN", element.dataset.csrf);
    xhr.send(json);
}
function storePopUpForm()
{
    document.querySelector("#PopUpButton").addEventListener('click',function(evt){
        // let url = evt.currentTarget.dataset.url;
        callForStoreForm(evt.currentTarget);
    });
}
function displayMainSection(mainContent){
    let type=mainContent.type;
    switch(mainContent.type){
        case 'doctorList':
            showDoctorTable(mainContent);
            addEventTotoggle_button();
            editForm();
            break;
        case 'cipList':
            showCipTable(mainContent);
            addEventTotoggle_button();
            editForm();
            break;
        case 'locationList':
            showLocationTable(mainContent);
            break;
        case 'doctor':
            showDoctorFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            break;
        case 'cip':
            showCipFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            break;
    }
    if(mainContent.message != undefined){
        successAlert(mainContent.message);
        closePopUpForm();
    }
}

function CallForshowTable(element)
{
    const myHeaders = new Headers();
    myHeaders.append('Content-Type', 'application/json');
    myHeaders.append('Authorization','Bearer ' + token);
    myHeaders.append("X-Requested-With", "XMLHttpRequest");
    fetch(element.dataset.url,{headers: myHeaders}).then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
        })
    .then(displayMainSection);

}

function changeSidebar(evt)
{
    document.querySelectorAll(".sidebar_item.active").forEach((ele,i,arr)=>{
        ele.classList.remove("active");
    });
    let ele = evt.currentTarget;
    ele.classList.add('active');
    // let url = ele.dataset.url;
    CallForshowTable(ele);

}

initialiseMenubar =()=>{
        document.querySelectorAll('.sidebar_item').forEach((ele,i,arr)=>{
        ele.addEventListener('click',changeSidebar);
    });

}

cretePagination = response =>{
    let paginationSection = createHtmlElement({tag:"section",id:"Pagination"});
    let a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "First";
    if(response.currentPage > 1){
        a.dataset.url = response.url+"?page=1";
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);
    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Previous";
    if(response.currentPage > 1){
        a.dataset.url = response.url+"?page="+(response.currentPage-1);
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);
    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Page "+response.currentPage+" of "+response.lastPage;
    paginationSection.appendChild(a);
    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Next";
    if(response.currentPage < response.lastPage){
        a.dataset.url = response.url+"?page="+(parseInt(response.currentPage) + 1);
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);
    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Last";
    if(response.currentPage < response.lastPage){
        a.dataset.url = response.url+"?page="+(response.lastPage);
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);
    return paginationSection;
};

let paginationClicked = event =>{
    CallForshowTable(event.currentTarget);
};
